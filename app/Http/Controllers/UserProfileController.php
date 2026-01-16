<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Shop; // Pastikan Import Model Shop
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Review;
use Illuminate\Http\Request;
use App\Helpers\RankHelper;
use App\Helpers\BadgeHelper;
use Illuminate\Support\Facades\Cache;

class UserProfileController extends Controller
{
    public function show(Request $request, $username)
    {
        // 1. Cari User
        $user = User::where('name', $username)->firstOrFail();

        // [FIX UTAMA] Ambil Toko secara manual & bypass Global Scopes (agar toko Pending tetap terdeteksi)
        $shop = Shop::withoutGlobalScopes()->where('user_id', $user->id)->first();

        // Pasang manual relasi shop ke user agar tidak error di View ($user->shop)
        if ($shop) {
            $user->setRelation('shop', $shop);
        }

        $shopId = $shop->id ?? 0;

        // 2. Hitung Statistik Shop (Real-time Database)
        $shopStats = [
            'rating' => 0,
            'total_sold' => 0,
            'total_products' => 0,
            'total_buyers' => 0,
            'process_time' => $shop->stats['shipping_time'] ?? '± 10 Menit'
        ];

        if ($shopId) {
            // ID Produk aktif milik toko ini (Termasuk produk dari toko pending)
            $shopProductIds = Product::withoutGlobalScopes()
                ->where('shop_id', $shopId)
                ->whereNull('deleted_at') // Pastikan tidak terhapus (SoftDelete)
                ->pluck('id');

            // Hitung Total Produk
            $shopStats['total_products'] = $shopProductIds->count();

            if ($shopStats['total_products'] > 0) {
                // Hitung Terjual (Status 'done')
                $shopStats['total_sold'] = Transaction::whereIn('product_id', $shopProductIds)
                    ->where('status', 'done')
                    ->sum('quantity');

                // Hitung Rating Rata-rata
                $avgRating = Review::whereIn('product_id', $shopProductIds)->avg('rating');
                $shopStats['rating'] = $avgRating ? number_format($avgRating, 1) : '0.0';

                // Hitung Pembeli Unik
                $shopStats['total_buyers'] = Transaction::whereIn('product_id', $shopProductIds)
                    ->where('status', 'done')
                    ->distinct('user_id')
                    ->count('user_id');
            }
        }

        // 3. Query Produk untuk Etalase
        // Gunakan query standar tapi pastikan shop_id benar
        $productsQuery = Product::where('shop_id', $shopId);

        // Filter & Sorting
        if ($request->has('category')) {
            if ($request->category == 'top-up')
                $productsQuery->whereHas('category', fn($q) => $q->where('slug', 'top-up'));
            elseif ($request->category == 'item')
                $productsQuery->whereHas('category', fn($q) => $q->where('slug', '!=', 'top-up'));
        }

        if ($request->sort == 'cheapest') $productsQuery->orderBy('price', 'asc');
        elseif ($request->sort == 'expensive') $productsQuery->orderBy('price', 'desc');
        else $productsQuery->latest(); // Default Terbaru

        $products = $productsQuery->paginate(20);

        // 4. Data Pendukung Lain
        $isOnline = Cache::has('user-is-online-' . $user->id);
        $rankData = RankHelper::getRank($user);
        $badges = BadgeHelper::getUserBadges($user);

        $currentLevel = $user->level;
        $currentXp = $user->xp;

        // Override visual untuk Admin/Mod (Opsional)
        if ($user->role === 'admin') {
            $currentLevel = 999; $currentXp = 100;
        } elseif ($user->role === 'moderator') {
             $currentLevel = 888; $currentXp = 100;
        }

        return view('profile.show', compact(
            'user', 'products', 'isOnline', 'rankData', 'badges',
            'currentLevel', 'currentXp', 'shopStats'
        ));
    }
}
