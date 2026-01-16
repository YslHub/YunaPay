<x-app-layout>
    {{-- Container Utama dengan Alpine Data untuk Modal Review --}}
    <div class="py-12 bg-gray-50 min-h-screen" x-data="reviewModal()">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <div class="flex items-center gap-3">
                    <a href="{{ url('/') }}" wire:navigate class="p-2 rounded-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-600 transition shadow-sm" title="Kembali">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    </a>
                    <h2 class="font-bold text-2xl text-gray-900">Riwayat Belanja</h2>
                </div>

                {{-- Style untuk Animasi Text (Opsional) --}}
                <style>
                    @keyframes shineMove { 0% { background-position: 0% 50%; } 100% { background-position: 200% 50%; } }
                    .shining-text { background-size: 200% auto; -webkit-background-clip: text; background-clip: text; color: transparent; animation: shineMove 3s linear infinite; font-weight: 800; }
                </style>
            </div>

            {{-- Alert Session --}}
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    {{ session('error') }}
                </div>
            @endif

            {{-- NAVIGASI KATEGORI PESANAN (TAB) --}}
            <div class="flex overflow-x-auto pb-2 mb-6 gap-2 no-scrollbar">
                @php
                    $tabs = [
                        'all' => 'Semua',
                        'unpaid' => 'Belum Bayar',
                        'process' => 'Diproses',
                        'done' => 'Selesai',
                        'to_review' => 'Belum Diulas',
                        'cancelled' => 'Dibatalkan',
                    ];
                    // Ambil status dari URL, default 'all'
                    // Ini variable PENTING untuk fitur menetap di tab
                    $currentStatus = request('status', 'all');
                @endphp

                @foreach($tabs as $key => $label)
                    <a href="{{ route('buyer.orders', ['status' => $key]) }}" wire:navigate
                       class="relative px-6 py-2.5 rounded-xl text-xs font-bold whitespace-nowrap transition-all duration-200 border flex items-center gap-2
                              {{ $currentStatus == $key ? 'bg-gray-900 text-white border-gray-900 shadow-md transform scale-105' : 'bg-white text-gray-500 border-gray-200 hover:bg-gray-50 hover:border-gray-300' }}">
                        {{ $label }}

                        {{-- NOTIFIKASI RED DOT ANGKA --}}
                        @if($key == 'to_review' && isset($unreviewedCount) && $unreviewedCount > 0)
                             <span class="flex items-center justify-center bg-red-500 text-white text-[10px] font-bold px-1.5 min-w-[18px] h-[18px] rounded-full shadow-sm">
                                {{ $unreviewedCount }}
                             </span>
                        @endif
                    </a>
                @endforeach
            </div>

            {{-- LIST PESANAN --}}
            @if($orders->count() > 0)
                <div class="space-y-6">
                    @foreach($orders as $order)
                        @php
                            $product = $order->product;
                            $shop = $product->shop;
                            $isTopUp = $product->category->slug === 'top-up';

                            // Helper Rank
                            $rank = \App\Helpers\RankHelper::getRank($shop->user);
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

                        <div class="bg-white border border-gray-200 rounded-2xl p-5 hover:shadow-lg transition-all duration-300 relative overflow-hidden group">

                            {{-- Header Card: Invoice & Status --}}
                            <div class="flex flex-wrap justify-between items-center gap-3 mb-5 pb-4 border-b border-dashed border-gray-200">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 border border-gray-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Invoice</span>
                                            <a href="{{ route('transaction.show', $order->invoice_code) }}" wire:navigate class="font-mono font-bold text-blue-600 text-sm hover:underline">#{{ $order->invoice_code }}</a>
                                        </div>
                                        <div class="text-[10px] text-gray-400 font-medium">{{ $order->created_at->setTimezone('Asia/Jakarta')->format('d M Y • H:i') }} WIB</div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    {{-- Status Badge --}}
                                    @php
                                        $statusColor = match($order->status) {
                                            'pending' => 'bg-orange-100 text-orange-600',
                                            'paid' => 'bg-blue-100 text-blue-700',
                                            'processing' => 'bg-yellow-100 text-yellow-700',
                                            'sent' => 'bg-purple-100 text-purple-700',
                                            'done' => 'bg-green-100 text-green-700',
                                            'completed' => 'bg-green-100 text-green-700', // Jaga-jaga jika ada status completed
                                            'cancelled' => 'bg-red-100 text-red-700',
                                            'refunded' => 'bg-red-100 text-red-700',
                                            default => 'bg-gray-100 text-gray-600',
                                        };
                                        $statusLabel = match($order->status) {
                                            'pending' => 'Menunggu Pembayaran',
                                            'paid' => 'Sudah Dibayar',
                                            'processing' => 'Sedang Diproses',
                                            'sent' => 'Dikirim',
                                            'done' => 'Selesai',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Dibatalkan',
                                            'refunded' => 'Refunded (Reported)',
                                            default => $order->status,
                                        };
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider shadow-sm {{ $statusColor }}">
                                        {{ $statusLabel }}
                                    </span>

                                    {{-- Tombol Report (Dipindah ke Header) --}}
                                    @if(in_array($order->status, ['paid', 'processing', 'sent', 'done', 'completed']))
                                        <button type="button"
                                            onclick="openReportModal('{{ $order->product->shop->user_id }}', '{{ $order->id }}', '{{ addslashes($order->product->shop->name) }}')"
                                            class="text-gray-400 hover:text-red-500 transition"
                                            title="Laporkan Masalah">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                        </button>
                                    @endif

                                    {{-- Tombol Hapus Riwayat --}}
                                    @if(in_array($order->status, ['done', 'completed', 'cancelled', 'refunded']))
                                        <form id="delete-history-{{ $order->id }}" action="{{ route('buyer.order.destroy', $order->id) }}" method="POST">
                                            @csrf @method('DELETE')

                                            {{-- [KUNCI PERBAIKAN] Input ini mengirim status tab saat ini ke controller --}}
                                            <input type="hidden" name="redirect_tab" value="{{ $currentStatus }}">

                                            <button type="button" onclick="confirmDeleteHistory('{{ $order->id }}')" class="text-gray-400 hover:text-red-500 transition" title="Hapus Riwayat">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            {{-- Body Card: Produk & Aksi --}}
                            <div class="flex flex-col lg:flex-row gap-6">

                                {{-- KIRI: Gambar & Info Produk --}}
                                <div class="w-24 h-24 flex-shrink-0 rounded-xl bg-gray-100 border border-gray-200 overflow-hidden relative flex items-center justify-center">
                                    @if($isTopUp)
                                        <div class="p-2 w-full h-full flex items-center justify-center bg-blue-50">
                                            <img src="{{ asset($product->game->currency_icon ?? $product->game->thumbnail) }}" class="w-full h-full object-contain">
                                        </div>
                                    @else
                                        @if($product->image_path)
                                            <img src="{{ asset('storage/'.$product->image_path) }}" class="w-full h-full object-cover">
                                        @else
                                            <img src="{{ asset($product->game->thumbnail ?? 'https://via.placeholder.com/150') }}" class="w-full h-full object-cover">
                                        @endif
                                    @endif

                                    @if($product->trashed())
                                        <div class="absolute inset-0 bg-black/60 flex items-center justify-center">
                                            <span class="text-[9px] text-white font-bold border border-white px-1 rounded uppercase">DIHAPUS</span>
                                        </div>
                                    @endif
                                </div>

                                {{-- TENGAH: Detail Produk --}}
                                <div class="flex-1 min-w-0">
    <div class="flex items-center gap-2 mb-1">
        <span class="text-[10px] font-bold px-2 py-0.5 rounded border {{ $isTopUp ? 'bg-blue-50 text-blue-600 border-blue-200' : 'bg-purple-50 text-purple-600 border-purple-200' }}">
            {{ $product->category->name }}
        </span>
        <span class="text-[10px] font-bold text-gray-500 bg-gray-100 px-2 py-0.5 rounded border border-gray-200">
            {{ $product->game->name }}
        </span>

        {{-- ========================================================= --}}
        {{-- FEATURE BARU: BADGE PRODUK DIUPDATE --}}
        {{-- ========================================================= --}}
        @if($product && $product->updated_at > $order->created_at)
            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-yellow-100 text-yellow-800 border border-yellow-200" title="Penjual mengubah deskripsi/harga produk ini setelah Anda membeli">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Produk Diupdate
            </span>
        @endif
    </div>

    <h4 class="font-bold text-gray-900 text-lg leading-snug line-clamp-2 mb-1">
        {{ $product->name }}
    </h4>
    <p class="text-xs text-gray-500 mb-3 font-medium">Jumlah: <span class="text-gray-800 font-bold">{{ $order->quantity }} item</span></p>

    {{-- Info Toko --}}
    <div class="flex flex-wrap items-center gap-2 mt-1">
        <a href="{{ route('profile.show', ['username' => $shop->user->name]) }}" wire:navigate class="flex items-center gap-2 bg-gray-50 px-2 py-1 rounded-lg border border-gray-100 hover:bg-gray-100 transition group/shop">
            <div class="w-5 h-5 rounded-full bg-gray-200 overflow-hidden border border-gray-300">
                {{-- PERBAIKAN: Mengambil avatar dari user milik shop ($shop->user->avatar) --}}
                <img src="{{ $shop->user->avatar ? asset('storage/'.$shop->user->avatar) : asset('IconNavigasi/AccountIconNone.png') }}"
                     onerror="this.onerror=null;this.src='{{ asset('IconNavigasi/AccountIconNone.png') }}';"
                     class="w-full h-full object-cover">
            </div>
            <span class="text-xs font-bold text-gray-600 group-hover/shop:text-orange-600 transition">{{ $shop->name }}</span>
        </a>

        <div class="flex items-center px-1.5 py-0.5 rounded border bg-white border-gray-200 shadow-sm ml-1">
            <span class="text-[9px] uppercase {{ $isAnimated ? 'shining-text' : $rank['color'] . ' font-bold' }}" style="{{ $isAnimated ? $rankStyle : '' }}">
                {{ $rank['name'] }}
            </span>
        </div>

        {{-- [BARU] Tombol Tanya Penjual (Chat dengan Konteks Transaksi) --}}
        <a href="{{ route('chat.start', ['userId' => $shop->user_id, 'transaction_id' => $order->id]) }}" wire:navigate class="text-blue-500 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded-lg border border-blue-100 transition flex items-center gap-1 text-[10px] font-bold" title="Chat Penjual">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
            Chat
        </a>
    </div>
