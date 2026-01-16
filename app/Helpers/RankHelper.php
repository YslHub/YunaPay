<?php

namespace App\Helpers;

class RankHelper
{
    // Rumus XP untuk naik ke level berikutnya (Level * 100)
    // Level 1 -> Butuh 100 XP untuk ke Lv 2
    // Level 2 -> Butuh 200 XP untuk ke Lv 3
    public static function getXpRequired($level)
    {
        return $level * 100;
    }

    // [BARU] Hitung XP yang didapat dari harga transaksi
    // Rumus: Rp 1.000 = 1 XP
    // Contoh: Beli 20.000 -> Dapat 20 XP
    public static function calculateXpGain($amount)
    {
        if ($amount <= 0) return 0;

        // Pembulatan ke bawah, minimal 1 XP
        $xp = intval($amount / 1000);
        return $xp > 0 ? $xp : 1;
    }

    // Fungsi utama mendapatkan data Rank
    public static function getRank($user)
    {
        // 1. KHUSUS ADMIN (Level 999)
        if ($user->role === 'admin') {
            return [
                'name' => 'Honored One',
                'icon' => asset('ranks/HonoredOne.png'),
                'color' => 'text-purple-600',
                'bg' => 'bg-purple-100 border-purple-200',
            ];
        }

        // 2. KHUSUS MODERATOR (Trusted One)
        if ($user->role === 'moderator') {
            return [
                'name' => 'Trusted One',
                'icon' => asset('ranks/TrustedOne.png'),
                'color' => 'text-blue-600',
                'bg' => 'bg-blue-100 border-blue-200',
            ];
        }

        // 3. MEMBER (Level 1-50)
        $level = $user->level;

        if ($level >= 50) {
            return ['name' => 'Godlike', 'icon' => asset('ranks/Godlike.png'), 'color' => 'text-red-600', 'bg' => 'bg-red-100 border-red-200'];
        } elseif ($level >= 41) {
            return ['name' => 'Master', 'icon' => asset('ranks/Master.png'), 'color' => 'text-indigo-600', 'bg' => 'bg-indigo-100 border-indigo-200'];
        } elseif ($level >= 31) {
            return ['name' => 'Diamond', 'icon' => asset('ranks/Diamond.png'), 'color' => 'text-cyan-600', 'bg' => 'bg-cyan-100 border-cyan-200'];
        } elseif ($level >= 21) {
            return ['name' => 'Gold', 'icon' => asset('ranks/Gold.png'), 'color' => 'text-yellow-600', 'bg' => 'bg-yellow-100 border-yellow-200'];
        } elseif ($level >= 11) {
            return ['name' => 'Silver', 'icon' => asset('ranks/Silver.png'), 'color' => 'text-gray-500', 'bg' => 'bg-gray-100 border-gray-200'];
        } else {
            return ['name' => 'Bronze', 'icon' => asset('ranks/Bronze.png'), 'color' => 'text-orange-700', 'bg' => 'bg-orange-100 border-orange-200'];
        }
    }
}
