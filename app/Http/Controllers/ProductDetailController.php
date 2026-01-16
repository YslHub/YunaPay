<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Helpers\RankHelper; // [PENTING] Import Helper untuk Rank
use App\Models\Review; // [PENTING] Import Model Review

class ProductDetailController extends Controller
{
    public function show(Request $request, $slug)
    {
        $product = Product::with(['shop.user', 'game', 'category'])->where('slug', $slug)->firstOrFail();
        $shopId = $product->shop_id;

        // [MODIFIKASI] Daftar status yang dianggap "Terjual" (Sudah dibayar)
        $soldStatuses = ['paid', 'processing', 'sent', 'done', 'success', 'completed'];

        // --- HITUNG STATISTIK TOKO (UNIVERSAL) ---
        // Langsung query agar real-time dan sama dengan Profile/Withdraw
        $shopStats = [
            // [MODIFIKASI] Gunakan whereIn agar menghitung semua status yang valid
            'total_sold' => Transaction::whereHas('product', fn($q) => $q->where('shop_id', $shopId))
                                ->whereIn('status', $soldStatuses)
                                ->sum('quantity'),
            'rating' => Review::whereHas('product', fn($q) => $q->where('shop_id', $shopId))->avg('rating') ?? 0,
            'total_products' => Product::where('shop_id', $shopId)->count(),
            'process_time' => $product->shop->stats['shipping_time'] ?? '± 10 Menit' // Bisa dikembangkan query average time
        ];

        // Data untuk view
        // [MODIFIKASI] Hitung total terjual produk ini berdasarkan status yang valid
        $soldCount = Transaction::where('product_id', $product->id)
                        ->whereIn('status', $soldStatuses)
                        ->sum('quantity');

        $avgDelivery = "10 Menit";

        // [MODIFIKASI] Sidebar Top Up: Load relasi transactions & reviews untuk badge/rating Realtime
        $similarProducts = Product::with(['shop.user', 'game', 'transactions', 'reviews'])
            ->where('game_id', $product->game_id)
            ->whereHas('category', fn($q) => $q->where('slug', 'top-up'))
            ->where('id', '!=', $product->id)->where('is_active', true)
            ->orderBy('price', 'asc')
            ->take(10)
            ->get()
            ->map(function ($sim) use ($soldStatuses) {
                // [MODIFIKASI] Hitung manual agar sesuai status valid
                $sold = $sim->transactions->whereIn('status', $soldStatuses)->sum('quantity');
                $rating = $sim->reviews->avg('rating') ?? 0;

                // Inject properti dinamis ke model instance
                $sim->sold_count_real = $sold;
                $sim->rating_real = $rating;

                // Logika Label Badge
                if ($sold >= 50) {
                    $sim->label = 'TERLARIS';
                } elseif ($sold >= 10 && $rating >= 4.5) {
                    $sim->label = 'HOT';
                } else {
                    $sim->label = null;
                }

                return $sim;
            });

        // Gunakan Eloquent Model agar relasi ->user bisa diakses di Blade
$reviews = Review::with('user')
    ->where('product_id', $product->id)
    ->orderBy('created_at', 'desc')
    ->get();

        $avgRating = $reviews->avg('rating');
        $ratingCount = $reviews->count();

        $isWishlist = Auth::check() ? DB::table('wishlists')->where('user_id', Auth::id())->where('product_id', $product->id)->exists() : false;

        // [MODIFIKASI] Grid Item Lainnya: Tambah logic Badge User & Produk
        $otherProducts = Product::with(['shop.user', 'transactions', 'reviews']) // Load transactions & reviews
            ->where('game_id', $product->game_id)
            ->whereHas('category', fn($q) => $q->where('slug', '!=', 'top-up'))
            ->where('id', '!=', $product->id)->where('is_active', true)
            ->orderBy('created_at', 'desc')->get()
            ->map(function($p) use ($soldStatuses) {
                $rank = RankHelper::getRank($p->shop->user);

                // [MODIFIKASI] Hitung data manual agar konsisten dengan status valid
                $sold = $p->transactions->whereIn('status', $soldStatuses)->sum('quantity');
                $rating = $p->reviews->avg('rating') ?? 0;

                // Logika Label Badge Produk
                $label = null;
                if ($sold >= 50) {
                    $label = 'TERLARIS'; // Prioritas tertinggi
                } elseif ($sold >= 10 && $rating >= 4.5) {
                    $label = 'HOT'; // Populer & Bagus
                }

                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'slug' => $p->slug,
                    'price' => $p->price,
                    'stock' => $p->stock,
                    'image' => $p->image_path ? asset('storage/'.$p->image_path) : asset($p->game->thumbnail),
                    'shop_name' => $p->shop->name,
                    'is_verified' => $p->shop->is_verified, // [PENTING] Untuk Badge User Verified
                    'rank_icon' => $rank['icon'], // [PENTING] Untuk Badge Rank User
                    'rating' => $rating,
                    'sold_count' => $sold, // [PENTING] Jumlah Terjual (Sekarang akurat)
                    'label' => $label // [PENTING] Badge Text (HOT/TERLARIS)
                ];
            });