</div>

                                {{-- KANAN: Harga & Tombol Aksi --}}
                                <div class="lg:w-72 flex flex-col gap-4 lg:border-l lg:border-gray-100 lg:pl-6 pt-4 lg:pt-0 border-t border-gray-100 lg:border-t-0">
                                    <div class="w-full bg-gray-50 rounded-xl p-3 border border-gray-200">
                                        @php
                                            $buyerTax = $order->buyer_tax_amount ?? 0;
                                            $basePrice = $order->amount - $buyerTax;
                                        @endphp

                                        <div class="flex justify-between items-center text-xs text-gray-500 mb-1">
                                            <span>Harga Produk:</span>
                                            <span class="font-medium text-gray-700">Rp {{ number_format($basePrice, 0, ',', '.') }}</span>
                                        </div>

                                        <div class="flex justify-between items-center text-xs text-orange-600 mb-2" title="Biaya Layanan / Pajak Admin">
                                            <span>Biaya Layanan (Tax):</span>
                                            <span>+ Rp {{ number_format($buyerTax, 0, ',', '.') }}</span>
                                        </div>

                                        <div class="border-t border-gray-200 pt-2 flex justify-between items-center">
                                            <span class="text-[10px] font-bold text-gray-400 uppercase">Total Bayar</span>
                                            <span class="text-lg font-bold text-gray-900">Rp {{ number_format($order->amount, 0, ',', '.') }}</span>
                                        </div>
                                    </div>

                                    <div class="flex flex-col gap-2 w-full">

                                        @if($order->status == 'pending')
                                            @if(!$product->trashed())
                                                <div x-data="{
                                                        deadline: {{ $order->created_at->addDay()->timestamp * 1000 }},
                                                        now: new Date().getTime(),
                                                        timeLeft: '...',
                                                        init() { this.tick(); setInterval(() => { this.now = new Date().getTime(); this.tick(); }, 1000); },
                                                        tick() {
                                                            const distance = this.deadline - this.now;
                                                            if (distance < 0) { this.timeLeft = 'Expired'; }
                                                            else {
                                                                const h = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                                                const m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                                                this.timeLeft = h + ' jam ' + m + ' menit';
                                                            }
                                                        }
                                                    }"
                                                    class="text-[10px] font-bold text-orange-600 flex items-center gap-1 justify-center bg-orange-50 px-2 py-1 rounded border border-orange-100 mb-2">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    <span x-text="timeLeft"></span>
                                                </div>
                                                <a href="{{ route('transaction.payment', $order->invoice_code) }}" wire:navigate class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg font-bold text-sm text-center shadow-sm transition w-full">Bayar Sekarang</a>
                                            @endif
                                            <button onclick="confirmCancelOrder('{{ $order->id }}', 'pending')" class="text-red-500 text-xs font-bold hover:underline text-center w-full">Batalkan Pesanan</button>
                                            <form id="cancel-pending-form-{{ $order->id }}" action="{{ route('transaction.cancel', $order->id) }}" method="POST" class="hidden">@csrf</form>

                                        @elseif($order->status == 'paid')
                                            <div class="text-xs text-center text-blue-600 bg-blue-50 px-2 py-2 rounded-lg border border-blue-100 font-bold mb-1">⏳ Menunggu Penjual</div>
                                            <button onclick="confirmCancelOrder('{{ $order->id }}', 'paid')" class="text-xs text-red-500 hover:text-red-700 border border-red-200 px-3 py-1.5 rounded hover:bg-red-50 transition text-center">Batalkan & Refund</button>
                                            <form id="cancel-paid-form-{{ $order->id }}" action="{{ route('buyer.order.cancel', $order->id) }}" method="POST" class="hidden">@csrf @method('PATCH')</form>

                                        @elseif($order->status == 'sent')
                                            <form action="{{ route('buyer.order.complete', $order->id) }}" method="POST" class="w-full">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-bold text-sm w-full shadow-sm transition">Pesanan Diterima</button>
                                            </form>

                                        @elseif(in_array($order->status, ['done', 'completed']))
                                            {{-- Tombol Review / Bintang --}}
                                            @if(!$order->review)
                                                <button @click="openModal({{ $order->id }}, '{{ addslashes($product->name) }}', '{{ addslashes($shop->name) }}')"
                                                        class="bg-gradient-to-b from-yellow-300 to-yellow-400 text-yellow-900 px-4 py-2 rounded-lg text-sm font-bold hover:from-yellow-400 hover:to-yellow-500 transition shadow-sm border border-yellow-400 w-full flex items-center justify-center gap-1">
                                                    <span>★</span> Beri Ulasan
                                                </button>
                                            @else
                                                <div class="text-xs text-gray-500 font-medium text-center bg-gray-50 py-1 rounded border border-gray-100">
                                                    Anda memberi <span class="text-yellow-500 font-bold">★ {{ $order->review->rating }}</span>
                                                </div>
                                            @endif

                                            @if(!$product->trashed())
                                                <a href="{{ route('product.detail', $product->slug) }}" wire:navigate class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-bold text-xs shadow-md transition flex items-center justify-center gap-2 w-full group">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                                    </svg>
                                                    Beli Lagi
                                                </a>
                                            @endif

                                        @elseif($order->status == 'cancelled')
                                            <div class="text-center mb-2">
                                                <span class="text-red-600 font-bold text-sm bg-red-50 px-3 py-1 rounded-full border border-red-100">
                                                    Dibatalkan
                                                </span>

                                                {{-- Pesan Dibatalkan Oleh Siapa --}}
                                                <div class="mt-2 text-xs font-medium">
                                                    @if($order->cancelled_by == 'buyer')
                                                        <span class="text-gray-500">Oleh: <span class="text-gray-700 font-bold">Anda</span></span>
                                                    @elseif($order->cancelled_by == 'seller')
                                                        <span class="text-red-500">Oleh: <span class="font-bold">Penjual</span> 😞</span>
                                                    @elseif($order->cancelled_by == 'system')
                                                        <span class="text-gray-500">Oleh: <span class="font-bold">Sistem (Otomatis)</span></span>
                                                    @else
                                                        <span class="text-gray-400">-</span>
                                                    @endif
                                                </div>

                                                <div class="text-[10px] text-gray-400 mt-1">Dana dikembalikan ke saldo</div>
                                            </div>
                                            @if(!$product->trashed())
                                                <a href="{{ route('product.detail', $product->slug) }}" wire:navigate class="text-xs text-gray-500 underline hover:text-orange-500 mt-1 text-center block">Beli Ulang</a>
                                            @endif

                                        @elseif($order->status == 'refunded')
                                            <div class="text-center mb-2">
                                                <span class="text-red-600 font-bold text-sm bg-red-50 px-3 py-1 rounded-full border border-red-100">
                                                    Refunded (Reported)
                                                </span>
                                                <div class="text-[10px] text-gray-400 mt-1">Dana dikembalikan akibat Laporan/Masalah.</div>
                                            </div>
                                            @if(!$product->trashed())
                                                <a href="{{ route('product.detail', $product->slug) }}" wire:navigate class="text-xs text-gray-500 underline hover:text-orange-500 mt-1 text-center block">Beli Ulang</a>
                                            @endif

                                        @endif

                                        @if(!$product->trashed() && !in_array($order->status, ['done', 'completed']))
                                            <a href="{{ route('product.detail', $product->slug) }}" wire:navigate class="text-[10px] text-blue-500 hover:underline text-center mt-1">Lihat Detail Produk</a>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $orders->appends(request()->query())->links() }}
                </div>

            @else
                <div class="text-center py-20 bg-white rounded-xl border border-dashed border-gray-300">
                    <div class="text-6xl mb-4 opacity-20 grayscale">🛍️</div>
                    <h3 class="text-xl font-bold text-gray-800">Belum ada riwayat belanja</h3>
                    <p class="text-gray-500 mt-2">Belum ada transaksi di kategori ini.</p>
                    <a href="{{ route('home') }}" wire:navigate class="inline-block mt-6 bg-orange-500 text-white px-6 py-3 rounded-xl font-bold hover:bg-orange-600 transition">Mulai Belanja</a>
                </div>
            @endif

        </div>

        {{-- MODAL RATING --}}
        <div x-show="isOpen"
             class="fixed inset-0 z-[99] flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
             x-transition.opacity
             style="display: none;">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all" @click.away="isOpen = false">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800 text-lg">Beri Ulasan</h3>
                    <button @click="isOpen = false" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
                </div>

                <form action="{{ route('reviews.store') }}" method="POST" class="p-6">
                    @csrf
                    <input type="hidden" name="transaction_id" :value="transactionId">

                    <div class="text-center mb-6">
                        <p class="text-sm text-gray-500 mb-1">Bagaimana pengalamanmu dengan:</p>
                        <p class="font-bold text-gray-900 text-lg line-clamp-1" x-text="productName"></p>
                        <p class="text-xs text-gray-400 mt-1">Toko: <span x-text="shopName"></span></p>
                    </div>

                    {{-- Input Bintang --}}
                    <div class="flex justify-center gap-2 mb-6">
                        <template x-for="i in 5">
                            <button type="button" @click="rating = i" class="text-4xl transition transform hover:scale-110 focus:outline-none" :class="i <= rating ? 'text-yellow-400' : 'text-gray-200'">★</button>
                        </template>
                        <input type="hidden" name="rating" x-model="rating">
                    </div>
                    {{-- QUICK TAGS (Template Text) --}}
