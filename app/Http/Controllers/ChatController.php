<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    // 1. Halaman Utama Chat (List Chat)
    public function index()
    {
        $userId = Auth::id();

        // Ambil semua percakapan di mana user terlibat
        $conversations = Conversation::where('user_one_id', $userId)
            ->orWhere('user_two_id', $userId)
            ->with(['messages' => function($q) {
                $q->latest()->limit(1); // Ambil pesan terakhir untuk preview
            }])
            ->latest()
            ->get();

        return view('chat.index', compact('conversations'));
    }

    // 2. Buka Chat Room (Live View)

    public function show($id, Request $request)
    {
        $conversation = Conversation::findOrFail($id);

        if ($conversation->user_one_id != Auth::id() && $conversation->user_two_id != Auth::id()) {
            abort(403);
        }

        // Reset status 'is_read'
        Message::where('conversation_id', $id)
            ->where('sender_id', '!=', Auth::id())
            ->update(['is_read' => true]);

        // [PERBAIKAN] Gunakan variabel $context (Array) agar sesuai dengan View
        $context = null;

        // Cek 1: Apakah user bertanya dari Halaman Produk (Belum beli)?
        if ($request->has('product_id')) {
            $product = Product::with(['shop', 'game'])->find($request->product_id);
            if ($product) {
                $context = [
                    'type' => 'product', // View butuh 'type'
                    'data' => $product   // View butuh 'data'
                ];
            }
        }
        // Cek 2: Apakah user bertanya dari Riwayat Transaksi (Sudah beli)?
        elseif ($request->has('transaction_id')) {
            $transaction = Transaction::with(['product', 'product.game'])->find($request->transaction_id);
            if ($transaction) {
                $context = [
                    'type' => 'transaction',
                    'data' => $transaction,
                    // Helper function untuk status badge
                    'status_label' => $this->getTransactionStatusLabel($transaction->status),
                    'status_color' => $this->getTransactionStatusColor($transaction->status)
                ];
            }
        }

        // Kirim variabel 'context' (BUKAN productContext)
        return view('chat.show', compact('conversation', 'context'));
    }

    // 3. API: Ambil Pesan Baru (Untuk Polling JS)
    // [UPDATE] Filter pesan yang dihapus untuk user ini
    public function getMessages($id)
    {
        Conversation::findOrFail($id);
        $userId = Auth::id();

        $messages = Message::where('conversation_id', $id)
            ->with('sender')
            ->get()
            ->filter(function ($msg) use ($userId) {
                // Filter pesan yang dihapus "Untuk Saya"
                $deletedFor = $msg->deleted_for_users ?? [];
                return !in_array($userId, $deletedFor);
            })
            ->values(); // Reset array keys agar JSON rapi

        return response()->json($messages);
    }

    // 4. API: Kirim Pesan (Support Gambar)
    public function store(Request $request, $id)
    {
        $request->validate([
            'body' => 'nullable|string',
            'attachment' => 'nullable|image|max:5120', // Max 5MB
            'product_id' => 'nullable|integer',
            'transaction_id' => 'nullable|integer',
        ]);

        // Pastikan tidak kosong keduanya
        if (!$request->body && !$request->hasFile('attachment')) {
            return response()->json(['error' => 'Pesan kosong'], 422);
        }

        $path = null;
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('chat_attachments', 'public');
        }

        $msg = Message::create([
            'conversation_id' => $id,
            'sender_id' => Auth::id(),
            'body' => $request->body ?? '',
            'attachment' => $path,
            'is_read' => false,
            'product_id' => $request->product_id,
            'transaction_id' => $request->transaction_id,
        ]);

        return response()->json($msg);
    }

    // 5. Mulai Chat Baru (Dari Tombol Chat)
    public function startChat($targetUserId, Request $request)
    {
        $myId = Auth::id();
        $u1 = min($myId, $targetUserId);
        $u2 = max($myId, $targetUserId);

        $conversation = Conversation::firstOrCreate(
            ['user_one_id' => $u1, 'user_two_id' => $u2]
        );

        $params = ['id' => $conversation->id];

        // [PERBAIKAN] Forward product_id ATAU transaction_id
        if ($request->has('product_id')) {
            $params['product_id'] = $request->product_id;
        }
        if ($request->has('transaction_id')) {
            $params['transaction_id'] = $request->transaction_id;
        }

        return redirect()->route('chat.show', $params);
    }

    // 6. [BARU] Balas langsung dari Inbox -> Redirect ke Chat Room
    public function replyFromInbox(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string'
        ]);

        $myId = Auth::id();
        $targetId = $request->receiver_id;

        $u1 = min($myId, $targetId);
        $u2 = max($myId, $targetId);

        $conversation = Conversation::firstOrCreate([
            'user_one_id' => $u1,
            'user_two_id' => $u2
        ]);

        // Cek Konteks Pesan (Jika ada input hidden dari form inbox)
        if ($request->filled('context_message')) {
            $contextBody = "🔔 *Merespon Info: " . $request->context_subject . "*\n\n" .
                           "> " . str_replace("\n", "\n> ", $request->context_message);

            Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $myId,
                'body' => $contextBody,
                'is_read' => false
            ]);
        }

        // Simpan Pesan Balasan User
        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $myId,
            'body' => $request->message,
            'is_read' => false
        ]);

        return redirect()->route('chat.show', $conversation->id)
                         ->with('success', 'Pesan berhasil dikirim!');
    }


   // 7. [BARU] Edit Pesan
    public function updateMessage(Request $request, $id)
    {
        $msg = Message::findOrFail($id);

        // --- [TAMBAHAN BARU] CEK PESAN SISTEM ---
        if ($msg->is_system) {
            abort(403, 'Pesan sistem tidak dapat diedit.');
        }
        // ----------------------------------------

        if ($msg->sender_id != Auth::id()) abort(403);
        if ($msg->is_revoked) abort(403, 'Pesan sudah dihapus');

        $msg->update([
            'body' => $request->body,
            'is_edited' => true
        ]);

        return response()->json($msg);
    }

    // 8. [BARU] Hapus Pesan (Me vs Everyone)
    public function deleteMessage(Request $request, $id)
    {
        $msg = Message::findOrFail($id);

        // --- [TAMBAHAN BARU] CEK PESAN SISTEM ---
        if ($msg->is_system) {
            abort(403, 'Pesan sistem tidak dapat dihapus.');
        }
        // ----------------------------------------

        $type = $request->type; // 'me' atau 'everyone'
        $userId = Auth::id();

        // Validasi Hapus Everyone (Hanya boleh hapus pesan sendiri)
        if ($msg->sender_id != $userId && $type == 'everyone') {
            return response()->json(['error' => 'Dilarang'], 403);
        }

        if ($type == 'everyone') {
            // Hapus untuk Semua (Tarik Pesan)
            $msg->update([
                'is_revoked' => true,
                'body' => '🚫 Pesan ini telah dihapus.',
                'attachment' => null // Hapus gambar jika ada
            ]);
        } else {
            // Hapus untuk Saya (Sembunyikan ID)
            $currentDeleted = $msg->deleted_for_users ?? [];
            if (!in_array($userId, $currentDeleted)) {
                $currentDeleted[] = $userId;
                $msg->update(['deleted_for_users' => $currentDeleted]);
            }
        }

        return response()->json(['success' => true]);
    }
    // 9. Hapus Percakapan (Dari List Index)
    public function destroy($id)
    {
        $conversation = Conversation::where('id', $id)
            ->where(function($q) {
                $q->where('user_one_id', Auth::id())
                  ->orWhere('user_two_id', Auth::id());
            })->firstOrFail();

        $conversation->messages()->delete();
        $conversation->delete();

        return back()->with('success', 'Percakapan berhasil dihapus.');
    }

    // 10. [BARU] API Mark as Read (Dipanggil via AJAX saat chat dibuka)
    public function markAsRead($id)
    {
        $conversation = Conversation::findOrFail($id);

        // Update semua pesan dari LAWAN yang statusnya masih unread
        Message::where('conversation_id', $id)
            ->where('sender_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    // --- HELPER STATUS TRANSAKSI ---
    private function getTransactionStatusLabel($status) {
        return match($status) {
            'pending' => 'Menunggu Pembayaran',
            'paid' => 'Sudah Dibayar',
            'processing' => 'Sedang Dikemas',
            'sent' => 'Dalam Pengiriman',
            'done', 'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($status)
        };
    }

    private function getTransactionStatusColor($status) {
        return match($status) {
            'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
            'paid', 'processing' => 'bg-blue-100 text-blue-800 border-blue-200',
            'sent' => 'bg-purple-100 text-purple-800 border-purple-200',
            'done', 'completed' => 'bg-green-100 text-green-800 border-green-200',
            'cancelled' => 'bg-red-100 text-red-800 border-red-200',
            default => 'bg-gray-100 text-gray-800 border-gray-200'
        };
    }
}
