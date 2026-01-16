<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RankRewardLog extends Model
{
    use HasFactory;

    protected $table = 'rank_reward_logs';

    protected $fillable = [
        'user_id',
        'rank_name',
        'reward_type', // 'first_time', 'daily'
        'claimed_at',
    ];

    protected $casts = [
        'claimed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