<div class="mb-3">
    <label class="block text-xs font-bold text-gray-500 mb-2">Pilih Template Ulasan:</label>
    <div class="flex flex-wrap gap-2">
        @php
            $tags = ['Pengiriman Cepat ⚡', 'Seller Ramah 😊', 'Produk Sesuai 👍', 'Harga Murah 💸', 'Terpercaya 🛡️', 'Proses Kilat 🚀'];
        @endphp
        <template x-for="tag in ['Pengiriman Cepat ⚡', 'Seller Ramah 😊', 'Produk Sesuai 👍', 'Harga Murah 💸', 'Terpercaya 🛡️', 'Proses Kilat 🚀']">
            <button type="button"
                @click="comment = comment ? comment + ', ' + tag : tag"
                class="px-3 py-1.5 bg-gray-100 hover:bg-orange-100 hover:text-orange-600 border border-gray-200 rounded-full text-xs font-medium transition active:scale-95">
                <span x-text="tag"></span>
            </button>
        </template>
    </div>
</div>
                   {{-- Textarea yang sudah ada (Tambahkan x-model="comment") --}}
<div class="mb-4">
    <label class="block text-sm font-bold text-gray-700 mb-2">Komentar (Opsional)</label>
    <textarea name="comment" x-model="comment" rows="3"
        class="w-full rounded-xl border-gray-300 focus:border-orange-500 focus:ring-orange-500 text-sm bg-gray-50"
        placeholder="Ceritakan kepuasanmu..."></textarea>
