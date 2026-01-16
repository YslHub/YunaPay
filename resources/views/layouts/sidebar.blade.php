<div class="w-64 bg-white border-r border-gray-200 h-screen flex flex-col fixed left-0 top-0 z-50 shadow-sm font-sans overflow-hidden">

    {{-- ================================================================= --}}
    {{-- 1. LOGIKA NOTIFIKASI & VISIBILITY (PHP BLOCK)                     --}}
    {{-- ================================================================= --}}
    @php
        $user = Auth::user();

        // Default Counts
        $inboxCount = 0;
        // $chatCount = 0; // Gunakan value dari AppServiceProvider
        $sellerUnreadOrders = 0;
        $pendingShopsCount = 0;
        $openReportsCount = 0;
        $canClaimDaily = false;

        if($user) {
            // A. Inbox (Hitung Pesan Belum Dibaca)
            if (!request()->routeIs('inbox.index')) {
                $inboxCount = \App\Models\InboxMessage::where('user_id', $user->id)
                                    ->where('is_read', false)
                                    ->count();
            }

            // B. Live Chat (Hitung Chat Belum Dibaca)
            // Logic dihapus karena menimpa AppServiceProvider

            // C. Rank Journey (Cek Daily Claim)
            if (!request()->routeIs('rank.journey')) {
                if (!$user->last_daily_claim || \Carbon\Carbon::parse($user->last_daily_claim)->diffInHours(now()) >= 24) {
                    $canClaimDaily = true;
                }
            }

            // D. Seller (Hitung Pesan Paid)
            if ($user->shop && $user->shop->status == 'active' && !request()->routeIs('seller.orders.index')) {
                $sellerUnreadOrders = \App\Models\Transaction::whereHas('product', function($q) use ($user) {
                    $q->where('shop_id', $user->shop->id);
                })->where('status', 'paid')->count();
            }

            // E. Admin (Hitung Toko Pending)
            if (($user->role === 'admin' || $user->role === 'moderator') && !request()->routeIs('admin.shops.index')) {
                $pendingShopsCount = \App\Models\Shop::where('status', 'pending')->count();
            }

            // F. Admin (Hitung Laporan Masuk)
            if (($user->role === 'admin' || $user->role === 'moderator') && !request()->routeIs('admin.reports.index')) {
                $openReportsCount = \App\Models\Report::where('status', 'open')->count();
            }
        }
    @endphp

    {{-- CSS TEXT RANK --}}
    <style>
        @keyframes shineMove { 0% { background-position: 0% 50%; } 100% { background-position: 200% 50%; } }
        .shining-text { background-size: 200% auto; -webkit-background-clip: text; background-clip: text; color: transparent; animation: shineMove 3s linear infinite; font-weight: 900; }
    </style>

    {{-- HEADER LOGO --}}
    <div class="h-16 flex items-center px-6 border-b border-gray-100 flex-shrink-0">
        <a href="{{ route('home') }}" wire:navigate class="text-2xl font-bold text-orange-600 flex items-center gap-2 tracking-tight">
            <img src="{{ asset('iconsweb/Logo.png') }}" class="w-8 h-8 object-contain" alt="YunaPay Logo">
            <span>YunaPay</span>
        </a>
    </div>

    {{-- PROFIL USER --}}
    <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex-shrink-0">
        @auth
            @php
                $currentRank = \App\Helpers\RankHelper::getRank($user);
                $rankName = $currentRank['name'];
                $rankTextClass = match($rankName) { 'Bronze' => 'text-orange-700 font-extrabold', default => 'shining-text' };

                // Style Rank Gradient
                $inlineStyle = '';
                if ($rankName == 'Silver') $inlineStyle = 'background-image: linear-gradient(90deg, #52525b, #a1a1aa, #52525b);';
                elseif ($rankName == 'Gold') $inlineStyle = 'background-image: linear-gradient(90deg, #b45309, #fbbf24, #b45309);';
                elseif ($rankName == 'Diamond') $inlineStyle = 'background-image: linear-gradient(90deg, #0e7490, #22d3ee, #0e7490);';
                elseif ($rankName == 'Master') $inlineStyle = 'background-image: linear-gradient(90deg, #581c87, #c084fc, #581c87); filter: drop-shadow(0 0 2px rgba(168,85,247,0.5));';
                elseif ($rankName == 'Godlike') $inlineStyle = 'background-image: linear-gradient(90deg, #7f1d1d, #f87171, #dc2626, #7f1d1d); filter: drop-shadow(0 0 3px rgba(220,38,38,0.7));';
                elseif ($rankName == 'Honored One') $inlineStyle = 'background-image: linear-gradient(90deg, #4c1d95, #e9d5ff, #4c1d95); filter: drop-shadow(0 0 3px rgba(139,92,246,0.8));';
                elseif ($rankName == 'Trusted One') $inlineStyle = 'background-image: linear-gradient(90deg, #ff0000, #ffa500, #ffff00, #008000, #0000ff, #4b0082, #ee82ee, #ff0000); animation-duration: 2s;';

                $isMax = ($user->role === 'admin' || $user->role === 'moderator' || $user->level >= 50);
                $isGodlike = ($user->level >= 50 && $user->role === 'member');

                if (!$isMax) {
                    $targetXp = \App\Helpers\RankHelper::getXpRequired($user->level);
                    $targetXp = $targetXp > 0 ? $targetXp : 100;
                    $xpPercent = min(100, ($user->xp / $targetXp) * 100);
                    $remainingXp = $targetXp - $user->xp;

                    $nextUser = clone $user;
                    $nextRank = null;
                    for ($i = 1; $i <= 50; $i++) {
                        $nextUser->level = $user->level + $i;
                        $tempRank = \App\Helpers\RankHelper::getRank($nextUser);
                        if ($tempRank['name'] !== $currentRank['name']) {
                            $nextRank = $tempRank; break;
                        }
                    }
                    if (!$nextRank) $nextRank = $currentRank;
                } else {
                    $xpPercent = 100;
                    $targetXp = 'MAX';
                    $nextRank = null;
                }
            @endphp

            <div class="flex items-center gap-3 mb-3">
                <div class="relative">
                    <img class="h-10 w-10 rounded-full object-cover border-2 border-gray-600"
                         src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('IconNavigasi/AccountIconNone.png') }}"
                         onerror="this.onerror=null;this.src='{{ asset('IconNavigasi/AccountIconNone.png') }}';"
                         alt="{{ Auth::user()->name }}" />
                    <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-white rounded-full border border-gray-200 flex items-center justify-center shadow-sm overflow-hidden">
                        <img src="{{ $currentRank['icon'] }}" class="w-full h-full object-cover">
                    </div>
                </div>

                <div class="overflow-hidden">
                    <div class="font-bold text-gray-800 text-sm truncate w-32">{{ $user->name }}</div>
                    <div class="flex items-center gap-1 mt-0.5">
                        <span class="text-[10px] uppercase tracking-wider px-2 py-0.5 rounded border bg-white {{ str_replace('bg-', 'border-', $currentRank['bg']) }} {{ $rankTextClass }}" style="{{ $inlineStyle }}">
                            {{ $currentRank['name'] }}
                        </span>
                        <span class="text-[9px] text-gray-400 font-mono">Lv.{{ $isMax && !$isGodlike ? 'MAX' : $user->level }}</span>
                    </div>
                </div>
            </div>

            {{-- XP BAR --}}
            <div class="mb-5 px-1">
                @if($isMax)
                    <div class="w-full bg-gray-200 rounded-full h-2 mb-1 overflow-hidden relative">
                        @if($user->role === 'admin')
                            <div class="bg-gradient-to-r from-purple-700 to-indigo-900 h-2 rounded-full animate-pulse" style="width: 100%"></div>
                        @elseif($user->role === 'moderator')
                            <div class="bg-gradient-to-r from-red-500 via-yellow-500 to-blue-500 h-2 rounded-full animate-pulse" style="width: 100%"></div>
                        @else
                            <div class="bg-gradient-to-r from-red-600 to-orange-600 h-2 rounded-full animate-pulse shadow-[0_0_8px_rgba(220,38,38,0.8)]" style="width: 100%"></div>
                        @endif
                        <div class="absolute inset-0 bg-white/30 w-full h-full animate-pulse"></div>
                    </div>
                    <div class="flex justify-between text-[10px] tracking-widest uppercase items-center">
                        <span class="text-gray-400 font-bold">XP MAX</span>
                        @if($user->role === 'admin')
                            <span class="shining-text" style="background-image: linear-gradient(90deg, #581c87, #e9d5ff, #581c87); filter: drop-shadow(0 0 2px rgba(139,92,246,0.8));">HONORED ONE</span>
                        @elseif($user->role === 'moderator')
                            <span class="shining-text" style="background-image: linear-gradient(90deg, #ff0000, #ffa500, #ffff00, #008000, #0000ff, #4b0082, #ee82ee, #ff0000); animation-duration: 2s;">TRUSTED ONE</span>
                        @else
                            <span class="shining-text" style="background-image: linear-gradient(90deg, #991b1b, #f87171, #ef4444, #991b1b); filter: drop-shadow(0 0 3px rgba(220,38,38,0.8));">GODLIKE RANK</span>
                        @endif
                    </div>
                @else
                    <div class="flex justify-between text-[9px] font-bold text-gray-500 mb-1">
                        <span>XP {{ number_format($user->xp) }} / {{ number_format($targetXp) }}</span>
                        <span>{{ number_format($xpPercent, 0) }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2 mb-1.5 overflow-hidden border border-gray-100">
                        <div class="bg-gradient-to-r from-blue-400 to-blue-600 h-2 rounded-full transition-all duration-500 ease-out" style="width: {{ $xpPercent }}%"></div>
                    </div>
                    @if($nextRank && $nextRank['name'] !== $currentRank['name'])
                        <div class="flex justify-between items-center text-[9px] text-gray-400 bg-gray-100/50 p-1 rounded">
                            <span>Menuju</span>
                            <div class="flex items-center gap-1 font-bold {{ $nextRank['color'] }}">
                                <span>{{ $nextRank['name'] }}</span>
                                <img src="{{ $nextRank['icon'] }}" class="w-3 h-3 object-contain">
                            </div>
                        </div>
                    @else
                        <div class="text-[9px] text-center text-gray-400 bg-gray-100/50 p-1 rounded"><span>Next Level: Lv.{{ $user->level + 1 }}</span></div>
                    @endif
                @endif
            </div>

            {{-- TOMBOL PROFIL & INBOX --}}
            <div class="flex gap-2">
                <a href="{{ route('profile.edit') }}" wire:navigate class="flex-1 bg-white border border-gray-200 text-gray-600 text-xs font-bold py-2 rounded-lg flex items-center justify-center gap-2 hover:bg-gray-100 transition shadow-sm">
                    <img src="{{ asset('IconNavigasi/Customprofile.png') }}" class="w-4 h-4 object-contain">
                    Profil
                </a>

                {{-- INBOX (Dengan Dot Notifikasi) --}}
                <a href="{{ route('inbox.index') }}" wire:navigate class="flex-1 bg-white border border-gray-200 text-gray-600 text-xs font-bold py-2 rounded-lg text-center hover:bg-gray-100 transition shadow-sm relative">
                    📩 Inbox
                    @if($inboxCount > 0)
                        <span class="absolute -top-1.5 -right-1.5 min-w-[18px] h-4.5 px-1 bg-red-600 text-white text-[10px] flex items-center justify-center rounded-full border-2 border-white font-bold animate-pulse">
                            {{ $inboxCount > 9 ? '9+' : $inboxCount }}
                        </span>
                    @endif
                </a>
            </div>
        @else
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-400 font-bold text-lg shadow-sm">?</div>
                <div><div class="font-bold text-gray-800 text-sm">Pengunjung</div><div class="text-[10px] text-gray-500">Silakan Login</div></div>
            </div>
        @endauth
    </div>

    {{-- INFO SALDO --}}
    <div class="p-4 space-y-3 flex-shrink-0">
        @auth
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4 border border-blue-200 relative overflow-hidden shadow-sm group">
                <div class="relative z-10 flex justify-between items-start">
                    <div>
                        <div class="text-[10px] text-blue-600 font-bold uppercase tracking-wider mb-1">Saldo DANA</div>
                        <div class="text-lg font-extrabold text-blue-800">Rp {{ number_format(Auth::user()->dana_balance, 0, ',', '.') }}</div>
                    </div>
                    <a href="{{ route('topup.create') }}" wire:navigate class="bg-blue-600 text-white w-8 h-8 rounded-lg flex items-center justify-center hover:bg-blue-700 shadow-md transition transform active:scale-95">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" /></svg>
                    </a>
                </div>
                <img src="{{ asset('iconsweb/Rupiah.png') }}" class="absolute -bottom-3 -right-3 w-16 h-16 opacity-20 rotate-12 group-hover:scale-110 transition">
            </div>

            @if(Auth::user()->shop)
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-4 border border-green-200 relative overflow-hidden shadow-sm group">
                    <div class="relative z-10">
                        <div class="text-[10px] text-green-600 font-bold uppercase tracking-wider mb-1">Pendapatan Toko</div>
                        <div class="text-lg font-extrabold text-green-800">Rp {{ number_format(Auth::user()->balance, 0, ',', '.') }}</div>
                        <a href="{{ route('seller.withdraw.index') }}" wire:navigate class="inline-flex items-center gap-1 text-[10px] font-bold text-white bg-green-600 px-2 py-1 rounded mt-2 hover:bg-green-700 transition shadow-sm"><span>💸</span> Cairkan Dana</a>
                    </div>
                    <img src="{{ asset('iconsweb/Saldo.png') }}" class="absolute -bottom-3 -right-3 w-16 h-16 opacity-20 rotate-12 group-hover:scale-110 transition">
                </div>
            @endif
        @else
            <div class="bg-orange-50 p-4 rounded-xl border border-orange-100 text-center">
                <h4 class="font-bold text-orange-800 text-sm">Daftar Sekarang!</h4>
            </div>
        @endauth
    </div>

    {{-- MENU NAVIGASI --}}
    <nav id="sidebar-nav" class="flex-1 overflow-y-auto px-4 pb-4 space-y-1 no-scrollbar">
        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 mt-2 px-2">Menu Utama</div>

        <a href="{{ route('home') }}" wire:navigate class="relative flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition group {{ request()->routeIs('home') ? 'bg-orange-50 text-orange-600 ring-1 ring-orange-200' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <img src="{{ asset('IconNavigasi/home.png') }}" class="w-5 h-5 object-contain group-hover:scale-110 transition {{ request()->routeIs('home') ? '' : 'grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100' }}">
            Belanja Game
        </a>

        @auth
            <a href="{{ route('dashboard') }}" wire:navigate class="relative flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition group {{ request()->routeIs('dashboard') ? 'bg-orange-50 text-orange-600 ring-1 ring-orange-200' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <img src="{{ asset('IconNavigasi/dashboard.png') }}" class="w-5 h-5 object-contain group-hover:scale-110 transition {{ request()->routeIs('dashboard') ? '' : 'grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100' }}">
                Dashboard
            </a>

            {{-- RANK JOURNEY: Tetap Dot Kuning (Tanpa Angka) --}}
            <a href="{{ route('rank.journey') }}" wire:navigate class="relative flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition group {{ request()->routeIs('rank.journey') ? 'bg-orange-50 text-orange-600 ring-1 ring-orange-200' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <img src="{{ asset('iconsweb/Trophy.png') }}" class="w-5 h-5 object-contain group-hover:scale-110 transition {{ request()->routeIs('rank.journey') ? '' : 'grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100' }}">
                Rank Journey
                @if($canClaimDaily)
                    <span class="absolute right-3 w-2.5 h-2.5 bg-yellow-500 rounded-full animate-ping"></span>
                    <span class="absolute right-3 w-2.5 h-2.5 bg-yellow-500 rounded-full border border-white"></span>
                @endif
            </a>

            <a href="{{ route('inventory.index') }}" wire:navigate class="relative flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition group {{ request()->routeIs('inventory.index') ? 'bg-orange-50 text-orange-600 ring-1 ring-orange-200' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <img src="{{ asset('IconNavigasi/Inventaris.png') }}" class="w-5 h-5 object-contain group-hover:scale-110 transition {{ request()->routeIs('inventory.index') ? '' : 'grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100' }}">
                Inventaris Kupon
            </a>

            {{-- LIVE CHAT: DENGAN NOTIFIKASI DOT MERAH --}}
            <a href="{{ route('chat.index') }}" wire:navigate class="relative flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition group {{ request()->routeIs('chat.*') ? 'bg-orange-50 text-orange-600 ring-1 ring-orange-200' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <img src="{{ asset('IconNavigasi/Chat.png') }}" class="w-5 h-5 object-contain group-hover:scale-110 transition {{ request()->routeIs('chat.*') ? '' : 'grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100' }}">
                Live Chat

                {{-- LOGIKA DOT NOTIFIKASI --}}
                {{-- Dot akan hilang otomatis jika user masuk ke halaman chat manapun (chat.*) --}}
               @if(isset($chatCount) && $chatCount > 0)
        {{-- Dot Merah --}}
        <span class="absolute right-3 w-2.5 h-2.5 bg-red-600 rounded-full animate-ping"></span>
        <span class="absolute right-3 w-2.5 h-2.5 bg-red-600 rounded-full border border-white"></span>
    @endif
</a>
            <a href="{{ route('buyer.orders') }}" wire:navigate class="relative flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition group {{ request()->routeIs('buyer.orders') ? 'bg-orange-50 text-orange-600 ring-1 ring-orange-200' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <img src="{{ asset('IconNavigasi/BuyHistory.png') }}" class="w-5 h-5 object-contain group-hover:scale-110 transition {{ request()->routeIs('buyer.orders') ? '' : 'grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100' }}">
                Riwayat Belanja
            </a>
        @endauth

        {{-- DROPDOWN: TOKO SAYA --}}
        @if(Auth::check() && Auth::user()->shop && Auth::user()->shop->status == 'active')
            <div class="mt-4" x-data="{ open: {{ request()->routeIs('seller.*') || request()->routeIs('product.*') ? 'true' : 'false' }} }">
                <button @click="open = !open" class="relative flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-sm font-bold text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition group">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('IconNavigasi/Sellershop.png') }}" class="w-5 h-5 object-contain group-hover:scale-110 transition {{ request()->routeIs('seller.*') || request()->routeIs('product.*') ? '' : 'grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100' }}">
                        Toko Saya
                    </div>
                    <div class="flex items-center gap-2">
                        @if($sellerUnreadOrders > 0)
                            <span class="min-w-[18px] h-4.5 px-1 bg-red-600 text-white text-[10px] flex items-center justify-center rounded-full border border-white font-bold">
                                {{ $sellerUnreadOrders }}
                            </span>
                        @endif
                        <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </button>

                <div x-show="open" class="mt-1 pl-4 space-y-1 border-l-2 border-gray-100 ml-4" x-collapse>
                    <a href="{{ route('seller.orders.index') }}" wire:navigate class="relative flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium transition {{ request()->routeIs('seller.orders.index') ? 'text-orange-600 bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}">
                        <div class="flex items-center gap-2"><span>📥</span> Pesanan Masuk</div>
                        @if($sellerUnreadOrders > 0)
                            <span class="bg-red-600 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full animate-pulse">{{ $sellerUnreadOrders }}</span>
                        @endif
                    </a>
                    <a href="{{ route('product.create') }}" wire:navigate class="relative flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition {{ request()->routeIs('product.create') ? 'text-orange-600 bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}">
                        <span>➕</span> Tambah Produk
                    </a>
                    <a href="{{ route('seller.withdraw.index') }}" wire:navigate class="relative flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition {{ request()->routeIs('seller.withdraw.index') ? 'text-orange-600 bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}">
                        <span>💰</span> Laporan & Cairkan
                    </a>
                </div>
            </div>
        @endif

        {{-- DROPDOWN: ADMIN PANEL --}}
        @if(Auth::check() && (Auth::user()->role === 'admin' || Auth::user()->role === 'moderator'))
            <div class="mt-4" x-data="{ open: {{ request()->routeIs('admin.*') ? 'true' : 'false' }} }">
                <button @click="open = !open" class="relative flex items-center justify-between w-full px-3 py-2.5 rounded-lg text-sm font-bold text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
                    <div class="flex items-center gap-3">
                        <span class="text-lg">🛡️</span> Admin Panel
                    </div>
                    <div class="flex items-center gap-2">
                        @if($pendingShopsCount > 0 || $openReportsCount > 0)
                            <span class="min-w-[18px] h-4.5 px-1 bg-red-600 text-white text-[10px] flex items-center justify-center rounded-full border border-white font-bold">
                                {{ $pendingShopsCount + $openReportsCount }}
                            </span>
                        @endif
                        <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                </button>

                <div x-show="open" class="mt-1 pl-4 space-y-1 border-l-2 border-gray-100 ml-4" x-collapse>
                    <a href="{{ route('admin.reports.index') }}" wire:navigate class="relative flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.reports.*') ? 'text-orange-600 bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}">
                        <div class="flex items-center gap-2"><span>🚨</span> Laporan Masuk</div>
                        @if($openReportsCount > 0)
                            <span class="bg-red-600 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full animate-pulse">{{ $openReportsCount }}</span>
                        @endif
                    </a>

                    <a href="{{ route('admin.tax.index') }}" wire:navigate class="relative flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.tax.index') ? 'text-orange-600 bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}">
                        <span>🏦</span> Kelola Kas Pajak
                    </a>

                    <a href="{{ route('admin.users.index') }}" wire:navigate class="relative flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.users.index') ? 'text-orange-600 bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}">
                        <span>👥</span> Kelola User
                    </a>

                    <a href="{{ route('admin.shops.index') }}" wire:navigate class="relative flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.shops.index') ? 'text-orange-600 bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}">
                        <div class="flex items-center gap-2"><span>🏪</span> Kelola Toko</div>
                        @if($pendingShopsCount > 0)
                            <span class="bg-red-600 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full">{{ $pendingShopsCount }}</span>
                        @endif
                    </a>

                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.game.create') }}" wire:navigate class="relative flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.game.create') ? 'text-orange-600 bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}">
                            <span>🎮</span> Master Game
                        </a>
                        <a href="{{ route('admin.coupons.giveaway') }}" wire:navigate class="relative flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium transition {{ request()->routeIs('admin.coupons.giveaway') ? 'text-orange-600 bg-orange-50' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}">
                            <span>🎁</span> Giveaway Center
                        </a>
                    @endif
                </div>
            </div>
        @endif

        @guest
        <div class="container mt-10 mx-auto">
            <div class="mt-6 mx-2 p-4 bg-blue-50 rounded-xl border border-blue-100 text-center">
                <p class="text-xs text-blue-800 mb-3 font-medium">Masuk untuk akses Saldo DANA & Transaksi</p>
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('login') }}" wire:navigate class="bg-white border border-blue-200 text-blue-600 text-xs font-bold py-2 rounded-lg hover:bg-blue-50 transition">Masuk</a>
                    <a href="{{ route('register') }}" wire:navigate class="bg-blue-600 text-white text-xs font-bold py-2 rounded-lg hover:bg-blue-700 transition">Daftar</a>
                </div>
            </div>
        </div>
        @endguest
    </nav>

    @auth
    <div class="p-4 border-t border-gray-200 bg-gray-50 flex-shrink-0">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            {{-- Logout TIDAK BOLEH pakai wire:navigate karena form submit --}}
            <button type="submit" class="flex items-center justify-center gap-2 text-sm font-bold text-red-600 hover:text-white bg-white hover:bg-red-600 w-full px-3 py-2.5 rounded-lg border border-gray-200 hover:border-red-600 transition shadow-sm">
                <span>🚪</span> Keluar Aplikasi
            </button>
        </form>
    </div>
    @endauth
</div>

<script>
    // [FIXED] Menghapus logika restore scroll yang mungkin menyebabkan efek samping
    document.addEventListener("DOMContentLoaded", function() {
        const sidebar = document.getElementById('sidebar-nav');
    });
</script>
