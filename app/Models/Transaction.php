<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi ke User (Pembeli)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Produk
    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed(); // withTrashed agar riwayat tetap ada walau produk dihapus
    }

    // [WAJIB ADA] Relasi ke Review (One to One)
    public function review()
    {
        return $this->hasOne(Review::class, 'transaction_id');
    }
// Tambahkan di dalam class Transaction
public function getNetAmountAttribute() {
    // (Total yang dibayar pembeli - Pajak Pembeli) = Harga Dasar
    // Harga Dasar - Pajak Penjual = Pendapatan Bersih Penjual
    $basePrice = $this->amount - $this->buyer_tax_amount;
    return $basePrice - $this->seller_tax_amount;
}
}
