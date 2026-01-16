<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\InboxMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserCoupon;
use Illuminate\Support\Facades\DB;


class SellerOrderController extends Controller
{
    // 1. LIHAT DAFTAR PESANAN MASUK
    public function index()
    {
        $shop = Auth::user()->shop;
        if (!$shop) {
            return redirect()->route('dashboard');
        }
        $orders = Transaction::whereHas('product', function($q) use ($shop) {
            $q->where('shop_id', $shop->id);
        })->latest()->get();

        // [BARU] Ambil kupon free_tax milik seller untuk ditampilkan di modal
        $coupons = UserCoupon::where('user_id', Auth::id())
            ->where('type', 'free_tax')
            ->valid()
            ->get();

        return view('seller.orders.index', compact('orders', 'coupons'));
    }

    // 2. UPDATE STATUS PESANAN
    public function updateStatus(Request $request, $id)
    {
        $order = Transaction::findOrFail($id);

        if ($order->product->shop_id != Auth::user()->shop->id) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:processing,sent,cancelled'
        ]);

        $newStatus = $request->status;

        // [SECURITY] Cegah memproses pesanan yang belum dibayar
        if ($order->status == 'pending' && $newStatus == 'processing') {
            return back()->with('error', 'Pesanan belum dibayar pembeli, tidak bisa diproses.');
        }

        $message = "Status pesanan berhasil diperbarui.";

        // Siapkan data update (Default cuma status)
        $updateData = ['status' => $newStatus];

        // --- LOGIKA JIKA BARANG DIKIRIM ---
        if ($newStatus == 'sent' && $order->status != 'sent') {
             \App\Models\InboxMessage::create([
                'user_id' => $order->user_id,
                'sender_id' => Auth::id(),
                'subject' => '📦 Pesanan Dikirim!',
                'message' => "Pesanan '{$order->product->name}' sudah dikirim. Cek akun game Anda & konfirmasi terima.",
                'type' => 'system'
            ]);
        }

        // --- LOGIKA PEMBATALAN & REFUND ---
        if ($newStatus == 'cancelled' && $order->status != 'cancelled' && $order->status != 'done') {

            // [BARU] Tambahkan tanda bahwa yang membatalkan adalah SELLER
            $updateData['cancelled_by'] = 'seller';

            // [FIXED] Cek dulu: Apakah pembeli SUDAH BAYAR?
            if (in_array($order->status, ['paid', 'processing', 'sent'])) {
                // Kalau sudah bayar, BARU KITA REFUND
                $buyer = $order->user;
                $buyer->dana_balance += $order->amount;
                $buyer->save();

                $message = 'Pesanan Dibatalkan. Dana telah dikembalikan ke Saldo DANA pembeli.';

                // Kirim Notif Refund
                \App\Models\InboxMessage::create([
                    'user_id' => $buyer->id,
                    'sender_id' => Auth::id(),
                    'subject' => '❌ Pesanan Dibatalkan',
                    'message' => "Pesanan '{$order->product->name}' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.",
                    'type' => 'warning'
                ]);

            } else {
                // Kalau masih Pending (Belum Bayar), JANGAN REFUND
                $message = 'Pesanan (Belum Bayar) berhasil dibatalkan.';
            }

            // Stok Tetap Kembali (Baik sudah bayar atau belum)
            if ($order->product) {
                $order->product->increment('stock', $order->quantity);
            }

            // [LOGIKA KUPON] Kembalikan kupon ke status 'active' jika pesanan dibatalkan seller
            if ($order->user_coupon_id) {
                UserCoupon::where('id', $order->user_coupon_id)->update(['status' => 'active']);
                $updateData['user_coupon_id'] = null; // Lepas relasi agar kupon bersih
            }

            // [BARU] Logika Refund Voucher Seller (Free Tax)
            // Jika seller menggunakan voucher bebas pajak, kembalikan ke inventori
            if ($order->note_for_seller && str_contains($order->note_for_seller, '[Free Tax Voucher Applied]')) {
                $sellerCoupon = UserCoupon::where('user_id', Auth::id())
                    ->where('type', 'free_tax')
                    ->where('status', 'used')
                    ->latest('updated_at') // Ambil yang terakhir digunakan
                    ->first();

                if ($sellerCoupon) {
                    $sellerCoupon->update(['status' => 'active']);
                }
                // Hapus tanda voucher di notes
                $updateData['note_for_seller'] = str_replace(" [Free Tax Voucher Applied]", "", $order->note_for_seller);
            }
        }

        // [UPDATE] Update status dan cancelled_by (jika ada)
        $order->update($updateData);

        return back()->with('success', $message);
    }

    /**
     * [BARU] Terapkan Voucher Bebas Pajak ke Pesanan Tertentu
     */
    public function applyTaxVoucher(Request $request, $id)
    {
        $user = Auth::user();

        // 1. Cari Transaksi milik Seller ini
        $transaction = Transaction::where('id', $id)
            ->whereHas('product', function($q) use ($user) {
                $q->where('shop_id', $user->shop->id);
            })
            ->firstOrFail();

        // 2. Cek Status Transaksi (Hanya bisa sebelum status 'done' atau 'cancelled')
        if ($transaction->status === 'done' || $transaction->status === 'cancelled') {
            return back()->with('error', 'Tidak bisa menggunakan kupon pada pesanan yang sudah selesai/dibatalkan.');
        }

        // 3. Cek apakah Seller punya Kupon "Free Tax" yang Valid
        $query = UserCoupon::where('user_id', $user->id)
            ->where('type', 'free_tax')
            ->valid(); // Scope valid() sudah ada di Model UserCoupon

        // Jika user memilih kupon spesifik dari modal
        if ($request->has('coupon_id')) {
            $query->where('id', $request->coupon_id);
        }

        $coupon = $query->first();

        if (!$coupon) {
            return back()->with('error', 'Anda tidak memiliki Kupon Bebas Pajak yang aktif!');
        }

        // 4. Update Transaksi & Gunakan Kupon
        DB::transaction(function () use ($transaction, $coupon) {
            $transaction->update([
                'seller_tax_amount' => 0,
                'note_for_seller' => $transaction->note_for_seller . " [Free Tax Voucher Applied]"
            ]);

            $coupon->update(['status' => 'used']);
        });

        return back()->with('success', 'Voucher berhasil digunakan! Pajak penjualan untuk pesanan ini menjadi Rp 0.');
    }
}
