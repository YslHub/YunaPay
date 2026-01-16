<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\InboxMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppealController extends Controller
{
    // 1. Tampilkan Form Banding
    public function create()
    {
        // Cek dulu, kalau toko gak di-banned, ngapain banding?
        $shop = Auth::user()->shop;
        if (!$shop || $shop->is_active) {
            return redirect()->route('dashboard');
        }

        return view('appeals.create', compact('shop'));
    }

    // 2. Kirim Pesan ke Admin
    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string|min:10',
        ]);

        // Cari User Admin (Asumsi admin adalah user dengan role 'admin' pertama)
        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            return back()->with('error', 'Sistem Error: Admin tidak ditemukan.');
        }

        // Kirim Pesan ke Inbox Admin
        InboxMessage::create([
            'sender_id' => Auth::id(),   // Pengirim: Seller yang kena ban
            'user_id' => $admin->id,     // Penerima: Admin
            'subject' => '⚖️ PENGAJUAN BANDING: ' . Auth::user()->shop->name,
            'message' => $request->message,
            'type' => 'appeal',          // Tipe pesan khusus
        ]);

        return redirect()->route('dashboard')->with('success', 'Permohonan banding telah dikirim ke Admin. Mohon tunggu balasan.');
    }
}
