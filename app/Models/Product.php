<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'shop_id',
        'game_id',
        'category_id',
        'name',
        'slug',
        'price',
        'stock',
        'description',
        'image_path',
    ];

    // --- RELASI ---

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // [BARU] Relasi ke Review untuk menghitung rating
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // --- AKSESOR REALTIME ---

    // [BARU] Hitung jumlah terjual (hanya transaksi 'completed')
    public function getSoldCountAttribute()
    {
        // Jika Anda menggunakan eager loading 'transactions', ini akan lebih cepat
        return $this->transactions->where('status', 'completed')->count();
    }

    // [BARU] Hitung rata-rata rating
    public function getAverageRatingAttribute()
    {
        return $this->reviews->avg('rating') ?? 0;
    }
}
