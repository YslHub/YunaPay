<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserCoupon; // Pastikan Model UserCoupon di-import
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class TransactionController extends Controller
{
    // ==========================================================
    // 1. PROSES CHECKOUT (MEMBUAT TRANSAKSI BARU)
    // ==========================================================
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('status', '⚠️ Silakan Login dulu!');
        }

        $request->validate([
            'product_id' => 'required|exists:products,id,deleted_at,NULL',
            'quantity' => 'nullable|integer|min:1',
            'user_coupon_id' => 'nullable|exists:user_coupons,id' // Validasi input kupon
        ]);

        try {
            return DB::transaction(function () use ($request) {

                // 1. Ambil Produk & Lock
                $product = Product::where('id', $request->product_id)->lockForUpdate()->first();

                // 2. Cek Stok
                $quantity = $request->quantity ?? 1;
                if ($product->stock < $quantity) {
                    return back()->with('error', "Maaf, Stok tidak mencukupi! Sisa stok hanya {$product->stock}.");
                }

                // Ambil Pengaturan Pajak
                $settings = DB::table('site_settings')->first();
                $buyerTaxPercent = $settings->buyer_tax_percent ?? 0;
                $sellerTaxPercent = $settings->seller_tax_percent ?? 0;

                // 3. Kalkulasi Dasar (Sebelum Diskon)
                $basePrice = $product->price * $quantity;

                // Hitung Pajak Awal
                $buyerTax = ($basePrice * $buyerTaxPercent) / 100;
                $sellerTax = ($basePrice * $sellerTaxPercent) / 100;

                // ==========================================================
                // LOGIKA KUPON & SELLER PROTECTION
                // ==========================================================
                $discountAmount = 0;
                $couponUsed = null;

                if ($request->filled('user_coupon_id')) {
                    $coupon = UserCoupon::where('id', $request->user_coupon_id)
                        ->where('user_id', Auth::id())
                        ->where('status', 'active')
                        ->first();

                    if ($coupon) {
                        // Cek Expired untuk kupon Limited
                        if ($coupon->duration_type == 'limited' && $coupon->expires_at && Carbon::now()->greaterThan($coupon->expires_at)) {
                            // Jika expired, abaikan atau return error (disini kita abaikan saja agar transaksi tetap jalan tanpa kupon)
                            $coupon = null;
                        } else {
                            $couponUsed = $coupon;

                            // Tipe A: Bebas Pajak (Free Tax)
                            if ($coupon->type == 'free_tax') {
                                $buyerTax = 0; // Pajak pembeli jadi 0
                            }

                            // Tipe B: Diskon Persen
                            elseif ($coupon->type == 'discount_percent') {
                                // Hitung diskon dari (Harga + Pajak) atau (Harga saja) tergantung kebijakan.
                                // Disini kita hitung dari Base Price agar konsisten.
                                $discountAmount = $basePrice * ($coupon->value / 100);
                            }
                        }
                    }
                }

                // Total yang harus dibayar Buyer
                // Rumus: (Harga Asli + Pajak Buyer) - Diskon
                $totalToPay = ($basePrice + $buyerTax) - $discountAmount;
                if ($totalToPay < 0) $totalToPay = 0;

                // Pendapatan Seller (SELLER PROTECTION)
                // Seller TETAP menerima (Harga Asli - Pajak Seller). Diskon buyer tidak mengurangi jatah seller.
                // Selisih biaya ditanggung oleh "Burn Money" admin.
                $sellerIncome = $basePrice - $sellerTax;

                // ==========================================================

                // 4. Kurangi Stok
                $product->decrement('stock', $quantity);

                // Hapus dari keranjang (JIKA ADA)
                DB::table('carts')
                    ->where('user_id', Auth::id())
                    ->where('product_id', $product->id)
                    ->delete();

                // 5. Siapkan Catatan Transaksi
                $uid = $request->uid ?? '-';
                $zone = $request->zone ?? '-';
                $buyerNote = $request->uid_note;
                $noteForSellerDB = "ID: {$uid} ({$zone})";
                if ($buyerNote) {
                    $noteForSellerDB .= " | Catatan: {$buyerNote}";
                }

                // 6. Simpan Transaksi
                $trx = Transaction::create([
                    'invoice_code' => 'TRX-' . mt_rand(10000, 99999) . time(),
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                    'quantity' => $quantity,

                    // Fields Keuangan Baru
                    'subtotal' => $basePrice,        // Harga murni barang
                    'amount' => $totalToPay,         // Yang dibayar user (setelah diskon + tax)
                    'buyer_tax_amount' => $buyerTax, // Pajak pembeli (bisa 0 jika free tax)
                    'seller_tax_amount' => $sellerTax,
                    'discount_amount' => $discountAmount, // Mencatat subsidi admin
                    'seller_income' => $sellerIncome,     // Pendapatan bersih seller
                    'user_coupon_id' => $couponUsed ? $couponUsed->id : null,

                    'status' => 'pending',
                    'note_for_seller' => $noteForSellerDB,
                ]);

                return redirect()->route('transaction.payment', $trx->invoice_code);
            });

        } catch (\Exception $e) {
            Log::error('Checkout Error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage());
        }
    }

    // ==========================================================
    // 2. HALAMAN INVOICE (DETAIL)
    // ==========================================================
    public function show($invoice_code)
    {
        $transaction = Transaction::with(['product' => function ($query) {
            $query->withTrashed();
        }])->where('invoice_code', $invoice_code)->firstOrFail();

        if ($transaction->user_id != Auth::id()) {
            abort(403);
        }

        return view('transaction.show', compact('transaction'));
    }

    // ==========================================================
    // 3. HALAMAN PEMBAYARAN QRIS / SALDO
    // ==========================================================
    public function payment($invoice_code)
    {
        // 1. Cari Transaksi berdasarkan invoice
        $transaction = Transaction::where('invoice_code', $invoice_code)->firstOrFail();

        // 2. [TAMBAHAN PENTING] Cari data Kupon jika user menggunakan kupon
        // Ini diperlukan agar di Blade kita bisa cek apakah kuponnya tipe 'free_tax' atau bukan
        $coupon = null;
        if($transaction->user_coupon_id) {
            $coupon = UserCoupon::find($transaction->user_coupon_id);
        }

        // 3. Validasi status harus pending
        if($transaction->status != 'pending') {
            return redirect()->route('transaction.show', $transaction->invoice_code);
        }

        // 4. Validasi pemilik transaksi
        if ($transaction->user_id != Auth::id()) {
            abort(403);
        }

        // [BARU] Ambil Tax Percent untuk display coret harga di view
        $settings = DB::table('site_settings')->first();
        $buyerTaxPercent = $settings->buyer_tax_percent ?? 0;

        // 5. Render View dengan data Transaction DAN Coupon
        // Jangan lupa tambahkan 'coupon' di dalam compact()
        return view('transaction.payment', compact('transaction', 'coupon', 'buyerTaxPercent'));
    }

    // ==========================================================
    // 4. PROSES BAYAR (MARK AS PAID) - LOGIKA KRUSIAL KUPON
    // ==========================================================
    public function markAsPaid($id)
    {
        try {
            DB::beginTransaction();

            // Eager load shop untuk mendapatkan seller ID
            $transaction = Transaction::with(['product.shop'])->findOrFail($id);
            $user = Auth::user();

            if ($transaction->user_id != $user->id) {
                DB::rollBack(); abort(403);
            }

            if ($transaction->status != 'pending') {
                DB::rollBack();
                return back()->with('error', 'Transaksi sudah diproses atau dibatalkan.');
            }

            // Cek Saldo DANA
            if ($user->dana_balance < $transaction->amount) {
                DB::rollBack();
                return back()->with('error', 'Saldo tidak mencukupi.')->with('insufficient_balance', true);
            }

            // -------------------------------------------------------------
            // [PENTING] Validasi & Update Kupon (Agar Token Hilang/Used)
            // -------------------------------------------------------------
            if ($transaction->user_coupon_id) {
                // Lock kupon agar tidak bisa dibaca proses lain bersamaan
                $coupon = UserCoupon::where('id', $transaction->user_coupon_id)
                    ->lockForUpdate()
                    ->first();

                // Cek apakah kupon masih ada dan statusnya 'active'
                // Jika status sudah 'used' (karena dipakai di transaksi lain yang diproses duluan), tolak pembayaran ini.
                if (!$coupon || $coupon->status !== 'active') {
                    DB::rollBack();
                    return back()->with('error', 'Pembayaran Gagal: Kupon/Token diskon sudah terpakai di transaksi lain!');
                }

                // Update status jadi 'used'
                $coupon->update([
                    'status' => 'used',
                    'updated_at' => now()
                ]);
            }
            // -------------------------------------------------------------

            // 1. Potong Saldo User (Lock for update agar aman)
            $user = User::where('id', $user->id)->lockForUpdate()->first();
            $user->decrement('dana_balance', $transaction->amount);

            // 2. Tambah Saldo Seller (Pending Balance)
            // Disini seller_income yang dipakai, bukan amount transaksi
            // Jadi seller tidak rugi kena diskon pembeli
            $sellerUser = User::where('id', $transaction->product->shop->user_id)->first();
            if ($sellerUser) {
                // Asumsi ada kolom saldo_pending atau langsung ke saldo utama
                // $sellerUser->increment('dana_balance', $transaction->seller_income);
                // Biasanya masuk ke pending wallet dulu sampai pesanan selesai, sesuaikan dengan logic wallet Anda
            }

            // 3. Update Transaksi
            $transaction->update(['status' => 'paid']);

            // 4. Kirim Pesan Chat ke Penjual
            $this->sendNotificationChat($transaction, $user->id);

            DB::commit();

            return redirect()->route('transaction.show', $transaction->invoice_code)
                             ->with('success', 'Pembayaran Berhasil! Saldo DANA terpotong.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    // Helper untuk kirim chat (Clean Code)
    private function sendNotificationChat($transaction, $buyerId) {
        $sellerId = $transaction->product->shop->user_id;

        if ($buyerId != $sellerId) {
            $u1 = min($buyerId, $sellerId);
            $u2 = max($buyerId, $sellerId);

            $conversation = Conversation::firstOrCreate([
                'user_one_id' => $u1,
                'user_two_id' => $u2
            ]);

            // Ambil data akun dari catatan
            $noteParts = explode('| Catatan: ', $transaction->note_for_seller);
            $accountData = $noteParts[0] ?? '-';
            $buyerNoteText = $noteParts[1] ?? '';

            $messageBody = "📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\n" .
                           "Halo Kak, saya sudah melakukan pembayaran untuk:\n" .
                           "Item: **{$transaction->product->name}**\n" .
                           "Qty: {$transaction->quantity}x\n" .
                           "Total Bayar: Rp " . number_format($transaction->amount, 0, ',', '.') . "\n" .
                           "Invoice: #{$transaction->invoice_code}\n\n" .
                           "🆔 Data Akun: {$accountData}\n";

            if ($buyerNoteText) {
                $messageBody .= "📝 Catatan: **{$buyerNoteText}**\n";
            }

            $messageBody .= "\nMohon segera diproses ya! Terima kasih 🚀";

            Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $buyerId,
                'body' => $messageBody,
                'is_read' => false,
                'is_system' => true, // Tandai sebagai pesan sistem
            ]);
        }
    }

    // 5. BATALKAN PESANAN
    public function cancel($id)
    {
        $transaction = Transaction::where('id', $id)
                        ->where('user_id', Auth::id())
                        ->where('status', 'pending')
                        ->firstOrFail();

        // Kembalikan Stok
        if ($transaction->product) {
            $transaction->product->increment('stock', $transaction->quantity);
        }

        // [UPDATE] Pastikan status kupon kembali 'active' dan dilepas dari transaksi
        if ($transaction->user_coupon_id) {
            UserCoupon::where('id', $transaction->user_coupon_id)->update(['status' => 'active']);
        }

        $transaction->update([
            'status' => 'cancelled',
            'cancelled_by' => 'buyer',
            'user_coupon_id' => null // Lepas relasi agar kupon bersih
        ]);

        return redirect()->route('buyer.orders')->with('success', 'Pesanan berhasil dibatalkan.');
    }

    // ==========================================================
    // 6. LOGIKA KUPON (APPLY & REMOVE)
    // ==========================================================
    public function applyCoupon(Request $request, $id)
    {
        $request->validate(['coupon_id' => 'required|exists:user_coupons,id']);

        $transaction = Transaction::where('id', $id)->where('user_id', Auth::id())->where('status', 'pending')->firstOrFail();
        $userCoupon = UserCoupon::where('id', $request->coupon_id)->where('user_id', Auth::id())->where('status', 'active')->firstOrFail();

        // Cek Expired
        if ($userCoupon->duration_type == 'limited' && $userCoupon->expires_at && Carbon::now()->greaterThan($userCoupon->expires_at)) {
            return back()->with('error', 'Kupon sudah kadaluarsa.');
        }

        // Hitung Ulang
        $settings = DB::table('site_settings')->first();
        $buyerTaxPercent = $settings->buyer_tax_percent ?? 0;

        // Fallback jika subtotal kosong (misal transaksi lama) agar harga tidak jadi 0
        $basePrice = $transaction->subtotal > 0
            ? $transaction->subtotal
            : ($transaction->amount + ($transaction->discount_amount ?? 0) - $transaction->buyer_tax_amount);

        $buyerTax = ($basePrice * $buyerTaxPercent) / 100;
        $discountAmount = 0;

        if ($userCoupon->type == 'free_tax') {
            $buyerTax = 0;
        } elseif ($userCoupon->type == 'discount_percent') {
            $discountAmount = ($basePrice * $userCoupon->value) / 100;
        }

        $transaction->update([
            'user_coupon_id' => $userCoupon->id,
            'buyer_tax_amount' => $buyerTax,
            'discount_amount' => $discountAmount,
            'amount' => max(0, ($basePrice + $buyerTax) - $discountAmount),
        ]);

        return back()->with('success', 'Kupon berhasil digunakan!');
    }

    public function removeCoupon($id)
    {
        $transaction = Transaction::where('id', $id)->where('user_id', Auth::id())->where('status', 'pending')->firstOrFail();
        $settings = DB::table('site_settings')->first();
        $buyerTaxPercent = $settings->buyer_tax_percent ?? 0;

        // Fallback jika subtotal kosong
        $basePrice = $transaction->subtotal > 0
            ? $transaction->subtotal
            : ($transaction->amount + ($transaction->discount_amount ?? 0) - $transaction->buyer_tax_amount);

        $normalTax = ($basePrice * $buyerTaxPercent) / 100;

        $transaction->update([
            'user_coupon_id' => null,
            'buyer_tax_amount' => $normalTax,
            'discount_amount' => 0,
            'amount' => $basePrice + $normalTax,
        ]);

        return back()->with('success', 'Kupon berhasil dilepas.');
    }

    // ==========================================================
    // 7. HAPUS KUPON DARI INVENTORY
    // ==========================================================
    public function destroyCoupon($id)
    {
        $coupon = UserCoupon::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $coupon->delete();
        return back()->with('success', 'Kupon berhasil dihapus dari inventory.');
    }
}
