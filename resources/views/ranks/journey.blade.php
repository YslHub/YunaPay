<x-app-layout>
    {{-- LIBRARY SWEETALERT2 & CONFETTI --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    {{-- CUSTOM CSS & ANIMATION --}}
    <style>
        /* Animasi Floating untuk Icon */
        @keyframes floating {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(2deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        .animate-float {
            animation: floating 4s ease-in-out infinite;
        }

        /* Entrance Animation (Fade In Up) */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in-up {
            opacity: 0; /* Default hidden */
            animation: fadeInUp 0.8s ease-out forwards;
        }
        /* Staggered Delay untuk kartu */
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }

        /* Glassmorphism Panel (Light Version) */
        .glass-panel {
            background: rgba(255, 255, 255, 0.7); /* White with opacity */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        /* Shimmer Effect pada Button */
        .btn-shimmer {
            position: relative;
            overflow: hidden;
        }
        .btn-shimmer::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(to right, transparent, rgba(255,255,255,0.4), transparent);
            transform: skewX(-25deg);
            animation: shimmerMove 3s infinite;
        }
        @keyframes shimmerMove {
            100% { left: 200%; }
        }
        /* Animasi Gerakan Kilau (Shine) dari Sidebar */
        @keyframes shineMove { 0% { background-position: 0% 50%; } 100% { background-position: 200% 50%; } }
        .shining-text { background-size: 200% auto; -webkit-background-clip: text; background-clip: text; color: transparent; animation: shineMove 3s linear infinite; font-weight: 900; }

        /* [BARU] Animasi Shiny Stroke (Border) */
        .card-shiny-border { position: relative; }
        .card-shiny-border::after {
            content: '';
            position: absolute;
            inset: -2px; /* Overlay di atas border asli */
            border-radius: 2.1rem; /* Sesuaikan dengan rounded card */
            padding: 2px; /* Ketebalan shine */
            background: linear-gradient(110deg, transparent 35%, rgba(255,255,255,0.8) 50%, transparent 65%);
            background-size: 200% 100%;
            animation: borderShineMove 3s linear infinite;
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
            z-index: 50;
        }
        @keyframes borderShineMove { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
    </style>

    {{-- WRAPPER UTAMA: Gray-50 to White (Terang & Bersih) --}}
    <div class="min-h-screen bg-gradient-to-b from-gray-50 to-white text-gray-800 font-sans overflow-x-hidden selection:bg-indigo-100 selection:text-indigo-900">

        {{-- HEADER SECTION --}}
        <div class="relative pt-24 pb-20 text-center overflow-hidden fade-in-up">
            {{-- Ambient Glow Background (Abstrak Light) --}}
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[500px] bg-indigo-100/40 blur-[100px] rounded-full pointer-events-none"></div>

            <div class="relative z-10 max-w-4xl mx-auto px-4">
                <span class="inline-block py-1 px-4 rounded-full bg-white border border-gray-200 text-gray-500 text-xs font-bold uppercase tracking-[0.2em] mb-6 shadow-sm">
                    Level Up Your Account
                </span>
                <h2 class="text-5xl md:text-7xl font-black tracking-tight mb-6 text-gray-900 drop-shadow-sm">
                    RANK <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">JOURNEY</span>
                </h2>
                <p class="text-gray-500 text-lg md:text-xl font-medium max-w-2xl mx-auto leading-relaxed">
                    Setiap transaksi membawamu lebih dekat ke puncak. Tingkatkan Rank untuk membuka akses fitur eksklusif dan potongan harga permanen.
                </p>
            </div>
        </div>

        {{-- MAIN CONTENT --}}
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 relative z-10 pb-32">

            {{-- 1. DAILY REWARD CARD (Highlight - Light Theme) --}}
            <div class="glass-panel rounded-[2.5rem] p-8 md:p-12 mb-32 relative overflow-hidden group hover:shadow-xl hover:shadow-indigo-100/50 transition-all duration-500 fade-in-up delay-100">
                {{-- Decorative Glow --}}
                <div class="absolute -top-20 -right-20 w-64 h-64 bg-gradient-to-br from-indigo-100 to-purple-100 blur-[60px] rounded-full opacity-60"></div>

                <div class="flex flex-col md:flex-row items-center justify-between gap-10 relative z-10">
                    <div class="flex flex-col md:flex-row items-center gap-8 text-center md:text-left w-full md:w-auto">
                        <div class="w-28 h-28 bg-white rounded-[2rem] flex items-center justify-center p-6 border border-gray-100 shadow-xl shadow-gray-200/50 flex-shrink-0 animate-float relative z-10">
                            <img src="{{ asset('iconbenefits/dailyreward.png') }}" class="w-full h-full object-contain drop-shadow-md">
                        </div>
                        <div>
                            <h3 class="text-3xl font-bold text-gray-900 mb-3 tracking-wide">Daily Reward</h3>
                            <div class="flex items-center justify-center md:justify-start gap-4">
                                <div class="px-4 py-2 bg-white rounded-xl border border-gray-200 flex items-center gap-2 shadow-sm">
                                    <span class="text-xs text-gray-500 uppercase font-bold tracking-wider">Rank Saat Ini</span>
                                    <span class="{{ $ranks[$currentRank]['style'] ?? 'text-gray-800' }} font-black uppercase text-lg"
                                          style="{{ $ranks[$currentRank]['gradient'] ?? '' }}">
                                        {{ $currentRank }}
                                    </span>
                                </div>
                            </div>

                            {{-- XP BAR PROGRESS --}}
                            @php
                                $user = Auth::user();
                                $currentRankData = \App\Helpers\RankHelper::getRank($user);

                                // Logika Max Level (Sidebar Logic)
                                $isMax = ($user->role === 'admin' || $user->role === 'moderator' || $user->level >= 50);
                                $isGodlike = ($user->level >= 50 && $user->role === 'member');

                                if (!$isMax) {
                                    $targetXp = \App\Helpers\RankHelper::getXpRequired($user->level);
                                    $targetXp = $targetXp > 0 ? $targetXp : 100;
                                    $xpPercent = min(100, ($user->xp / $targetXp) * 100);

                                    $nextUser = clone $user;
                                    $nextRank = null;
                                    for ($i = 1; $i <= 50; $i++) {
                                        $nextUser->level = $user->level + $i;
                                        $tempRank = \App\Helpers\RankHelper::getRank($nextUser);
                                        if ($tempRank['name'] !== $currentRankData['name']) {
                                            $nextRank = $tempRank; break;
                                        }
                                    }
                                    if (!$nextRank) $nextRank = $currentRankData;
                                } else {
                                    $xpPercent = 100;
                                    $targetXp = 'MAX';
                                    $nextRank = null;
                                }
                            @endphp

                            <div class="mt-5 max-w-sm mx-auto md:mx-0">
                                @if($isMax)
                                    <div class="w-full bg-gray-200 rounded-full h-2.5 mb-1 overflow-hidden relative shadow-inner">
                                        @if($user->role === 'admin')
                                            <div class="bg-gradient-to-r from-purple-700 to-indigo-900 h-2.5 rounded-full animate-pulse" style="width: 100%"></div>
                                        @elseif($user->role === 'moderator')
                                            <div class="bg-gradient-to-r from-red-500 via-yellow-500 to-blue-500 h-2.5 rounded-full animate-pulse" style="width: 100%"></div>
                                        @else
                                            <div class="bg-gradient-to-r from-red-600 to-orange-600 h-2.5 rounded-full animate-pulse shadow-[0_0_8px_rgba(220,38,38,0.8)]" style="width: 100%"></div>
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
                                    <div class="flex justify-between items-center mb-1.5 text-xs">
                                        <span class="font-bold text-gray-500">
                                            XP: <span class="text-gray-800">{{ number_format($user->xp) }} / {{ number_format($targetXp) }}</span>
                                        </span>
                                        <span class="font-bold text-indigo-500">
                                            {{ number_format($xpPercent, 0) }}%
                                        </span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden shadow-inner border border-gray-100">
                                        <div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-2.5 rounded-full transition-all duration-500 ease-out" style="width: {{ $xpPercent }}%"></div>
                                    </div>
                                    @if($nextRank && $nextRank['name'] !== $currentRankData['name'])
                                        <div class="flex justify-between items-center text-[10px] text-gray-400 mt-1">
                                            <span>Menuju</span>
                                            <div class="flex items-center gap-1 font-bold {{ $nextRank['color'] ?? 'text-gray-600' }}">
                                                <span>{{ $nextRank['name'] }}</span>
                                                @if(isset($nextRank['icon']))
                                                <img src="{{ $nextRank['icon'] }}" class="w-3 h-3 object-contain">
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-[10px] text-right text-gray-400 mt-1"><span>Next Level: Lv.{{ $user->level + 1 }}</span></div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="w-full md:w-auto flex justify-center">
                        @if($currentRank == 'Bronze')
                            {{-- Tampilan Terkunci untuk Bronze --}}
                            <div class="px-10 py-4 bg-gray-100 text-gray-400 font-bold rounded-2xl border border-gray-200 flex flex-col items-center shadow-sm cursor-not-allowed">
                                <span class="flex items-center gap-2 text-sm uppercase tracking-widest">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    Rank Locked
                                </span>
                            </div>
                        @elseif($canClaimDaily)
                            {{-- Button Klaim dengan JavaScript --}}
                            <button onclick="claimReward('daily')" class="btn-shimmer relative px-12 py-5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-black rounded-2xl shadow-lg shadow-indigo-200 hover:shadow-xl hover:shadow-indigo-300 hover:scale-[1.02] transition-all duration-300 uppercase tracking-widest text-sm flex items-center gap-3 group">
                                <svg class="w-5 h-5 transition-transform group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Klaim Hadiah
                            </button>
                        @else
                            <div class="px-10 py-4 bg-emerald-50 text-emerald-600 font-bold rounded-2xl border border-emerald-100 flex flex-col items-center shadow-sm">
                                <span class="flex items-center gap-2 text-sm uppercase tracking-widest">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Sudah Diklaim
                                </span>
                                <span id="daily-countdown" class="text-[10px] text-emerald-400 mt-1 font-mono">Reset: --:--:--</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 2. ROADMAP TIMELINE --}}
            <div class="relative">
                {{-- Garis Tengah --}}
                <div class="absolute left-8 md:left-1/2 top-0 bottom-0 w-1 bg-gradient-to-b from-gray-200 via-gray-300 to-gray-200 rounded-full transform md:-translate-x-1/2"></div>

                @php
                    $rankKeys = array_keys($ranks);
                    $currentIndex = array_search($currentRank, $rankKeys);

                    // [FIX] Jika rank tidak ditemukan (misal Admin/Mod), anggap level tertinggi agar semua terbuka
                    if ($currentIndex === false) {
                        $currentIndex = count($rankKeys) + 99;
                    }

                    // DEFINISI WARNA DINAMIS PER RANK (Light Theme Version)
                    $rankColors = [
                        'Bronze'    => ['border-orange-200', 'shadow-orange-100', 'text-orange-600', 'bg-orange-50'],
                        'Silver'    => ['border-gray-300', 'shadow-gray-200', 'text-gray-500', 'bg-gray-50'],
                        'Gold'      => ['border-yellow-300', 'shadow-yellow-100', 'text-yellow-600', 'bg-yellow-50'],
                        'Diamond'   => ['border-cyan-300', 'shadow-cyan-100', 'text-cyan-600', 'bg-cyan-50'],
                        'Master'    => ['border-purple-300', 'shadow-purple-100', 'text-purple-600', 'bg-purple-50'],
                        'Godlike'   => ['border-rose-300', 'shadow-rose-100', 'text-rose-600', 'bg-rose-50'],
                        'TrustedOne'=> ['border-emerald-300', 'shadow-emerald-100', 'text-emerald-600', 'bg-emerald-50'],
                        'HonoredOne'=> ['border-violet-300', 'shadow-violet-100', 'text-violet-600', 'bg-violet-50'],
                    ];
                @endphp

                @foreach($ranks as $rankName => $config)
                    @php
                        // HIDE HIDDEN RANKS for normal users
                        if (in_array($rankName, ['TrustedOne', 'HonoredOne']) && $currentRank !== $rankName) {
                            continue;
                        }

                        $thisIndex = array_search($rankName, $rankKeys);
                        $isPassed = $thisIndex < $currentIndex;
                        $isCurrent = $thisIndex === $currentIndex;
                        $isLocked = $thisIndex > $currentIndex;
                        $isClaimed = in_array($rankName, $claimedFirstTime);
                        $isRowEven = $loop->iteration % 2 == 0;

                        // Set Themes
                        $theme = $rankColors[$rankName] ?? ['border-gray-200', 'shadow-gray-100', 'text-gray-500', 'bg-gray-50'];
                        $borderColor = $theme[0];
                        $shadowColor = $theme[1];
                        $textColor = $theme[2];
                        $bgColor = $theme[3];

                        // Dynamic Classes
                        if ($isCurrent) {
                            $cardClasses = "border-2 {$borderColor} bg-white shadow-xl shadow-{$shadowColor}/50 scale-[1.02] z-30 ring-4 ring-{$shadowColor}/20 card-shiny-border";
                            $iconClasses = "border-2 {$borderColor} bg-white scale-110 shadow-lg shadow-{$shadowColor} ring-4 ring-{$shadowColor}/30";
                        } elseif ($isPassed) {
                            $cardClasses = "border border-gray-200 bg-white hover:border-{$borderColor} hover:shadow-lg transition-all";
                            $iconClasses = "border border-gray-200 bg-white group-hover:border-{$borderColor} group-hover:scale-110";
                        } else {
                            $cardClasses = "border border-gray-100 bg-gray-50 opacity-70 hover:opacity-100 hover:bg-white hover:shadow-md transition-all duration-500";
                            $iconClasses = "border border-gray-200 bg-gray-50 opacity-60 group-hover:opacity-100 group-hover:bg-white";
                        }
                    @endphp

                    {{-- WRAPPER ITEM TIMELINE --}}
                    <div class="relative mb-24 last:mb-0 flex flex-col {{ $isRowEven ? 'md:flex-row-reverse' : 'md:flex-row' }} items-center w-full group perspective-1000 fade-in-up delay-{{ ($loop->iteration % 5) * 100 }}">

                        {{-- ICON RANK (CENTER) --}}
                        <div class="absolute left-8 md:left-1/2 transform -translate-x-1/2 top-0 z-20">
                            <div class="relative w-16 h-16 md:w-24 md:h-24 rounded-full flex items-center justify-center transition-all duration-500 {{ $iconClasses }}">
                                {{-- Connector Line --}}
                                @if($isCurrent)
                                    <div class="absolute inset-0 rounded-full border border-indigo-500/20 animate-ping opacity-50"></div>
                                @endif
                                <img src="{{ asset('ranks/' . $config['img']) }}" class="w-10 h-10 md:w-14 md:h-14 object-contain transition-transform duration-500 group-hover:scale-110 group-hover:rotate-[10deg]">
                            </div>
                        </div>

                        {{-- Spacer Layout --}}
                        <div class="hidden md:block w-1/2"></div>

                        {{-- CONTENT CARD --}}
                        <div class="w-full md:w-1/2 pl-24 md:pl-0 {{ $isRowEven ? 'md:pr-24' : 'md:pl-24' }} relative mt-4 md:mt-0 transition-all duration-500">

                            {{-- Badge Current Rank --}}
                            @if($isCurrent)
                                <div class="absolute -top-5 {{ $isRowEven ? 'right-24' : 'left-24' }} z-40">
                                    <span class="px-4 py-1.5 rounded-full bg-indigo-600 text-white text-[10px] font-black uppercase tracking-[0.2em] shadow-lg shadow-indigo-200 flex items-center gap-2 animate-bounce">
                                        <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                                        Current Rank
                                    </span>
                                </div>
                            @endif

                            {{-- KARTU UTAMA --}}
                            <div class="relative rounded-[2rem] p-8 overflow-hidden transition-all duration-500 group-hover:-translate-y-2 {{ $cardClasses }}">

                                {{-- Background Tint Halus saat Hover --}}
                                <div class="absolute inset-0 {{ $bgColor }} opacity-0 group-hover:opacity-50 transition-opacity duration-700 pointer-events-none"></div>

                                {{-- Header Kartu --}}
                                <div class="relative z-10 flex items-center justify-between mb-6 border-b border-gray-100 pb-4">
                                    <h4 class="text-3xl font-black {{ $config['style'] }}" style="{{ $config['gradient'] }}">
                                        {{ $rankName }}
                                    </h4>
                                    @if($isLocked)
                                        <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    @elseif($isClaimed)
                                        <div class="w-8 h-8 rounded-full bg-emerald-50 flex items-center justify-center border border-emerald-100">
                                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                    @endif
                                </div>

                                {{-- Konten Reward --}}
                                <div class="relative z-10 space-y-4">
                                    {{-- Benefit 1 --}}
                                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-white border border-gray-100 hover:border-gray-200 hover:shadow-sm transition-all">
                                        <div class="p-2.5 bg-gray-50 rounded-xl border border-gray-100">
                                            <img src="{{ asset('iconbenefits/dailyreward.png') }}" class="w-6 h-6 opacity-80">
                                        </div>
                                        <div>
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-1">Benefit Harian</p>
                                            <p class="text-sm text-gray-800 font-bold leading-snug">
                                                @switch($rankName)
                                                    @case('Bronze') - @break
                                                    @case('Silver') Diskon 5% (1 Jam) @break
                                                    @case('Gold') Diskon 10% + Free Tax (1 Jam) @break
                                                    @case('Diamond') Diskon 15% + Free Tax (1 Jam) @break
                                                    @case('Master') Diskon 20% + Free Tax (2 Jam) @break
                                                    @case('Godlike') Diskon 25% + Free Tax (3 Jam) @break
                                                    @default Spesial Admin/Mod
                                                @endswitch
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Benefit 2 (Rank Up) --}}
                                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-white border border-gray-100 hover:border-gray-200 hover:shadow-sm transition-all">
                                        <div class="p-2.5 bg-gray-50 rounded-xl border border-gray-100">
                                            <img src="{{ asset('iconbenefits/DiscountCard.png') }}" class="w-6 h-6 opacity-80">
                                        </div>
                                        <div>
                                            <p class="text-[10px] {{ $textColor }} font-bold uppercase tracking-wider mb-1">Hadiah Level Up</p>
                                            <p class="text-sm text-gray-800 font-bold leading-snug">
                                                @switch($rankName)
                                                    @case('Bronze') 2x Kupon Diskon 5% @break
                                                    @case('Silver') 2x Kupon Diskon 5% @break
                                                    @case('Gold') 3x Kupon Diskon 10% @break
                                                    @case('Diamond') 2x Kupon 15% (PERMANEN) @break
                                                    @case('Master') 2x Kupon 20% (PERMANEN) @break
                                                    @case('Godlike') 3x Kupon 25% (PERMANEN) @break
                                                    @default Kupon Eksklusif
                                                @endswitch
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Button Action --}}
                                    <div class="relative z-10 mt-8 pt-6 border-t border-gray-100">
                                        @if($isLocked)
                                            <div class="w-full py-3 bg-gray-50 text-gray-400 text-xs font-bold uppercase tracking-[0.15em] rounded-xl text-center border border-gray-200 border-dashed">
                                                Belum Terbuka
                                            </div>
                                        @elseif($isClaimed)
                                            <div class="w-full py-3 bg-emerald-50 text-emerald-600 text-xs font-bold uppercase tracking-[0.15em] rounded-xl border border-emerald-100 text-center flex items-center justify-center gap-2 shadow-sm">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                Reward Diklaim
                                            </div>
                                        @else
                                            {{-- Button Klaim First Time Reward --}}
                                            <button onclick="claimReward('first_time', '{{ $rankName }}')" class="btn-shimmer w-full py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white hover:shadow-indigo-200 text-xs font-black uppercase tracking-[0.15em] rounded-xl transition-all shadow-lg active:scale-95 hover:scale-[1.02]">
                                                Klaim Reward
                                            </button>
                                        @endif
                                    </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- End Marker --}}
            <div class="flex justify-center mt-12 fade-in-up delay-500">
                <div class="px-6 py-2 bg-white rounded-full border border-gray-200 text-gray-400 text-xs font-bold uppercase tracking-widest shadow-sm">
                    To Be Continued...
                </div>
            </div>

        </div>
    </div>

    {{-- SCRIPTS FOR CLAIM & ANIMATION --}}
    <script>
        // Daily Reward Countdown
        document.addEventListener('DOMContentLoaded', function() {
            const countdownEl = document.getElementById('daily-countdown');
            if (countdownEl) {
                const updateTimer = () => {
                    const now = new Date();
                    const tomorrow = new Date(now);
                    tomorrow.setDate(tomorrow.getDate() + 1);
                    tomorrow.setHours(0, 0, 0, 0);

                    const diff = tomorrow - now;
                    const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)).toString().padStart(2, '0');
                    const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60)).toString().padStart(2, '0');
                    const s = Math.floor((diff % (1000 * 60)) / 1000).toString().padStart(2, '0');

                    countdownEl.innerText = `Reset: ${h}:${m}:${s}`;
                };
                updateTimer();
                setInterval(updateTimer, 1000);
            }
        });

        function claimReward(type, rank = null) {
            Swal.fire({
                title: 'Klaim Hadiah?',
                text: "Kamu akan mengambil reward rank ini!",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5', // Indigo 600
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Ya, Klaim Sekarang!',
                cancelButtonText: 'Batal',
                background: '#fff',
                color: '#1f2937'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Tampilkan Loading
                    Swal.fire({
                        title: 'Memproses...',
                        html: 'Sedang menghubungi server...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Kirim Request ke Server
                    fetch('{{ route("rank.claim") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ type: type, rank: rank })
                    })
                    .then(async response => {
                        const contentType = response.headers.get("content-type");
                        const isJson = contentType && contentType.includes("application/json");

                        // Cek jika response bukan JSON (biasanya error server / auth)
                        if (!isJson) {
                            const text = await response.text();
                            console.error("Server Error Response:", text);

                            // Cek indikasi sesi habis (redirect ke login) atau error umum
                            if (response.status === 419 || (response.redirected && response.url.includes('login'))) {
                                throw new Error("Sesi telah berakhir (419). Silakan refresh halaman.");
                            }

                            // Coba ambil pesan error spesifik dari Laravel (Exception Message)
                            let errorMsg = 'Terjadi kesalahan pada server.';
                            const exceptionMatch = text.match(/class="exception_message"[^>]*>(.*?)<\/span>/i) || text.match(/<title>(.*?)<\/title>/i);

                            if (exceptionMatch && exceptionMatch[1]) {
                                errorMsg = exceptionMatch[1].replace('Laravel', '').trim();
                            }

                            throw new Error(`Gagal (${response.status}): ${errorMsg}. Cek Console Browser.`);
                        }

                        const data = await response.json();
                        if (!response.ok) {
                            throw new Error(data.message || 'Gagal mengklaim reward.');
                        }
                        return data;
                    })
                    .then(data => {
                        if (data.status === 'error') {
                            throw new Error(data.message || 'Gagal mengklaim reward.');
                        }

                        // Tembakkan Confetti
                        fireConfetti();

                        // Tampilkan Pesan Sukses
                        Swal.fire({
                            title: 'Berhasil!',
                            text: data.message || 'Reward telah ditambahkan ke inventaris kamu.',
                            icon: 'success',
                            confirmButtonColor: '#4f46e5',
                            timer: 3000,
                            timerProgressBar: true
                        }).then(() => {
                            location.reload(); // Reload halaman untuk update status tombol
                        });
                    })
                    .catch(error => {
                        console.error(error);
                        Swal.fire({
                            title: 'Gagal!',
                            text: error.message || 'Terjadi kesalahan saat mengklaim reward.',
                            icon: 'error',
                            confirmButtonColor: '#ef4444'
                        });
                    });
                }
            })
        }

        // Fungsi Confetti
        function fireConfetti() {
            var duration = 3 * 1000;
            var animationEnd = Date.now() + duration;
            var defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 9999 };

            function randomInOut(min, max) {
                return Math.random() * (max - min) + min;
            }

            var interval = setInterval(function() {
                var timeLeft = animationEnd - Date.now();

                if (timeLeft <= 0) {
                    return clearInterval(interval);
                }

                var particleCount = 50 * (timeLeft / duration);

                // Confetti dari kiri & kanan
                confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInOut(0.1, 0.3), y: Math.random() - 0.2 } }));
                confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInOut(0.7, 0.9), y: Math.random() - 0.2 } }));
            }, 250);
        }
    </script>
</x-app-layout>
