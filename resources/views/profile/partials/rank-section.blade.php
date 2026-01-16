<div class="space-y-6">
    {{-- CSS KHUSUS BAGIAN INI --}}
    <style>
        /* Animasi Teks Berkilau (Shine) */
        @keyframes shineMove {
            0% { background-position: 0% 50%; }
            100% { background-position: 200% 50%; }
        }
        .shining-text {
            background-size: 200% auto;
            color: transparent;
            -webkit-background-clip: text;
            background-clip: text;
            animation: shineMove 3s linear infinite;
            font-weight: 800;
        }

        /* Animasi Border Bergerak */
        @keyframes borderRotate {
            0% { background-position: 0% 50%; }
            100% { background-position: 200% 50%; }
        }

        /* Utility Scrollbar Hide */
        .hide-scroll::-webkit-scrollbar { display: none; }
        .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }

        /* Efek Glow Card Utama */
        .rank-glow {
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.1);
            transition: all 0.3s ease;
        }
        .rank-glow:hover {
            box-shadow: 0 0 30px rgba(99, 102, 241, 0.3);
            transform: translateY(-2px);
        }
    </style>

    {{-- A. LOGIKA PHP UTAMA --}}
    @php
        use App\Helpers\RankHelper;

        // 1. Ambil Data Rank User Saat Ini
        $currentRank = RankHelper::getRank($user);
        $rankName = $currentRank['name'];

        // 2. Helper Function untuk Gradient Warna Rank (Text & Border)
        function getRankGradient($rName) {
            $gradients = [
                'Bronze' => 'linear-gradient(90deg, #78350f, #b45309, #d97706, #b45309, #78350f)',
                'Silver' => 'linear-gradient(90deg, #6b7280, #9ca3af, #f3f4f6, #9ca3af, #6b7280)',
                'Gold' => 'linear-gradient(90deg, #854d0e, #ca8a04, #facc15, #ca8a04, #854d0e)',
                'Diamond' => 'linear-gradient(90deg, #155e75, #0891b2, #67e8f9, #0891b2, #155e75)',
                'Master' => 'linear-gradient(90deg, #581c87, #9333ea, #d8b4fe, #9333ea, #581c87)',
                'Godlike' => 'linear-gradient(90deg, #7f1d1d, #dc2626, #fca5a5, #dc2626, #7f1d1d)',
                'Honored One' => 'linear-gradient(90deg, #312e81, #4f46e5, #c7d2fe, #4f46e5, #312e81)',
                'Trusted One' => 'linear-gradient(90deg, #ff0000, #ffa500, #ffff00, #008000, #0000ff, #4b0082, #ee82ee, #ff0000)', // Warna Warni
            ];
            return $gradients[$rName] ?? '';
        }

        $currentRankGradient = getRankGradient($rankName);
        $currentRankClass = ($rankName == 'Bronze') ? 'text-orange-700 font-extrabold' : 'shining-text';
        $currentRankStyle = ($rankName == 'Bronze') ? '' : "background-image: $currentRankGradient;";

        // 3. Logika XP & Leveling
        $isSpecialRole = ($user->role === 'admin' || $user->role === 'moderator');
        $isMaxLevel = $user->level >= 50;
        $isMax = ($isSpecialRole || $isMaxLevel);

        if (!$isMax) {
            $targetXp = RankHelper::getXpRequired($user->level);
            $targetXp = $targetXp > 0 ? $targetXp : 100;
            $xpPercent = min(100, ($user->xp / $targetXp) * 100);

            // Cari Next Rank
            $nextUser = clone $user;
            $nextRank = null;
            for ($i = 1; $i <= 50; $i++) {
                $nextUser->level = $user->level + $i;
                $tempRank = RankHelper::getRank($nextUser);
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

    {{-- B. CARD STATUS RANK SAAT INI --}}
    <div class="bg-[#1e293b] rounded-2xl shadow-xl border border-gray-700 p-6 relative overflow-hidden rank-glow group">
        {{-- Background Glow --}}
        <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-indigo-500 rounded-full blur-[80px] opacity-20 group-hover:opacity-30 transition duration-700"></div>

        <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2 border-b border-gray-700 pb-2 relative z-10">
            <span>👑</span> Status Rank
        </h3>

        <div class="flex flex-col items-center relative z-10">
            {{-- Icon Rank (Sudah dihapus background lingkarannya sesuai request) --}}
            <div class="w-32 h-32 mb-4 transition transform hover:scale-110 duration-500 relative filter drop-shadow-lg">
                <img src="{{ $currentRank['icon'] }}" alt="{{ $rankName }}" class="w-full h-full object-contain relative z-10">
            </div>

            {{-- Nama Rank (Animasi) --}}
            <h2 class="text-3xl mb-1 tracking-widest uppercase {{ $currentRankClass }}" style="{{ $currentRankStyle }}">
                {{ $rankName }}
            </h2>

            {{-- Label Level --}}
            <div class="mb-5">
                <span class="text-xs font-bold text-gray-300 bg-gray-800 border border-gray-600 px-3 py-1 rounded-full shadow-sm">
                    LEVEL <span class="text-indigo-400">{{ $isMax && !$isMaxLevel ? 'SPECIAL' : ($isMaxLevel ? 'MAX' : $user->level) }}</span>
                </span>
            </div>

            {{-- Progress Bar XP --}}
            <div class="w-full relative">
                <div class="flex justify-between text-[10px] font-bold text-gray-400 mb-1 px-1">
                    @if($isMax)
                        <span>EXP LIMIT</span><span>∞</span>
                    @else
                        <span>XP PROGRESS</span><span>{{ number_format($user->xp) }} / {{ number_format($targetXp) }}</span>
                    @endif
                </div>

                <div class="w-full bg-gray-900 rounded-full h-3 mb-2 overflow-hidden border border-gray-700 relative shadow-inner">
                    @if($isMax)
                        {{-- Bar Max Level / Admin --}}
                        @if($user->role === 'admin')
                            <div class="bg-gradient-to-r from-purple-700 to-indigo-900 h-full rounded-full animate-pulse" style="width: 100%"></div>
                        @elseif($user->role === 'moderator')
                            <div class="bg-gradient-to-r from-red-500 via-yellow-500 to-blue-500 h-full rounded-full animate-pulse" style="width: 100%"></div>
                        @else
                            <div class="bg-gradient-to-r from-red-600 to-orange-600 h-full rounded-full animate-pulse shadow-[0_0_8px_rgba(220,38,38,0.8)]" style="width: 100%"></div>
                        @endif
                        <div class="absolute inset-0 bg-white/20 w-full h-full animate-pulse"></div>
                    @else
                        {{-- Bar Normal (Biru) --}}
                        <div class="bg-gradient-to-r from-blue-400 to-blue-600 h-full rounded-full transition-all duration-1000 ease-out relative" style="width: {{ $xpPercent }}%">
                            <div class="absolute top-0 right-0 bottom-0 w-[2px] bg-white shadow-[0_0_10px_white]"></div>
                        </div>
                    @endif
                </div>

                @if(!$isMax && $nextRank && $nextRank['name'] !== $currentRank['name'])
                    <div class="text-center text-[10px] text-gray-500 mt-2">
                        Selangkah lagi menuju <span class="font-bold text-gray-300">{{ $nextRank['name'] }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- C. CARD RANK JOURNEY (SLIDER DENGAN ANIMASI BORDER) --}}
    @php
        $ranks = [
            ['name' => 'Bronze',  'min_level' => 1,  'img' => 'ranks/Bronze.png'],
            ['name' => 'Silver',  'min_level' => 11, 'img' => 'ranks/Silver.png'],
            ['name' => 'Gold',    'min_level' => 21, 'img' => 'ranks/Gold.png'],
            ['name' => 'Diamond', 'min_level' => 31, 'img' => 'ranks/Diamond.png'],
            ['name' => 'Master',  'min_level' => 41, 'img' => 'ranks/Master.png'],
            ['name' => 'Godlike', 'min_level' => 50, 'img' => 'ranks/Godlike.png'],
        ];

        if($user->role == 'admin') {
            array_unshift($ranks, ['name' => 'Honored One', 'min_level' => 0, 'img' => 'ranks/HonoredOne.png']);
        } elseif($user->role == 'moderator') {
            array_unshift($ranks, ['name' => 'Trusted One', 'min_level' => 0, 'img' => 'ranks/TrustedOne.png']);
        }
    @endphp

    <div class="bg-[#1e293b] rounded-2xl shadow-xl border border-gray-700 p-6 relative">
        {{-- Header & Navigasi --}}
        <div class="flex justify-between items-center mb-4 border-b border-gray-700 pb-2">
            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                <span>🚀</span> Rank Journey
            </h3>

            {{-- Tombol Navigasi Geser --}}
            <div class="flex gap-2">
                <button onclick="document.getElementById('rank-slider').scrollBy({left: -160, behavior: 'smooth'})"
                        class="p-1.5 bg-gray-800 hover:bg-indigo-600 rounded-lg text-white transition border border-gray-600 shadow-md active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button onclick="document.getElementById('rank-slider').scrollBy({left: 160, behavior: 'smooth'})"
                        class="p-1.5 bg-gray-800 hover:bg-indigo-600 rounded-lg text-white transition border border-gray-600 shadow-md active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Container Slider --}}
        <div id="rank-slider" class="flex overflow-x-auto gap-4 pb-4 hide-scroll snap-x snap-mandatory scroll-smooth relative">

            @foreach($ranks as $rank)
                @php
                    $isCurrentRank = ($currentRank['name'] == $rank['name']);

                    // Logic Unlock
                    if ($isSpecialRole) {
                        $isUnlocked = true;
                    } else {
                        $isUnlocked = $user->level >= $rank['min_level'];
                    }

                    // Style Gradient
                    $itemGradient = getRankGradient($rank['name']);

                    // Class Text Animation
                    if ($rank['name'] == 'Bronze') {
                        $textClass = 'text-orange-600';
                        $textStyle = '';
                    } else {
                        $textClass = 'shining-text';
                        $textStyle = "background-image: $itemGradient;";
                    }

                    // Fallback Image
                    $rankImgUrl = file_exists(public_path($rank['img'])) ? asset($rank['img']) : asset('ranks/Bronze.png');
                @endphp

                <div class="snap-center shrink-0 w-32 relative group">
                    {{--
                        BACKGROUND BORDER ANIMATION (STROKE SHINY)
                        Hanya muncul jika unlocked. Jika locked pakai border abu biasa.
                    --}}
                    @if($isUnlocked)
                        <div class="absolute inset-0 rounded-xl blur-[1px]"
                             style="background: {{ $itemGradient }}; background-size: 200% 200%; animation: borderRotate 2s linear infinite;"></div>
                    @else
                        <div class="absolute inset-0 rounded-xl border border-gray-700 bg-gray-800"></div>
                    @endif

                    {{-- INNER CONTENT CARD --}}
                    <div class="relative bg-[#0f172a] rounded-[10px] m-[2px] p-3 flex flex-col items-center justify-center overflow-hidden transition-transform duration-300 group-hover:scale-95">

                        {{-- Glow Effect jika Current --}}
                        @if($isCurrentRank)
                            <div class="absolute inset-0 bg-indigo-500/10 blur-md animate-pulse"></div>
                        @endif

                        {{-- Gambar --}}
                        <img src="{{ $rankImgUrl }}" alt="{{ $rank['name'] }}"
                             class="w-14 h-14 object-contain mb-2 {{ !$isUnlocked ? 'grayscale opacity-30 group-hover:opacity-50' : 'drop-shadow-lg' }} transition-all">

                        {{-- Nama Rank (SHINY TEXT) --}}
                        <h4 class="text-[11px] font-bold mb-1 text-center w-full truncate {{ $isUnlocked ? $textClass : 'text-gray-500' }}"
                            style="{{ $isUnlocked ? $textStyle : '' }}">
                            {{ $rank['name'] }}
                        </h4>

                        {{-- Status Badge --}}
                        @if($isCurrentRank)
                            <span class="text-[8px] bg-indigo-600 text-white px-2 py-0.5 rounded-full font-bold shadow-sm z-10 animate-pulse">
                                CURRENT
                            </span>
                        @elseif($isUnlocked)
                            <span class="text-[8px] text-green-400 font-bold flex items-center gap-1 z-10">
                                ✓ Reached
                            </span>
                        @else
                            {{-- Logika Terkunci --}}
                            <div class="text-center w-full z-10">
                                <span class="text-[8px] text-red-400 font-bold bg-red-900/20 px-1.5 py-0.5 rounded border border-red-900/30">
                                    Lv. {{ $rank['min_level'] }}
                                </span>
                            </div>
                            <div class="absolute top-1 right-1 text-[10px] grayscale opacity-50">🔒</div>
                        @endif
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</div>
