<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\UserCoupon;
use App\Models\User;

class AdminReportController extends Controller
{
    // 1. Halaman Daftar Laporan (Index)
    public function index()
    {
        // Ambil laporan terbaru dengan relasi yang dibutuhkan
        $reports = Report::with(['reporter', 'transaction.product.shop', 'transaction.product.game', 'reportedUser'])
            ->latest()
            ->paginate(10);

        return view('admin.reports.index', compact('reports'));
    }

    // 2. Halaman Detail Laporan (Show)
    public function show($id)
    {
        $report = Report::with(['reporter', 'transaction.product.shop.user', 'reportedUser'])->findOrFail($id);
        return view('admin.reports.show', compact('report'));
    }

    // 3. FITUR CHAT USER (Template Otomatis)
    public function chatUser($reportId)
    {
        $report = Report::with(['transaction.product.shop', 'reportedUser'])->findOrFail($reportId);
        $adminId = Auth::id();
        $victimId = $report->reporter_id;

        // Cari atau Buat Percakapan
        $conversation = Conversation::firstOrCreate([
            'user_one_id' => min($adminId, $victimId),
            'user_two_id' => max($adminId, $victimId),
        ]);

        // Tentukan nama target yang dilaporkan (User atau Toko)
        $targetName = 'Laporan #' . $report->id;
        if ($report->transaction) {
            $targetName = $report->transaction->product->shop->name ?? 'Toko';
        } elseif ($report->reportedUser) {
            $targetName = $report->reportedUser->name ?? 'Pengguna';
        }

        // Template Pesan Sesuai Request
        $templateMessage = "Terima kasih sudah hubungi tim khusus moderasi YunaPay! Ada keluhan apa terkait {$targetName}?";

        // Cek apakah pesan template sudah pernah dikirim barusan (opsional, biar ga spam kalau diklik 2x)
        $lastMsg = Message::where('conversation_id', $conversation->id)->latest()->first();
        if (!$lastMsg || $lastMsg->body !== $templateMessage) {
            Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $adminId,
                'body' => $templateMessage,
                'is_read' => false,
                'is_system' => false // Dianggap pesan admin manual
            ]);
        }

        // Update status laporan jadi 'investigating'
        $report->update(['status' => 'investigating', 'handled_by' => $adminId]);

        // Redirect ke Chat Room
        return redirect()->route('chat.show', ['id' => $conversation->id, 'report_id' => $report->id]);
    }

    // 5. FITUR EKSEKUSI HUKUMAN (Redirect ke Kelola Toko)
    public function punish($reportId)
    {
        $report = Report::findOrFail($reportId);
        $targetUser = null;

        // 1. Tentukan Target User
        if ($report->transaction) {
            // Jika laporan transaksi, targetnya adalah Penjual
            $targetUser = $report->transaction->product->shop->user ?? null;
        } elseif ($report->reportedUser) {
            // Jika laporan user, targetnya adalah User yang dilaporkan
            $targetUser = $report->reportedUser;
        }

        if (!$targetUser) {
            return back()->with('error', 'Target user tidak ditemukan (mungkin data telah dihapus).');
        }

        // Update status jadi 'investigating' agar admin tahu ini sedang diproses
        if ($report->status == 'open') {
            $report->update(['status' => 'investigating', 'handled_by' => Auth::id()]);
        }

        // 2. Logika Redirect Cerdas
        // Jika target punya toko, kita arahkan ke Kelola Toko (Admin Shops)
        if ($targetUser->shop) {
            return redirect()->route('admin.shops.index', ['search' => $targetUser->shop->name])
                            ->with('warning', "Laporan #{$report->id}: Silakan BANNED toko ini.");
        }

        // 3. Jika tidak punya toko, arahkan ke Kelola User (Admin Users)
        return redirect()->route('admin.users.index', ['search' => $targetUser->email])
                         ->with('warning', "Laporan #{$report->id}: Silakan BANNED user ini.");
    }

    // 6. FITUR TOLAK LAPORAN (Reject)
    public function reject($reportId)
    {
        $report = Report::findOrFail($reportId);

        if ($report->status === 'resolved' || $report->status === 'rejected') {
            return back()->with('error', 'Laporan sudah selesai atau ditolak sebelumnya.');
        }

        $report->update([
            'status' => 'rejected',
            'handled_by' => Auth::id()
        ]);

        return back()->with('success', 'Laporan berhasil ditolak.');
    }

    // 7. FITUR HAPUS LAPORAN (Delete)
    public function destroy($id)
    {
        $report = Report::findOrFail($id);

        // Hapus gambar bukti jika ada di storage
        if ($report->proof_image) {
            Storage::disk('public')->delete($report->proof_image);
        }

        $report->delete();

        return back()->with('success', 'Laporan berhasil dihapus permanen.');
    }

    // FITUR 8: REFUND DANA (DINAMIS BERDASARKAN STATUS)
    public function refund($reportId)
    {
        return DB::transaction(function () use ($reportId) {

            $report = Report::with(['transaction.product.shop.user', 'reporter'])->findOrFail($reportId);
            $transaction = $report->transaction;

            // 1. Validasi
            if (!$transaction) return back()->with('error', 'Transaksi tidak ditemukan.');
            if ($transaction->status === 'refunded') return back()->with('error', 'Sudah direfund sebelumnya.');

            $oldStatus = $transaction->status;

            // 2. TENTUKAN NOMINAL REFUND (LOGIKA BARU)
            $refundAmount = 0;
            $note = '';

            if ($oldStatus === 'done' || $oldStatus === 'completed') {
                // KASUS A: Transaksi Selesai
                // - Pajak sudah masuk ke pembukuan Admin (site_settings).
                // - Kebijakan: Pajak HANGUS (Admin tetap untung).
                // - User terima: Total Bayar - Pajak.
                $refundAmount = max(0, $transaction->amount - $transaction->buyer_tax_amount);
                $note = 'REFUNDED BY ADMIN (TAX RETAINED)';
            } else {
                // KASUS B: Transaksi Masih Proses (Paid, Processing, Sent)
                // - Pajak BELUM masuk ke pembukuan Admin.
                // - Uang masih utuh di rekening penampung sistem.
                // - Kebijakan: FULL REFUND (Kembalikan semua ke user termasuk pajak).
                $refundAmount = $transaction->amount;
                $note = 'FULL REFUND BY ADMIN';
            }

            // 3. EKSEKUSI PENGEMBALIAN DANA KE PEMBELI
            $buyer = User::where('id', $transaction->user_id)->lockForUpdate()->first();
            $buyer->increment('dana_balance', $refundAmount);

            // 4. PULIHKAN KUPON USER (Jika ada)
            if ($transaction->user_coupon_id) {
                UserCoupon::where('id', $transaction->user_coupon_id)->update(['status' => 'active']);
            }

            // 5. TARIK SALDO PENJUAL (Hanya jika status DONE)
            // Jika status masih Paid/Sent, uang belum masuk ke seller, jadi tidak perlu ditarik.
            if (($oldStatus === 'done' || $oldStatus === 'completed') && $transaction->product && $transaction->product->shop) {
                $sellerId = $transaction->product->shop->user_id;
                $seller = User::where('id', $sellerId)->lockForUpdate()->first();

                // Tarik nominal bersih yang diterima seller
                $seller->decrement('balance', $transaction->seller_income);
            }

            // 6. UPDATE STATUS TRANSAKSI
            $transaction->update([
                'status' => 'refunded',
                'cancelled_by' => 'admin',
                'note_for_seller' => $transaction->note_for_seller . ' | ' . $note,
            ]);

            // 7. TUTUP LAPORAN
            $report->update(['status' => 'resolved', 'handled_by' => Auth::id()]);

            return back()->with('success', "Refund Berhasil! Dana Rp " . number_format($refundAmount, 0, ',', '.') . " dikembalikan ke pembeli. (" . ($oldStatus == 'done' ? 'Potong Pajak' : 'Full Refund') . ")");
        });
    }
}
