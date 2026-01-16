<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserCoupon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Helpers\RankHelper;

class BuyerOrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');
        $userId = Auth::id();

        // 1. Query Dasar
        $query = Transaction::where('user_id', $userId)
            ->with(['product.shop', 'product.game', 'review']) // Eager load review
            ->latest();

        // 2. Logika Filter Tab
        if ($status === 'unpaid') {
            $query->where('status', 'pending');
        } elseif ($status === 'process') {
            $query->whereIn('status', ['paid', 'processing', 'sent']);
        } elseif ($status === 'done') {
            $query->where('status', 'done');
        } elseif ($status === 'cancelled') {
            $query->where('status', 'cancelled');
        } elseif ($status === 'to_review') {
            // Filter khusus: Status Done DAN Belum punya Review
            $query->where('status', 'done')->doesntHave('review');
        }

        $orders = $query->paginate(10);

        // 3. [BARU] Hitung Jumlah "Belum Diulas" untuk Notifikasi Red Dot
        $unreviewedCount = Transaction::where('user_id', $userId)
            ->where('status', 'done')
            ->doesntHave('review')
            ->count();

        return view('buyer.orders.index', compact('orders', 'status', 'unreviewedCount'));
    }

    // 2. KONFIRMASI PESANAN DITERIMA (DENGAN LOGIKA TAX)
    public function completeOrder($id)
    {
        $order = Transaction::with('product.shop.user')->findOrFail($id);

        if ($order->user_id != Auth::id()) {
            abort(403);
        }

        if ($order->status == 'sent') {
            DB::transaction(function () use ($order) {
                // 1. Update Status
                $order->update(['status' => 'done']);

                // ====================================================
                // [BARU] LOGIKA DISTRIBUSI DANA & TAX
                // ====================================================
                // amount di tabel adalah (Harga Dasar + Pajak Pembeli)
                $basePrice = $order->amount - $order->buyer_tax_amount;
                $netEarnings = $basePrice - $order->seller_tax_amount;

                // Update Saldo Kas Admin (Total Tax Buyer + Total Tax Seller)
                $totalTaxCollected = $order->buyer_tax_amount + $order->seller_tax_amount;
                DB::table('site_settings')->where('id', 1)->increment('total_tax_collected', $totalTaxCollected);
                // ====================================================

                // 2. Tambah Saldo Seller & XP Seller
                $seller = $order->product->shop->user;
                $seller->balance += $netEarnings; // Penjual menerima dana bersih (Net)

                // XP dihitung dari Harga Dasar (Base Price), bukan total yang termasuk pajak
                $xpGain = RankHelper::calculateXpGain($basePrice);

                $seller->xp += $xpGain;
                $sellerLeveledUp = false;
                while ($seller->xp >= RankHelper::getXpRequired($seller->level)) {
                    $seller->xp -= RankHelper::getXpRequired($seller->level);
                    $seller->level++;
                    $sellerLeveledUp = true;
                }
                $seller->save();

                // Notif Seller (Dana Bersih diinfokan di sini)
                $sellerMsg = "Selamat! Transaksi '{$order->product->name}' selesai.\n💰 Saldo (Net): +Rp " . number_format($netEarnings) . "\n⭐ XP: +{$xpGain} XP";
                if ($sellerLeveledUp) {
                    $newRank = RankHelper::getRank($seller);
                    $sellerMsg .= "\n\n🎉 LEVEL UP! Toko Anda naik ke Level {$seller->level} ({$newRank['name']})!";
                }

                \App\Models\InboxMessage::create([
                    'user_id' => $seller->id,
                    'sender_id' => null,
                    'subject' => '💰 Dana & XP Masuk',
                    'message' => $sellerMsg,
                    'type' => 'system'
                ]);

                // 3. PROSES XP BUYER (SAYA)
                $buyer = User::find(Auth::id());
                $buyer->xp += $xpGain;
                $buyerLeveledUp = false;
                while ($buyer->xp >= RankHelper::getXpRequired($buyer->level)) {
                    $buyer->xp -= RankHelper::getXpRequired($buyer->level);
                    $buyer->level++;
                    $buyerLeveledUp = true;
                }
                $buyer->save();

                // Notifikasi INBOX untuk BUYER
                $buyerMsg = "Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +{$xpGain} XP";
                $buyerSubject = "⭐ XP Bertambah";

                if ($buyerLeveledUp) {
                    $newRank = RankHelper::getRank($buyer);
                    $buyerMsg .= "\n\n🎉 SELAMAT! Kamu naik ke Level {$buyer->level} ({$newRank['name']})!";
                    $buyerSubject = "🎉 HORE! NAIK LEVEL!";

                    session()->flash('level_up', [
                        'level' => $buyer->level,
                        'name' => $newRank['name'],
                        'icon' => $newRank['icon']
                    ]);
                }

                \App\Models\InboxMessage::create([
                    'user_id' => $buyer->id,
                    'sender_id' => null,
                    'subject' => $buyerSubject,
                    'message' => $buyerMsg,
                    'type' => 'system'
                ]);
            });

            return back()->with('success', 'Transaksi Selesai! Dana bersih telah diteruskan ke penjual.');
        }

        return back()->with('error', 'Pesanan belum dikirim oleh penjual.');
    }

    // 3. AJUKAN REFUND (HANYA 1X)
    public function requestRefund($id)
    {
        try {
            DB::beginTransaction();

            $order = Transaction::with(['product' => fn($q) => $q->withTrashed()])
                ->where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->user_id != Auth::id()) {
                DB::rollBack();
                return back()->with('error', 'Tidak diizinkan.');
            }

            if (in_array($order->status, ['cancelled', 'done'])) {
                DB::rollBack();
                return back()->with('error', 'Dana sudah dikembalikan atau transaksi sudah selesai.');
            }

            $isProductTrashed = $order->product && $order->product->trashed();

            if (!$isProductTrashed) {
                DB::rollBack();
                return back()->with('error', 'Refund hanya bisa diproses untuk produk yang telah dihapus penjual.');
            }

            $user = User::where('id', Auth::id())->lockForUpdate()->first();

            // Refund mengembalikan seluruh nominal yang dibayar pembeli (termasuk pajak pembeli)
            $user->dana_balance += $order->amount;
            $user->save();

            // [FIX] KEMBALIKAN KUPON KE INVENTORY JIKA REFUND
            if ($order->user_coupon_id) {
                UserCoupon::where('id', $order->user_coupon_id)->update(['status' => 'active']);
                $order->user_coupon_id = null;
            }

            $order->status = 'cancelled';
            $order->note_for_seller = ($order->note_for_seller ?? '') . " [REFUNDED: Produk Dihapus]";
            $order->save();

            DB::commit();

            return back()->with('success', 'Refund berhasil diproses. Dana Rp ' . number_format($order->amount) . ' telah ditambahkan ke saldo Anda.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Refund Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal memproses refund: Hubungi Admin.');
        }
    }

    // 4. HAPUS RIWAYAT TRANSAKSI
    public function destroy(Request $request, $id)
    {
        $transaction = Transaction::where('user_id', Auth::id())->findOrFail($id);
        $transaction->delete();

        $tab = $request->input('redirect_tab', 'all');

        return redirect()->route('buyer.orders', ['status' => $tab])
            ->with('success', 'Riwayat pesanan dihapus.');
    }

    public function cancelOrder($id)
    {
        try {
            DB::beginTransaction();

            $order = Transaction::findOrFail($id);
            $user = Auth::user();

            if ($order->user_id != $user->id) {
                abort(403);
            }

            if (!in_array($order->status, ['pending', 'paid'])) {
                return back()->with('error', 'Pesanan sudah diproses seller, tidak bisa dibatalkan otomatis.');
            }

            if ($order->status == 'paid') {
                $user = User::where('id', $user->id)->lockForUpdate()->first();
                // Pengembalian dana penuh ke pembeli
                $user->dana_balance += $order->amount;
                $user->save();
            }

            if ($order->product) {
                $order->product->increment('stock');
            }

            // [FIX] KEMBALIKAN KUPON KE INVENTORY
            if ($order->user_coupon_id) {
                UserCoupon::where('id', $order->user_coupon_id)->update(['status' => 'active']);
                $order->user_coupon_id = null;
            }

            $order->update([
                'status' => 'cancelled',
                'note_for_seller' => $order->note_for_seller . ' [Dibatalkan Pembeli]'
            ]);

            DB::commit();

            if ($order->status == 'paid') {
                return back()->with('success', 'Pesanan dibatalkan. Dana Rp ' . number_format($order->amount) . ' dikembalikan ke Saldo DANA.');
            } else {
                return back()->with('success', 'Pesanan berhasil dibatalkan.');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membatalkan pesanan.');
        }
    }
}
