<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    use HasFactory;

    // Kolom yang diizinkan untuk diisi (Mass Assignment)
    protected $fillable = [
        'user_id',
        'amount',
        'bank_name',
        'account_number',
        'account_name',
        'status',      // pending, approved, rejected
        'admin_note',  // Catatan admin jika ditolak
    ];

    /**
     * Relasi: Setiap penarikan dimiliki oleh satu User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
