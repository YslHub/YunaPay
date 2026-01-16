<x-app-layout>
    {{-- 1. STYLE CSS: ANIMASI SHINING TEXT --}}
    <style>
        @keyframes shineMove {
            0% { background-position: 0% 50%; }
            100% { background-position: 200% 50%; }
        }
        .shining-text {
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: shineMove 3s linear infinite;
            font-weight: 900;
        }
    </style>

    {{-- 2. LOGIKA PHP: STYLE RANK & NAVIGASI --}}
    @php
        $rankData = \App\Helpers\RankHelper::getRank($user);
        $rankName = $rankData['name'];

        // Default values
        $rankStyle = '';
        $isShining = false;

        // Logika Style Gradient
        if ($rankName == 'Silver') {
            $rankStyle = 'background-image: linear-gradient(90deg, #52525b, #a1a1aa, #52525b);';
            $isShining = true;
        } elseif ($rankName == 'Gold') {
            $rankStyle = 'background-image: linear-gradient(90deg, #b45309, #fbbf24, #b45309);';
            $isShining = true;
        } elseif ($rankName == 'Diamond') {
            $rankStyle = 'background-image: linear-gradient(90deg, #0e7490, #22d3ee, #0e7490);';
            $isShining = true;
        } elseif ($rankName == 'Master') {
            $rankStyle = 'background-image: linear-gradient(90deg, #581c87, #c084fc, #581c87); filter: drop-shadow(0 0 2px rgba(168,85,247,0.5));';
            $isShining = true;
        } elseif ($rankName == 'Godlike') {
            $rankStyle = 'background-image: linear-gradient(90deg, #7f1d1d, #f87171, #dc2626, #7f1d1d); filter: drop-shadow(0 0 3px rgba(220,38,38,0.7));';
            $isShining = true;
        } elseif ($rankName == 'Honored One') {
            $rankStyle = 'background-image: linear-gradient(90deg, #4c1d95, #e9d5ff, #4c1d95); filter: drop-shadow(0 0 3px rgba(139,92,246,0.8));';
            $isShining = true;
        } elseif ($rankName == 'Trusted One') {
            $rankStyle = 'background-image: linear-gradient(90deg, #ff0000, #ffa500, #ffff00, #008000, #0000ff, #4b0082, #ee82ee, #ff0000); animation-duration: 2s;';
            $isShining = true;
        }

        // Logika Back Button
        $previousPath = parse_url(url()->previous(), PHP_URL_PATH);
        $currentPath = parse_url(url()->current(), PHP_URL_PATH);
        $backLink = ($previousPath == $currentPath) ? route('home') : url()->previous();

        // [PERBAIKAN UTAMA DI SINI]
        // Mengambil badges langsung dari Model User (yang memanggil BadgeHelper)
        // Sebelumnya kode ini "$badges = $badges ?? [];" membuat badge kosong
        $badges = $user->badges ?? [];

        // Setup Shop Stats
        $shopStats = [
            'rating' => '0.0',
            'total_products' => 0,
            'total_sold' => 0,
            'total_buyers' => 0,
            'process_time' => '-',
        ];

        if ($user->shop) {
            $activeProductIds = $user->shop->products->pluck('id');
            $shopStats['rating'] = number_format(\App\Models\Review::whereIn('product_id', $activeProductIds)->avg('rating') ?? 0, 1);
            $shopStats['total_products'] = $activeProductIds->count();
            $shopStats['total_sold'] = \App\Models\Transaction::whereIn('product_id', $activeProductIds)->where('status', 'done')->sum('quantity');
            $shopStats['total_buyers'] = \App\Models\Transaction::whereIn('product_id', $activeProductIds)->where('status', 'done')->distinct('user_id')->count('user_id');
            $shopStats['process_time'] = $user->shop->stats['shipping_time'] ?? '± 10 Menit';
        }

        // Setup Products Query
        $products = collect();
        if ($user->shop) {
            $query = $user->shop->products()->with(['game', 'category']);

            if (request('category')) {
                $query->whereHas('category', function($q) {
                    $q->where('slug', request('category'));
                });
            }

            if (request('sort') == 'cheapest') {
                $query->orderBy('price', 'asc');
            } elseif (request('sort') == 'expensive') {
                $query->orderBy('price', 'desc');
            } else {
                $query->latest();
            }

            $products = $query->get();
        }
    @endphp

   {{-- HEADER BACKGROUND --}}
    <div class="relative bg-gray-900 h-56 md:h-72 w-full overflow-hidden group">
        <img src="{{ asset('imgweb/BG-HEADER.png') }}" class="absolute w-full h-full object-cover opacity-60 group-hover:scale-105 transition duration-1000" onerror="this.style.display='none'">
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-black/30"></div>
        <div class="absolute top-6 left-4 md:top-8 md:left-8 z-50">
            <a href="{{ $backLink }}" wire:navigate
               class="flex items-center gap-2 px-4 py-2 rounded-full bg-black/20 backdrop-blur-md border border-white/20 text-white text-sm font-bold hover:bg-white/20 transition shadow-lg group">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-24 relative z-10 pb-12" x-data="profilePage()">

        {{-- KARTU PROFIL UTAMA --}}
        <div class="bg-white rounded-2xl shadow-xl p-6 mb-8 border border-gray-100">
            <div class="flex flex-col md:flex-row items-center md:items-end gap-6">
                {{-- AVATAR --}}
                <div class="relative -mt-16 md:-mt-20 flex-shrink-0">
                    <div class="h-32 w-32 md:h-40 md:w-40 rounded-full p-1 bg-white shadow-lg">
                        <img class="w-full h-full rounded-full object-cover bg-gray-100"
                             src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('IconNavigasi/AccountIconNone.png') }}"
                             onerror="this.onerror=null;this.src='{{ asset('IconNavigasi/AccountIconNone.png') }}';"
                             alt="{{ $user->name }}">
                    </div>
                    <div class="absolute bottom-4 right-2 {{ $user->isOnline() ? 'bg-green-500' : 'bg-gray-400' }} border-4 border-white w-6 h-6 rounded-full shadow-sm" title="{{ $user->isOnline() ? 'Online' : 'Offline' }}"></div>
                </div>

                {{-- INFO USER --}}
                <div class="flex-1 text-center md:text-left w-full">
                    <div class="flex flex-col md:flex-row items-center md:items-end justify-between gap-4">
                        <div>
                            <h1 class="text-3xl font-black text-gray-900 leading-tight flex items-center justify-center md:justify-start gap-2">
                                {{ $user->name }}
                                @if($user->shop && $user->shop->is_verified)
                                     <svg class="w-6 h-6 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                @endif
                            </h1>

                            @if($user->shop)
                                <p class="text-sm font-bold text-gray-600 mt-1 flex items-center justify-center md:justify-start gap-1">
                                    <span class="text-gray-400 font-normal">Toko:</span> {{ $user->shop->name }}
                                </p>
                            @endif

                            {{-- RANK BADGE --}}
                            <div class="flex items-center justify-center md:justify-start gap-3 mt-2">
                                <div class="px-3 py-1 rounded-lg border bg-white {{ str_replace('bg-', 'border-', $rankData['bg']) }} text-sm font-bold uppercase tracking-wide flex items-center gap-1.5 shadow-sm">
                                   <img src="{{ $rankData['icon'] }}" class="w-5 h-5 object-contain">
                                   <span class="{{ $isShining ? 'shining-text' : $rankData['color'] }}" style="{{ $isShining ? $rankStyle : '' }}">
                                         {{ $rankData['name'] }}
                                   </span>
                                </div>
                                <span class="text-gray-400 text-sm">|</span>
                                <span class="text-gray-600 font-medium text-sm">Level {{ $user->level }}</span>
                            </div>

                            {{-- BIO USER --}}
                            @if($user->bio)
                                <p class="text-gray-600 text-sm mt-3 italic">
                                    "{{ $user->bio }}"
                                </p>
                            @else
                                <p class="text-gray-400 text-sm mt-3 italic">
                                    Belum ada bio.
                                </p>
                            @endif

                            {{-- Deskripsi Toko --}}
                            @if($user->shop)
                                <div class="mt-2 pt-2 border-t border-gray-100">
                                    <p class="text-xs font-bold text-gray-500 uppercase">Deskripsi Toko:</p>
                                    <p class="text-gray-500 text-sm italic">
                                        "{{ $user->shop->description ?? 'Seller belum menambahkan deskripsi toko.' }}"
                                    </p>
                                </div>
                            @endif
                        </div>

                        {{-- TOMBOL CHAT/SETTING --}}
                        <div class="flex gap-3">
                            @if(auth()->id() === $user->id)
                                <a href="{{ route('profile.edit') }}" wire:navigate class="bg-gray-900 hover:bg-gray-800 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg transition flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    Setting
                                </a>
                            @else
                                <a href="{{ route('chat.start', $user->id) }}" wire:navigate class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-500/30 transition flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                    Chat
                                </a>

                                {{-- TOMBOL REPORT --}}
                                <button onclick="openReportModal('{{ $user->id }}', '{{ $user->name }}')" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-red-500/30 transition flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    Report
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- BADGE COLLECTION --}}
            <div class="mt-8 pt-6 border-t border-gray-100">
                <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Badge Koleksi</h3>
                <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                    @forelse($badges as $badge)
                        <div class="flex flex-col items-center group relative cursor-pointer">
                            <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center border border-gray-200 group-hover:border-yellow-400 transition">
                                <img src="{{ $badge['image'] }}" alt="{{ $badge['name'] }}" class="w-8 h-8 object-contain">
                            </div>
                            <div class="absolute bottom-full mb-2 hidden group-hover:block bg-gray-900 text-white text-xs p-2 rounded whitespace-nowrap z-20">
                                <p class="font-bold">{{ $badge['name'] }}</p>
                                <p class="font-normal text-[10px]">{{ $badge['desc'] ?? '' }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-400 text-sm italic">Belum ada badge yang didapatkan.</p>
                    @endforelse
                </div>
            </div>

            {{-- STATISTIK SELLER (REAL-TIME) --}}
            @if($user->shop)
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mt-8 border-t border-gray-100 pt-6">
                    {{-- 1. Rating --}}
                    <div class="bg-gray-50 p-4 rounded-2xl text-center group hover:bg-yellow-50 transition cursor-default border border-transparent hover:border-yellow-200">
                        <div class="flex items-center justify-center mb-2 h-8"><img src="{{ asset('iconsweb/Stars.png') }}" class="h-full object-contain opacity-80 group-hover:opacity-100 group-hover:scale-110 transition"></div>
                        <p class="text-gray-400 text-[10px] font-bold uppercase tracking-wider">Rating Toko</p>
                        <p class="text-xl font-black text-gray-800 mt-1 group-hover:text-yellow-600">{{ $shopStats['rating'] }} ★</p>
                    </div>
                    {{-- 2. Total Produk --}}
                    <div class="bg-gray-50 p-4 rounded-2xl text-center group hover:bg-indigo-50 transition cursor-default border border-transparent hover:border-indigo-200">
                        <div class="flex items-center justify-center mb-2 h-8"><img src="{{ asset('iconsweb/Box.png') }}" class="h-full object-contain opacity-80 group-hover:opacity-100 group-hover:scale-110 transition"></div>
                        <p class="text-gray-400 text-[10px] font-bold uppercase tracking-wider">Total Produk</p>
                        <p class="text-xl font-black text-gray-800 mt-1 group-hover:text-indigo-600">{{ $shopStats['total_products'] }}</p>
                    </div>
                    {{-- 3. Produk Terjual --}}
                    <div class="bg-gray-50 p-4 rounded-2xl text-center group hover:bg-green-50 transition cursor-default border border-transparent hover:border-green-200">
                        <div class="flex items-center justify-center mb-2 h-8"><img src="{{ asset('iconsweb/Trophy.png') }}" class="h-full object-contain opacity-80 group-hover:opacity-100 group-hover:scale-110 transition"></div>
                        <p class="text-gray-400 text-[10px] font-bold uppercase tracking-wider">Produk Terjual</p>
                        <p class="text-xl font-black text-gray-800 mt-1 group-hover:text-green-600">{{ number_format($shopStats['total_sold'], 0, ',', '.') }}</p>
                    </div>
                    {{-- 4. Pelanggan --}}
                    <div class="bg-gray-50 p-4 rounded-2xl text-center group hover:bg-blue-50 transition cursor-default border border-transparent hover:border-blue-200">
                        <div class="flex items-center justify-center mb-2 h-8"><img src="{{ asset('iconsweb/Unit.png') }}" class="h-full object-contain opacity-80 group-hover:opacity-100 group-hover:scale-110 transition"></div>
                        <p class="text-gray-400 text-[10px] font-bold uppercase tracking-wider">Pelanggan</p>
                        <p class="text-xl font-black text-gray-800 mt-1 group-hover:text-blue-600">{{ $shopStats['total_buyers'] }}</p>
                    </div>
                    {{-- 5. Proses Kilat --}}
                    <div class="bg-gray-50 p-4 rounded-2xl text-center group hover:bg-purple-50 transition cursor-default border border-transparent hover:border-purple-200">
                        <div class="flex items-center justify-center mb-2 h-8"><img src="{{ asset('iconsweb/Clock.png') }}" class="h-full object-contain opacity-80 group-hover:opacity-100 group-hover:scale-110 transition"></div>
                        <p class="text-gray-400 text-[10px] font-bold uppercase tracking-wider">Proses Kilat</p>
                        <p class="text-xl font-black text-gray-800 mt-1 group-hover:text-purple-600">{{ $shopStats['process_time'] }}</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- ETALASE PRODUK --}}
        @if($user->shop)
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4">
                <div class="flex items-center gap-3">
                    <h2 class="text-xl font-bold text-gray-900">Etalase Produk</h2>
                    <div class="h-1 w-20 bg-gray-200 rounded-full"></div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <select @change="applyFilter('category', $event.target.value)" class="text-sm border-gray-200 bg-white rounded-xl focus:ring-orange-500 focus:border-orange-500 shadow-sm py-2 pl-3 pr-8 font-medium text-gray-600 cursor-pointer">
                        <option value="">Semua Kategori</option>
                        <option value="top-up" {{ request('category') == 'top-up' ? 'selected' : '' }}>Top Up Game</option>
                        <option value="item" {{ request('category') == 'item' ? 'selected' : '' }}>Item & Akun</option>
                    </select>
                    <select @change="applyFilter('sort', $event.target.value)" class="text-sm border-gray-200 bg-white rounded-xl focus:ring-orange-500 focus:border-orange-500 shadow-sm py-2 pl-3 pr-8 font-medium text-gray-600 cursor-pointer">
                        <option value="">Urutkan: Terbaru</option>
                        <option value="cheapest" {{ request('sort') == 'cheapest' ? 'selected' : '' }}>Harga Termurah</option>
                        <option value="expensive" {{ request('sort') == 'expensive' ? 'selected' : '' }}>Harga Termahal</option>
                    </select>
                </div>
            </div>

            @if($products->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                    @foreach($products as $product)
                        @php
                            $pSoldCount = \App\Models\Transaction::where('product_id', $product->id)->where('status', 'done')->sum('quantity');
                            $pAvgRating = \App\Models\Review::where('product_id', $product->id)->avg('rating') ?? 0;
                            $isWishlisted = auth()->check() ? \Illuminate\Support\Facades\DB::table('wishlists')->where('user_id', auth()->id())->where('product_id', $product->id)->exists() : false;
                        @endphp

                        <div class="group bg-white border border-gray-200 rounded-2xl overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 relative flex flex-col h-full">
                            <a href="{{ route('product.detail', $product->slug) }}" wire:navigate class="block relative overflow-hidden">
                                @if($product->category->slug == 'top-up')
                                    <div class="aspect-[4/3] bg-gradient-to-br from-blue-50 to-indigo-50 relative flex items-center justify-center p-6">
                                        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#4f46e5 1px, transparent 1px); background-size: 12px 12px;"></div>
                                        @if($product->game->currency_icon)
                                            <img src="{{ asset($product->game->currency_icon) }}" class="w-20 h-20 object-contain drop-shadow-xl group-hover:scale-110 transition duration-500 z-10">
                                        @else
                                            <img src="{{ asset($product->game->thumbnail) }}" class="w-full h-full object-cover opacity-80">
                                        @endif
                                        <div class="absolute top-2 left-2"><span class="bg-blue-100 text-blue-600 text-[10px] font-bold px-2 py-0.5 rounded-full border border-blue-200">Top Up</span></div>
                                    </div>
                                @else
                                    <div class="aspect-[4/3] bg-gray-100 relative overflow-hidden">
                                        <img src="{{ $product->image_path ? asset('storage/'.$product->image_path) : asset($product->game->thumbnail) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500 {{ !$product->image_path ? 'opacity-90' : '' }}">
                                        <div class="absolute top-2 left-2"><span class="bg-orange-100 text-orange-600 text-[10px] font-bold px-2 py-0.5 rounded-full border border-orange-200">Item</span></div>
                                    </div>
                                @endif
                                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/60 to-transparent p-3 pt-8">
                                    <span class="text-[10px] font-bold text-white flex items-center gap-1"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/></svg>{{ $product->game->name }}</span>
                                </div>
                            </a>

                            <div class="p-3 flex flex-col flex-1">
                                <a href="{{ route('product.detail', $product->slug) }}" wire:navigate class="font-bold text-gray-800 text-sm line-clamp-2 leading-snug mb-2 group-hover:text-orange-600 transition">{{ $product->name }}</a>
                                <div class="mt-auto space-y-2">
                                    <div class="flex flex-wrap items-center gap-2 text-[10px] text-gray-500 font-medium">
                                        <span class="flex items-center gap-0.5 text-orange-500"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>{{ number_format($pAvgRating, 1) }}</span>
                                        <span>•</span>
                                        <span>Terjual {{ $pSoldCount }}</span>
                                        <span>•</span>
                                        <span class="text-gray-600 font-bold">Stok: {{ $product->stock }}</span>
                                    </div>
                                    <div class="flex items-center justify-between pt-2 border-t border-dashed border-gray-100">
                                        <span class="text-lg font-black text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                        <div class="flex items-center gap-1">
                                            <button x-data="{ liked: {{ $isWishlisted ? 'true' : 'false' }} }" @click="toggleWishlist({{ $product->id }}); liked = !liked" :class="liked ? 'bg-pink-50 text-pink-500 border-pink-100' : 'hover:bg-pink-50 text-gray-400 hover:text-pink-500 border-transparent hover:border-pink-100'" class="p-2 rounded-lg transition border"><svg class="w-5 h-5" :fill="liked ? 'currentColor' : 'none'" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg></button>
                                            <button @click="addToCart({{ $product->id }})" class="p-2 rounded-lg bg-orange-50 text-orange-600 hover:bg-orange-500 hover:text-white transition shadow-sm border border-orange-100"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-20 bg-white rounded-2xl border-2 border-dashed border-gray-200">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl grayscale opacity-50">📦</div>
                    <h3 class="text-lg font-bold text-gray-800">Tidak ada produk ditemukan</h3>
                    <p class="text-gray-500 mt-1">Coba ganti filter atau kembali lagi nanti.</p>
                    <a href="{{ url()->current() }}" wire:navigate class="inline-block mt-4 text-orange-600 font-bold hover:underline">Reset Filter</a>
                </div>
            @endif
        @endif
    </div>

    <script>
        // [MAGIC FIX] Script "Scroll Freezer"
        // Ini akan membajak perintah scroll dari Livewire agar tidak loncat ke atas saat filter aktif.
        (function() {
            const originalScrollTo = window.scrollTo;

            window.scrollTo = function(x, y) {
                // Deteksi jika ada perintah scroll ke atas (0,0) dari Livewire
                const isScrollTopCommand = (typeof x === 'object' && x.top === 0);

                // Cek apakah kita sedang dalam mode filter (ada flag di storage)
                if (isScrollTopCommand && sessionStorage.getItem('isFiltering')) {
                    // JANGAN LAKUKAN APAPUN! (Diam di tempat)
                    return;
                }

                // Jika bukan filter, biarkan scroll berjalan normal
                originalScrollTo.apply(this, arguments);
            };
        })();

        // Hapus flag filter setelah navigasi selesai agar halaman lain tetap normal
        document.addEventListener('livewire:navigated', () => {
            sessionStorage.removeItem('isFiltering');
        });

        function profilePage() {
            return {
                addToCart(id) {
                    axios.post(`/cart/add/${id}`, { quantity: 1 })
                        .then(res => {
                            Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Produk masuk ke Troli.', toast: true, position: 'top-end', showConfirmButton: false, timer: 1500 });
                            Livewire.dispatch('cart-updated');
                            window.dispatchEvent(new CustomEvent('cart-updated'));
                        })
                        .catch(err => {
                            if(err.response && err.response.status === 401) window.location.href = "{{ route('login') }}";
                        });
                },

                toggleWishlist(id) {
                    axios.post(`/wishlist/toggle/${id}`).then(res => {
                        if(res.data.status === 'login_required') {
                            window.location.href = "{{ route('login') }}";
                        } else {
                            Swal.fire({ icon: 'success', title: res.data.status === 'added' ? 'Favorit' : 'Dihapus', toast: true, position: 'top-end', showConfirmButton: false, timer: 1500 });
                            Livewire.dispatch('wishlist-updated');
                            window.dispatchEvent(new CustomEvent('wishlist-updated'));
                        }
                    });
                },

                applyFilter(key, value) {
                    // [KUNCI] Pasang bendera: "Sedang Filter, Jangan Scroll ke Atas!"
                    sessionStorage.setItem('isFiltering', 'true');

                    let url = new URL(window.location.href);
                    if (value) url.searchParams.set(key, value);
                    else url.searchParams.delete(key);

                    // Navigasi Livewire
                    Livewire.navigate(url.toString());
                }
            }
        }

        // LOGIKA REPORT USER
        function openReportModal(userId, userName) {
            Swal.fire({
                title: 'Laporkan ' + userName + '?',
                html: `
                    <div class="text-left">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alasan Pelaporan <span class="text-red-500">*</span></label>
                        <textarea id="report-reason" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2" rows="3" placeholder="Contoh: Penipuan, Spam, Kata-kata kasar..."></textarea>

                        <label class="block text-sm font-medium text-gray-700 mt-3 mb-1">Bukti Screenshot (Opsional)</label>
                        <input type="file" id="report-proof" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" accept="image/*">
                        <p class="text-[10px] text-gray-400 mt-1">Format: JPG, PNG. Maksimal ukuran file: 10MB.</p>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Kirim Laporan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#d33',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    const reason = document.getElementById('report-reason').value;
                    const proofFile = document.getElementById('report-proof').files[0];

                    if (!reason) {
                        Swal.showValidationMessage('Alasan wajib diisi!');
                    } else {
                        const formData = new FormData();
                        formData.append('reported_user_id', userId);
                        formData.append('reason', reason);
                        if (proofFile) {
                            formData.append('proof_image', proofFile);
                        }

                        return axios.post('{{ route('report.user.store') }}', formData, {
                            headers: { 'Content-Type': 'multipart/form-data' }
                        })
                        .then(response => {
                            return response.data;
                        })
                        .catch(error => {
                            Swal.showValidationMessage(
                                `Gagal: ${error.response.data.message || error.message}`
                            )
                        });
                    }
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Laporan Terkirim!',
                        text: result.value.message,
                        icon: 'success'
                    });
                }
            });
        }
    </script>
</x-app-layout>
