<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
   protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'balance',
        'dana_balance',
        'phone',
        'level', // Baru
        'xp',    // Baru
        'avatar',
        'bio',
        'username_last_changed_at',
    ];

    public function shop()
    {
        return $this->hasOne(Shop::class);
    }
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
          // [BARU] Cek Status Online
    public function isOnline()
    {
        return Cache::has('user-is-online-' . $this->id);
    }
// ... kode sebelumnya ...

    // [BARU] Akses Badge User
    public function getBadgesAttribute()
    {
        return \App\Helpers\BadgeHelper::getUserBadges($this);
    }

    // [BARU] Cek apakah boleh ganti username (14 hari)
    public function canChangeUsername()
    {
        if (is_null($this->username_last_changed_at)) {
            return true;
        }
        return \Carbon\Carbon::parse($this->username_last_changed_at)->addDays(14)->isPast();
    }

    // [BARU] Ambil Statistik Pembeli (Level Progress)
    public function getLevelProgressAttribute()
    {
        $currentLevelXp = \App\Helpers\RankHelper::getXpRequired($this->level);
        // Persentase = (xp sekarang / xp butuh) * 100
        // Hindari pembagian nol
        if ($currentLevelXp <= 0) return 0;

        $percent = ($this->xp / $currentLevelXp) * 100;
        return min($percent, 100); // Maksimal 100%
    }
public function coupons()
{
    return $this->hasMany(UserCoupon::class);
}

public function rankRewardLogs()
{
    return $this->hasMany(RankRewardLog::class);
}
}
