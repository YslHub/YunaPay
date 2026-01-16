<?php

namespace App\Http\Controllers;

use App\Models\InboxMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\UserCoupon;
use Carbon\Carbon;

class InboxController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // 1. Hitung total & unread secara terpisah
        // Penting untuk badge di tab filter (All / Unread)
        $totalMessages = InboxMessage::where('user_id', $userId)->count();
        $unreadCount = InboxMessage::where('user_id', $userId)->where('is_read', false)->count();

        // 2. Ambil data pesan dengan PAGINATION
        $messages = InboxMessage::where('user_id', $userId)
            ->latest()
            ->paginate(10);

        // Kirim semua variabel ke view
        return view('inbox.index', compact('messages', 'totalMessages', 'unreadCount'));
    }

    public function claimCoupon($id)
    {
        $message = InboxMessage::where('user_id', Auth::id())->findOrFail($id);

        if ($message->type !== 'gift_coupon' || empty($message->action_data)) {
            return back()->with('error', 'Hadiah tidak valid atau sudah diklaim.');
        }

        $data = json_decode($message->action_data, true);

        // [LOGIKA BARU] Cek Tipe Durasi
        $durationType = $data['duration_type'] ?? 'limited'; // Default ke limited jika data lama
        $expiresAt = null;

        if ($durationType === 'limited') {
            // Hitung tanggal expired jika limited
            $days = (int) ($data['duration_days'] ?? 7);
            $expiresAt = Carbon::now()->addDays($days);
        }
        // Jika permanent, $expiresAt tetap null (sesuai struktur DB)

        // Create Coupon
        UserCoupon::create([
            'user_id'       => Auth::id(),
            'name'          => $data['name'],
            'type'          => $data['type'],
            'value'         => $data['value'],
            'duration_type' => $durationType, // Simpan tipe ('limited'/'permanent')
            'expires_at'    => $expiresAt,    // Null atau Tanggal
            'status'        => 'active',
        ]);

        // Update pesan jadi sudah diklaim
        $message->update([
            'type'        => 'system',
            'is_read'     => true,
            'message'     => $message->message . "\n\n[SYSTEM: KUPON " . strtoupper($durationType) . " BERHASIL DIKLAIM]",
            'action_data' => null
        ]);

        return redirect()->route('inventory.index')->with('success', 'Kupon berhasil diklaim!');
    }

    // Method untuk menangani saat pesan diklik (Mark as Read via AJAX)
    public function show($id)
    {
        // Pastikan hanya membuka pesan milik user sendiri
        $message = InboxMessage::where('user_id', Auth::id())->findOrFail($id);

        // Tandai sudah dibaca jika belum
        if (!$message->is_read) {
            $message->update(['is_read' => true]);
        }

        // Jika request dari Javascript (AJAX), kembalikan JSON
        // Tambahkan unread_count terbaru agar frontend bisa update angka notifikasi tanpa reload
        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'status' => 'success',
                'unread_count' => InboxMessage::where('user_id', Auth::id())->where('is_read', false)->count()
            ]);
        }

        // Fallback jika dibuka manual lewat URL (Optional, buat file inbox/show.blade.php jika mau)
        return view('inbox.show', compact('message'));
    }

    public function markAllRead()
    {
        InboxMessage::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'Semua pesan telah ditandai sudah dibaca.');
    }

    public function destroy($id)
    {
        // Menggunakan where user_id untuk keamanan ekstra
        $msg = InboxMessage::where('user_id', Auth::id())->where('id', $id)->first();

        if ($msg) {
            $msg->delete();
            return back()->with('success', 'Pesan berhasil dihapus.');
        }

        return back()->with('error', 'Gagal menghapus pesan.');
    }

    public function reply(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'receiver_id' => 'required|exists:users,id',
            'subject' => 'required'
        ]);

        $receiver = User::find($request->receiver_id);

        InboxMessage::create([
            'sender_id' => Auth::id(),
            'user_id' => $receiver->id,
            'subject' => 'RE: ' . $request->subject,
            'message' => $request->message,
            'type' => 'system',
        ]);

        return back()->with('success', 'Balasan berhasil dikirim ke ' . $receiver->name . '.');
    }
}
