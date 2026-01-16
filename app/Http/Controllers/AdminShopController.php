<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ShopSuspended;
use App\Models\InboxMessage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\Product; // Tambahkan ini
use App\Models\Transaction; // Tambahkan ini
use Illuminate\Support\Facades\DB; // Tambahkan ini

class AdminShopController extends Controller
{
    // ... (Method index, approve, reject biarkan tetap sama) ...
   // 1. FITUR PENCARIAN DITAMBAHKAN DI SINI
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Query Dasar (Eager Loading User)
        $pendingQuery = Shop::with('user')->where('status', 'pending');
        $shopsQuery = Shop::with('user')->where('status', '!=', 'pending');

        // Logika Pencarian
        if ($search) {
            $searchLogic = function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%") // Cari Nama Toko
                  ->orWhereHas('user', function($u) use ($search) {
                      $u->where('name', 'LIKE', "%{$search}%") // Cari Nama User
                        ->orWhere('email', 'LIKE', "%{$search}%"); // Cari Email User
                  });
            };

            $pendingQuery->where($searchLogic);
            $shopsQuery->where($searchLogic);
        }

        $pendingShops = $pendingQuery->latest()->get();
        $shops = $shopsQuery->latest()->get();

        return view('admin.shops.index', compact('shops', 'pendingShops'));
    }

    public function approve($id)
    {
        $shop = Shop::findOrFail($id);
        $shop->update(['status' => 'active', 'is_active' => true]); // Pastikan is_active true

        \App\Models\InboxMessage::create([
            'user_id' => $shop->user_id,
            'subject' => '🎉 Toko Disetujui!',
            'message' => 'Selamat! Toko Anda telah disetujui Admin. Anda sekarang bisa mulai berjualan.',
            'type' => 'system'
        ]);

        return back()->with('success', 'Toko berhasil disetujui.');
    }

   // [PERBAIKAN BUG DISINI]
    public function reject(Request $request, $id)
    {
        $shop = Shop::findOrFail($id);

        // Ambil alasan dari input (dikirim via SweetAlert)
        $reason = $request->input('reason', 'Syarat dan ketentuan tidak terpenuhi.');

        // 1. Kirim Pesan ke Inbox User DULU sebelum data dihapus
        \App\Models\InboxMessage::create([
            'user_id' => $shop->user_id, // User ID masih ada di memori
            'subject' => '❌ Pendaftaran Toko Ditolak',
            'message' => "Maaf, pengajuan toko Anda ditolak.\n\nAlasan: **$reason**\n\nSilakan perbaiki data Anda dan lakukan pendaftaran ulang.",
            'type' => 'warning'
        ]);

        // 2. HAPUS DATA TOKO (DELETE)
        // Ini penting agar User bisa mendaftar ulang (tombol 'Daftar Toko' muncul lagi di sisi user)
        $shop->delete();

        return back()->with('success', 'Pengajuan ditolak dan data dihapus. User dapat mendaftar ulang.');
    }

    // [PERBAIKAN UTAMA DI SINI]
    // Menggunakan 'is_active' dan 'banned_until', BUKAN 'status'
    public function toggleStatus(Request $request, $id)
    {
        $shop = Shop::findOrFail($id);

        if ($shop->is_active) {
            // === LOGIKA SUSPEND / BAN ===
            $duration = $request->input('duration', 'forever');
            $reason = $request->input('reason', 'Pelanggaran Syarat & Ketentuan');

            $bannedUntil = null;
            $msgDuration = "PERMANEN";

            if ($duration !== 'forever') {
                $days = (int) $duration;
                $bannedUntil = Carbon::now()->addDays($days);
                $msgDuration = "$days Hari";
            }

            // Update kolom is_active (bukan status approval)
            $shop->update([
                'is_active' => false,
                'banned_until' => $bannedUntil
            ]);

            // Kirim Notifikasi
            InboxMessage::create([
                'user_id' => $shop->user_id,
                'subject' => '⚠️ Toko Anda Dibekukan (Suspend)',
                'message' => "Toko Anda dinonaktifkan selama: **$msgDuration**.\n\nAlasan: $reason\n\nSilakan hubungi admin jika ini kesalahan.",
                'type' => 'warning'
            ]);

            // Opsional: Kirim Email (Jika view email sudah siap)
            // Mail::to($shop->user->email)->send(new ShopSuspended($shop));

            return back()->with('success', 'Toko berhasil dibekukan.');

        } else {
            // === LOGIKA UNSUSPEND / AKTIFKAN KEMBALI ===

            $shop->update([
                'is_active' => true,
                'banned_until' => null
            ]);

            InboxMessage::create([
                'user_id' => $shop->user_id,
                'subject' => '✅ Toko Anda Aktif Kembali',
                'message' => 'Halo! Status pembekuan toko Anda telah dicabut. Anda dapat berjualan kembali. Harap patuhi aturan komunitas.',
                'type' => 'system'
            ]);

            return back()->with('success', 'Toko berhasil diaktifkan kembali.');
        }
    }
// [BARU] MODERASI PRODUK: HAPUS & PERINGATKAN
    public function destroyProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $reason = $request->input('reason', 'Melanggar aturan komunitas.');

        DB::transaction(function () use ($product, $reason) {

            // 1. REFUND PEMBELI (Jika ada transaksi aktif)
            $activeTransactions = Transaction::where('product_id', $product->id)
                                    ->whereIn('status', ['paid', 'processing', 'sent'])
                                    ->lockForUpdate()
                                    ->get();

            foreach ($activeTransactions as $trx) {
                $buyer = $trx->user;
                $buyer->dana_balance += $trx->amount;
                $buyer->save();

                $trx->update([
                    'status' => 'refunded', // Status khusus admin refund
                    'note_for_seller' => $trx->note_for_seller . ' [ADMIN: PRODUK DIHAPUS]'
                ]);

                // Notif ke Pembeli
                InboxMessage::create([
                    'user_id' => $buyer->id,
                    'subject' => '🛡️ Dana Dikembalikan (Fraud Protection)',
                    'message' => "Produk '{$product->name}' telah dihapus oleh Admin karena masalah keamanan. Dana Rp " . number_format($trx->amount) . " telah dikembalikan ke saldo Anda.",
                    'type' => 'system'
                ]);
            }

            // 2. KIRIM WARNING KE SELLER
            InboxMessage::create([
                'user_id' => $product->shop->user_id,
                'sender_id' => Auth::id(), // Dari Admin
                'subject' => '⛔ PERINGATAN PELANGGARAN: Produk Dihapus',
                'message' => "Produk Anda **'{$product->name}'** telah dihapus oleh Admin.\n\n**Alasan:** {$reason}\n\nHarap patuhi aturan atau Toko Anda akan dibekukan.",
                'type' => 'warning' // Tipe Warning (Merah)
            ]);

            // 3. HAPUS PRODUK
            $product->delete();
        });

        return back()->with('success', 'Produk berhasil dihapus & Seller telah diberi peringatan.');
    }
}
