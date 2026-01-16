<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\MusicTrack;
use App\Models\Message;
use App\Models\User;
use App\Models\InboxMessage;
use App\Models\Shop;
use App\Models\Transaction;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. Gate Authorization
        Gate::define('admin-only', function (User $user) {
            return $user->role === 'admin';
        });

        // 2. LOGIKA NOTIFIKASI GLOBAL (SIDEBAR & NAVBAR)
        View::composer(['layouts.sidebar', 'layouts.navigation'], function ($view) {
            $user = Auth::user();

            // Inisialisasi variabel (Default 0)
            $chatCount = 0;
            $inboxCount = 0;
            $sellerCount = 0;
            $adminCount = 0;
            $claimCount = 0;
            $totalNotif = 0;

            if ($user) {
                // --- A. LOGIKA CHAT (PERBAIKAN UTAMA) ---
                try {
                    $chatCount = Message::where('is_read', false)
                        ->where('sender_id', '!=', $user->id) // Bukan pesan kita sendiri
                        ->whereIn('conversation_id', function($q) use ($user) {
                            // Cari ID Percakapan milik user ini
                            $q->select('id')->from('conversations')
                                ->where('user_one_id', $user->id)
                                ->orWhere('user_two_id', $user->id);
                        })->count();
                } catch(\Exception $e) {
                    $chatCount = 0;
                }

                // --- B. LOGIKA LAINNYA ---

                // Inbox (Hilang jika di halaman inbox)
                if (!request()->routeIs('inbox.index')) {
                    try {
                        $inboxCount = InboxMessage::where('user_id', $user->id)
                            ->where('is_read', false)->count();
                    } catch(\Exception $e) {}
                }

                // Seller: Orderan Paid (Hilang jika di halaman kelola order)
                if ($user->shop && $user->shop->status == 'active' && !request()->routeIs('seller.orders.index')) {
                    try {
                        $sellerCount = Transaction::whereHas('product', function($q) use ($user) {
                            $q->where('shop_id', $user->shop->id);
                        })->where('status', 'paid')->count();
                    } catch(\Exception $e) {}
                }

                // Admin: Toko Pending (Hilang jika di halaman kelola toko)
                if (($user->role === 'admin' || $user->role === 'moderator') && !request()->routeIs('admin.shops.index')) {
                    try {
                        $adminCount = Shop::where('status', 'pending')->count();
                    } catch(\Exception $e) {}
                }

                // Rank Journey: Daily Claim (Hilang jika di halaman rank)
                if (!request()->routeIs('rank.journey')) {
                    $lastClaim = $user->last_daily_claim;
                    if (!$lastClaim || \Carbon\Carbon::parse($lastClaim)->diffInHours(now()) >= 24) {
                        $claimCount = 1;
                    }
                }

                // --- C. HITUNG TOTAL UNTUK NAVBAR ---
                // Total ini akan memicu Red Dot di tombol Menu (Hamburger)
                $totalNotif = $chatCount + $inboxCount + $sellerCount + $adminCount + $claimCount;
            }

            // Kirim variable ke View
            $view->with('chatCount', $chatCount)
                 ->with('inboxCount', $inboxCount)
                 ->with('sellerUnreadOrders', $sellerCount)
                 ->with('pendingShopsCount', $adminCount)
                 ->with('canClaimDaily', $claimCount > 0)
                 ->with('totalNotif', $totalNotif);
        });

        // 3. Share Music Tracks
        try {
            View::composer('*', function ($view) {
                $view->with('tracks', MusicTrack::orderBy('id', 'asc')->get());
            });
        } catch (\Exception $e) {}
    }
}
