<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    // 1. Tampilkan Halaman Form Pendaftaran
    public function create()
    {
        // Jika user iseng akses halaman ini padahal udah punya toko, tendang ke dashboard
        if (Auth::user()->shop) {
            return redirect()->route('dashboard');
        }

        return view('shops.register');
    }

    // 2. Proses Simpan Toko Baru
   // 2. Proses Pendaftaran Seller
    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->shop) {
            return redirect()->route('dashboard');
        }

        $request->validate([
            'name' => 'required|string|max:50|unique:shops,name',
            'terms_agreement' => 'accepted',
        ]);

        // Buat Toko dengan Status PENDING
        Shop::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . rand(100, 999),
            'is_verified' => false,
            'is_active' => true, // Tetap true (ini untuk banned/unbanned), kita pakai column 'status' untuk approval
            'status' => 'pending', // <--- INI KUNCINYA
        ]);

        // Kirim Notifikasi ke Admin (Opsional, bisa pakai InboxMessage)
        // ...

        return redirect()->route('dashboard')->with('success', 'Permintaan pendaftaran toko berhasil dikirim. Mohon tunggu persetujuan Admin.');
    }
}
