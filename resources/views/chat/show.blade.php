<x-app-layout>
    {{-- Header Chat --}}
    <x-slot name="header">
        <div class="flex items-center gap-3">
            {{-- Tombol Kembali --}}
            <a href="{{ route('chat.index') }}" wire:navigate class="p-2 rounded-full hover:bg-gray-100 text-gray-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>

            {{-- Ambil Data Lawan Bicara & Rank --}}
            @php
                $opponent = $conversation->opponent;
                $rank = \App\Helpers\RankHelper::getRank($opponent);
            @endphp

            <div class="flex items-center gap-3">
                {{-- Avatar dengan Border Rank --}}
                <div class="relative">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-sm border-2 {{ str_replace('bg-', 'border-', $rank['bg']) }} bg-gray-800 overflow-hidden">
                        <img src="{{ ($opponent->shop && $opponent->shop->logo) ? asset('storage/'.$opponent->shop->logo) : ($opponent->avatar ? asset('storage/'.$opponent->avatar) : asset('IconNavigasi/AccountIconNone.png')) }}"
                             onerror="this.onerror=null;this.src='{{ asset('IconNavigasi/AccountIconNone.png') }}';"
                             class="w-full h-full object-cover"
                             alt="{{ $opponent->name }}">
                    </div>

                    {{-- Icon Rank Kecil --}}
                    <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-white rounded-full border border-gray-200 flex items-center justify-center shadow-sm overflow-hidden">
                        <img src="{{ $rank['icon'] }}" class="w-full h-full object-cover" title="{{ $rank['name'] }}">
                    </div>

                    {{-- Indikator Dot Online (Overlay di Avatar) --}}
                    @if($opponent->isOnline())
                        <div class="absolute top-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full animate-pulse"></div>
                    @endif
                </div>

                {{-- Info Nama & Status --}}
                <div>
                    <div class="flex items-center gap-1.5">
                        <h2 class="font-bold text-gray-800 leading-tight">{{ $opponent->name }}</h2>
                        {{-- Badge Nama Rank --}}
                        <span class="text-[9px] px-1.5 py-0.5 rounded border bg-white {{ str_replace('bg-', 'border-', $rank['bg']) }} {{ $rank['color'] }} font-bold">
                            {{ $rank['name'] }}
                        </span>
                    </div>

                    {{-- Bagian Status Online/Offline --}}
                    <div class="flex items-center gap-2 text-xs text-gray-500 mt-0.5">
                        <span>{{ $opponent->role === 'admin' ? 'Admin' : ($opponent->shop ? 'Seller' : 'Buyer') }}</span>
                        <span>•</span>
                        <span class="font-mono">Lv.{{ $opponent->role === 'admin' ? 'MAX' : $opponent->level }}</span>

                        {{-- LOGIKA CEK ONLINE --}}
                        @if($opponent->isOnline())
                            <span class="ml-1 px-1.5 py-0.5 bg-green-100 text-green-600 text-[10px] font-bold rounded-full flex items-center gap-1 border border-green-200">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                Online
                            </span>
                        @else
                            <span class="ml-1 text-gray-400 text-[10px] bg-gray-100 px-1.5 py-0.5 rounded-full border border-gray-200">
                                Offline
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    {{-- Container Chat --}}
    <div class="max-w-4xl mx-auto md:py-6 h-[calc(100vh-65px)] md:h-[calc(100vh-140px)] flex flex-col">

        @php
            $oppAvatar = ($opponent->shop && $opponent->shop->logo)
                ? asset('storage/'.$opponent->shop->logo)
                : ($opponent->avatar ? asset('storage/'.$opponent->avatar) : asset('IconNavigasi/AccountIconNone.png'));
            $myAvatar = Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('IconNavigasi/AccountIconNone.png');
            $defAvatar = asset('IconNavigasi/AccountIconNone.png');
        @endphp

         {{-- [LOGIKA BARU] Tentukan visibilitas awal Card --}}
        @php
            // [LOGIKA SHOPEE] Jika Context (Produk/Transaksi) tidak terbawa dari Controller (misal buka dari list chat),
            // Cari otomatis dari pesan terakhir yang memiliki lampiran produk/transaksi.
            $isContextFromUrl = !empty($context); // Cek apakah context asli bawaan URL (misal dari tombol Tanya Produk)
            if (empty($context)) {
                // Ambil pesan terakhir yang punya product_id atau transaction_id
                $lastContextMsg = $conversation->messages()
                    ->where(function($q) {
                        $q->whereNotNull('product_id')->where('product_id', '!=', 0)
                          ->orWhere(function($q2) {
                              $q2->whereNotNull('transaction_id')->where('transaction_id', '!=', 0);
                          });
                    })
                    ->latest()
                    ->first();

                if ($lastContextMsg) {
                    // [FIX] Gunakan fallback fetch manual jika relasi di Model Message belum didefinisikan
                    if ($lastContextMsg->transaction_id) {
                        $trx = $lastContextMsg->transaction ?? \App\Models\Transaction::find($lastContextMsg->transaction_id);
                        if ($trx) {
                        $statusLabels = [
                            'unpaid' => 'Belum Bayar', 'paid' => 'Dibayar', 'processing' => 'Diproses',
                            'sent' => 'Dikirim', 'done' => 'Selesai', 'failed' => 'Gagal', 'canceled' => 'Batal'
                        ];
                        $statusColors = [
                            'unpaid' => 'bg-gray-100 text-gray-600 border-gray-200',
                            'paid' => 'bg-blue-100 text-blue-600 border-blue-200',
                            'processing' => 'bg-purple-100 text-purple-600 border-purple-200',
                            'sent' => 'bg-yellow-100 text-yellow-600 border-yellow-200',
                            'done' => 'bg-green-100 text-green-600 border-green-200',
                            'failed' => 'bg-red-100 text-red-600 border-red-200',
                            'canceled' => 'bg-red-100 text-red-600 border-red-200',
                        ];

                        $context = [
                            'type' => 'transaction',
                            'data' => $trx,
                            'status_label' => $statusLabels[$trx->status] ?? ucfirst($trx->status),
                            'status_color' => $statusColors[$trx->status] ?? 'bg-gray-100 text-gray-600',
                        ];
                        }
                    } elseif ($lastContextMsg->product_id) {
                        $prod = $lastContextMsg->product ?? \App\Models\Product::find($lastContextMsg->product_id);
                        if ($prod) {
                            $context = [
                                'type' => 'product',
                                'data' => $prod,
                            ];
                        }
                    }
                }
            }

            // [BARU] Ambil ID Pesan Context untuk fitur "Ingat Batal" (Persistence)
            $contextMessageId = 'null';
            if (isset($lastContextMsg) && $lastContextMsg) {
                $contextMessageId = $lastContextMsg->id;
            }

            $initialShowContext = 'true';

            // [FIX] Jika Context berasal dari History (bukan dari URL) DAN Pesan terakhir adalah dari SAYA,
            // Maka sembunyikan card secara default. (Asumsinya kita sudah merespon, jadi tidak perlu lihat card lagi).
            if (!$isContextFromUrl) {
                $lastMsgCheck = $conversation->messages()->latest()->first();
                if ($lastMsgCheck && $lastMsgCheck->sender_id == Auth::id()) {
                    $initialShowContext = 'false';
                }
            }

            // [FIX] Definisikan $latestMsg agar tidak error di Blade View saat pengecekan kondisi
            $latestMsg = $conversation->messages()->latest()->first();

            // [BARU] Ambil ID Seller untuk logika tombol dinamis di JS
            $shopUserId = 'null';
            if (isset($context)) {
                $item = ($context['type'] == 'transaction') ? $context['data']->product : $context['data'];
                $shopUserId = $item->shop->user_id;
            }
        @endphp

        <div class="bg-[#efeae2] border border-gray-200 md:rounded-lg shadow-lg flex-1 flex flex-col overflow-hidden relative"
             x-data="chatRoom({{ $conversation->id }}, {{ Auth::id() }}, '{{ $oppAvatar }}', '{{ $myAvatar }}', '{{ $defAvatar }}', {{ isset($context) && $context['type'] == 'product' ? $context['data']->id : 'null' }}, {{ isset($context) && $context['type'] == 'transaction' ? $context['data']->id : 'null' }}, {{ $initialShowContext }}, {{ $shopUserId }}, {{ $contextMessageId }}, {{ $isContextFromUrl ? 'true' : 'false' }})"
             x-init="initChat()">

            {{-- Background --}}
            <div class="absolute inset-0 opacity-5 pointer-events-none"
                 style="background-image: url('https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png'); background-repeat: repeat;">
            </div>

            {{-- [UPDATE] Context Card (Product / Transaction) --}}
            @if(isset($context))
                <div x-show="showContext" x-transition class="bg-white border-b border-gray-200 p-3 flex items-center gap-4 sticky top-0 z-30 shadow-sm">
                    @php
                        $item = ($context['type'] == 'transaction') ? $context['data']->product : $context['data'];
                        $imageUrl = $item->image_path ? asset('storage/'.$item->image_path) : asset($item->game->thumbnail ?? 'IconNavigasi/AccountIconNone.png');
                    @endphp

                    {{-- Foto --}}
                    <div class="w-14 h-14 bg-gray-100 rounded-lg overflow-hidden border border-gray-200 flex-shrink-0">
                        <img src="{{ $imageUrl }}" class="w-full h-full object-cover">
                    </div>

                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <h3 class="font-bold text-gray-800 text-sm truncate">{{ $item->name }}</h3>

                        @if($context['type'] == 'transaction')
                            {{-- Tampilan Transaksi --}}
                            <div class="flex flex-col gap-0.5 mt-0.5">
                                <p class="text-[10px] text-gray-500">Invoice: <span class="font-mono font-bold text-gray-700">#{{ $context['data']->invoice_code }}</span></p>
                                <span class="inline-flex w-fit items-center px-1.5 py-0.5 rounded text-[9px] font-bold border {{ $context['status_color'] }}">
                                    {{ $context['status_label'] }}
                                </span>
                            </div>
                        @else
                            {{-- Tampilan Produk --}}
                            <p class="text-blue-600 font-bold text-sm">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            <div class="flex items-center gap-2 mt-0.5">
                                @if($item->stock > 0)
                                    <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-bold border border-green-200">Stok: {{ $item->stock }}</span>
                                @else
                                    <span class="text-[10px] bg-red-100 text-red-700 px-2 py-0.5 rounded-full font-bold border border-red-200">Habis</span>
                                @endif
                            </div>
                        @endif
                    </div>

                    {{-- Tombol Aksi --}}
                    @if($context['type'] == 'transaction')
                        @if(Auth::id() == $item->shop->user_id)
                            {{-- Tampilan Seller: Update Status Pesanan --}}
                            @php $trxStatus = $context['data']->status; @endphp

                            @if($trxStatus == 'paid')
                                <button @click="newMessage = 'Halo kak, pesanan #{{ $context['data']->invoice_code }} sedang kami proses ya. Mohon ditunggu.'; $refs.messageInput.focus(); closeContext()"
                                        class="px-3 py-1.5 bg-blue-600 text-white text-[10px] font-bold rounded-lg hover:bg-blue-700 transition shadow-sm">
                                    Info Diproses
                                </button>
                            @elseif($trxStatus == 'processing')
                                <button @click="newMessage = 'Halo kak, pesanan #{{ $context['data']->invoice_code }} sudah kami kirim ya. Silakan dicek.'; $refs.messageInput.focus(); closeContext()"
                                        class="px-3 py-1.5 bg-purple-600 text-white text-[10px] font-bold rounded-lg hover:bg-purple-700 transition shadow-sm">
                                    Info Dikirim
                                </button>
                            @elseif($trxStatus == 'sent')
                                <button @click="newMessage = 'Halo kak, pesanan #{{ $context['data']->invoice_code }} statusnya sudah terkirim. Apakah sudah diterima?'; $refs.messageInput.focus(); closeContext()"
                                        class="px-3 py-1.5 bg-green-600 text-white text-[10px] font-bold rounded-lg hover:bg-green-700 transition shadow-sm">
                                    Konfirmasi Sampai
                                </button>
                            @else
                                <button @click="newMessage = 'Halo kak, ada yang bisa dibantu terkait pesanan #{{ $context['data']->invoice_code }}?'; $refs.messageInput.focus(); closeContext()"
                                        class="px-3 py-1.5 bg-gray-600 text-white text-[10px] font-bold rounded-lg hover:bg-gray-700 transition shadow-sm">
                                    Bantu Pesanan
                                </button>
                            @endif
                        @else
                            {{-- Tampilan Buyer --}}
                            @if(isset($latestMsg) && $latestMsg->sender_id == $item->shop->user_id)
                                {{-- Jika Seller sudah balas, tampilkan tombol ke Produk --}}
                                <div class="flex gap-2">
                                    <a href="{{ route('product.detail', $item->slug) }}" target="_blank"
                                       class="px-3 py-1.5 bg-orange-500 text-white text-[10px] font-bold rounded-lg hover:bg-orange-600 transition shadow-sm flex items-center gap-1">
                                        Lihat Produk
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                    </a>
                                    <button @click="closeContext()" class="px-3 py-1.5 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-lg hover:bg-gray-200 transition border border-gray-200">
                                        Batal
                                    </button>
                                </div>
                            @else
                                <div class="flex gap-2">
                                    <button @click="newMessage = 'Halo Admin, saya mau tanya status pesanan #{{ $context['data']->invoice_code }} ({{ $item->name }}) yang statusnya {{ $context['status_label'] }}. Mohon infonya?'; $refs.messageInput.focus()"
                                            class="px-3 py-1.5 bg-blue-600 text-white text-[10px] font-bold rounded-lg hover:bg-blue-700 transition shadow-sm">
                                        Tanya Status
                                    </button>
                                    <button @click="closeContext()" class="px-3 py-1.5 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-lg hover:bg-gray-200 transition border border-gray-200">
                                        Batal
                                    </button>
                                </div>
                            @endif
                        @endif
                    @else
                        @if(Auth::id() == $item->shop->user_id)
                            {{-- Tampilan Seller: Konfirmasi Ready --}}
                            <div class="flex gap-2">
                                <button @click="newMessage = 'Halo kak, produk {{ $item->name }} ready ya. Silakan diorder.'; $refs.messageInput.focus(); closeContext()"
                                        class="px-3 py-1.5 bg-green-50 text-green-600 text-[10px] font-bold rounded-lg hover:bg-green-100 transition border border-green-100">
                                    Konfirmasi Ready
                                </button>
                                <button @click="closeContext()" class="px-3 py-1.5 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-lg hover:bg-gray-200 transition border border-gray-200">
                                    Batal
                                </button>
                            </div>
                        @else
                            {{-- Tampilan Buyer --}}
                            {{-- [UPDATE] Logika Tombol Dinamis menggunakan AlpineJS (Realtime) --}}
                            <div x-show="isSellerReplied" class="flex gap-2" style="display: none;">
                                <a href="{{ route('product.detail', $item->slug) }}" target="_blank"
                                   @click="closeContext()" class="px-3 py-1.5 bg-orange-500 text-white text-[10px] font-bold rounded-lg hover:bg-orange-600 transition border border-orange-600 shadow-sm flex items-center gap-1">
                                    Beli Sekarang
                                </a>
                                <button @click="closeContext()" class="px-3 py-1.5 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-lg hover:bg-gray-200 transition border border-gray-200">
                                    Batal
                                </button>
                            </div>
                            <div x-show="!isSellerReplied" class="flex gap-2">
                                <button @click="newMessage = 'Halo, apakah produk {{ $item->name }} ini ready?'; $refs.messageInput.focus(); closeContext()"
                                        class="px-3 py-1.5 bg-blue-50 text-blue-600 text-[10px] font-bold rounded-lg hover:bg-blue-100 transition border border-blue-100">
                                    Tanya Stok
                                </button>
                                <button @click="closeContext()" class="px-3 py-1.5 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-lg hover:bg-gray-200 transition border border-gray-200">
                                    Batal
                                </button>
                            </div>
                        @endif
                    @endif

                    {{-- Tombol Tutup Card --}}
                    <button @click="closeContext()" class="text-gray-400 hover:text-gray-600 ml-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                    </button>
                </div>
            @endif

            {{-- AREA PESAN --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-2 relative z-10" id="chat-container">

                <template x-for="msg in messages" :key="msg.id">
                    {{-- 1. CONTAINER: Cek is_system untuk posisi tengah --}}
                    <div class="flex w-full group transition-all items-end gap-2"
                         :class="msg.is_system ? 'justify-center my-4' : (msg.sender_id == myId ? 'justify-end' : 'justify-start')">

                        {{-- AVATAR LAWAN (KIRI) --}}
                        <template x-if="!msg.is_system && msg.sender_id != myId">
                            <img :src="opponentAvatar" x-on:error="$el.src = defaultAvatar" class="w-8 h-8 rounded-full object-cover shadow-sm mb-1 bg-gray-200 border border-white">
                        </template>

                        {{--
                            2. BUBBLE / CARD DESIGN
                            - Jika SYSTEM: Bentuk Kotak (rounded-lg), abu-abu netral, border tegas, shadow tipis.
                            - Jika USER: Bubble chat biasa hijau/putih.
                        --}}
                        <div class="max-w-[75%] md:max-w-[65%] text-sm relative leading-relaxed transition-all"
                             :class="msg.is_system
                                ? 'bg-gray-50 border border-gray-300 text-gray-700 text-xs px-5 py-3 rounded-lg shadow-sm text-center select-none'
                                : (msg.sender_id == myId
                                    ? 'bg-[#d9fdd3] text-gray-800 rounded-lg rounded-tr-none shadow-sm px-2 py-1.5'
                                    : 'bg-white text-gray-800 rounded-lg rounded-tl-none shadow-sm px-2 py-1.5')">

                            {{-- [BARU] NAMA PENGIRIM --}}
                            <template x-if="!msg.is_system">
                                <div class="text-[10px] font-bold mb-0.5 opacity-75"
                                     :class="msg.sender_id == myId ? 'text-orange-700' : 'text-teal-700'"
                                     x-text="msg.sender ? msg.sender.name : 'User'"></div>
                            </template>

                            {{-- A. PESAN DIHAPUS --}}
                            <template x-if="msg.is_revoked && !msg.is_system">
                                <div class="flex items-center gap-2 text-gray-500 italic py-1 px-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg>
                                    <span>Pesan ini telah dihapus</span>
                                </div>
                            </template>

                            {{-- B. PESAN NORMAL / SISTEM --}}
                            <template x-if="!msg.is_revoked">
                                <div>
                                    {{-- Gambar --}}
                                    <template x-if="msg.attachment">
                                        <div class="mb-1 rounded-lg overflow-hidden cursor-pointer bg-black/5" @click="showImage(msg.attachment)">
                                            <img :src="'/storage/' + msg.attachment" class="max-w-full max-h-64 object-cover">
                                        </div>
                                    </template>

                                    {{-- Teks --}}
                                    <template x-if="msg.body">
                                        <div class="relative group/text flex items-center gap-2"
                                             :class="msg.is_system ? 'justify-center' : ''">

                                            {{-- [MODIFIKASI] Icon Info untuk System (Tampil lebih rapi di samping teks) --}}
                                            <template x-if="msg.is_system">
                                                <div class="bg-gray-200 rounded-full p-1 shrink-0">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-600" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                                    </svg>
                                                </div>
                                            </template>

                                            {{-- Isi Pesan --}}
                                            <p x-text="msg.body" class="whitespace-pre-wrap break-words inline"
                                               :class="msg.is_system ? 'font-semibold' : ''"></p>
                                        </div>
                                    </template>

                                    {{-- Footer: Waktu & Status (HANYA MUNCUL JIKA BUKAN SYSTEM) --}}
                                    <template x-if="!msg.is_system">
                                        <div class="text-[10px] text-gray-500 text-right mt-1 flex justify-end items-center gap-1 select-none">
                                            <span x-show="msg.is_edited" class="italic mr-1">(diedit)</span>
                                            <span x-text="formatTime(msg.created_at)"></span>
                                            <template x-if="msg.sender_id == myId">
                                                <span :class="msg.is_read ? 'text-blue-500' : 'text-gray-400'">
                                                    {{-- Icon Double Tick ala WhatsApp --}}
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M18 7l-1.41-1.41-6.34 6.34 1.41 1.41L18 7zm4.24-1.41L11.66 16.17 7.48 12l-1.41 1.41L11.66 19l12-12-1.42-1.41zM.41 13.41L6 19l1.41-1.41L1.83 12 .41 13.41z"/></svg>
                                                </span>
                                            </template>
                                        </div>
                                    </template>

                                    {{-- DROPDOWN MENU (HANYA MUNCUL JIKA BUKAN SYSTEM) --}}
                                    <template x-if="!msg.is_system">
                                        <div class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 transition-opacity z-20"
                                             x-data="{ openMenu: false }">
                                            <button @click="openMenu = !openMenu" class="p-1 bg-black/10 rounded-full hover:bg-black/20 text-gray-600">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" /></svg>
                                            </button>

                                            <div x-show="openMenu" @click.outside="openMenu = false"
                                                 class="absolute right-0 mt-1 w-32 bg-white rounded-md shadow-lg border border-gray-100 overflow-hidden z-50 text-sm origin-top-right"
                                                 style="display: none;">

                                                <button @click="deleteMsg(msg.id, 'me'); openMenu = false" class="w-full text-left px-4 py-2 hover:bg-gray-50 text-gray-700 flex items-center gap-2">
                                                    🗑️ Hapus (Saya)
                                                </button>

                                                <template x-if="msg.sender_id == myId">
                                                    <div>
                                                        <button @click="editMsg(msg); openMenu = false" class="w-full text-left px-4 py-2 hover:bg-gray-50 text-blue-600 flex items-center gap-2 border-t border-gray-100">
                                                            ✏️ Edit
                                                        </button>
                                                        <button @click="deleteMsg(msg.id, 'everyone'); openMenu = false" class="w-full text-left px-4 py-2 hover:bg-red-50 text-red-600 flex items-center gap-2">
                                                            🚫 Hapus (Semua)
                                                        </button>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </template>

                                </div>
                            </template>

                            {{-- Segitiga Bubble (HANYA MUNCUL JIKA BUKAN SYSTEM) --}}
                            <template x-if="!msg.is_system">
                                <div class="absolute top-0 w-0 h-0 border-[6px] border-transparent"
                                     :class="msg.sender_id == myId ? 'right-[-6px] border-t-[#d9fdd3] border-l-[#d9fdd3]' : 'left-[-6px] border-t-white border-r-white'"></div>
                            </template>

                        </div>

                        {{-- AVATAR SAYA (KANAN) --}}
                        <template x-if="!msg.is_system && msg.sender_id == myId">
                            <img :src="myAvatar" x-on:error="$el.src = defaultAvatar" class="w-8 h-8 rounded-full object-cover shadow-sm mb-1 bg-gray-200 border border-white">
                        </template>
                    </div>
                </template>

                {{-- Loading --}}
                <div x-show="isLoading" class="flex justify-center py-4"><span class="loading loading-spinner text-gray-400 text-xs">Memuat pesan...</span></div>
                <div x-show="!isLoading && messages.length === 0" class="text-center py-10"><div class="bg-yellow-50 text-yellow-800 text-xs px-4 py-2 rounded-lg inline-block shadow-sm border border-yellow-200">🔒 Mulai percakapan dengan sopan.</div></div>
            </div>

            {{-- INPUT AREA --}}
            <div class="p-3 bg-[#f0f2f5] shrink-0 flex items-end gap-2 border-t border-gray-200 relative z-20">

                {{-- Preview Gambar --}}
                <div x-show="filePreview" class="absolute bottom-16 left-4 bg-white p-2 rounded-lg shadow-lg border border-gray-200 flex flex-col items-center gap-1 z-30">
                    <div class="relative">
                        <img :src="filePreview" class="w-24 h-24 object-cover rounded-md">
                        <button @click="clearFile" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-0.5 hover:bg-red-600 shadow"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" /></svg></button>
                    </div>
                    <span class="text-[10px] text-gray-500 truncate w-24 text-center" x-text="fileName"></span>
                </div>

                <form @submit.prevent="sendMessage" class="flex-1 flex gap-2 items-center">

                    {{-- Tombol Attachment --}}
                    <label class="cursor-pointer p-2 rounded-full hover:bg-gray-200 text-gray-500 transition">
                        <input type="file" class="hidden" accept="image/*" @change="handleFileUpload">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 rotate-45" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                        </svg>
                    </label>

                    {{-- Input Text --}}
                    <div class="flex-1 bg-white rounded-xl shadow-sm border border-white focus-within:border-gray-300 transition overflow-hidden flex items-center px-4 py-2">
                        <input type="text" x-model="newMessage" x-ref="messageInput"
                               class="w-full border-none focus:ring-0 p-0 text-gray-800 placeholder-gray-500 text-sm"
                               :placeholder="isEditing ? 'Edit pesan...' : 'Ketik pesan...'"
                               autocomplete="off">
                    </div>

                    <button type="button" x-show="isEditing" @click="cancelEdit" class="text-xs text-red-500 font-bold hover:underline">Batal</button>

                    <button type="submit"
                            :disabled="!newMessage.trim() && !fileToUpload"
                            class="bg-[#008069] hover:bg-[#006d59] text-white p-3 rounded-full shadow-md transition transform active:scale-90 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center">
                        <template x-if="isEditing">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                        </template>
                        <template x-if="!isEditing">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 translate-x-0.5" viewBox="0 0 20 20" fill="currentColor"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" /></svg>
                        </template>
                    </button>
                </form>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function chatRoom(conversationId, userId, opponentAvatar, myAvatar, defaultAvatar, contextProductId, contextTransactionId, initialShowContext, shopUserId, contextMessageId, isContextFromUrl) {
            return {
                showContext: initialShowContext, // [UPDATE] Kontrol visibilitas card dinamis
                messages: [],
                newMessage: '',
                myId: userId,
                opponentAvatar: opponentAvatar,
                myAvatar: myAvatar,
                defaultAvatar: defaultAvatar,
                chatBox: null,
                isLoading: true,
                shopUserId: shopUserId, // ID Seller untuk cek balasan

                isContextFromUrl: isContextFromUrl, // [BARU] Cek apakah user datang dari link Tanya Produk
                contextMessageId: contextMessageId, // ID Pesan yang memicu context
                // [BARU] Simpan ID Context
                contextProductId: contextProductId,
                contextTransactionId: contextTransactionId,

                initialLoadDone: false,
                poller: null,

                fileToUpload: null,
                filePreview: null,
                fileName: '',

                isEditing: false,
                editingMsgId: null,

                // [COMPUTED] Cek apakah Seller sudah membalas pertanyaan produk ini
                get isSellerReplied() {
                    if (!this.contextProductId && !this.contextTransactionId) return false;
                    if (!this.shopUserId) return false;

                    // [FIX] Jika user datang dari tombol "Tanya Produk" (URL),
                    // paksa tampilkan tombol "Tanya Stok" (return false) agar user bisa bertanya, abaikan history lama.
                    if (this.isContextFromUrl) return false;

                    let lastBuyerAskIndex = -1;

                    // 1. Cari pesan terakhir dari Buyer (Saya) yang terkait produk/transaksi ini
                    for (let i = this.messages.length - 1; i >= 0; i--) {
                        const msg = this.messages[i];
                        if (msg.sender_id == this.myId) {
                            if ((this.contextProductId && msg.product_id == this.contextProductId) ||
                                (this.contextTransactionId && msg.transaction_id == this.contextTransactionId)) {
                                lastBuyerAskIndex = i;
                                break;
                            }
                        }
                    }

                    // Jika Buyer belum pernah tanya (di history loaded), anggap belum dibalas -> Tampilkan Tombol Tanya
                    if (lastBuyerAskIndex === -1) return false;

                    // 2. Cek apakah ada pesan dari Seller SETELAH pesan tanya tersebut
                    for (let i = lastBuyerAskIndex + 1; i < this.messages.length; i++) {
                        if (this.messages[i].sender_id == this.shopUserId) {
                            return true; // Ada balasan seller -> Tampilkan Tombol Beli
                        }
                    }

                    return false; // Belum ada balasan setelah tanya terakhir
                },

                initChat() {
                    this.chatBox = document.getElementById('chat-container');
                    this.fetchMessages(true);

                    // [LOGIKA BARU] Cek apakah user pernah menutup (Batal) card untuk pesan ini
                    if (this.contextMessageId && localStorage.getItem('dismissed_msg_' + conversationId) == this.contextMessageId) {
                        this.showContext = false;
                    }

                    this.poller = setInterval(() => this.fetchMessages(false), 3000);
                },

                // -----------------------------------------------------------------
                // Menangani Error 404/403 (Deleted Chat)
                // -----------------------------------------------------------------
                fetchMessages(forceScroll = false) {
                    axios.get(`/api/chat/${conversationId}/messages`)
                        .then(res => {
                            const isNewMessage = res.data.length > this.messages.length;
                            const isAtBottom = this.chatBox.scrollHeight - this.chatBox.scrollTop <= this.chatBox.clientHeight + 150;
                            this.messages = res.data;
                            this.isLoading = false;

                            // [FIX REALTIME] Jika ada pesan baru dengan Context (Produk/Trx) tapi Card belum muncul, Reload halaman.
                            if (isNewMessage) {
                                const lastMsg = this.messages[this.messages.length - 1];

                                // [LOGIKA RELOAD] Reload jika pesan baru punya context DAN kita belum punya context card
                                // Pastikan pesan bukan dari kita sendiri (kecuali kita ingin sync antar tab)
                                if (lastMsg && lastMsg.sender_id != this.myId && (lastMsg.product_id || lastMsg.transaction_id)) {
                                    // Cek apakah card sedang tampil (contextProductId/TransactionId terisi dari Blade)
                                    if (!this.contextProductId && !this.contextTransactionId) {
                                        setTimeout(() => window.location.reload(), 500);
                                        return;
                                    }
                                }
                            }

                            // [UPDATE] Auto-fill message if context exists and chat is empty
                            @if(isset($context))
                                if (!this.initialLoadDone && this.messages.length === 0) {
                                    // Logic auto-fill dipindah ke tombol klik di atas agar lebih user friendly
                                    // Tapi jika ingin auto-focus:
                                    this.$nextTick(() => this.$refs.messageInput.focus());
                                }
                            @endif
                            this.initialLoadDone = true;

                            // [FIX] Cek apakah ada pesan lawan yang belum dibaca, jika ada tandai sebagai read
                            if (this.messages.some(msg => msg.sender_id != this.myId && !msg.is_read)) {
                                this.markAsRead();
                            }

                            if (forceScroll || (isNewMessage && isAtBottom)) {
                                this.$nextTick(() => this.scrollToBottom());
                            }
                        })
                        .catch(err => {
                            console.error(err);

                            // Jika Backend melempar error 404 (Not Found) atau 403 (Forbidden)
                            // Artinya chat sudah dihapus oleh lawan bicara atau sistem
                            if (err.response && (err.response.status === 404 || err.response.status === 403)) {

                                clearInterval(this.poller); // Matikan polling agar tidak spam error

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Percakapan Berakhir',
                                    text: 'Percakapan ini telah dihapus oleh pengguna lain atau tidak lagi tersedia.',
                                    confirmButtonText: 'Kembali',
                                    confirmButtonColor: '#008069',
                                    allowOutsideClick: false,
                                    allowEscapeKey: false
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        Livewire.navigate("{{ route('chat.index') }}");
                                    }
                                });
                            }
                        });
                },

                handleFileUpload(e) {
                    const file = e.target.files[0];
                    if (!file) return;
                    if (file.size > 5 * 1024 * 1024) {
                        Swal.fire('File terlalu besar', 'Maksimal 5MB', 'warning');
                        return;
                    }
                    this.fileToUpload = file;
                    this.fileName = file.name;

                    const reader = new FileReader();
                    reader.onload = (e) => this.filePreview = e.target.result;
                    reader.readAsDataURL(file);
                },
                clearFile() {
                    this.fileToUpload = null;
                    this.filePreview = null;
                    this.fileName = '';
                    document.querySelector('input[type="file"]').value = '';
                },

                closeContext() {
                    this.showContext = false;
                    // [LOGIKA BARU] Simpan ID pesan ke LocalStorage agar card tidak muncul lagi saat refresh
                    if (this.contextMessageId) {
                        localStorage.setItem('dismissed_msg_' + conversationId, this.contextMessageId);
                    }
                },

                sendMessage() {
                    if (!this.newMessage.trim() && !this.fileToUpload) return;

                    if (this.isEditing) {
                        this.performUpdate();
                    } else {
                        this.performSend();
                    }
                },

                performSend() {
                    const formData = new FormData();
                    formData.append('body', this.newMessage);
                    if (this.fileToUpload) formData.append('attachment', this.fileToUpload);

                    // [BARU] Kirim Context ID ke Server
                    if (this.contextProductId) formData.append('product_id', this.contextProductId);
                    if (this.contextTransactionId) formData.append('transaction_id', this.contextTransactionId);

                    // [FIX] Tutup card otomatis setelah pesan dikirim (baik manual atau via tombol)
                    this.closeContext();

                    this.newMessage = '';
                    this.clearFile();

                    axios.post(`/api/chat/${conversationId}/send`, formData)
                        .then(() => this.fetchMessages(true))
                        .catch(() => Swal.fire('Error', 'Gagal mengirim pesan', 'error'));
                },

                markAsRead() {
                    // Pastikan Anda memiliki route POST /api/chat/{id}/read di backend untuk update database
                    axios.post(`/api/chat/${conversationId}/read`)
                        .catch(err => console.warn('Gagal update status read', err));
                },

                editMsg(msg) {
                    this.isEditing = true;
                    this.editingMsgId = msg.id;
                    this.newMessage = msg.body;
                    document.querySelector('input[type="text"]').focus();
                },
                cancelEdit() {
                    this.isEditing = false;
                    this.editingMsgId = null;
                    this.newMessage = '';
                },
                performUpdate() {
                    axios.patch(`/api/message/${this.editingMsgId}/edit`, { body: this.newMessage })
                        .then(() => {
                            this.fetchMessages(false);
                            this.cancelEdit();
                        })
                        .catch(() => Swal.fire('Error', 'Gagal mengedit pesan', 'error'));
                },

                deleteMsg(msgId, type) {
                    const title = type === 'everyone' ? 'Hapus untuk Semua Orang?' : 'Hapus untuk Saya?';
                    const text = type === 'everyone' ? 'Pesan akan diganti dengan "Pesan dihapus" di kedua sisi.' : 'Pesan ini akan hilang dari tampilan Anda saja.';

                    Swal.fire({
                        title: title,
                        text: text,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'Ya, Hapus'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete(`/api/message/${msgId}/delete`, { data: { type: type } })
                                .then(() => this.fetchMessages(false))
                                .catch(() => Swal.fire('Error', 'Gagal menghapus', 'error'));
                        }
                    });
                },

                showImage(path) {
                    Swal.fire({
                        imageUrl: '/storage/' + path,
                        imageAlt: 'Gambar',
                        showConfirmButton: false,
                        background: 'transparent',
                        padding: 0,
                        width: 'auto'
                    });
                },

                scrollToBottom() {
                    this.chatBox.scrollTop = this.chatBox.scrollHeight;
                },
                formatTime(dateString) {
                    return new Date(dateString).toLocaleTimeString('en-GB', { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit' }) + ' WIB';

                }
            }
        }
    </script>

    {{-- Script untuk Flash Message (jika redirect dari Inbox) --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if(session('success'))
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif
    </script>
</x-app-layout>
