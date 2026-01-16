<x-app-layout>
    {{-- Container Utama dengan Alpine.js --}}
    @php
        // [BARU] Ambil Pengaturan Pajak dari Site Settings
        $settings = \Illuminate\Support\Facades\DB::table('site_settings')->first();
        $buyerTaxPercent = $settings ? (float) $settings->buyer_tax_percent : 0;
    @endphp

    <div class="bg-gray-50 min-h-screen py-8" x-data="productDetail({ taxRate: {{ $buyerTaxPercent }}, price: {{ $product->price }} })">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb Navigasi --}}
            <nav class="text-sm text-gray-500 mb-6 flex items-center gap-2 overflow-x-auto whitespace-nowrap pb-2">
                <a href="{{ route('home') }}" wire:navigate class="hover:text-orange-500 transition">Beranda</a>
                <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <a href="{{ route('game.detail', $product->game->slug) }}" wire:navigate class="hover:text-orange-500 transition">{{ $product->game->name }}</a>
                <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="text-gray-800 font-bold truncate">{{ $product->name }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- === KOLOM KIRI: DETAIL PRODUK === --}}
                <div class="lg:col-span-2 space-y-8">

                    {{-- 1. KARTU PRODUK UTAMA --}}
                    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden p-6 relative">
                         {{-- Dekorasi Background Halus --}}
                         <div class="absolute top-0 right-0 w-64 h-64 bg-orange-50 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none opacity-50"></div>

                        <div class="flex flex-col md:flex-row gap-8 relative z-10">

                            {{-- A. Gambar Produk --}}
                            <div class="w-full md:w-2/5 flex-shrink-0">
                                <div class="aspect-[4/3] md:aspect-square rounded-2xl overflow-hidden border border-gray-100 bg-gray-50 relative group shadow-inner">
                                    @if($product->image_path)
                                        <img src="{{ asset('storage/'.$product->image_path) }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                                    @else
                                        <img src="{{ asset($product->game->thumbnail) }}" class="w-full h-full object-cover opacity-90 transition duration-700 group-hover:scale-110">
                                        @if($product->game->currency_icon)
                                            <div class="absolute inset-0 flex items-center justify-center bg-black/10 backdrop-blur-[1px]">
                                                <img src="{{ asset($product->game->currency_icon) }}" class="w-24 h-24 drop-shadow-2xl animate-bounce-slow">
                                            </div>
                                        @endif
                                    @endif

                                    {{-- Overlay Stok Habis --}}
                                    @if($product->stock <= 0)
                                        <div class="absolute inset-0 bg-black/70 flex items-center justify-center z-10 backdrop-blur-sm">
                                            <div class="border-2 border-white text-white font-bold px-6 py-3 rounded-xl uppercase tracking-widest text-xl transform -rotate-12 shadow-2xl">
                                                Stok Habis
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- B. Info & Form Beli --}}
                            <div class="flex-1 flex flex-col">
                                <div class="flex justify-between items-start mb-3">
                                    <div class="flex flex-wrap gap-2 mb-2">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-100">
                                            {{ $product->category->name }}
                                        </span>
                                    </div>

                                    {{-- Wishlist Button --}}
                                    <button @click="toggleWishlist({{ $product->id }})"
                                            class="p-2.5 rounded-full hover:bg-pink-50 transition border border-gray-100 shadow-sm ml-2 flex-shrink-0 group"
                                            :class="isWishlist ? 'text-pink-500 bg-pink-50 border-pink-200' : 'text-gray-400 bg-white'">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:scale-110" :fill="isWishlist ? 'currentColor' : 'none'" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </button>
                                </div>

                                <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 leading-tight mb-4">{{ $product->name }}</h1>

                                {{-- Rating & Stock (Detail Utama) --}}
                                <div class="flex flex-wrap items-center gap-3 mb-6">
                                    {{-- Rating Badge --}}
                                    <div class="flex items-center gap-1.5 bg-yellow-50 px-3 py-1.5 rounded-xl border border-yellow-100 text-yellow-700">
                                        <svg class="w-4 h-4 text-yellow-500 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <span class="font-bold text-sm">{{ number_format($avgRating ?? 0, 1) }}</span>
                                        <span class="text-xs opacity-75">({{ $ratingCount ?? 0 }})</span>
                                    </div>

                                    {{-- Stock Badge --}}
                                    <div class="flex items-center gap-1.5 {{ $product->stock > 0 ? 'bg-green-50 border-green-100 text-green-700' : 'bg-red-50 border-red-100 text-red-700' }} px-3 py-1.5 rounded-xl border">
                                        <div class="w-2 h-2 rounded-full {{ $product->stock > 0 ? 'bg-green-500' : 'bg-red-500' }} animate-pulse"></div>
                                        <span class="font-bold text-sm">
                                            {{ $product->stock > 0 ? 'Stok: ' . $product->stock : 'Stok Habis' }}
                                        </span>
                                    </div>

                                    <span class="text-gray-300">|</span>
                                    <span class="text-xs font-medium text-gray-500">Terjual <b class="text-gray-900">{{ $soldCount }}</b></span>
                                </div>

                                {{-- Bagian Info Extra --}}
                                <div class="grid grid-cols-2 gap-3 mb-6">
                                    <div class="p-2.5 rounded-xl border border-gray-100 bg-gray-50/50 flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                        </div>
                                        <div>
                                            <p class="text-[10px] text-gray-500 font-bold uppercase">Pengiriman</p>
                                            <p class="text-xs font-bold text-gray-800">Otomatis / Instan</p>
                                        </div>
                                    </div>
                                    <div class="p-2.5 rounded-xl border border-gray-100 bg-gray-50/50 flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-green-100 text-green-600 flex items-center justify-center text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        </div>
                                        <div>
                                            <p class="text-[10px] text-gray-500 font-bold uppercase">Garansi</p>
                                            <p class="text-xs font-bold text-gray-800">Tersedia 100%</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-auto pt-4 border-t border-dashed border-gray-200">
                                    {{-- [MODIFIKASI] Rincian Harga & Pajak --}}
                                    <div class="space-y-2 mb-6">
                                        <div class="flex justify-between items-center text-sm text-gray-500">
                                            <span>Harga Barang (x<span x-text="qty"></span>)</span>
                                            <span class="font-bold" x-text="formatRupiah(basePrice)"></span>
                                        </div>
                                        <div class="flex justify-between items-center text-sm text-orange-600">
                                            <span>Biaya Layanan (Pajak <span x-text="taxRate"></span>%)</span>
                                            <span class="font-bold">+ <span x-text="formatRupiah(taxAmount)"></span></span>
                                        </div>
                                        <div class="flex justify-between items-end pt-2 border-t border-dashed border-gray-200">
                                            <div class="text-xs text-gray-500 mb-1.5 font-medium">Total Bayar:</div>
                                            <div class="text-4xl font-black text-orange-600 tracking-tight" x-text="formatRupiah(totalPrice)">
                                            </div>
                                        </div>
                                    </div>

                                    @if($product->stock > 0)
                                        <form action="{{ route('checkout.process') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                                            {{-- Form Input Top Up --}}
                                            @if(in_array($product->category->slug, ['top-up', 'item']))
                                                <div class="bg-blue-50 p-4 rounded-2xl border border-blue-100 mb-5 relative overflow-hidden">
                                                    <div class="absolute top-0 right-0 w-16 h-16 bg-blue-200 rounded-full blur-xl -mr-8 -mt-8 opacity-50"></div>
                                                    <div class="flex items-center gap-2 mb-3 text-blue-800 relative z-10">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        <label class="text-xs font-bold uppercase tracking-wide">Data Akun Game</label>
                                                    </div>
                                                    <div class="grid grid-cols-2 gap-3 relative z-10">
                                                        <input type="text" name="uid" placeholder="User ID" class="w-full text-sm border-gray-200 bg-white rounded-xl focus:ring-blue-500 focus:border-blue-500 shadow-sm" required>
                                                        <input type="text" name="zone" placeholder="Zone ID / Server" class="w-full text-sm border-gray-200 bg-white rounded-xl focus:ring-blue-500 focus:border-blue-500 shadow-sm" required>
                                                    </div>
                                                </div>
                                            @endif

                                            {{-- QUANTITY SELECTOR --}}
                                            <div class="flex items-center gap-4 mb-6">
                                                <div class="w-36">
                                                    <label class="text-[10px] font-bold text-gray-400 uppercase mb-1 block">Jumlah Beli</label>
                                                    <div class="flex items-center border border-gray-200 rounded-xl h-12 bg-gray-50 relative">
                                                        <button type="button" @click="qty > 1 ? qty-- : null" class="w-10 h-full text-gray-500 hover:bg-white hover:text-orange-600 font-bold rounded-l-xl transition focus:outline-none text-lg">-</button>
                                                        <input type="number" name="quantity" x-model="qty" class="w-full text-center border-none focus:ring-0 h-full text-gray-800 font-bold bg-transparent p-0" min="1" max="{{ $product->stock }}">
                                                        <button type="button" @click="qty < {{ $product->stock }} ? qty++ : null" class="w-10 h-full text-gray-500 hover:bg-white hover:text-orange-600 font-bold rounded-r-xl transition focus:outline-none text-lg">+</button>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- ACTION BUTTONS --}}
                                            <div class="flex gap-3">
                                                <button type="submit" class="flex-1 bg-gradient-to-r from-orange-500 to-red-600 text-white py-4 rounded-xl font-bold hover:shadow-lg hover:shadow-orange-500/30 transition transform active:scale-95 flex justify-center items-center gap-2">
                                                    <span>Beli Sekarang</span>
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                                </button>
                                                <button type="button" @click="addToCart({{ $product->id }})" class="px-6 py-4 border-2 border-orange-100 text-orange-600 rounded-xl font-bold hover:bg-orange-50 hover:border-orange-200 transition flex items-center gap-2">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                                </button>
                                            </div>
                                        </form>
                                    @else
                                        {{-- State Stok Habis --}}
                                        <div class="bg-gray-50 text-gray-500 p-6 rounded-2xl text-center border border-gray-200">
                                            <div class="text-3xl mb-2 opacity-50">🚫</div>
                                            <span class="font-bold block text-gray-700">Stok Habis</span>
                                            <p class="text-sm text-gray-400 mt-1">Produk ini sedang tidak tersedia saat ini.</p>
                                        </div>
                                    @endif

                                    {{-- [BARU] Tombol Tanya Produk --}}
                                    <div class="mt-6">
                                        @if(auth()->id() !== $product->shop->user_id)
                                            <a href="{{ route('chat.start', ['userId' => $product->shop->user_id, 'product_id' => $product->id]) }}"
                                               class="flex items-center justify-center gap-2 px-6 py-3 border border-gray-300 rounded-xl hover:bg-gray-50 transition font-semibold text-gray-700 w-full">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                                </svg>
                                                Tanyakan Produk
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    {{-- 2. TAB INFORMASI & ULASAN --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden" x-data="{ tab: 'desc' }">
                        <div class="flex border-b border-gray-100 overflow-x-auto">
                            <button @click="tab = 'desc'" :class="tab === 'desc' ? 'border-orange-500 text-orange-600 bg-orange-50' : 'border-transparent text-gray-500 hover:bg-gray-50'" class="flex-1 py-4 px-6 font-bold text-sm border-b-2 transition whitespace-nowrap">Deskripsi Produk</button>
                            <button @click="tab = 'guide'" :class="tab === 'guide' ? 'border-orange-500 text-orange-600 bg-orange-50' : 'border-transparent text-gray-500 hover:bg-gray-50'" class="flex-1 py-4 px-6 font-bold text-sm border-b-2 transition whitespace-nowrap">Cara Pembelian</button>
                            <button @click="tab = 'review'" :class="tab === 'review' ? 'border-orange-500 text-orange-600 bg-orange-50' : 'border-transparent text-gray-500 hover:bg-gray-50'" class="flex-1 py-4 px-6 font-bold text-sm border-b-2 transition whitespace-nowrap">
                                Ulasan <span class="bg-gray-200 text-gray-600 px-1.5 py-0.5 rounded-full text-xs ml-1">{{ $ratingCount ?? 0 }}</span>
                            </button>
                        </div>

                        <div class="p-6 md:p-8 min-h-[200px]">
                            <div x-show="tab === 'desc'" class="prose prose-orange max-w-none text-sm text-gray-700 whitespace-pre-line leading-relaxed" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                                {{ $product->description }}
                            </div>

                            <div x-show="tab === 'guide'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                                <div class="space-y-4">
                                    <div class="flex gap-4"><div class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold">1</div><div><h4 class="font-bold text-gray-800">Pilih Nominal</h4><p class="text-sm text-gray-600">Pilih jumlah item atau produk.</p></div></div>
                                    <div class="flex gap-4"><div class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold">2</div><div><h4 class="font-bold text-gray-800">Masukkan Data</h4><p class="text-sm text-gray-600">Isi User ID dan Zone ID dengan benar.</p></div></div>
                                    <div class="flex gap-4"><div class="flex-shrink-0 w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center font-bold">3</div><div><h4 class="font-bold text-gray-800">Selesai</h4><p class="text-sm text-gray-600">Tunggu proses ±{{ $avgDelivery }}.</p></div></div>
                                </div>
                            </div>

                           <div x-show="tab === 'review'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                                {{-- Header Review dengan Tombol Lihat Semua --}}
                                <div class="flex flex-wrap items-center justify-between gap-4 mb-6 border-b border-gray-100 pb-4">
                                    <div>
                                        <h4 class="font-bold text-gray-800">Ulasan Pembeli</h4>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="text-3xl font-black text-gray-800">{{ number_format($avgRating ?? 0, 1) }}</span>
                                            <div class="flex text-yellow-400 text-sm">
                                                @for($i=1; $i<=5; $i++)
                                                    <span>{{ $i <= round($avgRating ?? 0) ? '★' : '☆' }}</span>
                                                @endfor
                                            </div>
                                            <span class="text-xs me-80 text-gray-400">dari {{ $ratingCount ?? 0 }} ulasan</span>
                                              @if(($ratingCount ?? 0) > 0)
                                                  <a href="{{ route('product.reviews', $product->slug) }}" wire:navigate class="text-sm font-bold text-orange-600 hover:text-orange-700 hover:underline flex items-center gap-1">
                                                 Lihat Semua Ulasan
                                                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                                  </a>
                                              @endif
                                        </div>
                                    </div>
                                    </div>

                                {{-- List Review --}}
                                <div class="space-y-6 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                                    @forelse($reviews as $review)
                                        <div class="flex gap-4 border-b border-gray-50 pb-4 last:border-0">
                                            <div class="flex-shrink-0">
                                                @if($review->is_anonymous)
                                                    <div class="w-10 h-10 rounded-full bg-gray-600 flex items-center justify-center text-white text-xs font-bold">?</div>
                                                @else
                                                    <img src="{{ $review->user->avatar ? asset('storage/' . $review->user->avatar) : asset('IconNavigasi/AccountIconNone.png') }}"
                                                         onerror="this.onerror=null;this.src='{{ asset('IconNavigasi/AccountIconNone.png') }}';"
                                                         class="w-10 h-10 rounded-full bg-gray-200 object-cover">
                                                @endif
                                            </div>
                                            <div class="flex-1">
                                                <div class="flex justify-between items-start">
                                                    <div>
                                                        <h5 class="font-bold text-gray-900 text-sm">
                                                            @if($review->is_anonymous)
                                                                {{ substr($review->user_name ?? $review->user->name ?? 'User', 0, 1) }}**** (Anonim)
                                                            @else
                                                                {{ $review->user_name ?? $review->user->name ?? 'User' }}
                                                            @endif
                                                        </h5>
                                                        <div class="flex text-yellow-400 text-xs my-0.5">
                                                            @for($i=0; $i<$review->rating; $i++) ★ @endfor
                                                        </div>
                                                    </div>
                                                    <span class="text-[10px] text-gray-400">{{ \Carbon\Carbon::parse($review->created_at)->diffForHumans() }}</span>
                                                </div>
                                                @if($review->comment)
                                                    <p class="text-sm text-gray-600 mt-1 leading-relaxed bg-gray-50 p-2 rounded-lg rounded-tl-none">{{ $review->comment }}</p>
                                                @else
                                                    <p class="text-xs text-gray-400 italic mt-1">Tidak ada komentar.</p>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="flex flex-col items-center justify-center text-center py-12">
                                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-3xl mb-3 grayscale opacity-50">📝</div>
                                            <p class="font-bold text-gray-600">Belum ada ulasan</p>
                                            <p class="text-xs text-gray-400 mt-1">Jadilah yang pertama memberikan rating!</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 3. SECTION ITEM & AKUN LAINNYA --}}
                    <div class="mt-2" x-data="otherProductsList({{ $otherProducts }})">
                        <div class="flex flex-col md:flex-row justify-between items-end md:items-center mb-6 gap-4 border-b border-gray-200 pb-4">
                            <div>
                                <h3 class="font-bold text-xl text-gray-800 flex items-center gap-2">
                                    <span class="text-2xl">⚔️</span>
                                    Item & Akun {{ $product->game->name }}
                                </h3>
                                <p class="text-xs text-gray-500 mt-1 ml-1">Total <span x-text="products.length"></span> penawaran tersedia</p>
                            </div>
                            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                                <div class="relative w-full sm:w-56">
                                    <input type="text" x-model="search" placeholder="Cari item/akun..." class="pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-orange-500 focus:border-orange-500 w-full shadow-sm">
                                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </div>
                                <div class="relative">
                                    <select x-model="filter" class="border border-gray-300 rounded-lg text-sm py-2 pl-9 pr-8 focus:ring-orange-500 focus:border-orange-500 cursor-pointer bg-white shadow-sm appearance-none w-full sm:w-auto">
                                        <option value="newest">✨ Terbaru</option>
                                        <option value="cheapest">💰 Termurah</option>
                                        <option value="expensive">💎 Termahal</option>
                                    </select>
                                    <svg class="w-4 h-4 text-gray-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            <template x-for="item in filteredProducts" :key="item.id">
                                <a :href="'/item/' + item.slug" wire:navigate class="block group h-full">
                                    <div class="bg-white border border-gray-200 rounded-xl p-3 hover:border-orange-400 hover:shadow-lg hover:-translate-y-1 transition duration-300 h-full flex flex-col relative overflow-hidden">
                                        <div class="aspect-[4/3] bg-gray-100 rounded-lg overflow-hidden mb-3 relative border border-gray-100">
                                            <img :src="item.image" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">

                                            {{-- [BARU] Badge HOT / TERLARIS --}}
                                            <template x-if="item.label">
                                                <div class="absolute top-2 left-2 z-10 px-2 py-1 rounded bg-red-600 text-white text-[10px] font-bold uppercase tracking-wider shadow-sm" x-text="item.label"></div>
                                            </template>

                                            <template x-if="item.stock <= 0">
                                                <div class="absolute inset-0 bg-black/60 flex items-center justify-center backdrop-blur-[1px]"><span class="text-[10px] text-white font-bold border border-white px-2 py-1 rounded uppercase tracking-wide">HABIS</span></div>
                                            </template>
                                        </div>
                                        <div class="flex-1 flex flex-col">
                                            <h4 class="font-bold text-gray-800 text-sm line-clamp-2 leading-snug mb-1 group-hover:text-orange-600 transition" x-text="item.name"></h4>

                                            {{-- [MODIFIKASI] Rating, Stock & Terjual di Card --}}
                                            <div class="flex items-center gap-2 mt-2 mb-2 flex-wrap">
                                                 <div class="flex items-center gap-1 bg-yellow-50 px-1.5 py-0.5 rounded-md border border-yellow-100">
                                                    <svg class="w-3 h-3 text-yellow-500 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                    <span class="text-[10px] font-bold text-yellow-700" x-text="item.rating && item.rating > 0 ? parseFloat(item.rating).toFixed(1) : '0.0'"></span>
                                                 </div>
                                                 <div class="text-[10px] text-gray-500 font-medium">
                                                    <span x-text="'Terjual: ' + item.sold_count"></span>
                                                 </div>
                                            </div>

                                            <div class="text-[10px] font-medium px-1.5 py-0.5 rounded-md border w-fit mb-2"
                                                :class="item.stock > 0 ? 'bg-green-50 text-green-700 border-green-100' : 'bg-red-50 text-red-700 border-red-100'">
                                                <span x-text="item.stock > 0 ? 'Stok: ' + item.stock : 'Habis'"></span>
                                            </div>

                                            <div class="mt-auto pt-3 border-t border-dashed border-gray-100">
                                                <div class="text-orange-600 font-extrabold text-base" x-text="formatRupiah(item.price)"></div>
                                                <div class="flex items-center gap-1.5 mt-1.5">
                                                    <div class="w-4 h-4 rounded-full bg-gray-100 overflow-hidden border border-gray-200 flex-shrink-0">
                                                        <img :src="item.rank_icon" class="w-full h-full object-cover">
                                                    </div>
                                                    <span class="text-[10px] text-gray-500 truncate font-medium" x-text="limitStr(item.shop_name, 12)"></span>
                                                    {{-- [BARU] Icon Verified di Card --}}
                                                    <template x-if="item.is_verified">
                                                        <svg class="w-3 h-3 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </template>
                        </div>

                        <div x-show="filteredProducts.length === 0" class="text-center py-16 bg-white rounded-xl border border-dashed border-gray-300 mt-4">
                            <div class="text-5xl mb-3 opacity-30">🔍</div><h4 class="text-gray-800 font-bold">Tidak ditemukan</h4><p class="text-gray-500 text-sm mt-1">Coba kata kunci lain atau ubah filter.</p>
                        </div>

                        <div x-show="filteredListLength > limit" class="mt-8 text-center border-t border-gray-200 pt-6">
                            <button @click="limit += 6" class="group relative inline-flex items-center justify-center px-8 py-2.5 text-sm font-bold text-gray-600 transition-all duration-200 bg-white border-2 border-gray-200 rounded-full hover:border-orange-400 hover:text-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                                <span>Tampilkan Lebih Banyak</span>
                                <svg class="w-4 h-4 ml-2 transition-transform duration-200 group-hover:translate-y-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                        </div>
                    </div>

                </div>

                {{-- === KOLOM KANAN (SIDEBAR) === --}}
                <div class="space-y-8">

                    {{-- 1. KARTU PROFIL SELLER --}}
                    @php
                        $seller = $product->shop->user;
                        $rank = \App\Helpers\RankHelper::getRank($seller);
                        $bgColor = isset($rank['color']) ? str_replace('text-', 'bg-', $rank['color']) : 'bg-gray-500';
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

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 relative overflow-hidden group">
                        <div class="h-24 bg-gradient-to-b from-orange-300 to-white-400 relative z-0">
                            <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 10px 10px;"></div>
                        </div>
                        <div class="px-5 pb-6 relative z-10">
                            <div class="flex items-end gap-4 -mt-10">
                                {{-- Avatar Seller --}}
                                <a href="{{ route('profile.show', $seller->name) }}" wire:navigate class="relative flex-shrink-0 group-hover:scale-105 transition-transform duration-300">
                                    <div class="w-20 h-20 rounded-full border-[4px] border-white shadow-lg bg-white flex items-center justify-center overflow-hidden">
                                        <img src="{{ $product->shop->logo ? asset('storage/'.$product->shop->logo) : ($seller->avatar ? asset('storage/'.$seller->avatar) : asset('IconNavigasi/AccountIconNone.png')) }}"
                                             onerror="this.onerror=null;this.src='{{ asset('IconNavigasi/AccountIconNone.png') }}';"
                                             class="w-full h-full object-cover"
                                             alt="{{ $product->shop->name }}">
                                    </div>
                                    <div class="absolute bottom-0 right-0 w-6 h-6 bg-white rounded-full border border-gray-200 flex items-center justify-center shadow-sm" title="{{ $rank['name'] }}">
                                        <img src="{{ $rank['icon'] }}" class="w-full h-full object-cover">
                                    </div>
                                </a>

                                <div class="flex-1 min-w-0 pb-1">
                                    {{-- Nama Toko --}}
                                    <a href="{{ route('profile.show', $seller->name) }}" wire:navigate class="font-bold text-lg text-gray-900 flex items-center gap-1 leading-tight truncate hover:text-orange-600 transition">
                                        {{ $product->shop->name }}
                                        @if($product->shop->is_verified)
                                            <svg class="w-4 h-4 text-blue-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                        @endif
                                    </a>
                                    <div class="flex items-center gap-2 mt-1">
                                        {{-- Badge User Profile (Sudah Ada) --}}
                                        <span class="px-2 py-0.5 rounded border bg-white {{ str_replace('bg-', 'border-', $rank['bg']) }} text-[10px] font-bold uppercase tracking-wide flex items-center gap-1 shadow-sm {{ $isAnimated ? 'shining-text' : $rank['color'] }}" style="{{ $isAnimated ? $rankStyle : '' }}">{{ $rank['name'] }}</span>
                                        <span class="text-[10px] text-gray-500 font-mono border px-1.5 rounded bg-gray-50">Lv.{{ $seller->level }}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Statistik Realtime Grid 4 --}}
                            <div class="grid grid-cols-2 gap-2 border-t border-b border-gray-100 py-4 mt-4 mb-4">
                                {{-- 1. Rating --}}
                                <div class="text-center p-1.5 rounded-lg hover:bg-yellow-50 transition">
                                    <div class="text-[10px] text-gray-400 uppercase font-bold">Rating</div>
                                    <div class="text-sm font-bold text-yellow-500">{{ $product->shop->stats['rating'] }} ★</div>
                                </div>
                                {{-- 2. Total Produk --}}
                                <div class="text-center p-1.5 rounded-lg hover:bg-blue-50 transition border-l border-gray-100">
                                    <div class="text-[10px] text-gray-400 uppercase font-bold">Produk</div>
                                    <div class="text-sm font-bold text-gray-800">{{ $product->shop->stats['total_products'] }}</div>
                                </div>
                                {{-- 3. Terjual --}}
                                <div class="text-center p-1.5 rounded-lg hover:bg-green-50 transition border-t border-gray-100">
                                    <div class="text-[10px] text-gray-400 uppercase font-bold">Terjual</div>
                                    <div class="text-sm font-bold text-green-600">{{ $product->shop->stats['sold_products'] }}</div>
                                </div>
                                {{-- 4. Proses --}}
                                <div class="text-center p-1.5 rounded-lg hover:bg-purple-50 transition border-t border-l border-gray-100">
                                    <div class="text-[10px] text-gray-400 uppercase font-bold">Proses</div>
                                    <div class="text-sm font-bold text-purple-600">{{ $product->shop->stats['shipping_time'] }}</div>
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <a href="{{ route('chat.start', $seller->id) }}" wire:navigate class="flex-1 bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                                    Chat
                                </a>
                                {{-- Tombol Kunjungi --}}
                                <a href="{{ route('profile.show', $seller->name) }}" wire:navigate class="flex-1 border border-gray-300 text-gray-600 hover:bg-gray-50 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center">
                                    Kunjungi
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- 2. SIDEBAR: TOP UP TERMURAH --}}
                    <div>
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="font-bold text-gray-800">Top Up Termurah</h3>
                            <a href="{{ route('game.detail', $product->game->slug) }}" wire:navigate class="text-xs font-bold text-orange-500 hover:underline">Lihat Semua</a>
                        </div>

                        <div class="space-y-3 max-h-[500px] overflow-y-auto custom-scrollbar pr-1">
                            @forelse($similarProducts as $sim)
                                @php
                                    $simRank = \App\Helpers\RankHelper::getRank($sim->shop->user);
                                    // Hitung Badge di Blade Loop
                                    $sold = $sim->sold_count;
                                    $rating = $sim->average_rating;
                                    $simLabel = null;
                                    if ($sold >= 50) $simLabel = 'TERLARIS';
                                    elseif ($sold >= 10 && $rating >= 4.5) $simLabel = 'HOT';
                                @endphp
                                <a href="{{ route('product.detail', $sim->slug) }}" wire:navigate class="flex gap-3 bg-white p-3 rounded-xl border border-gray-100 hover:border-orange-300 hover:shadow-md transition group relative overflow-hidden">

                                    {{-- [BARU] Badge HOT / TERLARIS di Sidebar --}}
                                    @if($simLabel)
                                        <div class="absolute top-0 right-0 px-1.5 py-0.5 bg-red-600 text-white text-[8px] font-bold uppercase rounded-bl-lg">
                                            {{ $simLabel }}
                                        </div>
                                    @endif

                                    <div class="w-16 h-16 rounded-lg bg-blue-50 overflow-hidden flex-shrink-0 border border-blue-100 relative flex items-center justify-center p-2">
                                        <img src="{{ asset($sim->game->currency_icon ?? $sim->game->thumbnail) }}" class="w-full h-full object-contain group-hover:scale-110 transition drop-shadow-sm">
                                        @if($sim->stock <= 0)
                                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center"><span class="text-[8px] text-white font-bold border px-1 rounded">HABIS</span></div>
                                        @endif
                                    </div>

                                    <div class="flex-1 min-w-0 flex flex-col justify-center">
                                        <div class="text-sm font-bold text-gray-800 line-clamp-2 leading-tight group-hover:text-orange-600 transition">{{ $sim->name }}</div>

                                        {{-- [MODIFIKASI] Rating & Terjual di Sidebar --}}
                                        <div class="flex items-center justify-between mt-1.5 mb-1.5">
                                            <div class="flex items-center gap-1 text-xs text-yellow-500">
                                                <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                <span class="font-bold text-gray-600">{{ number_format($rating ?? 0, 1) }}</span>
                                            </div>
                                             <div class="text-[10px] text-gray-500 font-medium">
                                                Terjual {{ $sim->sold_count_real }}
                                            </div>
                                        </div>

                                        <div class="text-orange-600 font-extrabold text-sm mt-1">Rp {{ number_format($sim->price, 0, ',', '.') }}</div>

                                        <div class="flex items-center gap-1 mt-1">
                                            <div class="w-3 h-3 rounded-full overflow-hidden border border-gray-200">
                                                <img src="{{ $simRank['icon'] }}" class="w-full h-full object-cover">
                                            </div>
                                            <span class="text-[10px] text-gray-400 truncate">{{ $sim->shop->name }}</span>
                                            {{-- [BARU] Icon Verified di Sidebar --}}
                                            @if($sim->shop->is_verified)
                                                 <svg class="w-3 h-3 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="text-center py-6 text-gray-400 text-xs bg-white rounded-xl border border-dashed">
                                    Tidak ada paket Top Up.
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        function productDetail(data) {
            return {
                qty: 1,
                price: data.price,
                taxRate: data.taxRate,
                isWishlist: {{ $isWishlist ? 'true' : 'false' }},

                // [BARU] Logika Perhitungan Pajak & Total
                get basePrice() {
                    return this.price * this.qty;
                },
                get taxAmount() {
                    return Math.ceil(this.basePrice * (this.taxRate / 100));
                },
                get totalPrice() {
                    return this.basePrice + this.taxAmount;
                },
                formatRupiah(amount) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
                },

                addToCart(id) {
                    axios.post(`/cart/add/${id}`, { quantity: this.qty }).then(res => {
                        Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Produk masuk ke Troli.', toast: true, position: 'top-end', showConfirmButton: false, timer: 1500, timerProgressBar: true });
                        window.dispatchEvent(new CustomEvent('cart-updated'));
                    }).catch(err => {
                        if(err.response && err.response.status === 401) { window.location.href = "{{ route('login') }}"; }
                    });
                },
                toggleWishlist(id) {
                    axios.post(`/wishlist/toggle/${id}`).then(res => {
                        if(res.data.status === 'login_required') {
                            window.location.href = "{{ route('login') }}";
                        } else {
                            this.isWishlist = (res.data.status === 'added');
                            Swal.fire({ icon: this.isWishlist ? 'success' : 'info', title: this.isWishlist ? 'Disimpan ke Favorit' : 'Dihapus dari Favorit', toast: true, position: 'top-end', showConfirmButton: false, timer: 1500 });
                            window.dispatchEvent(new CustomEvent('wishlist-updated'));
                        }
                    });
                }
            }
        }
        function otherProductsList(data) {
            return {
                products: data, search: '', filter: 'newest', limit: 6,
                get filteredList() {
                    let result = this.products;
                    if (this.search) { result = result.filter(p => p.name.toLowerCase().includes(this.search.toLowerCase())); }
                    if (this.filter === 'cheapest') { result = result.sort((a, b) => a.price - b.price); } else if (this.filter === 'expensive') { result = result.sort((a, b) => b.price - a.price); } else { result = result.sort((a, b) => b.id - a.id); }
                    return result;
                },
                get filteredProducts() { return this.filteredList.slice(0, this.limit); },
                get filteredListLength() { return this.filteredList.length; },
                formatRupiah(amount) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount); },
                limitStr(str, length) { if (!str) return ''; return str.length > length ? str.substring(0, length) + '...' : str; }
            }
        }
    </script>
</x-app-layout>
