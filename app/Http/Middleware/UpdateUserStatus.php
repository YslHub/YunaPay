<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class UpdateUserStatus
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $expiresAt = Carbon::now()->addMinutes(2); // User dianggap offline jika tidak aktif > 2 menit
            Cache::put('user-is-online-' . Auth::id(), true, $expiresAt);

            // Update last_seen di database juga (opsional, untuk history jangka panjang)
            // User::where('id', Auth::id())->update(['last_seen' => now()]);
            // Tapi agar ringan, kita pakai Cache saja untuk status real-time.
        }

        return $next($request);
    }
}