</div>

                    {{-- === TAMBAHAN: CHECKBOX ANONYMOUS === --}}
                    <div class="mb-6 flex items-start gap-3 bg-blue-50 p-3 rounded-lg border border-blue-100">
                        <div class="flex items-center h-5">
                            <input id="is_anonymous" name="is_anonymous" type="checkbox" value="1" class="w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500">
                        </div>
                        <label for="is_anonymous" class="text-sm text-gray-700 select-none cursor-pointer">
                            <span class="font-bold block text-gray-800">Sembunyikan nama saya</span>
                            <span class="text-xs text-gray-500">Nama Anda akan disamarkan menjadi Anonim di halaman produk.</span>
                        </label>
                    </div>
                    {{-- === AKHIR TAMBAHAN === --}}

                    <button type="submit" class="w-full bg-gray-900 text-white font-bold py-3 rounded-xl hover:bg-gray-800 transition shadow-lg">Kirim Ulasan</button>
                </form>
            </div>
        </div>

        {{-- MODAL LAPORAN --}}
        <div id="reportModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden animate-fade-in-up">
                <div class="bg-red-50 px-6 py-4 border-b border-red-100 flex justify-between items-center">
                    <h3 class="font-bold text-red-800 text-lg flex items-center gap-2">
                        ⚠️ Laporkan Pesanan
                    </h3>
                    <button onclick="closeReportModal()" class="text-gray-400 hover:text-gray-600 text-2xl leading-none">&times;</button>
                </div>

                <form action="{{ route('report.user.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                    @csrf
                    {{-- Input Hidden Penting --}}
                    <input type="hidden" name="reported_user_id" id="report_target_id">
                    <input type="hidden" name="transaction_id" id="report_transaction_id">

                    <div class="mb-4">
                        <p class="text-sm text-gray-600">Melaporkan Toko: <span id="report_target_name" class="font-bold text-gray-900"></span></p>
                        <p class="text-xs text-gray-400 mt-1">ID Transaksi akan dilampirkan otomatis untuk investigasi admin.</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Alasan Pelaporan</label>
                        <select name="reason" class="w-full rounded-xl border-gray-300 focus:border-red-500 focus:ring-red-500 text-sm bg-gray-50" required>
                            <option value="">Pilih Alasan...</option>
                            <option value="Penjual tidak merespon">Penjual tidak merespon</option>
                            <option value="Barang tidak dikirim (Scam)">Barang tidak dikirim (Scam)</option>
                            <option value="Barang tidak sesuai/rusak">Barang tidak sesuai/rusak</option>
                            <option value="Penjual meminta transaksi di luar">Penjual meminta transaksi di luar aplikasi</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Bukti Screenshot (Opsional)</label>
                        <input type="file" name="proof_image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100 transition" accept="image/*">
                        <p class="text-[10px] text-gray-400 mt-1">Format: JPG, PNG. Maksimal ukuran file: 10MB.</p>
                    </div>

                    <button type="submit" class="w-full bg-red-600 text-white font-bold py-3 rounded-xl hover:bg-red-700 transition shadow-lg">Kirim Laporan</button>
                </form>
            </div>
        </div>

        <script>
            function openReportModal(userId, trxId, shopName) {
                document.getElementById('report_target_id').value = userId;
                document.getElementById('report_transaction_id').value = trxId;
                document.getElementById('report_target_name').innerText = shopName;
                document.getElementById('reportModal').classList.remove('hidden');
            }

            function closeReportModal() {
                document.getElementById('reportModal').classList.add('hidden');
            }
        </script>
