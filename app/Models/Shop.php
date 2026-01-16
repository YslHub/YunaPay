<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Transaction;
use App\Models\Review;

class Shop extends Model
{
    // Izinkan semua kolom diisi (cara cepat untuk UKK)
    protected $guarded = ['id'];

    // Relasi: Toko milik 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Toko punya banyak Produk
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // [BARU] Cek apakah boleh ganti nama toko (30 hari)
    public function canChangeName()
    {
        if (is_null($this->name_last_changed_at)) {
            return true;
        }
        return \Carbon\Carbon::parse($this->name_last_changed_at)->addDays(30)->isPast();
    }

    // [LOGIKA UPDATE] Statistik Lengkap untuk Profile & Sidebar
    public function getStatsAttribute()
    {
        // Ambil semua ID produk milik toko ini
        $productIds = $this->products->pluck('id');

        // 1. Hitung Total Etalase (Produk Aktif)
        $totalProducts = $this->products()->count();

        // 2. Hitung Produk Terjual (Hanya status 'done')
        $soldCount = Transaction::whereIn('product_id', $productIds)
            ->where('status', 'done')
            ->sum('quantity');

        // 3. Hitung Rating Rata-rata
        $avgRating = Review::whereIn('product_id', $productIds)->avg('rating');

        // [PERBAIKAN DISINI] Ubah default '5.0' menjadi '0.0'
        $rating = $avgRating ? number_format($avgRating, 1) : '0.0';

        // 4. Hitung Total Pembeli Unik
        $totalBuyers = Transaction::whereIn('product_id', $productIds)
            ->where('status', 'done')
            ->distinct('user_id')
            ->count('user_id');

        // 5. Waktu Kirim
        $shippingTime = "± 10 Menit";

        return [
            'rating' => $rating,
            'total_products' => $totalProducts,
            'sold_products' => $soldCount,
            'total_buyers' => $totalBuyers,
            'shipping_time' => $shippingTime,
        ];
    }
}
