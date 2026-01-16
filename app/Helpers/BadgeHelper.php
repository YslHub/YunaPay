<?php

namespace App\Helpers;

use App\Models\User;
use App\Models\Transaction;
use App\Models\Review; // Pastikan Model Review sudah dibuat
use Carbon\Carbon;

class BadgeHelper
{
    public static function getUserBadges(User $user)
    {
        $badges = [];

        // 1. THE RULER (Admin & Moderator)
        if (in_array($user->role, ['admin', 'moderator'])) {
            $badges[] = [
                'name' => 'The Ruler',
                'image' => asset('badges/ruler.png'),
                'desc' => 'Penguasa sistem (Admin/Mod)',
            ];
            // Admin otomatis dapat semua badge (opsional, sesuai request kamu)
            if ($user->role === 'admin') {
                return self::getAllBadges();
            }
        }

        // Hitung Total Pengeluaran (Uang yang dibelanjakan)
        // Status transaksi harus 'done'
        $totalSpent = Transaction::where('user_id', $user->id)
                        ->where('status', 'done')
                        ->sum('amount');

        // 2. SPENDER (Habiskan 100k)
        if ($totalSpent >= 100000) {
            $badges[] = [
                'name' => 'Spender',
                'image' => asset('badges/money.png'),
                'desc' => 'Menghabiskan lebih dari Rp 100.000',
            ];
        }

        // 3. GAMECOHOLIC (Habiskan 1 Juta)
        if ($totalSpent >= 1000000) {
            $badges[] = [
                'name' => 'Gamecoholic',
                'image' => asset('badges/game.png'),
                'desc' => 'Sultan! Menghabiskan lebih dari Rp 1.000.000',
            ];
        }

        // 4. OG (Akun > 1 Tahun)
        if ($user->created_at->diffInYears(Carbon::now()) >= 1) {
            $badges[] = [
                'name' => 'OG',
                'image' => asset('badges/OG.png'),
                'desc' => 'Pemain Lama (Akun > 1 Tahun)',
            ];
        }

        // LOGIKA KHUSUS SELLER
        if ($user->shop) {
            $shopId = $user->shop->id;

            // Hitung Produk Terjual (Quantity transaksi sukses dari toko ini)
            $productsSold = Transaction::whereHas('product', function($q) use ($shopId) {
                $q->where('shop_id', $shopId);
            })->where('status', 'done')->sum('quantity');

            // 5. PROFESSIONAL (500 Produk Terjual)
            if ($productsSold >= 500) {
                $badges[] = [
                    'name' => 'Professional',
                    'image' => asset('badges/prof.png'),
                    'desc' => 'Seller Pro (> 500 Produk Terjual)',
                ];
            }

            // 6. TRUSTED (1000 Produk Terjual)
            if ($productsSold >= 1000) {
                $badges[] = [
                    'name' => 'Trusted',
                    'image' => asset('badges/trusted.png'),
                    'desc' => 'Seller Terpercaya (> 1000 Produk Terjual)',
                ];
            }

            // 7. SUPERSTARS (5000 Total Bintang)
            // Asumsi ada tabel reviews dan relasi
            // Kita perlu menghitung total rating sum dari semua review produk toko ini
            $totalStars = 0;
            // Logic query agak kompleks, kita sederhanakan:
            // Ambil semua produk toko -> ambil reviewnya -> sum rating
             $totalStars = \Illuminate\Support\Facades\DB::table('reviews')
                ->join('products', 'reviews.product_id', '=', 'products.id')
                ->where('products.shop_id', $shopId)
                ->sum('reviews.rating');

            if ($totalStars >= 5000) {
                $badges[] = [
                    'name' => 'SuperStars',
                    'image' => asset('badges/super.png'),
                    'desc' => 'Bintang 5 Berjalan (> 5000 Total Bintang)',
                ];
            }
        }

        return $badges;
    }

    // Helper untuk admin mendapatkan semua badge visual
    public static function getAllBadges()
    {
        return [
            ['name' => 'The Ruler', 'image' => asset('badges/ruler.png')],
            ['name' => 'Gamecoholic', 'image' => asset('badges/game.png')],
            ['name' => 'Spender', 'image' => asset('badges/money.png')],
            ['name' => 'OG', 'image' => asset('badges/OG.png')],
            ['name' => 'Trusted', 'image' => asset('badges/trusted.png')],
            ['name' => 'Professional', 'image' => asset('badges/prof.png')],
            ['name' => 'SuperStars', 'image' => asset('badges/super.png')],
        ];
    }
}
