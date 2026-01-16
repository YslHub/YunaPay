<x-app-layout>
    {{-- STYLE KHUSUS: ANIMASI SHINING TEXT & GRADIENT --}}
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
            font-weight: 800;
        }
    </style>

    @php
        // --------------------------------------------------------------------
        // 1. FORMAT DATA KE JSON (AGAR SIDEBAR DINAMIS & REALTIME)
        // --------------------------------------------------------------------
        $formatData = function($collection) use ($game) {
            return $collection->map(function ($p) use ($game) {
                $shop = $p->shop;
                $user = $shop->user;

                // Helper Rank & Status Online
                $rank = \App\Helpers\RankHelper::getRank($user);
                $isOnline = \Illuminate\Support\Facades\Cache::has('user-is-online-' . $user->id);

                // --- LOGIKA HITUNG STATISTIK TOKO ---
                $activeProductIds = $shop->products->pluck('id');
                $shopTotalSold = \App\Models\Transaction::whereIn('product_id', $activeProductIds)
                    ->where('status', 'done')
                    ->sum('quantity');
                $shopAvgRating = \App\Models\Review::whereIn('product_id', $activeProductIds)
                    ->avg('rating') ?? 0;
                $shopTotalProducts = $activeProductIds->count();
                $itemSold = \App\Models\Transaction::where('product_id', $p->id)
                            ->where('status', 'done')
                            ->sum('quantity');

                $rankName = $rank['name'];
                $isAnimated = in_array($rankName, ['Diamond', 'Master', 'Godlike', 'Honored One', 'Trusted One']);
                $rankStyle = '';

                if ($rankName == 'Silver') $rankStyle = 'background-image: linear-gradient(90deg, #52525b, #a1a1aa, #52525b);';
                elseif ($rankName == 'Gold') $rankStyle = 'background-image: linear-gradient(90deg, #b45309, #fbbf24, #b45309);';
                elseif ($rankName == 'Diamond') $rankStyle = 'background-image: linear-gradient(90deg, #0e7490, #22d3ee, #0e7490);';
                elseif ($rankName == 'Master') $rankStyle = 'background-image: linear-gradient(90deg, #581c87, #c084fc, #581c87); filter: drop-shadow(0 0 2px rgba(168,85,247,0.5));';
                elseif ($rankName == 'Godlike') $rankStyle = 'background-image: linear-gradient(90deg, #7f1d1d, #f87171, #dc2626, #7f1d1d); filter: drop-shadow(0 0 3px rgba(220,38,38,0.7));';
                elseif ($rankName == 'Honored One') $rankStyle = 'background-image: linear-gradient(90deg, #4c1d95, #e9d5ff, #4c1d95); filter: drop-shadow(0 0 3px rgba(139,92,246,0.8));';
                elseif ($rankName == 'Trusted One') $rankStyle = 'background-image: linear-gradient(90deg, #ff0000, #ffa500, #ffff00, #008000, #0000ff, #4b0082, #ee82ee, #ff0000); animation-duration: 2s;';

                $bgColor = $rank['color'] ? str_replace('text-', 'bg-', $rank['color']) : 'bg-gray-500';

                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'slug' => $p->slug,
                    'price' => $p->price,
                    'stock' => $p->stock,
                    'sold' => $itemSold,
                    'image' => $p->image_path ? asset('storage/'.$p->image_path) : ($game->currency_icon ? asset($game->currency_icon) : null),
                    'is_currency_icon' => !$p->image_path && $game->currency_icon,
                    'seller_id' => $shop->user_id,
                    'shop_name' => $shop->name,
                    'shop_username' => $user->name,
                    'shop_logo' => $shop->logo ? asset('storage/'.$shop->logo) : ($user->avatar ? asset('storage/'.$user->avatar) : asset('IconNavigasi/AccountIconNone.png')),
                    'shop_initial_bg' => $bgColor,
                    'is_verified' => $shop->is_verified,
                    'rank_name' => $rank['name'],
                    'rank_icon' => $rank['icon'],
                    'rank_color'=> $rank['color'] ?? 'text-gray-600',
                    'rank_bg'   => $rank['bg'] ?? 'bg-gray-200',
                    'is_animated' => $isAnimated,
                    'rank_style' => $rankStyle,
                    'rating' => number_format($shopAvgRating, 1),
                    'total_sold' => number_format($shopTotalSold, 0, ',', '.'),
                    'total_products' => $shopTotalProducts,
                    'process_time' => $shop->stats['shipping_time'] ?? '± 10 Menit',
                    'level' => $user->level,
                    'is_online' => $isOnline,
                    'last_seen' => $user->last_seen_at ? \Carbon\Carbon::parse($user->last_seen_at)->diffForHumans() : 'Offline',
                ];
            })->values();
        };

        $jsTopups = $formatData($topups);
        $jsItems = $formatData($items);

        // [BARU] Ambil Pengaturan Pajak dari Site Settings
        $settings = \Illuminate\Support\Facades\DB::table('site_settings')->first();
        $buyerTaxPercent = $settings ? (float) $settings->buyer_tax_percent : 0;
    @endphp

    {{-- CONTAINER UTAMA --}}
    <div class="bg-gray-50 min-h-screen pb-20"
         x-data="shopPage({
             topups: {{ $jsTopups }},
             items: {{ $jsItems }},
             taxRate: {{ $buyerTaxPercent }}
         })">

        {{-- HERO SECTION --}}
        <div class="relative bg-gray-900 h-48 md:h-64 overflow-hidden">
            <img src="{{ asset($game->thumbnail) }}" class="w-full h-full object-cover opacity-30 blur-sm">
            <div class="absolute inset-0 bg-gradient-to-t from-gray-50 to-transparent"></div>
        </div>

        {{-- KONTEN UTAMA --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-32 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                {{-- ================= KOLOM KIRI (PRODUK) ================= --}}
                <div class="lg:col-span-8 space-y-6">
                    {{-- 1. HEADER INFO GAME --}}
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col md:flex-row gap-6 items-start">
                        <div class="w-24 h-24 md:w-32 md:h-32 rounded-xl overflow-hidden shadow-md border-4 border-white flex-shrink-0 bg-gray-200">
                            <img src="{{ asset($game->thumbnail) }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 text-gray-800 pt-2">
                            <h1 class="text-2xl md:text-3xl font-extrabold mb-2">{{ $game->name }}</h1>
                            <div class="flex flex-wrap gap-2 mb-3">
                                <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-orange-100 text-orange-700 border border-orange-200">
                                    🔥 {{ $topups->count() + $items->count() }} Produk
                                </span>
                                <span class="px-2.5 py-0.5 rounded text-xs font-bold bg-blue-100 text-blue-700 border border-blue-200">
                                    ⚡ Proses Kilat
                                </span>
                            </div>
                            <div class="text-sm text-gray-500 leading-relaxed line-clamp-2">
                                {{ $game->description ?? 'Top up game favoritmu dengan harga termurah dan proses instan hanya di sini.' }}
                            </div>
                        </div>
                    </div>

                    {{-- 2. FORM INPUT DATA AKUN (Top Up Only) --}}
                    <div x-show="activeTab === 'topup'" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-1 h-full bg-orange-500"></div>
                        <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                            <span class="bg-orange-100 text-orange-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold">1</span>
                            Masukkan Data Akun
                        </h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1">User ID</label>
                                <input type="text" x-model="uid" placeholder="Contoh: 12345678" class="w-full border-gray-300 rounded-lg text-sm focus:ring-orange-500 focus:border-orange-500 shadow-sm transition">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1">Zone ID</label>
                                <input type="text" x-model="zone" placeholder="Contoh: 1234" class="w-full border-gray-300 rounded-lg text-sm focus:ring-orange-500 focus:border-orange-500 shadow-sm transition">
                            </div>
                        </div>
                        <p class="text-[10px] text-gray-400 mt-2 italic">*Pastikan data yang dimasukkan benar.</p>
                    </div>

                    {{-- 3. TOOLBAR --}}
                    <div class="sticky top-20 z-30 bg-white p-2 rounded-xl shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-center gap-3 transition-all duration-300">
                        <div class="flex bg-gray-100 p-1 rounded-lg w-full md:w-auto relative flex-shrink-0">
                            <div class="absolute top-1 bottom-1 rounded-md bg-white shadow-sm transition-all duration-300 ease-out"
                                 :class="activeTab === 'topup' ? 'left-1 w-[calc(50%-4px)]' : 'left-[50%] w-[calc(50%-4px)]'"></div>
                            <button type="button" @click="activeTab = 'topup'; selectedProduct = null;"
                                    :class="activeTab === 'topup' ? 'text-orange-600' : 'text-gray-500 hover:text-gray-700'"
                                    class="relative z-10 flex-1 md:flex-none px-6 py-2 text-sm font-bold transition-colors duration-200">
                                💎 Top Up
                            </button>
                            <button type="button" @click="activeTab = 'item'; selectedProduct = null;"
                                    :class="activeTab === 'item' ? 'text-purple-600' : 'text-gray-500 hover:text-gray-700'"
                                    class="relative z-10 flex-1 md:flex-none px-6 py-2 text-sm font-bold transition-colors duration-200">
                                📦 Item & Akun
                            </button>
                        </div>
                        <div class="flex gap-2 w-full md:w-auto">
                            <div class="relative flex-1 md:w-48">
                                <input type="text" x-model="search" placeholder="Cari nominal/item..." class="pl-8 pr-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-orange-500 focus:border-orange-500 w-full bg-gray-50">
                                <svg class="w-3.5 h-3.5 text-gray-400 absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <select x-model="sort" class="border border-gray-200 rounded-lg text-xs py-2 pl-2 pr-6 bg-gray-50 focus:ring-orange-500 focus:border-orange-500 cursor-pointer text-gray-600">
                                <option value="popular">🔥 Populer</option>
                                <option value="cheapest">💰 Termurah</option>
                                <option value="expensive">💎 Termahal</option>
                            </select>
                        </div>
                    </div>

                    {{-- 4. GRID TOP UP --}}
                    <div x-show="activeTab === 'topup'" class="space-y-6">
                        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                            <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                                <span class="bg-orange-100 text-orange-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold">2</span>
                                Pilih Nominal
                            </h3>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <template x-for="product in filteredTopups" :key="product.id">
                                    <div class="relative group h-full">
                                        <label class="cursor-pointer block h-full">
                                            <input type="radio" name="product_id" :value="product.id" class="peer sr-only" @click="selectItem(product)" :disabled="product.stock < 1">
                                            <div class="border rounded-xl p-3 hover:border-orange-400 peer-checked:border-orange-500 peer-checked:bg-orange-50 transition h-full flex flex-col justify-between bg-white shadow-sm hover:shadow-lg relative overflow-hidden"
                                                 :class="{'opacity-50 grayscale': product.stock < 1}">
                                                <div class="text-center mb-2 flex flex-col items-center justify-center pt-2">
                                                    <template x-if="product.is_currency_icon"><img :src="product.image" class="w-10 h-10 mb-2 object-contain drop-shadow-sm"></template>
                                                    <div class="font-bold text-gray-800 text-sm px-1 leading-tight" x-text="product.name"></div>
                                                    <div class="text-[10px] text-gray-400 mt-1">Stok: <span class="font-bold text-gray-600" x-text="product.stock"></span></div>
                                                </div>
                                                <div class="flex items-center justify-center gap-1 mt-1 mb-2">
                                                    <div class="w-3 h-3 rounded-full border border-gray-200 overflow-hidden"><img :src="product.rank_icon" class="w-full h-full object-cover"></div>
                                                    <span class="text-[9px] text-gray-400 truncate max-w-[80px]" x-text="limitStr(product.shop_name, 10)"></span>
                                                </div>
                                                <div class="mt-auto text-center border-t border-dashed border-gray-200 pt-2">
                                                    <div class="text-orange-600 font-bold" x-text="formatRupiah(product.price)"></div>
                                                </div>
                                                <div class="absolute top-2 left-2 opacity-0 peer-checked:opacity-100 text-orange-500 transition-all duration-300 transform peer-checked:scale-110 scale-0">
                                                    <svg class="w-5 h-5 bg-white rounded-full shadow-sm" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                                </div>
                                            </div>
                                        </label>
                                        <div class="absolute top-2 right-2 flex flex-col gap-1 opacity-0 group-hover:opacity-100 transition-all duration-300 z-20 translate-x-2 group-hover:translate-x-0">
                                            <a :href="'/item/' + product.slug" wire:navigate class="p-1.5 bg-white rounded-full text-gray-500 hover:text-blue-600 shadow-sm border border-gray-200 hover:shadow-md transition flex items-center justify-center" title="Detail Product">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                            <button @click.prevent.stop="addToCart(product.id)" class="p-1.5 bg-white rounded-full text-gray-500 hover:text-orange-600 shadow-sm border border-gray-200 hover:shadow-md transition" title="Troli"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg></button>
                                            <button x-data="{ liked: false }" @click.prevent.stop="toggleWishlist(product.id); liked = !liked" :class="liked ? 'bg-pink-50 text-pink-500 border-pink-200' : 'bg-white text-gray-500 hover:text-pink-500 border-gray-200'" class="p-1.5 rounded-full shadow-sm border hover:shadow-md transition" title="Favorit"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" :fill="liked ? 'currentColor' : 'none'" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg></button>
                                        </div>
                                    </div>
                                </template>
                                <div x-show="filteredTopups.length === 0" class="col-span-full text-center py-10 text-gray-400 border border-dashed rounded-xl bg-gray-50">Tidak ada produk.</div>
                            </div>
                        </div>
                    </div>

                    {{-- 5. GRID ITEM & AKUN --}}
                    <div x-show="activeTab === 'item'" style="display: none;">
                        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                            <h3 class="font-bold text-lg mb-4 flex items-center gap-2"><span class="bg-purple-100 text-purple-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold">#</span> Pilih Item / Akun</h3>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <template x-for="product in filteredItems" :key="product.id">
                                    <div class="relative group h-full">
                                        <a :href="'/item/' + product.slug" wire:navigate class="block h-full">
                                            <div class="border rounded-xl p-3 hover:border-purple-500 hover:shadow-lg hover:-translate-y-1 transition h-full flex flex-col justify-between bg-white shadow-sm duration-300 relative overflow-hidden">
                                                <div class="w-full h-32 rounded-lg overflow-hidden mb-3 bg-gray-100 border relative">
                                                    <img :src="product.image || '{{ asset($game->thumbnail) }}'" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                                    <template x-if="product.stock < 1"><div class="absolute inset-0 bg-black/60 flex items-center justify-center z-10"><span class="bg-white text-black text-[10px] font-bold px-2 py-1 rounded uppercase">HABIS</span></div></template>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-gray-800 text-sm line-clamp-2 leading-snug mb-1 group-hover:text-purple-600 transition" x-text="product.name"></div>
                                                    <div class="text-[10px] text-gray-400 mb-1">Stok: <span class="font-bold text-gray-600" x-text="product.stock"></span></div>
                                                    <div class="text-purple-600 font-extrabold text-base mb-2" x-text="formatRupiah(product.price)"></div>
                                                    <div class="flex items-center justify-between pt-2 border-t border-dashed border-gray-100">
                                                        <div class="flex items-center gap-1.5 text-[10px] text-gray-500">
                                                            <div class="w-4 h-4 rounded-full overflow-hidden border border-gray-200"><img :src="product.rank_icon" class="w-full h-full object-cover"></div>
                                                            <span class="truncate max-w-[60px]" x-text="limitStr(product.shop_name, 8)"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                        <div class="absolute top-2 right-2 flex flex-col gap-1 opacity-0 group-hover:opacity-100 transition-all duration-300 z-20 translate-x-2 group-hover:translate-x-0">
                                            <a :href="'/item/' + product.slug" wire:navigate class="p-1.5 bg-white rounded-full text-gray-500 hover:text-blue-600 shadow-sm border border-gray-200 hover:shadow-md transition flex items-center justify-center" title="Detail Product">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                            <button @click.prevent.stop="addToCart(product.id)" class="p-1.5 bg-white rounded-full text-gray-500 hover:text-orange-600 shadow-sm border border-gray-200 hover:shadow-md transition" title="Troli"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg></button>
                                            <button x-data="{ liked: false }" @click.prevent.stop="toggleWishlist(product.id); liked = !liked" :class="liked ? 'bg-pink-50 text-pink-500 border-pink-200' : 'bg-white text-gray-500 hover:text-pink-500 border-gray-200'" class="p-1.5 rounded-full shadow-sm border hover:shadow-md transition" title="Favorit"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" :fill="liked ? 'currentColor' : 'none'" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg></button>
                                        </div>
                                    </div>
                                </template>
                                <div x-show="filteredItems.length === 0" class="col-span-full text-center py-10 text-gray-400 border border-dashed rounded-xl bg-gray-50">Tidak ada item.</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================= KOLOM KANAN (SIDEBAR & CHECKOUT) ================= --}}
                <div class="lg:col-span-4 space-y-6">

                    {{-- 1. KARTU PROFIL PENJUAL --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 relative overflow-hidden group transition-all duration-300"
                         x-show="selectedProduct"
                         x-transition.opacity
                         style="display: none;">

                        <div class="h-24 bg-gradient-to-b from-orange-300 to-white relative z-0">
                            <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 10px 10px;"></div>
                        </div>

                        <div class="px-5 pb-6 relative z-10">
                            <div class="flex items-end gap-4 -mt-10">
                                <a :href="'/u/' + (selectedProduct ? selectedProduct.shop_username : '')" wire:navigate class="relative flex-shrink-0 hover:scale-105 transition-transform duration-300">
                                    <div class="w-20 h-20 rounded-full border-[4px] border-white shadow-lg bg-white flex items-center justify-center overflow-hidden">
                                        <template x-if="selectedProduct && selectedProduct.shop_logo">
                                            <img :src="selectedProduct.shop_logo" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="selectedProduct && !selectedProduct.shop_logo">
                                            <div class="w-full h-full flex items-center justify-center text-white font-bold text-2xl" :class="selectedProduct.shop_initial_bg">
                                                <span x-text="selectedProduct.shop_name.charAt(0)"></span>
                                            </div>
                                        </template>
                                    </div>
                                    <div class="absolute bottom-0 right-0 w-6 h-6 bg-white rounded-full border border-gray-200 flex items-center justify-center shadow-sm">
                                        <img :src="selectedProduct ? selectedProduct.rank_icon : ''" class="w-full h-full object-cover">
                                    </div>
                                </a>

                                <div class="flex-1 min-w-0 pb-1">
                                    <a :href="'/u/' + (selectedProduct ? selectedProduct.shop_username : '')" wire:navigate class="font-bold text-lg text-gray-900 flex items-center gap-1 leading-tight truncate hover:text-orange-600 transition">
                                        <span x-text="selectedProduct ? selectedProduct.shop_name : ''"></span>
                                        <template x-if="selectedProduct && selectedProduct.is_verified">
                                            <svg class="w-4 h-4 text-blue-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                        </template>
                                    </a>

                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="px-2 py-0.5 rounded border bg-white text-[10px] font-bold uppercase tracking-wide flex items-center gap-1 shadow-sm"
                                              :class="selectedProduct ? (selectedProduct.rank_bg || '').replace('bg-', 'border-') : ''">
                                            <span x-text="selectedProduct ? selectedProduct.rank_name : ''"
                                                  :style="selectedProduct && selectedProduct.is_animated ? selectedProduct.rank_style : ''"
                                                  :class="[selectedProduct ? selectedProduct.rank_color : '', selectedProduct && selectedProduct.is_animated ? 'shining-text' : '']">
                                            </span>
                                        </span>
                                        <span class="text-[10px] text-gray-500 font-mono border px-1.5 rounded bg-gray-50">
                                            Lv.<span x-text="selectedProduct ? selectedProduct.level : '1'"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 border-t border-b border-gray-100 py-4 mt-4 mb-4">
                                <div class="text-center p-1.5 rounded-lg hover:bg-yellow-50 transition">
                                    <div class="text-[10px] text-gray-400 uppercase font-bold">Rating</div>
                                    <div class="text-sm font-bold text-yellow-500 flex justify-center items-center gap-1">
                                        <span x-text="selectedProduct ? selectedProduct.rating : '0.0'"></span> ★
                                    </div>
                                </div>
                                <div class="text-center p-1.5 rounded-lg hover:bg-blue-50 transition border-l border-gray-100">
                                    <div class="text-[10px] text-gray-400 uppercase font-bold">Produk</div>
                                    <div class="text-sm font-bold text-gray-800" x-text="selectedProduct ? selectedProduct.total_products : '0'"></div>
                                </div>
                                <div class="text-center p-1.5 rounded-lg hover:bg-green-50 transition border-t border-gray-100">
                                    <div class="text-[10px] text-gray-400 uppercase font-bold">Terjual</div>
                                    <div class="text-sm font-bold text-green-600" x-text="selectedProduct ? selectedProduct.total_sold : '0'"></div>
                                </div>
                                <div class="text-center p-1.5 rounded-lg hover:bg-purple-50 transition border-t border-l border-gray-100">
                                    <div class="text-[10px] text-gray-400 uppercase font-bold">Proses</div>
                                    <div class="text-sm font-bold text-purple-600" x-text="selectedProduct ? selectedProduct.process_time : '-'"></div>
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <a :href="selectedProduct ? '/chat/start/' + selectedProduct.seller_id : '#'" wire:navigate class="flex-1 bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg> Chat
                                </a>
                                <a :href="selectedProduct ? '/u/' + selectedProduct.shop_username : '#'" wire:navigate class="flex-1 border border-gray-300 text-gray-600 hover:bg-gray-50 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center">Kunjungi</a>
                            </div>
                        </div>
                    </div>

                    {{-- 2. FORM CHECKOUT (DENGAN LOGIKA PAJAK) --}}
                    <div x-show="activeTab === 'topup'" class="sticky top-24 space-y-6">
                        <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
                            @csrf
                            <input type="hidden" name="product_id" x-model="selectedProduct ? selectedProduct.id : ''">
                            <input type="hidden" name="quantity" x-model="qty">
                            <input type="hidden" name="uid" x-model="uid">
                            <input type="hidden" name="zone" x-model="zone">

                            <div x-show="!selectedProduct" class="bg-white p-8 rounded-xl shadow-sm border border-gray-200 text-center">
                                <div class="text-5xl mb-4 opacity-30 animate-bounce">🛒</div>
                                <h3 class="font-bold text-gray-800 text-lg">Pilih Nominal Dulu</h3>
                                <p class="text-gray-500 text-sm mt-2">Silakan pilih nominal Top Up di sisi kiri.</p>
                            </div>

                            <div x-show="selectedProduct" style="display: none;">
                                <div class="bg-white p-5 rounded-xl shadow-lg border border-gray-200 mb-6">
                                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 border-b pb-2">Rincian Pesanan</h3>
                                    <div class="mb-4 bg-gray-50 p-3 rounded-lg border border-gray-100">
                                        <div class="flex justify-between text-xs text-gray-500 mb-1"><span>User ID:</span> <span class="font-bold text-gray-800" x-text="uid || '-'"></span></div>
                                        <div class="flex justify-between text-xs text-gray-500"><span>Zone ID:</span> <span class="font-bold text-gray-800" x-text="zone || '-'"></span></div>
                                    </div>
                                    <div class="mb-4">
                                        <div class="flex justify-between text-xs text-gray-500 mb-1"><span>Jumlah:</span> <span class="text-[10px]">Stok: <span x-text="selectedProduct ? selectedProduct.stock : 0"></span></span></div>
                                        <div class="flex items-center border border-gray-300 rounded-lg h-10 bg-white relative w-full">
                                            <button type="button" @click="qty > 1 ? qty-- : null" class="w-10 h-full text-gray-500 hover:bg-gray-100 font-bold rounded-l-lg border-r border-gray-200 transition focus:outline-none">-</button>
                                            <input type="number" x-model="qty" class="w-full text-center border-none focus:ring-0 h-full text-gray-800 font-bold bg-transparent p-0" min="1" :max="selectedProduct ? selectedProduct.stock : 999">
                                            <button type="button" @click="(!selectedProduct.stock || qty < selectedProduct.stock) ? qty++ : null" class="w-10 h-full text-gray-500 hover:bg-gray-100 font-bold rounded-r-lg border-l border-gray-200 transition focus:outline-none">+</button>
                                        </div>
                                    </div>

                                    {{-- [LOGIKA TAX] Rincian Biaya --}}
                                    <div class="space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600 font-medium" x-text="selectedProduct ? selectedProduct.name : ''"></span>
                                        </div>

                                        {{-- 1. Harga Dasar --}}
                                        <div class="flex justify-between text-xs text-gray-500 mt-2">
                                            <span>Harga Barang</span>
                                            <span x-text="selectedProduct ? formatRupiah(selectedProduct.price * qty) : 0"></span>
                                        </div>

                                        {{-- 2. Biaya Pajak Pembeli --}}
                                        <div class="flex justify-between text-xs text-orange-600">
                                            <span>Biaya Layanan (Pajak <span x-text="taxRate"></span>%)</span>
                                            <span x-text="selectedProduct ? formatRupiah(Math.ceil((selectedProduct.price * qty) * (taxRate / 100))) : 0"></span>
                                        </div>

                                        {{-- 3. Total Akhir --}}
                                        <div class="flex justify-between items-center pt-4 border-t border-gray-100 mt-4">
                                            <span class="text-base font-bold text-gray-800">Total Bayar</span>
                                            <span class="text-2xl font-extrabold text-orange-600" x-text="selectedProduct ? formatRupiah(Math.ceil((selectedProduct.price * qty) * (1 + taxRate/100))) : 0"></span>
                                        </div>

                                        <div>
                                            <p class="text-[10px] text-gray-400 italic">*Pastikan data sudah benar sebelum melanjutkan ke pembayaran.</p>
                                        </div>
                                    </div>
                                    <button type="button" @click="confirmTopUp()" class="w-full mt-6 bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 rounded-xl shadow-lg transition transform active:scale-95 flex justify-center items-center gap-2"><span>Beli Sekarang</span></button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div x-show="activeTab === 'item'" class="sticky top-24" style="display: none;">
                        <div class="bg-blue-50 border border-blue-100 p-6 rounded-xl text-center">
                            <div class="text-4xl mb-3">💡</div>
                            <h3 class="font-bold text-blue-800 mb-2">Tips Belanja Item</h3>
                            <p class="text-sm text-blue-600 leading-relaxed">Klik pada gambar produk untuk melihat <strong>Detail Spesifikasi</strong> sebelum membeli.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT JAVASCRIPT --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function shopPage(data) {
            return {
                activeTab: 'topup',
                topups: data.topups,
                items: data.items,
                taxRate: data.taxRate || 0, // [BARU] Simpan rate pajak
                selectedProduct: null,
                uid: '', zone: '',
                search: '', sort: 'popular',
                qty: 1,

                selectItem(product) {
                    this.selectedProduct = product;
                    this.qty = 1;
                },
                formatRupiah(amount) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount); },
                limitStr(str, length) { if (!str) return ''; return str.length > length ? str.substring(0, length) + '...' : str; },

                get filteredTopups() {
                    let result = this.topups;
                    if (this.search) result = result.filter(p => p.name.toLowerCase().includes(this.search.toLowerCase()));
                    if (this.sort === 'cheapest') result = result.sort((a, b) => a.price - b.price);
                    else if (this.sort === 'expensive') result = result.sort((a, b) => b.price - a.price);
                    return result;
                },

                get filteredItems() {
                    let result = this.items;
                    if (this.search) result = result.filter(p => p.name.toLowerCase().includes(this.search.toLowerCase()));
                    if (this.sort === 'cheapest') result = result.sort((a, b) => a.price - b.price);
                    else if (this.sort === 'expensive') result = result.sort((a, b) => b.price - a.price);
                    return result;
                },

                addToCart(id) {
                    axios.post(`/cart/add/${id}`, { quantity: 1 }).then(res => { Swal.fire({ icon: 'success', title: 'Masuk Troli', toast: true, position: 'top-end', showConfirmButton: false, timer: 1500 }); window.dispatchEvent(new CustomEvent('cart-updated')); }).catch(err => { if(err.response && err.response.status === 401) window.location.href = "{{ route('login') }}"; });
                },
                toggleWishlist(id) {
                    axios.post(`/wishlist/toggle/${id}`).then(res => { if(res.data.status === 'login_required') { window.location.href = "{{ route('login') }}"; } else { Swal.fire({ icon: 'success', title: res.data.status === 'added' ? 'Masuk Favorit' : 'Dihapus', toast: true, position: 'top-end', showConfirmButton: false, timer: 1500 }); window.dispatchEvent(new CustomEvent('wishlist-updated')); } });
                },
                confirmTopUp() {
                    if (!this.uid || !this.zone) { Swal.fire('Data Belum Lengkap', 'Harap isi User ID dan Zone ID terlebih dahulu!', 'warning'); return; }

                    // Hitung total dengan pajak untuk konfirmasi
                    const basePrice = this.selectedProduct.price * this.qty;
                    const tax = Math.ceil(basePrice * (this.taxRate / 100));
                    const total = basePrice + tax;

                    Swal.fire({
                        title: 'Konfirmasi Pembelian',
                        html: `
                            <div class="text-left text-sm space-y-1">
                                <p>Item: <b>${this.selectedProduct.name} x ${this.qty}</b></p>
                                <p>Tujuan: <b>${this.uid} (${this.zone})</b></p>
                                <hr class="my-2">
                                <div class="flex justify-between"><span>Harga:</span> <span>${this.formatRupiah(basePrice)}</span></div>
                                <div class="flex justify-between text-orange-600"><span>Pajak (${this.taxRate}%):</span> <span>+ ${this.formatRupiah(tax)}</span></div>
                                <div class="flex justify-between font-bold text-lg mt-1"><span>Total:</span> <span>${this.formatRupiah(total)}</span></div>
                            </div>
                        `,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Beli Sekarang',
                        confirmButtonColor: '#ea580c'
                    }).then((result) => {
                        if (result.isConfirmed) { document.getElementById('checkout-form').submit(); }
                    });
                }
            }
        }
    </script>
</x-app-layout>
