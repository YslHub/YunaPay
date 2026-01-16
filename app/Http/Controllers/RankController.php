<?php

namespace App\Http\Controllers;

use App\Models\UserCoupon;
use App\Models\RankRewardLog;
use App\Helpers\RankHelper; // Import Helper
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RankController extends Controller
{
    // Konfigurasi Rewards & Style (Disamakan dengan Sidebar)
    private $ranks = [
        'Bronze' => [
            'img' => 'Bronze.png',
            'style' => 'text-orange-600 font-extrabold', // Style khusus Bronze
            'gradient' => null // Bronze tidak pakai gradient di sidebar
        ],
        'Silver' => [
            'img' => 'Silver.png',
            'style' => 'shining-text',
            'gradient' => 'background-image: linear-gradient(90deg, #52525b, #a1a1aa, #52525b);'
        ],
        'Gold' => [
            'img' => 'Gold.png',
            'style' => 'shining-text',
            'gradient' => 'background-image: linear-gradient(90deg, #b45309, #fbbf24, #b45309);'
        ],
        'Diamond' => [
            'img' => 'Diamond.png',
            'style' => 'shining-text',
            'gradient' => 'background-image: linear-gradient(90deg, #0e7490, #22d3ee, #0e7490);'
        ],
        'Master' => [
            'img' => 'Master.png',
            'style' => 'shining-text',
            'gradient' => 'background-image: linear-gradient(90deg, #581c87, #c084fc, #581c87); filter: drop-shadow(0 0 2px rgba(168,85,247,0.5));'
        ],
        'Godlike' => [
            'img' => 'Godlike.png',
            'style' => 'shining-text',
            'gradient' => 'background-image: linear-gradient(90deg, #7f1d1d, #f87171, #dc2626, #7f1d1d); filter: drop-shadow(0 0 3px rgba(220,38,38,0.7));'
        ],
        'TrustedOne' => [ // Menggunakan spasi sesuai sidebar logic atau key database
            'img' => 'TrustedOne.png',
            'style' => 'shining-text',
            'gradient' => 'background-image: linear-gradient(90deg, #ff0000, #ffa500, #ffff00, #008000, #0000ff, #4b0082, #ee82ee, #ff0000); animation-duration: 2s;'
        ],
        'HonoredOne' => [
            'img' => 'HonoredOne.png',
            'style' => 'shining-text',
            'gradient' => 'background-image: linear-gradient(90deg, #4c1d95, #e9d5ff, #4c1d95); filter: drop-shadow(0 0 3px rgba(139,92,246,0.8));'
        ],
    ];

    public function journey()
    {
        $user = Auth::user();

        // 1. Ambil Rank Menggunakan RankHelper (Konsisten dengan Sidebar)
        $rankInfo = RankHelper::getRank($user);
        // Pastikan nama rank sesuai key di array $this->ranks (hilangkan spasi jika perlu, sesuaikan dengan DB)
        // Disini kita asumsi output helper 'name' cocok dengan key array $ranks (misal: 'Honored One' -> 'HonoredOne' penyesuaian manual jika beda)
        $currentRankName = str_replace(' ', '', $rankInfo['name']);

        // Fallback jika nama dari helper beda dikit (misal ada spasi)
        if (!array_key_exists($currentRankName, $this->ranks)) {
             // Coba cari yang cocok
             foreach(array_keys($this->ranks) as $key) {
                 if (strtolower($key) == strtolower(str_replace(' ', '', $rankInfo['name']))) {
                     $currentRankName = $key;
                     break;
                 }
             }
        }

        // Cek status claim hari ini
        $canClaimDaily = false;
        if (!$user->last_daily_claim || Carbon::parse($user->last_daily_claim)->diffInHours(now()) >= 24) {
            $canClaimDaily = true;
        }

        // Cek first time claims
        $claimedFirstTime = RankRewardLog::where('user_id', $user->id)
            ->where('reward_type', 'first_time')
            ->pluck('rank_name')
            ->toArray();

        return view('ranks.journey', [
            'user' => $user,
            'currentRank' => $currentRankName, // Mengirim nama rank hasil kalkulasi Helper
            'rankInfo' => $rankInfo, // Mengirim semua data rank (termasuk XP)
            'canClaimDaily' => $canClaimDaily,
            'claimedFirstTime' => $claimedFirstTime,
            'ranks' => $this->ranks
        ]);
    }

    public function inventory()
    {
        $userId = Auth::id();

        // Update status expired otomatis
        UserCoupon::where('user_id', $userId)
            ->where('status', 'active')
            ->where('duration_type', 'limited')
            ->where('expires_at', '<', now())
            ->update(['status' => 'expired']);

        $coupons = UserCoupon::where('user_id', $userId)
            ->orderByRaw("FIELD(status, 'active', 'used', 'expired')")
            ->orderBy('expires_at', 'asc')
            ->get();

        return view('inventory.index', compact('coupons'));
    }

    public function claimReward(Request $request)
    {
        $user = Auth::user();

        // Ambil Rank User Saat Ini
        $rankInfo = RankHelper::getRank($user);
        $currentRankName = str_replace(' ', '', $rankInfo['name']);

        $type = $request->type;
        $requestedRank = $request->rank;

        DB::beginTransaction();
        try {
            if ($type == 'daily') {
                // [MODIFIKASI] Bronze tidak diizinkan klaim daily
                if ($currentRankName == 'Bronze') {
                    return response()->json(['status' => 'error', 'message' => 'Rank Bronze belum membuka Daily Reward.'], 403);
                }

                if ($user->last_daily_claim && Carbon::parse($user->last_daily_claim)->isToday()) {
                    return response()->json(['status' => 'error', 'message' => 'Anda sudah klaim hadiah harian hari ini.'], 400);
                }

                $this->giveDailyReward($user, $currentRankName);

                $user->last_daily_claim = now();
                $user->save();
            }
            elseif ($type == 'first_time') {
                // Tentukan rank target (bisa rank saat ini atau rank yang sudah dilewati)
                $targetRank = $requestedRank ?: $currentRankName;

                // Validasi: Pastikan user sudah mencapai rank target
                $rankKeys = array_keys($this->ranks);
                $currentIndex = array_search($currentRankName, $rankKeys);
                $targetIndex = array_search($targetRank, $rankKeys);

                // Handle jika rank user tidak ditemukan (misal Admin), anggap level max
                if ($currentIndex === false) $currentIndex = 999;
                if ($targetIndex === false) return response()->json(['status' => 'error', 'message' => 'Rank tidak valid.'], 400);

                // Jika rank user < rank target, tolak
                if ($currentIndex < $targetIndex) {
                    return response()->json(['status' => 'error', 'message' => 'Anda belum mencapai rank ini.'], 403);
                }

                $alreadyClaimed = RankRewardLog::where('user_id', $user->id)
                    ->where('rank_name', $targetRank)
                    ->where('reward_type', 'first_time')
                    ->exists();

                if ($alreadyClaimed) return response()->json(['status' => 'error', 'message' => 'Reward First Time untuk rank ini sudah diklaim.'], 400);

                $this->giveFirstTimeReward($user, $targetRank);

                RankRewardLog::create([
                    'user_id' => $user->id,
                    'rank_name' => $targetRank,
                    'reward_type' => 'first_time',
                    'claimed_at' => now()
                ]);
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Reward berhasil diklaim! Cek Inventaris.']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    // --- LOGIC REWARDS ---
    private function giveDailyReward($user, $rank) {
        // Normalisasi nama rank (case insensitive partial match)
        if (stripos($rank, 'Silver') !== false) {
             $this->addCoupon($user, 'Silver Daily', 'discount_percent', 5, 'limited', 1);
        } elseif (stripos($rank, 'Gold') !== false) {
             $this->addCoupon($user, 'Gold Daily', 'discount_percent', 10, 'limited', 1);
             $this->addCoupon($user, 'Gold Free Tax', 'free_tax', 100, 'limited', 1);
        } elseif (stripos($rank, 'Diamond') !== false) {
             $this->addCoupon($user, 'Diamond Daily', 'discount_percent', 15, 'limited', 1);
             $this->addCoupon($user, 'Diamond Free Tax', 'free_tax', 100, 'limited', 1);
        } elseif (stripos($rank, 'Master') !== false) {
             $this->addCoupon($user, 'Master Daily', 'discount_percent', 20, 'limited', 2);
             $this->addCoupon($user, 'Master Free Tax', 'free_tax', 100, 'limited', 2);
        } elseif (stripos($rank, 'Godlike') !== false) {
             $this->addCoupon($user, 'Godlike Daily', 'discount_percent', 25, 'limited', 3);
             $this->addCoupon($user, 'Godlike Free Tax', 'free_tax', 100, 'limited', 3);
        } elseif (stripos($rank, 'Trusted') !== false || stripos($rank, 'Honored') !== false) {
             $this->addCoupon($user, 'Legendary Daily', 'discount_percent', 30, 'limited', 5);
             $this->addCoupon($user, 'Legendary Free Tax', 'free_tax', 100, 'limited', 5);
        }
    }

    private function giveFirstTimeReward($user, $rank) {
        if (stripos($rank, 'Bronze') !== false) {
            // Sesuai deskripsi di Blade: 2x Kupon Diskon 5%
            $this->addCoupon($user, 'Bronze Starter', 'discount_percent', 5, 'limited', 168);
            $this->addCoupon($user, 'Bronze Starter', 'discount_percent', 5, 'limited', 168);
        } elseif (stripos($rank, 'Silver') !== false) {
            $this->addCoupon($user, 'Silver Welcome', 'discount_percent', 5, 'limited', 168);
            $this->addCoupon($user, 'Silver Welcome', 'discount_percent', 5, 'limited', 168);
        } elseif (stripos($rank, 'Gold') !== false) {
            for($i=0; $i<3; $i++) $this->addCoupon($user, 'Gold Rank Up', 'discount_percent', 10, 'limited', 168);
        } elseif (stripos($rank, 'Diamond') !== false) {
            for($i=0; $i<2; $i++) $this->addCoupon($user, 'Diamond Perm', 'discount_percent', 15, 'permanent');
            $this->addCoupon($user, 'Diamond Tax Free', 'free_tax', 100, 'permanent');
        } elseif (stripos($rank, 'Master') !== false) {
            for($i=0; $i<2; $i++) $this->addCoupon($user, 'Master Perm', 'discount_percent', 20, 'permanent');
            $this->addCoupon($user, 'Master Tax Free', 'free_tax', 100, 'permanent');
        } elseif (stripos($rank, 'Godlike') !== false) {
            for($i=0; $i<3; $i++) $this->addCoupon($user, 'Godlike Perm', 'discount_percent', 25, 'permanent');
            $this->addCoupon($user, 'Godlike Tax Free', 'free_tax', 100, 'permanent');
        } elseif (stripos($rank, 'Trusted') !== false) {
            for($i=0; $i<3; $i++) $this->addCoupon($user, 'Trusted Perm', 'discount_percent', 30, 'permanent');
        } elseif (stripos($rank, 'Honored') !== false) {
            $this->addCoupon($user, 'The Honored One', 'discount_percent', 50, 'permanent');
        }
    }

    private function addCoupon($user, $name, $type, $value, $durType, $hours = null) {
        UserCoupon::create([
            'user_id' => $user->id,
            'name' => $name,
            'type' => $type,
            'value' => $value,
            'duration_type' => $durType,
            'expires_at' => $durType == 'limited' ? now()->addHours($hours) : null,
            'status' => 'active'
        ]);
    }
}
