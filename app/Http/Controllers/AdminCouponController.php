<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\InboxMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminCouponController extends Controller
{
    // Menampilkan Form Giveaway
    public function create()
    {
        return view('admin.coupons.giveaway');
    }

    // Memproses Pengiriman ke Inbox Semua User
   public function store(Request $request)
{
    // 1. Validasi Input
    $request->validate([
        'name'          => 'required|string|max:50',
        'type'          => 'required|in:discount_percent,free_tax',
        'value'         => 'required|integer|min:1|max:100',
        'duration_type' => 'required|in:limited,permanent', // [BARU] Pilihan tipe durasi
        'duration_days' => 'nullable|required_if:duration_type,limited|integer|min:1', // Hanya wajib jika limited
        'message_body'  => 'required|string|max:255',
    ]);

    // 2. Siapkan Payload Data Kupon
    $couponPayload = [
        'name'          => $request->name,
        'type'          => $request->type,
        'value'         => $request->value,
        'duration_type' => $request->duration_type, // [BARU] Simpan tipe durasi
        'duration_days' => $request->duration_days, // Bisa null jika permanent
    ];

        // Gunakan Chunking untuk performa jika user banyak
        User::chunk(100, function ($users) use ($request, $couponPayload) {
            $messages = [];
            foreach ($users as $user) {
                $messages[] = [
                    'user_id'     => $user->id,
                    'subject'     => '🎁 GIVEAWAY: ' . $request->name,
                    'message'     => $request->message_body,
                    'type'        => 'gift_coupon',
                    'action_data' => json_encode($couponPayload),
                    'is_read'     => false,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];
            }
            // Insert massal
            InboxMessage::insert($messages);
        });

        return redirect()->route('admin.coupons.giveaway')->with('success', 'Kupon berhasil dikirim ke Inbox semua pengguna!');
    }
}