        return view('products.show', compact(
            'product', 'soldCount', 'avgDelivery', 'similarProducts',
            'reviews', 'isWishlist', 'otherProducts', 'avgRating', 'ratingCount', 'shopStats'
        ));
    }

    // [FIX] Perbaikan logika Add to Cart agar tidak double
    public function addToCart(Request $request, $id)
    {
        if(!Auth::check()) return response()->json(['status' => 'login_required'], 401);

        $qty = $request->quantity ?? 1;
        $userId = Auth::id();

        // Cek apakah produk sudah ada di keranjang user ini
        $cartItem = DB::table('carts')
                    ->where('user_id', $userId)
                    ->where('product_id', $id)
                    ->first();

        if ($cartItem) {
            // Kalau sudah ada, update quantity-nya
            DB::table('carts')->where('id', $cartItem->id)->update([
                'quantity' => $cartItem->quantity + $qty,
                'updated_at' => now()
            ]);
        } else {
            // Kalau belum ada, buat baru
            DB::table('carts')->insert([
                'user_id' => $userId,
                'product_id' => $id,
                'quantity' => $qty,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        return response()->json(['status' => 'success', 'message' => 'Produk masuk keranjang!']);
    }

    // [BARU] API Data Navbar (Cart & Wishlist Realtime)
    public function getNavbarData()
    {
        if(!Auth::check()) return response()->json(['cart_count' => 0, 'wishlist_count' => 0]);

        $userId = Auth::id();

        // Data Wishlist
        $wishlist = DB::table('wishlists')
            ->join('products', 'wishlists.product_id', '=', 'products.id')
            ->select('products.name', 'products.price', 'products.image_path', 'products.slug', 'products.stock', 'products.deleted_at', 'wishlists.id as w_id')
            ->where('wishlists.user_id', $userId)
            ->whereNull('products.deleted_at')
            ->orderBy('wishlists.created_at', 'desc')
            ->get();

        // Data Cart
        $cart = DB::table('carts')
            ->join('products', 'carts.product_id', '=', 'products.id')
            ->select('products.name', 'products.price', 'products.image_path', 'products.slug', 'products.stock', 'products.deleted_at', 'carts.id as c_id', 'carts.quantity')
            ->where('carts.user_id', $userId)
            ->whereNull('products.deleted_at')
            ->orderBy('carts.updated_at', 'desc')
            ->get();

        return response()->json([
            'wishlist_count' => $wishlist->count(),
            'cart_count' => $cart->count(),
            'wishlist' => $wishlist,
            'cart' => $cart
        ]);
    }

    public function toggleWishlist($id)
    {
        if(!Auth::check()) return response()->json(['status' => 'login_required'], 401);

        $exists = DB::table('wishlists')->where('user_id', Auth::id())->where('product_id', $id)->first();

        if($exists) {
            DB::table('wishlists')->where('id', $exists->id)->delete();
            return response()->json(['status' => 'removed']);
        } else {
            DB::table('wishlists')->insert([
                'user_id' => Auth::id(),
                'product_id' => $id,
                'created_at' => now()
            ]);
            return response()->json(['status' => 'added']);
        }
    }

    public function destroyCart($id)
    {
        DB::table('carts')->where('id', $id)->where('user_id', Auth::id())->delete();
        return back()->with('success', 'Produk dihapus dari troli.');
    }

    public function destroyWishlist($id)
    {
        DB::table('wishlists')->where('id', $id)->where('user_id', Auth::id())->delete();
        return back()->with('success', 'Produk dihapus dari favorit.');
    }

    // API untuk Hapus via AJAX
    public function apiDestroyCart($id) {
        DB::table('carts')->where('id', $id)->where('user_id', Auth::id())->delete();
        return response()->json(['status' => 'success']);
    }

    public function apiDestroyWishlist($id) {
        DB::table('wishlists')->where('id', $id)->where('user_id', Auth::id())->delete();
        return response()->json(['status' => 'success']);
    }
}
