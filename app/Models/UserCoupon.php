<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCoupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'type', // 'discount_percent' or 'free_tax'
        'value',
        'duration_type', // 'permanent' or 'limited'
        'expires_at',
        'status', // 'active', 'used', 'expired'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope untuk mengambil kupon yang valid (Active & Belum Expired)
     */
    public function scopeValid($query)
    {
        return $query->where('status', 'active')
                     ->where(function($q) {
                         $q->whereNull('expires_at')
                           ->orWhere('expires_at', '>', now());
                     });
    }
}
