<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            {{-- Tombol Kembali Pintar --}}
            <a href="{{ url('/') }}" wire:navigate class="p-2 rounded-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-600 transition shadow-sm" title="Kembali">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tas Saya') }}
            </h2>
        </div>
    </x-slot>

    @php
        // [LOGIKA PAJAK] Ambil persentase pajak pembeli dari database
        $settings = \Illuminate\Support\Facades\DB::table('site_settings')->first();
        $buyerTaxRate = $settings ? (float)$settings->buyer_tax_percent : 0;
    @endphp

    <div class="py-12" x-data="cartPage({ taxRate: {{ $buyerTaxRate }} })">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            {{-- TAB SWITCHER --}}
            <div class="flex justify-center mb-8">
                <div class="bg-white p-1 rounded-xl shadow-sm border border-gray-200 inline-flex">
                    <button @click="activeTab = 'cart'"
                            :class="activeTab === 'cart' ? 'bg-orange-500 text-white shadow' : 'text-gray-500 hover:bg-gray-50'"
                            class="px-6 py-2.5 rounded-lg text-sm font-bold transition flex items-center gap-2">
                        🛒 Keranjang
                        <span class="bg-white text-orange-600 text-[10px] px-1.5 rounded-full">{{ $cartItems->count() }}</span>
                    </button>
                    <button @click="activeTab = 'wishlist'"
                            :class="activeTab === 'wishlist' ? 'bg-pink-500 text-white shadow' : 'text-gray-500 hover:bg-gray-50'"
                            class="px-6 py-2.5 rounded-lg text-sm font-bold transition flex items-center gap-2">
                        ❤️ Favorit
                        <span class="bg-white text-pink-600 text-[10px] px-1.5 rounded-full">{{ $wishlistItems->count() }}</span>
                    </button>
                </div>
            </div>

            {{-- KONTEN TAB: KERANJANG --}}
            <div x-show="activeTab === 'cart'" style="display: none;">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">

                    @if($cartItems->count() > 0)
                        <div class="divide-y divide-gray-100">
                            @foreach($cartItems as $item)
                                @php
                                    $product = $item->product;
                                    $shop = $product->shop;
                                    $seller = $shop->user; // Relasi ke user pemilik toko

                                    $isTopUp = $product->category->slug === 'top-up';

                                    // Helper Rank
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

                                <div class="p-6 flex flex-col sm:flex-row gap-6 items-start relative group hover:bg-gray-50 transition"
                                     x-data="{ qty: {{ $item->quantity }}, price: {{ $product->price }} }">

                                    {{-- Radio Button Pilih --}}
                                    <div class="flex-shrink-0 pt-8 sm:pt-0 self-center">
                                        <input type="radio" name="selected_item" value="{{ $product->id }}"
                                               @click="toggleItem({{ $product->id }}, '{{ $product->name }}', price, qty, {{ $isTopUp ? 'true' : 'false' }})"
                                               :checked="selectedProductId === {{ $product->id }}"
                                               class="w-5 h-5 text-orange-600 border-gray-300 focus:ring-orange-500 cursor-pointer rounded-full"
                                               {{ $product->stock <= 0 || $product->deleted_at ? 'disabled' : '' }}>
                                    </div>

                                    {{-- Gambar Produk --}}
                                    <div class="w-24 h-24 flex-shrink-0 bg-gray-100 rounded-xl overflow-hidden border border-gray-200 relative">
                                        @if($isTopUp)
                                            <div class="w-full h-full flex items-center justify-center bg-blue-50 p-2">
                                                <img src="{{ asset($product->game->currency_icon ?? $product->game->thumbnail) }}" class="w-full h-full object-contain drop-shadow-sm">
                                            </div>
                                        @else
                                            @if($product->image_path)
                                                <img src="{{ asset('storage/'.$product->image_path) }}" class="w-full h-full object-cover">
                                            @else
                                                <img src="{{ asset($product->game->thumbnail) }}" class="w-full h-full object-cover">
                                            @endif
                                        @endif

                                        @if($product->stock <= 0 || $product->deleted_at)
                                            <div class="absolute inset-0 bg-black/60 flex items-center justify-center text-center p-1">
                                                <span class="text-white text-[10px] font-bold border border-white px-1 py-0.5 rounded uppercase leading-tight">
                                                    {{ $product->deleted_at ? 'DIHAPUS' : 'HABIS' }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Info Produk & Seller --}}
                                    <div class="flex-1 w-full">

                                        {{-- HEADER: PROFIL PENJUAL (Ditambahkan) --}}
                                        <div class="flex items-center gap-2 mb-2 pb-2 border-b border-dashed border-gray-100 w-full">
                                            <div class="w-5 h-5 rounded-full bg-gray-200 overflow-hidden border border-gray-300">
                                                {{-- Logika: Logo Toko -> Avatar User -> Default --}}
                                                <img src="{{ $shop->logo ? asset('storage/'.$shop->logo) : ($seller->avatar ? asset('storage/'.$seller->avatar) : asset('IconNavigasi/AccountIconNone.png')) }}"
                                                     class="w-full h-full object-cover"
                                                     onerror="this.onerror=null;this.src='{{ asset('IconNavigasi/AccountIconNone.png') }}';">
                                            </div>
                                            <a href="{{ route('profile.show', ['username' => $seller->name]) }}" wire:navigate class="text-xs font-bold text-gray-700 truncate hover:text-orange-600 transition">
                                                {{ $shop->name }}
                                            </a>

                                            {{-- Badge Rank Seller --}}
                                            <div class="flex items-center gap-1 px-1.5 py-0.5 rounded border bg-gray-50 border-gray-200 ml-auto sm:ml-0">
                                                <img src="{{ $rank['icon'] }}" class="w-3 h-3">
                                                <span class="text-[9px] font-bold {{ $isAnimated ? 'shining-text' : $rank['color'] }}" style="{{ $isAnimated ? $rankStyle : '' }}">
                                                    {{ $rank['name'] }}
                                                </span>
                                            </div>
                                        </div>

                                        {{-- Detail Produk --}}
                                        <a href="{{ route('product.detail', $product->slug) }}" wire:navigate class="font-bold text-gray-800 text-lg leading-tight mb-1 hover:text-orange-600 hover:underline block">
                                            {{ $product->name }}
                                        </a>
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="bg-gray-100 text-gray-500 text-[10px] px-2 py-0.5 rounded font-bold border border-gray-200">
                                                {{ $product->game->name }}
                                            </span>
                                            @if($isTopUp)
                                                <span class="bg-blue-50 text-blue-600 text-[10px] px-2 py-0.5 rounded font-bold border border-blue-100">Top Up</span>
                                            @endif
                                        </div>

                                        <div class="text-orange-600 font-extrabold text-base">
                                            Rp <span x-text="new Intl.NumberFormat('id-ID').format(price)"></span>
                                        </div>
                                    </div>

                                    {{-- Kontrol Jumlah & Hapus --}}
                                    <div class="flex flex-col items-center justify-between gap-4 self-stretch">
                                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST" class="self-end">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-gray-300 hover:text-red-500 p-1 transition" title="Hapus">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </form>

                                        @if($product->stock > 0 && !$product->deleted_at)
                                            <div class="flex items-center border border-gray-300 rounded-lg h-8 bg-white">
                                                <button @click="if(qty > 1) { qty--; if(selectedProductId === {{ $product->id }}) selectedQty = qty; }" class="px-2 text-gray-500 hover:bg-gray-100 h-full border-r">-</button>
                                                <input type="text" x-model="qty" class="w-10 text-center border-none p-0 text-xs font-bold text-gray-700 focus:ring-0" readonly>
                                                <button @click="if(qty < {{ $product->stock }}) { qty++; if(selectedProductId === {{ $product->id }}) selectedQty = qty; }" class="px-2 text-gray-500 hover:bg-gray-100 h-full border-l">+</button>
                                            </div>
                                            <div class="text-[10px] text-gray-400">Sisa: {{ $product->stock }}</div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- BOTTOM BAR (CHECKOUT) --}}
                        <div class="bg-white border-t border-gray-200 p-4 sticky bottom-0 z-10 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">

                            {{-- FORM INPUT ID & ZONE (Muncul Jika Produk Top Up Dipilih) --}}
                            <div x-show="isTopUpSelected && selectedProductId" class="mb-4 bg-blue-50 p-4 rounded-xl border border-blue-100 animate-fade-in-down" style="display: none;">
                                <h4 class="font-bold text-blue-800 text-sm mb-2 flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    Data Akun Game (Wajib)
                                </h4>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="text-xs font-bold text-gray-500 mb-1 block">User ID</label>
                                        <input type="text" x-model="uid" class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 12345678">
                                    </div>
                                    <div>
                                        <label class="text-xs font-bold text-gray-500 mb-1 block">Zone ID</label>
                                        <input type="text" x-model="zone" class="w-full border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 1234">
                                    </div>
                                </div>
                                <p class="text-[10px] text-gray-400 mt-2 italic">*Pastikan data benar agar proses otomatis lancar.</p>
                            </div>

                            <div class="flex flex-col gap-3">
                                {{-- Rincian Biaya Real-time --}}
                                <div x-show="selectedProductId" class="space-y-1 border-b border-gray-100 pb-3" style="display: none;">
                                    <div class="flex justify-between text-xs text-gray-500">
                                        <span>Harga Barang (x<span x-text="selectedQty"></span>)</span>
                                        <span x-text="formatRupiah(baseTotal)"></span>
                                    </div>
                                    <div class="flex justify-between text-xs text-orange-600">
                                        <span>Biaya Layanan (Pajak <span x-text="taxRate"></span>%)</span>
                                        <span x-text="'+ ' + formatRupiah(taxTotal)"></span>
                                    </div>
                                </div>

                                <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                                    <div class="text-sm text-gray-600">
                                        Total Pembayaran: <span class="font-bold text-orange-600 text-xl" x-text="formatRupiah(totalPrice)"></span>
                                    </div>

                                    <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form" class="w-full sm:w-auto">
                                    @csrf
                                    <input type="hidden" name="product_id" x-model="selectedProductId">
                                    <input type="hidden" name="quantity" x-model="selectedQty">

                                    {{-- Input Hidden UID & Zone --}}
                                    <input type="hidden" name="uid" x-model="uid">
                                    <input type="hidden" name="zone" x-model="zone">

                                    <button type="button"
                                            @click="confirmCheckout()"
                                            :disabled="!selectedProductId"
                                            :class="!selectedProductId ? 'bg-gray-300 cursor-not-allowed' : 'bg-orange-600 hover:bg-orange-700 shadow-lg transform hover:-translate-y-1'"
                                            class="w-full px-8 py-3 text-white font-bold rounded-xl transition flex items-center justify-center gap-2">
                                        <span>Checkout Sekarang</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                    </button>
                                </form>
                                </div>
                            </div>
                        </div>

                    @else
                        <div class="p-12 text-center text-gray-400">
                            <div class="text-6xl mb-4 opacity-20">🛒</div>
                            <h3 class="font-bold text-gray-600 text-lg">Keranjang Kosong</h3>
                            <p class="text-sm">Yuk cari item impianmu!</p>
                            <a href="{{ route('home') }}" wire:navigate class="inline-block mt-4 px-6 py-2 bg-orange-500 text-white rounded-full font-bold text-sm hover:bg-orange-600 transition">Belanja Sekarang</a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- KONTEN TAB: FAVORIT --}}
            <div x-show="activeTab === 'wishlist'" style="display: none;">
                @if($wishlistItems->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($wishlistItems as $item)
                            @php
                                $product = $item->product;
                                $isTopUp = $product->category->slug === 'top-up';
                            @endphp
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden group hover:shadow-md transition relative">
                                <div class="h-40 bg-gray-100 relative overflow-hidden flex items-center justify-center">
                                    @if($isTopUp)
                                        <img src="{{ asset($product->game->currency_icon ?? $product->game->thumbnail) }}" class="w-1/2 h-1/2 object-contain group-hover:scale-110 transition duration-500">
                                    @else
                                        @if($product->image_path)
                                            <img src="{{ asset('storage/'.$product->image_path) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                        @else
                                            <img src="{{ asset($product->game->thumbnail) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                        @endif
                                    @endif

                                    <form action="{{ route('wishlist.destroy', $item->id) }}" method="POST" class="absolute top-2 right-2">
                                        @csrf @method('DELETE')
                                        <button class="bg-white/90 p-1.5 rounded-full text-gray-400 hover:text-red-500 shadow-sm transition" title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                        </button>
                                    </form>
                                </div>
                                <div class="p-4">
                                    <h3 class="font-bold text-gray-800 truncate mb-1">{{ $product->name }}</h3>
                                    <div class="flex justify-between items-center">
                                        <span class="text-orange-600 font-bold">Rp {{ number_format($product->price) }}</span>
                                        <a href="{{ route('product.detail', $product->slug) }}" wire:navigate class="text-xs bg-pink-50 text-pink-600 px-3 py-1 rounded-full font-bold hover:bg-pink-100 transition border border-pink-200">
                                            Lihat
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-12 text-center text-gray-400 bg-white rounded-xl border border-gray-200 border-dashed">
                        <div class="text-6xl mb-4 opacity-20">❤️</div>
                        <h3 class="font-bold text-gray-600 text-lg">Belum ada Favorit</h3>
                        <p class="text-sm">Simpan barang impianmu di sini.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- Script AlpineJS & SweetAlert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function cartPage(data) {
            return {
                activeTab: new URLSearchParams(window.location.search).get('tab') === 'wishlist' ? 'wishlist' : 'cart',
                selectedProductId: null,
                selectedQty: 0,
                selectedUnitPrice: 0,
                selectedProductName: '',
                taxRate: data.taxRate || 0,

                // Variable untuk form Top Up
                isTopUpSelected: false,
                uid: '',
                zone: '',

                toggleItem(id, name, unitPrice, qty, isTopUp) {
                    if (this.selectedProductId === id) {
                        // Uncheck
                        this.selectedProductId = null;
                        this.selectedProductName = '';
                        this.selectedQty = 0;
                        this.selectedUnitPrice = 0;
                        this.isTopUpSelected = false;
                    } else {
                        // Pilih Item
                        this.selectedProductId = id;
                        this.selectedProductName = name;
                        this.selectedQty = qty;
                        this.selectedUnitPrice = unitPrice;
                        this.isTopUpSelected = isTopUp;
                    }
                },

                get baseTotal() { return this.selectedUnitPrice * this.selectedQty; },
                get taxTotal() { return Math.ceil(this.baseTotal * (this.taxRate / 100)); },
                get totalPrice() { return this.baseTotal + this.taxTotal; },

                formatRupiah(number) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
                },

                confirmCheckout() {
                    // Validasi UID & Zone jika produk top up
                    if (this.isTopUpSelected) {
                        if (!this.uid || !this.zone) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Data Belum Lengkap!',
                                text: 'Mohon isi User ID dan Zone ID akun game Anda sebelum checkout.',
                                confirmButtonColor: '#f97316'
                            });
                            return;
                        }
                    }

                    Swal.fire({
                        title: 'Konfirmasi Checkout',
                        // Tampilkan info UID jika ada
                        html: `
                            <div class="text-left text-sm space-y-1">
                                <p>Produk: <b>${this.selectedProductName}</b></p>
                                ${this.isTopUpSelected ? `<p>Tujuan: <b>${this.uid} (${this.zone})</b></p>` : ''}
                                <p>Jumlah: <b>${this.selectedQty} item</b></p>
                                <hr class="my-2">
                                <div class="flex justify-between"><span>Harga:</span> <span>${this.formatRupiah(this.baseTotal)}</span></div>
                                <div class="flex justify-between text-orange-600"><span>Biaya Layanan (${this.taxRate}%):</span> <span>+ ${this.formatRupiah(this.taxTotal)}</span></div>
                                <div class="flex justify-between font-extrabold text-lg mt-1 border-t pt-1"><span>Total:</span> <span class="text-orange-600">${this.formatRupiah(this.totalPrice)}</span></div>
                            </div>
                        `,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#f97316',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, Bayar Sekarang!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('checkout-form').submit();
                        }
                    })
                }
            }
        }
    </script>

    <style>
        .animate-fade-in-down { animation: fadeInDown 0.3s ease-out; }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes shineMove { 0% { background-position: 0% 50%; } 100% { background-position: 200% 50%; } }
        .shining-text {
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: shineMove 3s linear infinite;
            font-weight: 800;
        }
    </style>
</x-app-layout>
