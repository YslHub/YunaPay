<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header Navigasi --}}
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Detail Transaksi</h2>
                <a href="{{ route('buyer.orders') }}" wire:navigate class="text-sm font-medium text-gray-600 hover:text-orange-600 flex items-center gap-1 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Riwayat
                </a>
            </div>

            <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">

                {{-- Header Status --}}
                <div class="bg-gray-900 p-6 text-white flex justify-between items-center">
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Invoice</p>
                        <h3 class="text-xl font-mono font-bold tracking-wide">#{{ $transaction->invoice_code }}</h3>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Status</p>
                        @php
                            $statusData = match($transaction->status) {
                                'pending' => ['bg' => 'bg-orange-500', 'label' => 'Menunggu Pembayaran'],
                                'paid' => ['bg' => 'bg-blue-500', 'label' => 'Sudah Dibayar'],
                                'processing' => ['bg' => 'bg-yellow-500', 'label' => 'Sedang Diproses'],
                                'sent' => ['bg' => 'bg-purple-500', 'label' => 'Dikirim'],
                                'done' => ['bg' => 'bg-green-500', 'label' => 'Selesai'],
                                'cancelled' => ['bg' => 'bg-red-500', 'label' => 'Dibatalkan'],
                                'refunded' => ['bg' => 'bg-pink-500', 'label' => 'Refunded'],
                                default => ['bg' => 'bg-gray-500', 'label' => $transaction->status],
                            };
                        @endphp
                        <span class="{{ $statusData['bg'] }} px-3 py-1 rounded-full text-xs font-bold shadow-sm">
                            {{ $statusData['label'] }}
                        </span>
                    </div>
                </div>

                <div class="p-6 md:p-8 space-y-8">

                    {{-- Info Produk --}}
                    <div class="flex gap-5 items-start">

                        {{-- 1. GAMBAR PRODUK (DENGAN OVERLAY BATAL) --}}
                        <div class="w-24 h-24 flex-shrink-0 rounded-xl bg-gray-100 border border-gray-200 overflow-hidden relative">
                            @if($transaction->product->category->slug === 'top-up')
                                <div class="w-full h-full flex items-center justify-center bg-blue-50 p-2">
                                    <img src="{{ asset($transaction->product->game->currency_icon ?? $transaction->product->game->thumbnail) }}" class="w-full h-full object-contain">
                                </div>
                            @else
                                @if($transaction->product->image_path)
                                    <img src="{{ asset('storage/'.$transaction->product->image_path) }}" class="w-full h-full object-cover">
                                @else
                                    <img src="{{ asset($transaction->product->game->thumbnail) }}" class="w-full h-full object-cover opacity-90">
                                @endif
                            @endif

                            {{-- Overlay Status Batal --}}
                            @if($transaction->status == 'cancelled')
                                <div class="absolute inset-0 bg-black/60 flex items-center justify-center z-10">
                                    <span class="text-white text-[10px] font-bold border border-white px-2 py-1 rounded uppercase leading-tight transform -rotate-12 tracking-wider">
                                        DIBATALKAN
                                    </span>
                                </div>
                            @elseif($transaction->product->trashed())
                                <div class="absolute inset-0 bg-black/60 flex items-center justify-center z-10">
                                    <span class="text-white text-[10px] font-bold border border-white px-2 py-1 rounded uppercase leading-tight">
                                        DIHAPUS
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="flex-1">
                            <h4 class="text-lg font-bold text-gray-900 mb-1">{{ $transaction->product->name }}</h4>
                            <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
                                <span class="bg-gray-100 px-2 py-0.5 rounded border border-gray-200">{{ $transaction->product->category->name }}</span>
                                <span>•</span>
                                <span>{{ $transaction->product->game->name }}</span>
                            </div>

                            {{-- 2. PROFILE PENJUAL (Fix Logika Avatar) --}}
                            @php
                                $shop = $transaction->product->shop;
                                $seller = $shop->user ?? null;
                            @endphp
                            <div class="flex items-center gap-2">
                                <a href="{{ $seller ? route('profile.show', ['username' => $seller->name]) : '#' }}" wire:navigate class="flex items-center gap-2 group p-1 pr-3 rounded-full hover:bg-gray-50 transition border border-transparent hover:border-gray-200">
                                    <div class="w-6 h-6 rounded-full bg-gray-200 overflow-hidden border border-gray-200">
                                        {{-- Logika: Logo Toko -> Avatar User -> Default --}}
                                        <img src="{{ $shop->logo ? asset('storage/'.$shop->logo) : ($seller && $seller->avatar ? asset('storage/'.$seller->avatar) : asset('IconNavigasi/AccountIconNone.png')) }}"
                                             class="w-full h-full object-cover"
                                             onerror="this.onerror=null;this.src='{{ asset('IconNavigasi/AccountIconNone.png') }}';">
                                    </div>
                                    <span class="text-sm font-bold text-blue-600 group-hover:underline">{{ $shop->name }}</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Detail Pembayaran --}}
                    <div class="border-t border-gray-100 pt-6">
                        <h5 class="font-bold text-gray-800 mb-4">Rincian Pembayaran</h5>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between text-gray-600">
                                <span>Harga Satuan</span>
                                <span>Rp {{ number_format($transaction->product->price, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Jumlah</span>
                                <span>x {{ $transaction->quantity }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Harga Produk</span>
                                <span>Rp {{ number_format($transaction->amount - $transaction->buyer_tax_amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-orange-500">
                                <span>Biaya Layanan (Pajak)</span>
                                <span>+ Rp {{ number_format($transaction->buyer_tax_amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center pt-3 border-t border-dashed border-gray-200">
                                <span class="font-bold text-gray-900">Total Bayar</span>
                                <span class="text-xl font-black text-orange-600">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- 3. DATA AKUN / CATATAN (DITAMPILKAN LEBIH JELAS) --}}
                    @if($transaction->note_for_seller)
                        <div class="bg-blue-50 rounded-xl p-4 border border-blue-100 flex items-start gap-3">
                            <div class="p-2 bg-blue-100 rounded-lg text-blue-600 shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h5 class="font-bold text-blue-800 text-sm mb-1">Data Akun (Target Top Up)</h5>
                                <div class="text-blue-700 font-mono text-sm font-medium tracking-wide bg-white/60 px-3 py-2 rounded border border-blue-200 shadow-sm inline-block w-full">
                                    {{ $transaction->note_for_seller }}
                                </div>
                                <p class="text-[10px] text-blue-500 mt-1 italic">*Pastikan data ini benar sesuai yang Anda masukkan.</p>
                            </div>
                        </div>
                    @endif

                    {{-- Tombol Aksi --}}
                    <div class="pt-4 flex flex-col gap-3">

                       {{-- 4. TOMBOL CHAT (DENGAN PESAN OTOMATIS) --}}
                        {{-- [MODIFIKASI] Tambahkan: && $transaction->status != 'cancelled' --}}
                        {{-- Ini akan menyembunyikan tombol chat jika statusnya dibatalkan --}}
                        @if($seller && Auth::id() != $seller->id && $transaction->status != 'cancelled')
                            @php
                                $chatMsg = "Halo, saya ingin menanyakan tentang pesanan '{$transaction->product->name}' (Inv: #{$transaction->invoice_code}).";
                            @endphp

                            <a href="{{ route('chat.start', ['userId' => $seller->id, 'message' => $chatMsg]) }}" wire:navigate
                               class="block w-full bg-white border-2 border-blue-100 text-blue-600 text-center py-3 rounded-xl font-bold hover:bg-blue-50 transition flex items-center justify-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                <span>Chat Penjual</span>
                            </a>
                        @elseif($transaction->status == 'cancelled')
                            {{-- OPSIONAL: Jika ingin menampilkan tombol mati (Disabled) alih-alih menghilangkannya --}}
                            <button disabled class="block w-full bg-gray-100 text-gray-400 text-center py-3 rounded-xl font-bold cursor-not-allowed border border-gray-200 flex items-center justify-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                </svg>
                                <span>Chat Ditutup</span>
                            </button>
                        @endif

                        @if($transaction->status == 'pending')
                            <a href="{{ route('transaction.payment', $transaction->invoice_code) }}" wire:navigate class="block w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-3.5 rounded-xl text-center shadow-lg transition transform active:scale-95">
                                Bayar Sekarang
                            </a>

                            {{-- TOMBOL BATAL DENGAN SWEET ALERT --}}
                            <form id="cancel-form" action="{{ route('transaction.cancel', $transaction->id) }}" method="POST">
                                @csrf
                                <button type="button" onclick="confirmCancel()" class="block w-full bg-gray-100 text-gray-500 font-bold py-3 rounded-xl hover:bg-gray-200 hover:text-red-500 transition mt-2">
                                    Batalkan Pesanan
                                </button>
                            </form>

                        @elseif($transaction->status == 'paid' || $transaction->status == 'processing')
                            <div class="bg-yellow-50 text-yellow-700 p-4 rounded-xl text-center font-bold border border-yellow-100">
                                Menunggu Proses Penjual...
                            </div>

                        @elseif($transaction->status == 'sent')
                            <form action="{{ route('buyer.order.complete', $transaction->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="block w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3.5 rounded-xl text-center shadow-lg transition transform active:scale-95">
                                    ✅ Konfirmasi Terima Barang
                                </button>
                            </form>

                        @elseif($transaction->status == 'done')
                            <div class="text-center">
                                <div class="inline-flex items-center gap-2 text-green-600 font-bold bg-green-50 px-4 py-2 rounded-full border border-green-100">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Transaksi Selesai
                                </div>
                                @if(!$transaction->product->trashed())
                                    <a href="{{ route('product.detail', $transaction->product->slug) }}" wire:navigate class="block mt-4 text-orange-600 font-bold hover:underline">Beli Lagi</a>
                                @endif
                            </div>

                        @elseif($transaction->status == 'cancelled')
                            <div class="bg-red-50 text-red-600 p-4 rounded-xl text-center font-bold border border-red-100">
                                Pesanan Dibatalkan
                                <div class="text-xs font-normal mt-1 text-red-500">Dana telah dikembalikan ke saldo DANA Anda.</div>
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Script SweetAlert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmCancel() {
            Swal.fire({
                title: 'Batalkan Pesanan?',
                text: "Apakah Anda yakin ingin membatalkan pesanan ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444', // Merah
                cancelButtonColor: '#6b7280', // Abu-abu
                confirmButtonText: 'Ya, Batalkan',
                cancelButtonText: 'Tidak Jadi',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('cancel-form').submit();
                }
            })
        }
    </script>
</x-app-layout>