</x-app-layout>

{{-- Script --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
   function reviewModal() {
    return {
        isOpen: false,
        transactionId: null,
        productName: '',
        shopName: '',
        rating: 5,
        comment: '', // <--- TAMBAHKAN INI
        openModal(id, product, shop) {
            this.transactionId = id;
            this.productName = product;
            this.shopName = shop;
            this.rating = 5;
            this.comment = ''; // Reset komentar saat buka modal baru
            this.isOpen = true;
        }
    }
}
    function confirmCancelOrder(id, status) {
        let titleText = status === 'paid' ? 'Batalkan & Minta Refund?' : 'Batalkan Pesanan?';
        let descText = status === 'paid' ? 'Dana akan otomatis dikembalikan.' : 'Pesanan ini akan dibatalkan.';
        let formId = status === 'paid' ? 'cancel-paid-form-' + id : 'cancel-pending-form-' + id;
        Swal.fire({ title: titleText, text: descText, icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6', confirmButtonText: 'Ya, Batalkan', cancelButtonText: 'Tidak Jadi' }).then((result) => { if (result.isConfirmed) { document.getElementById(formId).submit(); } })
    }
    function confirmDeleteHistory(id) {
        Swal.fire({ title: 'Hapus Riwayat?', text: "Riwayat ini akan dihapus selamanya.", icon: 'question', showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6', confirmButtonText: 'Ya, Bersihkan!', cancelButtonText: 'Batal' }).then((result) => { if (result.isConfirmed) { document.getElementById('delete-history-' + id).submit(); } })
    }
</script>
