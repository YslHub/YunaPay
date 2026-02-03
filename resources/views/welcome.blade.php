<x-app-layout>

    {{-- ================================================== --}}
    {{-- STYLE: GABUNGAN FITUR LAMA & BARU --}}
    {{-- ================================================== --}}
    <style>
        .font-sans { font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; }

        /* --- 1. FITUR LAMA: ANIMASI BACKGROUND & HUJAN --- */
        @keyframes slideMove {
            0% { transform: scale(1.1) translateX(3%); }
            100% { transform: scale(1.1) translateX(-3%); }
        }
        .animate-bg-slide { animation: slideMove 15s ease-in-out infinite alternate; }

        @keyframes fall {
            0% { transform: translateY(-50px) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(100vh) rotate(360deg); opacity: 0; }
        }
        .currency-drop {
            position: absolute; top: -50px; animation: fall linear infinite; z-index: 5;
            opacity: 0; pointer-events: none; user-select: none; display: flex; align-items: center; justify-content: center;
        }
        .currency-drop img { width: 100%; height: 100%; object-fit: contain; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1)); }

        /* --- 2. FITUR LAMA: BORDER BERGERAK (POPULAR GAMES) --- */
        @keyframes spin-glow { 0% { --gradient-angle: 0deg; } 100% { --gradient-angle: 360deg; } }
        {{ '@' }}property --gradient-angle { syntax: "<angle>"; initial-value: 0deg; inherits: false; }

        .card-glow { position: relative; z-index: 10; border-radius: 1rem; background: white; }
        .card-glow::before {
            content: ""; position: absolute; inset: -3px; border-radius: 1.2rem;
            background: conic-gradient(from var(--gradient-angle), transparent 50%, var(--rank-color), transparent 90%);
            z-index: -1; opacity: 0; transition: opacity 0.3s ease-in-out; animation: spin-glow 3s linear infinite;
        }
        .card-glow:hover::before { opacity: 1; }
        .card-glow::after { content: ""; position: absolute; inset: 0; border-radius: 1rem; background: white; z-index: -1; }

        /* --- 3. FITUR BARU: 3D LEADERBOARD & EFEK --- */
        .perspective-container { perspective: 1000px; }

        .card-3d-wrapper {
            transform-style: preserve-3d;
            transition: transform 0.5s cubic-bezier(0.23, 1, 0.32, 1), box-shadow 0.5s;
        }
        .card-3d-wrapper:hover {
            transform: rotateX(5deg) rotateY(0deg) translateY(-15px) scale(1.02);
            box-shadow: 0 20px 40px -5px rgba(0,0,0,0.4), 0 0 20px rgba(114, 137, 218, 0.3);
            z-index: 20;
        }

        /* Elemen Pop Out (Efek Keluar Layar) */
        .pop-out-header { transform: translateZ(60px); }
        .pop-out-content { transform: translateZ(40px); transition: transform 0.4s ease; }

        /* Efek Kilatan (Shine) */
        .shine-overflow { overflow: hidden; position: relative; }
        .shine-effect::after {
            content: ''; position: absolute; top: 0; left: -150%; width: 100%; height: 100%;
            background: linear-gradient(to right, transparent, rgba(255,255,255,0.15) 50%, transparent);
            transform: skewX(-25deg); transition: 0.7s; pointer-events: none;
        }
        .card-3d-wrapper:hover .shine-effect::after { left: 150%; transition: 0.7s ease-in-out; }

        /* Animasi Tambahan */
        @keyframes float { 0%, 100% { transform: translateY(0) translateZ(40px); } 50% { transform: translateY(-10px) translateZ(40px); } }
        .animate-float-3d { animation: float 4s ease-in-out infinite; }

        @keyframes textShine { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        .text-shimmer { background-size: 200% auto; animation: textShine 3s linear infinite; }

        .animate-fade-in { animation: fadeIn 0.6s ease-out forwards; opacity: 0; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        /* Scrollbar */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.05); }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #4b5563; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #7289da; }
    </style>

    {{-- ================================================== --}}
    {{-- 1. HERO SECTION (UPDATED: STICKY SEARCH) --}}
    {{-- ================================================== --}}
    {{-- Perbaikan: Memisahkan BG dan Konten agar Sticky berfungsi dengan baik --}}

    <div class="relative mb-6 h-[350px] mx-4 sm:mx-6 lg:mx-8 mt-6">

        <div class="absolute inset-0 rounded-[2rem] overflow-hidden shadow-2xl z-0">
            <img src="{{ asset('imgweb/BG-HEADER.png') }}" class="w-full h-full object-cover opacity-50 animate-bg-slide">
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent"></div>
        </div>

        <div class="relative max-w-7xl mx-auto py-20 px-4 flex flex-col items-center text-center h-full justify-center z-10">
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-4 drop-shadow-lg font-sans">
                Top Up & Akun <span class="text-orange-500">Termurah</span>
            </h1>
            <p class="mt-2 max-w-2xl text-lg text-gray-200 drop-shadow-md font-sans">
                Platform marketplace game terpercaya. Aman, Cepat, dan Legal 100%.
            </p>

            <div class="mt-8 w-full max-w-lg sticky top-6 z-50 transition-all duration-300" id="sticky-search-container">
                <div class="relative group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-orange-600 to-purple-600 rounded-full blur opacity-25 group-hover:opacity-75 transition duration-1000 group-hover:duration-200"></div>

                    <input type="text" id="gameSearch" placeholder="Cari game favoritmu..."
                           class="relative w-full pl-12 pr-4 py-4 rounded-full border-none focus:ring-4 focus:ring-orange-500/50 bg-[#1e1e2d]/90 backdrop-blur-xl text-white placeholder-gray-400 shadow-2xl text-lg transition-all font-sans border border-white/10">

                    <svg class="w-6 h-6 text-gray-400 absolute left-4 top-1/2 transform -translate-y-1/2 z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    {{-- ================================================== --}}
    {{-- 2. NAVIGATION BAR --}}
    {{-- ================================================== --}}
    <div class="max-w-4xl mx-auto px-4 -mt-14 relative z-30 mb-12 pointer-events-none">
        <div class="bg-white/80 backdrop-blur-lg rounded-full shadow-xl border border-white/40 p-2 flex justify-center items-center gap-2 sm:gap-6 overflow-x-auto pointer-events-auto">
            <button onclick="scrollToSection('popular-section')" class="flex items-center gap-2 px-6 py-3 rounded-full font-bold text-gray-700 hover:bg-orange-50 hover:text-orange-600 transition whitespace-nowrap font-sans">
                <span class="text-xl">🔥</span> Populer
            </button>
            <button onclick="scrollToSection('all-games-section')" class="flex items-center gap-2 px-6 py-3 rounded-full font-bold text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition whitespace-nowrap font-sans">
                <span class="text-xl">🎮</span> Semua Game
            </button>
            <button onclick="scrollToSection('leaderboard')" class="flex items-center gap-2 px-6 py-3 rounded-full font-bold text-gray-700 hover:bg-yellow-50 hover:text-yellow-600 transition whitespace-nowrap font-sans">
                <span class="text-xl">🏆</span> Leaderboard
            </button>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 space-y-20">

        {{-- ================================================== --}}
        {{-- 3. SECTION POPULER (TETAP PAKAI FITUR LAMA) --}}
        {{-- ================================================== --}}
        <section id="popular-section" class="relative rounded-[2.5rem] overflow-hidden shadow-xl border border-gray-200 scroll-mt-28 bg-white">
            {{-- Container Background Hujan --}}
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
                <div id="currency-rain-container" class="absolute inset-0 w-full h-full"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-white/60 to-white/95 backdrop-blur-[1px]"></div>
            </div>

            <div class="relative z-10 p-8 md:p-10">
                <div class="flex items-center gap-3 mb-8">
                    <div class="p-2 bg-orange-500 rounded-lg text-white shadow-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-extrabold text-gray-800 font-sans">Sedang Populer</h2>
                        <p class="text-sm text-gray-600 font-medium font-sans">Paling banyak dicari minggu ini</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                    @foreach($popularGames->take(6) as $game)
                        @php
                            $rankColor = match($loop->iteration) { 1 => '#FFD700', 2 => '#C0C0C0', 3 => '#CD7F32', default => 'transparent' };
                            $badgeColor = match($loop->iteration) { 1 => 'bg-yellow-400', 2 => 'bg-gray-400', 3 => 'bg-orange-400', default => 'bg-blue-500' };
                        @endphp

                        {{-- CLASS card-glow DIPERTAHANKAN --}}
                        <a href="{{ route('game.detail', $game->slug) }}" wire:navigate class="card-glow group block" style="--rank-color: {{ $rankColor }};">
                            <div class="relative rounded-2xl overflow-hidden h-full border border-gray-100 shadow-sm group-hover:shadow-none transition">
                                <div class="absolute top-0 left-0 {{ $badgeColor }} text-white text-[10px] font-bold px-3 py-1 rounded-br-xl z-20 shadow-md font-sans">#{{ $loop->iteration }}</div>
                                <div class="aspect-[3/4] overflow-hidden relative bg-gray-200">
                                    <img src="{{ asset($game->thumbnail) }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-transparent to-transparent opacity-60 group-hover:opacity-40 transition"></div>
                                    <div class="absolute bottom-0 left-0 w-full p-3 text-white z-20">
                                        <h3 class="font-bold text-sm truncate mb-1 drop-shadow-md font-sans">{{ $game->name }}</h3>
                                        <div class="flex items-center gap-1 text-[10px] text-white/90 font-medium bg-white/20 backdrop-blur-md px-2 py-0.5 rounded-full w-max border border-white/10 font-sans">
                                            {{ number_format($game->total_sold ?? 0) }} Terjual
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ================================================== --}}
        {{-- 4. SECTION SEMUA GAME (TETAP SAMA) --}}
        {{-- ================================================== --}}
        <section id="all-games-section" class="scroll-mt-32">
            <div class="flex items-center justify-between mb-8 border-b border-gray-200 pb-4">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 font-sans">Semua Game</h2>
                        <p class="text-sm text-gray-500 font-sans">Pilih game kesukaanmu</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4" id="gameGrid">
                @foreach($allGames as $game)
                    <a href="{{ route('game.detail', $game->slug) }}" wire:navigate class="game-card group bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md hover:border-blue-400 transition overflow-hidden flex flex-col relative">
                        <div class="aspect-square overflow-hidden relative bg-gray-100">
                            <img src="{{ asset($game->thumbnail) }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                        </div>
                        <div class="p-3 text-center bg-white relative z-10">
                            <h3 class="font-bold text-gray-800 text-sm truncate group-hover:text-blue-600 transition font-sans">{{ $game->name }}</h3>
                            <div class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 bg-gray-50 rounded-full border border-gray-100 font-sans">
                                <span class="text-xs text-gray-400">📦</span>
                                <p class="text-xs text-gray-600 font-bold">
                                    {{ number_format($game->products_count ?? 0) }} Produk
                                </p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div id="noGamesFound" class="hidden text-center py-12">
                <div class="text-4xl mb-2 opacity-30">🎮</div>
                <p class="text-gray-500 font-sans">Game tidak ditemukan.</p>
            </div>
        </section>

        {{-- ================================================== --}}
        {{-- 5. SECTION LEADERBOARD (UPDATED: 3D HOLOGRAPHIC) --}}
        {{-- ================================================== --}}
        <section id="leaderboard" class="py-20 relative overflow-hidden font-sans rounded-[2.5rem] bg-[#0f0f13] border-t border-white/5">

            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
                <div id="leaderboard-rain-container" class="absolute inset-0 w-full h-full"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-[#0f0f13]/80 via-[#0f0f13]/90 to-[#0f0f13]"></div>
            </div>

            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full pointer-events-none z-0">
                <div class="absolute top-10 left-10 w-96 h-96 bg-[#7289da]/10 rounded-full blur-[150px]"></div>
                <div class="absolute bottom-10 right-10 w-96 h-96 bg-purple-600/10 rounded-full blur-[150px]"></div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 perspective-container">

                <div class="flex flex-col md:flex-row justify-between items-center mb-16 gap-6 transform-style-preserve-3d">
                    <div class="text-center md:text-left">
                        <div class="flex items-center justify-center md:justify-start gap-3 mb-2">
                            <img src="{{ asset('iconleaderboard/GlobalLeaderboard.png') }}" class="w-10 h-10 animate-bounce">
                            <h2 class="text-4xl md:text-5xl font-black text-white tracking-tighter italic">
                                HALL OF <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#7289da] via-[#00b0f4] to-[#7289da] text-shimmer">FAME</span>
                            </h2>
                        </div>
                        <p class="text-gray-400 text-sm ml-14 font-medium tracking-wide">Panggung Kehormatan Para Legenda YunaPay</p>
                    </div>

                    {{-- TOMBOL FILTER --}}
                    <div class="bg-[#1e1e2d]/60 backdrop-blur-md p-1.5 rounded-2xl border border-white/10 flex shadow-2xl">
                        <button onclick="loadLeaderboard('weekly', this)" class="lb-btn active px-6 py-2.5 rounded-xl text-xs font-bold transition-all bg-gradient-to-r from-[#7289da] to-[#5b6eae] text-white shadow-lg transform hover:scale-105">WEEKLY</button>
                        <button onclick="loadLeaderboard('monthly', this)" class="lb-btn px-6 py-2.5 rounded-xl text-xs font-bold transition-all text-gray-400 hover:text-white hover:bg-white/5">MONTHLY</button>
                        <button onclick="loadLeaderboard('all', this)" class="lb-btn px-6 py-2.5 rounded-xl text-xs font-bold transition-all text-gray-400 hover:text-white hover:bg-white/5">ALL TIME</button>
                    </div>
                </div>

                <div id="leaderboard-content" class="min-h-[400px] transition-all duration-300">
                     <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 animate-fade-in">
                        <x-leaderboard-podium :users="$topIncome" title="Top Income" icon="iconleaderboard/leaderboardincome.png" valueField="total_income" :formatMoney="true" />
                        <x-leaderboard-podium :users="$topSpender" title="Top Spender" icon="iconleaderboard/leaderboardspend.png" valueField="total_spent" :formatMoney="true" />
                        <x-leaderboard-podium :users="$topSold" title="Top Item Sold" icon="iconleaderboard/leaderboardsold.png" valueField="total_sold" :formatMoney="false" />
                        <x-leaderboard-podium :users="$topLevels" title="Top Level" icon="iconleaderboard/leaderboardlevels.png" valueField="rank_points" :formatMoney="false" />
                    </div>
                </div>
            </div>
        </section>

    </div>

   {{-- ================================================== --}}
    {{-- 5. FOOTER (WAVE DESIGN + ICONS) --}}
    {{-- ================================================== --}}
    <div class="relative mt-32">
        <footer class="bg-[#0f0f13] pt-12 pb-16 font-sans relative z-10 w-full">
            <div class="px-6 md:px-12 w-full">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-16">

                    <div class="col-span-1">
                        <div class="flex items-center gap-3 mb-6">
                            <img src="{{ asset('iconsweb/Logo.png') }}" class="w-12 h-12 object-contain drop-shadow-[0_0_15px_rgba(255,165,0,0.6)]">
                            <span class="text-2xl font-black text-white tracking-tight">Yuna<span class="text-[#FF9F0A]">Pay</span></span>
                        </div>
                        <p class="text-gray-400 text-sm leading-relaxed mb-8">
                            Marketplace Top Up & Akun Game termurah dan terpercaya dengan sistem otomatis 24 Jam. Upgrade pengalaman gaming-mu sekarang!
                        </p>
                        <div class="flex gap-3">
                            <img src="{{ asset('badges/trusted.png') }}" class="h-10 opacity-80 hover:opacity-100 transition hover:scale-110" title="Trusted">
                            <img src="{{ asset('badges/super.png') }}" class="h-10 opacity-80 hover:opacity-100 transition hover:scale-110" title="Super Seller">
                        </div>
                    </div>

                  <div>
                    <h4 class="text-white font-bold text-lg mb-6 flex items-center gap-2">
                        <span class="w-1 h-6 bg-[#FF9F0A] rounded-full"></span> Menu
                    </h4>
                    <ul class="space-y-4">
                        <li>
                            <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-3 text-gray-400 hover:text-white transition group">
                                <img src="{{ asset('IconNavigasi/home.png') }}" class="w-5 h-5 opacity-60 group-hover:opacity-100 transition">
                                <span class="text-sm font-medium">Beranda</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ url('/#all-games-section') }}" wire:navigate class="flex items-center gap-3 text-gray-400 hover:text-white transition group">
                                <img src="{{ asset('badges/game.png') }}" class="w-5 h-5 opacity-60 group-hover:opacity-100 transition grayscale group-hover:grayscale-0">
                                <span class="text-sm font-medium">Semua Game</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ url('/#leaderboard') }}" wire:navigate class="flex items-center gap-3 text-gray-400 hover:text-white transition group">
                                <img src="{{ asset('iconleaderboard/GlobalLeaderboard.png') }}" class="w-5 h-5 opacity-60 group-hover:opacity-100 transition">
                                <span class="text-sm font-medium">Leaderboard</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold text-lg mb-6 flex items-center gap-2">
                        <span class="w-1 h-6 bg-[#7289da] rounded-full"></span> Bantuan
                    </h4>
                    <ul class="space-y-4">
                        <li>
                            {{-- Ganti nomor 628xx dengan nomor admin Anda --}}
                            <a href="#" class="flex items-center gap-3 text-gray-400 hover:text-white transition group">
                                <img src="{{ asset('iconsweb/customerservice.png') }}" class="w-5 h-5 opacity-60 group-hover:opacity-100 transition">
                                <span class="text-sm font-medium">Hubungi Kami</span>
                            </a>
                        </li>

                        <li>
                            {{-- Pastikan route 'chat.index' ada di web.php Anda --}}
                            <a href="{{ route('chat.index') }}" wire:navigate class="flex items-center gap-3 text-gray-400 hover:text-white transition group">
                                <img src="{{ asset('IconNavigasi/Chat.png') }}" class="w-5 h-5 opacity-60 group-hover:opacity-100 transition">
                                <span class="text-sm font-medium">Live Chat</span>
                            </a>
                        </li>
                    </ul>
                </div>

                    <div>
                        <h4 class="text-white font-bold text-lg mb-8 flex items-center gap-3">
                            <span class="w-1.5 h-8 bg-purple-500 rounded-full"></span> Informasi
                        </h4>
                        <div class="text-sm text-gray-400 space-y-3">
                            <p>&copy; {{ date('Y') }} YunaPay Group.</p>
                            <p>All rights reserved.</p>
                            <p class="text-xs text-gray-600 mt-6 pt-6 border-t border-white/5">Made with ❤️ for Gamers.</p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    {{-- ================================================== --}}
    {{-- SCRIPT: DIPERBAIKI UNTUK LIVEWIRE 3 --}}
    {{-- ================================================== --}}
    <script>
        // 1. Variabel Global untuk menyimpan interval agar bisa dibersihkan
        window.rainIntervals = window.rainIntervals || [];

        // 2. Fungsi Utama Init Hujan
        function startRainSystem() {
            // Bersihkan hujan lama sebelum mulai baru (Penting untuk SPA)
            clearRainSystem();

            // Jalankan di dua container jika elemennya ada
            if (document.getElementById('currency-rain-container')) {
                initRain('currency-rain-container');
            }
            if (document.getElementById('leaderboard-rain-container')) {
                initRain('leaderboard-rain-container');
            }
        }

        // 3. Fungsi Bersihkan (Stop Hujan)
        function clearRainSystem() {
            // Stop semua interval berjalan
            window.rainIntervals.forEach(clearInterval);
            window.rainIntervals = [];

            // Hapus elemen drop yang tersisa di DOM agar tidak menumpuk
            document.querySelectorAll('.currency-drop').forEach(el => el.remove());
        }

        // 4. Logika Pembuatan Tetesan
        function initRain(containerId) {
            const container = document.getElementById(containerId);
            if(!container) return;

            const gameIcons = [
                "{{ asset('icons/DIAMONDS.png') }}",
                "{{ asset('icons/VP.png') }}",
                "{{ asset('icons/UC.png') }}",
                "{{ asset('icons/ROBUX.png') }}",
                "{{ asset('icons/Polychrome.png') }}",
                "{{ asset('icons/lunite.png') }}"
            ];

            function createDrop() {
                // Cek lagi apakah container masih ada di DOM (takut user pindah page saat interval jalan)
                const currentContainer = document.getElementById(containerId);
                if(!currentContainer) return;

                const el = document.createElement('div');
                el.classList.add('currency-drop');

                if (gameIcons.length > 0) {
                    const img = document.createElement('img');
                    img.src = gameIcons[Math.floor(Math.random() * gameIcons.length)];
                    el.appendChild(img);

                    const size = Math.random() * 25 + 20;
                    el.style.width = size + 'px';
                    el.style.height = size + 'px';
                    el.style.left = Math.random() * 100 + '%';
                    el.style.animationDuration = Math.random() * 5 + 3 + 's';

                    currentContainer.appendChild(el);

                    // Hapus elemen setelah animasi selesai (8 detik)
                    setTimeout(() => { el.remove(); }, 8000);
                }
            }

            // Simpan ID interval ke variabel global
            const intervalId = setInterval(createDrop, 400);
            window.rainIntervals.push(intervalId);
        }

        // 5. Fungsi Scroll & Search
        function scrollToSection(id) {
            const element = document.getElementById(id);
            if (element) element.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Setup Search Logic
        function setupSearch() {
            const searchInput = document.getElementById('gameSearch');
            const gameGridSection = document.getElementById('all-games-section');

            if(searchInput) {
                // Hapus listener lama jika ada (opsional, tapi aman)
                const newInput = searchInput.cloneNode(true);
                searchInput.parentNode.replaceChild(newInput, searchInput);

                newInput.addEventListener('keyup', function() {
                    let filter = this.value.toLowerCase();
                    let cards = document.querySelectorAll('.game-card');
                    let found = false;

                    cards.forEach(card => {
                        let title = card.querySelector('h3').innerText.toLowerCase();
                        if (title.includes(filter)) {
                            card.style.display = "";
                            found = true;
                        } else {
                            card.style.display = "none";
                        }
                    });

                    const noFoundEl = document.getElementById('noGamesFound');
                    if(noFoundEl) noFoundEl.classList.toggle('hidden', found);

                    if(filter.length > 0 && gameGridSection) {
                        const rect = gameGridSection.getBoundingClientRect();
                        if(rect.top > window.innerHeight) {
                            scrollToSection('all-games-section');
                        }
                    }
                });
            }
        }

        // 6. AJAX Leaderboard
        window.loadLeaderboard = function(period, btn) {
            document.querySelectorAll('.lb-btn').forEach(b => {
                b.className = "lb-btn px-6 py-2.5 rounded-xl text-xs font-bold transition-all text-gray-400 hover:text-white hover:bg-white/5";
            });
            btn.className = "lb-btn active px-6 py-2.5 rounded-xl text-xs font-bold transition-all bg-gradient-to-r from-[#7289da] to-[#5b6eae] text-white shadow-lg transform hover:scale-105";

            const container = document.getElementById('leaderboard-content');
            if(!container) return;

            container.style.opacity = '0';
            container.style.transform = 'translateY(10px)';

            fetch(`/?period=${period}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(response => response.text())
            .then(html => {
                setTimeout(() => {
                    container.innerHTML = html;
                    container.style.opacity = '1';
                    container.style.transform = 'translateY(0)';
                }, 300);
            })
            .catch(err => { console.error('Error:', err); container.style.opacity = '1'; });
        };

        // ==================================================
        // EKSEKUSI UTAMA (Handling Livewire Navigation)
        // ==================================================

        // Jalan saat halaman pertama kali dimuat (Hard Refresh)
        startRainSystem();
        setupSearch();

        // Jalan setiap kali Livewire selesai navigasi (SPA Navigation)
        document.addEventListener("livewire:navigated", () => {
            startRainSystem();
            setupSearch();

            // Auto scroll jika ada hash di URL (misal #leaderboard)
            if(window.location.hash) {
                const id = window.location.hash.substring(1);
                scrollToSection(id);
            }
        });

        // Bersihkan interval saat mulai navigasi ke halaman lain
        document.addEventListener("livewire:navigating", () => {
            clearRainSystem();
        });

    </script>
</x-app-layout>
