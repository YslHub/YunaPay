<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartWishlistController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // ============================================================
        // [BARU] LOGIKA TOMBOL KEMBALI PINTAR (SMART BACK)
        // ============================================================
        $previous = url()->previous();
        $currentRoute = route('cart.index'); // URL halaman ini (/my-bag)

        // Hanya simpan URL ke session JIKA user datang dari LUAR halaman cart
        // (Misal: dari Home atau Detail Produk).
        // Jika user hanya pindah tab (refresh halaman ini), jangan timpa sessionnya.
        if (strpos($previous, $currentRoute) === false) {
            session([' <a href="{{ url(',') }}" wire:navigate class="p-2 rounded-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-600 transition shadow-sm" title="Kembali">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">' => $previous]);
        }
        // ============================================================

        // 1. Ambil Data Keranjang
        $cartItems = DB::table('carts')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($item) {
                $product = Product::with(['game', 'shop.user', 'category'])
                            ->withTrashed()
                            ->find($item->product_id);
                $item->product = $product;
                return $item;
            });

        // 2. Ambil Data Favorit
        $wishlistItems = DB::table('wishlists')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($item) {
                $product = Product::with(['game', 'shop.user', 'category'])
                            ->withTrashed()
                            ->find($item->product_id);
                $item->product = $product;
                return $item;
            });

        return view('cart.index', compact('cartItems', 'wishlistItems'));
    }
}
