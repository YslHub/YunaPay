<x-app-layout>
    <div class="bg-gray-50 min-h-screen py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Navigasi Balik --}}
            <nav class="text-sm text-gray-500 mb-6 flex items-center gap-2">
                <a href="{{ route('product.detail', $product->slug) }}" wire:navigate class="hover:text-orange-600 flex items-center gap-1 transition font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Kembali ke Produk
                </a>
                <span class="text-gray-300">/</span>
                <span class="font-bold text-gray-800">Ulasan & Rating</span>
            </nav>

            {{-- === BOX UTAMA: PRODUK, BADGE, SELLER, & RATING === --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-8">
                <div class="p-6 md:p-8">
                    <div class="flex flex-col lg:flex-row gap-8 lg:gap-12">

                        {{-- BAGIAN 1: Info Produk & Seller --}}
                        <div class="flex-1 space-y-6">

                            {{-- A. Header Produk --}}
                            <div class="flex gap-5">
                                {{-- Gambar Produk --}}
                                <div class="w-20 h-20 sm:w-24 sm:h-24 flex-shrink-0 rounded-xl overflow-hidden border border-gray-200 relative bg-gray-100 shadow-inner group">
                                    @php $isTopUp = $product->category->slug === 'top-up'; @endphp
                                    @if($isTopUp)
                                        <img src="{{ asset($product->game->thumbnail) }}" class="w-full h-full object-cover blur-[1px] opacity-80">
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <img src="{{ asset($product->game->currency_icon ?? $product->game->thumbnail) }}" class="w-12 h-12 drop-shadow-lg animate-bounce-slow">
                                        </div>
                                    @else
                                        <img src="{{ $product->image_path ? asset('storage/'.$product->image_path) : asset($product->game->thumbnail) }}" class="w-full h-full object-cover">
                                    @endif
                                </div>

                                {{-- Judul & Badge Kategori --}}
                                <div class="flex-1">
                                    <h1 class="text-xl font-black text-gray-900 leading-tight mb-2 line-clamp-2">{{ $product->name }}</h1>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-50 text-blue-700 border border-blue-100">
                                            {{ $product->game->name }}
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-purple-50 text-purple-700 border border-purple-100">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                                            {{ $product->category->name }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- B. Kartu Penjual --}}
                            @php
                                $seller = $product->shop->user;
                                $rank = \App\Helpers\RankHelper::getRank($seller);
                                $rankName = $rank['name'];
                                $isAnimated = in_array($rankName, ['Diamond', 'Master', 'Godlike', 'Honored One', 'Trusted One']);
                                $rankStyle = '';
                                if ($isAnimated) {
                                    if ($rankName == 'Diamond') $rankStyle = 'background-image: linear-gradient(90deg, #0e7490, #22d3ee, #0e7490);';
                                    elseif ($rankName == 'Master') $rankStyle = 'background-image: linear-gradient(90deg, #581c87, #c084fc, #581c87);';
                                    elseif ($rankName == 'Godlike') $rankStyle = 'background-image: linear-gradient(90deg, #7f1d1d, #f87171, #dc2626, #7f1d1d);';
                                    elseif ($rankName == 'Honored One') $rankStyle = 'background-image: linear-gradient(90deg, #4c1d95, #e9d5ff, #4c1d95);';
                                    elseif ($rankName == 'Trusted One') $rankStyle = 'background-image: linear-gradient(90deg, #ff0000, #ffa500, #ffff00, #008000, #0000ff, #4b0082, #ee82ee, #ff0000); animation-duration: 2s;';
                                }
                            @endphp

                            <div class="relative rounded-xl border border-gray-200 overflow-hidden group hover:border-orange-300 transition-all duration-300 shadow-sm">
                                <div class="absolute inset-0 z-0 overflow-hidden">
                                    <div class="w-[200%] h-full absolute top-0 left-0 bg-repeat-x animate-sliding-bg opacity-30"
                                         style="background-image: url('{{ asset('imgweb/BG-HEADER.png') }}'); background-size: contain;">
                                    </div>
                                    <div class="absolute inset-0 bg-gradient-to-r from-white via-white/90 to-white/40"></div>
                                </div>

                                <div class="relative z-10 p-4 flex items-center gap-4">
                                    <a href="{{ route('profile.show', ['username' => $seller->name]) }}" wire:navigate class="relative block group-hover:scale-105 transition-transform">
                                        <div class="w-12 h-12 rounded-full border-2 border-white shadow-md overflow-hidden bg-gray-200">
                                            {{-- [PERBAIKAN 1: PROFILE PENJUAL] --}}
                                            {{-- Cek Logo Toko -> Cek Avatar User -> Pakai Default --}}
                                            <img src="{{ $product->shop->logo ? asset('storage/'.$product->shop->logo) : ($seller->avatar ? asset('storage/'.$seller->avatar) : asset('IconNavigasi/AccountIconNone.png')) }}"
                                                 class="w-full h-full object-cover"
                                                 onerror="this.onerror=null;this.src='{{ asset('IconNavigasi/AccountIconNone.png') }}';">
                                        </div>
                                        <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100">
                                            <img src="{{ asset($rank['icon']) }}" class="w-full h-full object-cover" title="{{ $rankName }}">
                                        </div>
                                    </a>

                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2 mb-0.5">
                                            <p class="text-[10px] uppercase font-bold text-gray-500 tracking-wider">Penjual</p>
                                            <span class="px-1.5 py-0.5 rounded-[4px] border bg-white/60 text-[10px] font-bold backdrop-blur-sm shadow-sm {{ $isAnimated ? 'shining-text' : $rank['color'] }}" style="{{ $isAnimated ? $rankStyle : '' }}">
                                                {{ $rankName }}
                                            </span>
                                        </div>

                                        <a href="{{ route('profile.show', ['username' => $seller->name]) }}" wire:navigate class="font-bold text-gray-900 text-base hover:text-orange-600 transition truncate block">
                                            {{ $product->shop->name }}
                                            @if($product->shop->is_verified)
                                                <svg class="w-4 h-4 text-blue-500 inline-block align-text-bottom" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                            @endif
                                        </a>
                                        <div class="text-xs text-gray-500 font-medium">
                                            {{ $product->shop->stats['total_products'] }} Produk • {{ $product->shop->stats['sold_products'] }} Terjual
                                        </div>
                                    </div>

                                    <a href="{{ route('chat.start', $seller->id) }}" wire:navigate class="p-2.5 bg-white/80 backdrop-blur text-blue-600 rounded-xl hover:bg-blue-50 border border-blue-100 transition shadow-sm" title="Chat Penjual">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- BAGIAN 2: Statistik Rating --}}
                        @php
                            $ratingAvg = $stats['avg'];
                            if($ratingAvg >= 4.0) {
                                $colorClass = 'green';
                                $strokeClass = 'from-green-400 via-green-200 to-green-400';
                            } elseif($ratingAvg >= 3.0) {
                                $colorClass = 'yellow';
                                $strokeClass = 'from-yellow-400 via-yellow-200 to-yellow-400';
                            } else {
                                $colorClass = 'red';
                                $strokeClass = 'from-red-400 via-red-200 to-red-400';
                            }
                        @endphp

                        <div class="lg:w-1/3 flex flex-col justify-center items-center lg:items-start lg:border-l lg:border-gray-100 lg:pl-12">
                            <div class="flex items-center gap-6 mb-6">
                                <div class="relative p-[4px] rounded-2xl overflow-hidden group">
                                    <div class="absolute inset-0 bg-gradient-to-br {{ $strokeClass }} animate-gradient-xy"></div>
                                    <div class="relative bg-white rounded-xl w-24 h-24 flex flex-col items-center justify-center shadow-sm">
                                        <span class="text-4xl font-black text-gray-800 tracking-tighter">{{ number_format($ratingAvg, 1) }}</span>
                                        <span class="text-[10px] font-bold text-gray-400 uppercase">dari 5</span>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex text-yellow-400 text-2xl mb-1">
                                        @for($i=1; $i<=5; $i++)
                                            <span class="{{ $i <= round($ratingAvg) ? 'drop-shadow-sm' : 'text-gray-200' }}">★</span>
                                        @endfor
                                    </div>
                                    <p class="text-sm font-bold text-gray-600">{{ $stats['count'] }} Ulasan</p>
                                    <p class="text-xs text-gray-400">Pembeli Puas</p>
                                </div>
                            </div>

                            <div class="space-y-2 w-full max-w-xs">
                                @foreach(range(5, 1) as $star)
                                <div class="flex items-center gap-3 text-xs">
                                    <span class="font-bold w-3 text-gray-600">{{ $star }}</span>
                                    <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden shadow-inner">
                                        @php
                                            $percent = $stats['count'] > 0 ? ($stats['stars'][$star] / $stats['count']) * 100 : 0;
                                            $barColor = match($star) {
                                                5 => 'bg-green-500',
                                                4 => 'bg-green-400',
                                                3 => 'bg-yellow-400',
                                                2 => 'bg-orange-400',
                                                1 => 'bg-red-500',
                                            };
                                        @endphp
                                        <div class="h-full {{ $barColor }} rounded-full transition-all duration-1000" style="width: {{ $percent }}%"></div>
                                    </div>
                                    <span class="text-gray-400 w-6 text-right font-mono">{{ $stats['stars'][$star] }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- LIST ULASAN --}}
            <div class="space-y-6">
                <div class="flex justify-between items-center px-2">
                    <h3 class="font-bold text-xl text-gray-800 flex items-center gap-2">
                        <span class="text-2xl">💬</span> Semua Ulasan
                    </h3>
                    <select onchange="updateSort(this.value)" class="text-sm border-gray-300 rounded-lg focus:ring-orange-500 focus:border-orange-500 text-gray-600 bg-white shadow-sm py-2 pl-3 pr-8 cursor-pointer hover:border-orange-400 transition">
                        <option value="latest" {{ request('sort') == 'latest' || !request('sort') ? 'selected' : '' }}>Terbaru</option>
                        <option value="highest" {{ request('sort') == 'highest' ? 'selected' : '' }}>Rating Tertinggi</option>
                        <option value="lowest" {{ request('sort') == 'lowest' ? 'selected' : '' }}>Rating Terendah</option>
                    </select>
                </div>

                @forelse($reviews as $review)
                    @php
                        $buyerRank = \App\Helpers\RankHelper::getRank($review->user);
                        $buyerRankName = $buyerRank['name'];
                        $isBuyerAnimated = in_array($buyerRankName, ['Diamond', 'Master', 'Godlike', 'Honored One', 'Trusted One']);
                        $buyerRankStyle = '';
                        if ($isBuyerAnimated) {
                            if ($buyerRankName == 'Diamond') $buyerRankStyle = 'background-image: linear-gradient(90deg, #0e7490, #22d3ee, #0e7490);';
                            elseif ($buyerRankName == 'Master') $buyerRankStyle = 'background-image: linear-gradient(90deg, #581c87, #c084fc, #581c87);';
                            elseif ($buyerRankName == 'Godlike') $buyerRankStyle = 'background-image: linear-gradient(90deg, #7f1d1d, #f87171, #dc2626, #7f1d1d);';
                            elseif ($buyerRankName == 'Honored One') $buyerRankStyle = 'background-image: linear-gradient(90deg, #4c1d95, #e9d5ff, #4c1d95);';
                            elseif ($buyerRankName == 'Trusted One') $buyerRankStyle = 'background-image: linear-gradient(90deg, #ff0000, #ffa500, #ffff00, #008000, #0000ff, #4b0082, #ee82ee, #ff0000); animation-duration: 2s;';
                        }
                    @endphp

                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:border-orange-200 transition duration-200 relative overflow-hidden">
                        <div class="flex items-start gap-4 relative z-10">

                            {{-- [PERBAIKAN 2: ICON RANK NGEBUG/DI DALAM] --}}
                            {{-- Solusi: Pindahkan icon badge KELUAR dari div yang punya overflow-hidden --}}
                            <div class="flex-shrink-0 relative">
                                <div class="w-10 h-10 rounded-full {{ $review->is_anonymous ? 'bg-gradient-to-br from-gray-600 to-gray-700' : 'bg-gray-200' }} flex items-center justify-center overflow-hidden border border-gray-100">
                                    @if($review->is_anonymous)
                                        <svg class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                    @else
                                        <img src="{{ $review->user->avatar ? asset('storage/'.$review->user->avatar) : asset('IconNavigasi/AccountIconNone.png') }}"
                                             onerror="this.onerror=null;this.src='{{ asset('IconNavigasi/AccountIconNone.png') }}';"
                                             class="w-full h-full object-cover">
                                    @endif
                                </div>

                                {{-- Icon Rank sekarang di LUAR div overflow-hidden, jadi bisa 'nempel' di pojok tanpa terpotong --}}
                                @if(!$review->is_anonymous)
                                    <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-white rounded-full border border-gray-100 flex items-center justify-center shadow-sm z-20">
                                        <img src="{{ asset($buyerRank['icon']) }}" class="w-full h-full object-cover">
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-start mb-1">
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-sm flex flex-wrap items-center gap-2">
                                            @if($review->is_anonymous)
                                                {{ substr($review->user->name, 0, 1) }}**** <span class="text-[10px] font-normal text-gray-500 bg-gray-100 px-1.5 py-0.5 rounded border border-gray-200">Anonim</span>
                                            @else
                                                {{ $review->user->name }}
                                                <span class="px-1.5 py-0.5 rounded-[3px] border text-[9px] font-bold uppercase tracking-wide {{ $isBuyerAnimated ? 'shining-text' : $buyerRank['color'] }} {{ str_replace('text-', 'border-', $buyerRank['color']) }}"
                                                      style="{{ $isBuyerAnimated ? $buyerRankStyle : '' }}">
                                                    {{ $buyerRankName }}
                                                </span>
                                            @endif
                                        </h4>
                                        <div class="flex text-yellow-400 text-xs mt-1">
                                            @for($i=1; $i<=5; $i++)
                                                <svg class="w-3.5 h-3.5" fill="{{ $i <= $review->rating ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="{{ $i <= $review->rating ? '0' : '1.5' }}" viewBox="0 0 20 20" class="{{ $i <= $review->rating ? '' : 'text-gray-300' }}"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            @endfor
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-400">{{ $review->created_at->isoFormat('D MMM Y') }}</span>
                                </div>

                                @if($review->comment)
                                    <div class="mt-3 text-gray-700 text-sm leading-relaxed bg-gray-50 p-3 rounded-xl rounded-tl-none border border-gray-100 relative">
                                        {{ $review->comment }}
                                    </div>
                                @endif

                                @if(isset($review->reply))
                                    <div class="mt-3 ml-4 pl-3 border-l-2 border-orange-200">
                                        <div class="flex items-center gap-1.5 mb-1">
                                            <svg class="w-3 h-3 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" /></svg>
                                            <span class="text-xs font-bold text-orange-600">Respon Penjual</span>
                                        </div>
                                        <p class="text-xs text-gray-600 italic">"{{ $review->reply }}"</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center bg-white rounded-xl border border-dashed border-gray-300">
                        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3 grayscale opacity-50 text-2xl">💬</div>
                        <h3 class="font-bold text-gray-800">Belum ada ulasan</h3>
                        <p class="text-gray-500 text-sm mt-1">Produk ini belum memiliki penilaian.</p>
                    </div>
                @endforelse
            </div>

            @if($reviews->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $reviews->links() }}
                </div>
            @endif

        </div>
    </div>

    <style>
        .animate-bounce-slow { animation: bounce 3s infinite; }
        @keyframes bounce { 0%, 100% { transform: translateY(-5%); } 50% { transform: translateY(5%); } }

        @keyframes slidingBg { 0% { background-position: 0% 0%; } 100% { background-position: 100% 0%; } }
        .animate-sliding-bg { animation: slidingBg 20s linear infinite alternate; }

        @keyframes gradient-xy { 0%, 100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }
        .animate-gradient-xy { background-size: 200% 200%; animation: gradient-xy 3s ease infinite; }

        @keyframes shineMove { 0% { background-position: 0% 50%; } 100% { background-position: 200% 50%; } }
        .shining-text { background-size: 200% auto; -webkit-background-clip: text; background-clip: text; color: transparent; animation: shineMove 3s linear infinite; font-weight: 800; }
    </style>

    <script>
        function updateSort(value) {
            let url = new URL(window.location.href);
            url.searchParams.set('sort', value);
            url.searchParams.delete('page');

            if (typeof Livewire !== 'undefined') {
                Livewire.navigate(url.toString());
            } else {
                window.location.href = url.toString();
            }
        }
    </script>
</x-app-layout>
