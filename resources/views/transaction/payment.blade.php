<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" wire:navigate class="p-2 rounded-full hover:bg-gray-100 text-gray-600 transition" title="Kembali">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Pembayaran QRIS') }}
            </h2>
        </div>
    </x-slot>

    @php
        $expireAt = $transaction->created_at->addHours(24);
        $serverNow = now();
        // Total Pay ini sudah calculated di controller (Base + Tax - Discount)
        $totalPay = $transaction->amount;

        // Kalkulasi Subtotal untuk display
        $subtotal = $transaction->subtotal ?? ($transaction->amount + ($transaction->discount_amount ?? 0) - $transaction->buyer_tax_amount);

        // Mengambil data inventory kupon user (jika tidak dikirim dari controller)
        if (!isset($availableCoupons)) {
            // Sesuaikan query ini dengan Model dan struktur tabel database Anda
            $availableCoupons = \App\Models\UserCoupon::where('user_id', auth()->id())
                ->where('status', 'active')
                ->get();
        }

        // Fallback jika variable belum ter-pass dari controller
        $buyerTaxPercent = $buyerTaxPercent ?? 0;
    @endphp

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl border border-gray-100 text-center p-8">

                <div x-data="qrisPay({
                        serverNow: '{{ $serverNow }}',
                        expireAt: '{{ $expireAt }}',
                        transactionAmount: {{ $totalPay }}
                    })" x-init="start()">

                    {{-- Timer Hitung Mundur --}}
                    <div class="mb-6 text-sm text-orange-600 bg-orange-50 py-2 rounded-full font-bold inline-block px-6 border border-orange-100">
                        Selesaikan dalam <span x-text="time" class="font-mono"></span>
                    </div>

                    {{-- TAMPILAN KUPON TERPAKAI (Button Style / Card) --}}
                    @if($transaction->user_coupon_id && isset($coupon))
                        <div class="mb-6 mx-auto w-full">
                            <div class="bg-gradient-to-r {{ $coupon->type == 'free_tax' ? 'from-amber-50 to-yellow-100 border-amber-300' : 'from-indigo-50 to-purple-100 border-indigo-300' }} border-2 border-dashed rounded-xl p-4 flex items-center justify-between shadow-sm relative overflow-hidden group cursor-default transform hover:scale-[1.02] transition-transform duration-300">
                                {{-- Tombol Hapus Kupon --}}
                                <form action="{{ route('transaction.removeCoupon', $transaction->id) }}" method="POST" class="absolute top-2 right-2 z-20">
                                    @csrf
                                    <button type="submit" class="p-1 bg-white/50 hover:bg-white text-red-500 rounded-full transition shadow-sm" title="Batalkan Kupon">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                </form>

                                <div class="flex items-center gap-3 relative z-10">
                                    {{-- Icon --}}
                                    <div class="bg-white p-2.5 rounded-lg shadow-sm shrink-0 border border-gray-100">
                                        <img src="{{ asset($coupon->type == 'free_tax' ? 'iconbenefits/tax.png' : 'iconsweb/discount.png') }}" class="w-8 h-8 object-contain">
                                    </div>

                                    {{-- Text --}}
                                    <div class="text-left">
                                        <p class="text-[10px] font-extrabold uppercase text-gray-500 tracking-wider">Kupon Aktif</p>
                                        <p class="text-sm font-black {{ $coupon->type == 'free_tax' ? 'text-amber-600' : 'text-indigo-600' }}">
                                            {{ $coupon->name }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Badge Hangus --}}
                                <div class="bg-white/90 backdrop-blur px-3 py-1.5 rounded-lg text-[10px] font-bold text-red-500 border border-red-200 flex flex-col items-center leading-tight shadow-sm relative z-10">
                                    <span>1x</span>
                                    <span>PAKAI</span>
                                </div>

                                {{-- Background Decoration --}}
                                <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white opacity-20 rounded-full blur-xl pointer-events-none"></div>
                            </div>

                            {{-- Warning Text --}}
                            <div class="flex items-start gap-2 mt-2 text-left bg-blue-50 p-3 rounded-lg border border-blue-100 shadow-sm">
                                <svg class="w-5 h-5 text-blue-500 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-[11px] text-blue-700 leading-tight font-medium">
                                    Kupon <span class="font-bold">{{ $coupon->name }}</span> sedang digunakan. Jika pembayaran berhasil, kupon ini akan otomatis <strong>hangus/dihapus</strong> dari inventaris Anda.
                                </p>
                            </div>
                        </div>
                    @else
                        {{-- Button Gunakan Kupon --}}
                        <button @click="couponModalOpen = true" type="button" class="w-full mb-6 py-3 px-4 border-2 border-dashed border-indigo-300 rounded-xl bg-indigo-50 text-indigo-600 font-bold hover:bg-indigo-100 hover:border-indigo-400 transition flex items-center justify-center gap-2 group">
                            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" /></svg>
                            Gunakan Kupon / Diskon
                        </button>
                    @endif

                    {{-- Total Harga Besar --}}
                    <h3 class="text-gray-500 text-sm mb-1 font-medium uppercase tracking-wide">Total Pembayaran</h3>
                    <div class="text-4xl font-black text-gray-900 mb-6 tracking-tight flex items-start justify-center gap-1">
                        <span class="text-lg font-bold text-gray-500 mt-1">Rp</span>
                        {{ number_format($totalPay, 0, ',', '.') }}
                    </div>

                    {{-- Rincian Pembayaran Detail (Support Kupon) --}}
                    <div class="space-y-3 mb-8 px-5 py-5 bg-gray-50 rounded-2xl border border-gray-100 text-left shadow-inner">
                        {{-- Harga Produk --}}
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Harga Produk ({{ $transaction->quantity }}x)</span>
                            <span class="font-medium text-gray-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>

                        {{-- Pajak / Biaya Layanan --}}
                        <div class="flex justify-between text-sm items-center">
                            <span class="text-gray-600">Biaya Layanan</span>
                            @if($transaction->buyer_tax_amount > 0)
                                <span class="text-orange-500 font-medium">+ Rp {{ number_format($transaction->buyer_tax_amount, 0, ',', '.') }}</span>
                            @elseif($transaction->user_coupon_id && isset($coupon) && $coupon->type == 'free_tax')
                                <div class="flex items-center gap-2">
                                    <span class="text-gray-400 line-through text-xs">Rp {{ number_format($subtotal * ($buyerTaxPercent / 100), 0, ',', '.') }}</span> {{-- Estimasi pajak asli --}}
                                    <span class="bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded text-[10px] font-bold border border-emerald-200 shadow-sm flex items-center gap-1 animate-pulse">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                        FREE TAX
                                    </span>
                                </div>
                            @else
                                <span class="text-gray-400 font-medium">Rp 0</span>
                            @endif
                        </div>

                        {{-- Diskon Kupon --}}
                        @if($transaction->discount_amount > 0)
                            <div class="flex justify-between text-sm text-emerald-600 font-bold bg-emerald-50 p-2 rounded-lg border border-emerald-100 -mx-2 shadow-sm">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                                    Diskon Kupon
                                </span>
                                <span>- Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</span>
                            </div>
                        @endif

                        {{-- Divider --}}
                        <div class="border-t border-dashed border-gray-300 pt-3 mt-1">
                             <div class="flex justify-between text-base font-extrabold text-gray-900">
                                <span>Total Bayar</span>
                                <span>Rp {{ number_format($totalPay, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Area QR Code --}}
                    <div class="flex justify-center mb-6 relative">
                        <div
                            @click="scanQR()"
                            class="p-4 bg-white border-2 border-gray-900 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.12)] cursor-pointer hover:border-indigo-500 hover:shadow-indigo-500/20 transition-all duration-300 relative group w-64 h-64 flex items-center justify-center"
                            title="Klik untuk simulasi scan QR">

                            {{-- Generate QR Code Real --}}
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data={{ $transaction->invoice_code }}"
                                 alt="QR Code"
                                 class="w-full h-full object-contain group-hover:opacity-40 transition-opacity duration-300">

                            {{-- Overlay & Hint Hover --}}
                            <div class="absolute inset-0 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                                <div class="bg-indigo-600 text-white rounded-full p-3 shadow-lg mb-2 transform scale-75 group-hover:scale-100 transition-transform">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <span class="font-bold text-gray-900 bg-white px-3 py-1 rounded-md shadow-sm text-sm">Klik untuk Scan</span>
                            </div>

                            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white px-3 py-1 font-bold text-xs rounded shadow border text-gray-800 flex items-center gap-1 group-hover:opacity-0 transition-opacity">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/d/d0/QR_code_for_mobile_English_Wikipedia.svg/1200px-QR_code_for_mobile_English_Wikipedia.svg.png" class="w-3 h-3 opacity-0"> {{-- Placeholder untuk icon QRIS jika ada --}}
                                QRIS
                            </div>
                        </div>
                    </div>

                    <p class="text-gray-500 text-sm mb-8 px-6 leading-relaxed">
                        Scan QR di atas menggunakan aplikasi <span class="font-bold text-gray-700">GoPay, OVO, Dana</span>, atau Mobile Banking lainnya.
                    </p>

                    {{-- Form Konfirmasi Pembayaran --}}
                    <form id="payment-form" action="{{ route('transaction.markAsPaid', $transaction->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="button"
                                @click="confirmPayment()"
                                :disabled="!isScanned || expired"
                                :class="expired
                                    ? 'bg-gray-300 text-gray-500 cursor-not-allowed border-gray-300'
                                    : (!isScanned
                                        ? 'bg-gray-200 text-gray-400 cursor-not-allowed border-gray-200'
                                        : 'bg-gray-900 text-white hover:bg-black border-gray-900 transform hover:-translate-y-1 shadow-xl shadow-gray-300')
                                "
                                class="w-full font-bold py-4 rounded-xl text-lg border-2 transition-all flex justify-center items-center gap-2 duration-300">

                            <template x-if="!expired && !isScanned">
                                <span class="flex items-center gap-2">🖱️ Klik QR Code untuk Scan</span>
                            </template>
                            <template x-if="!expired && isScanned">
                                <span class="flex items-center gap-2">✅ Konfirmasi Pembayaran</span>
                            </template>
                            <template x-if="expired">
                                <span class="flex items-center gap-2">⛔ Waktu Habis</span>
                            </template>
                        </button>
                    </form>

                    {{-- Tombol Batalkan Pesanan (Restock Otomatis) --}}
                    <form id="cancel-form" action="{{ route('transaction.cancel', $transaction->id) }}" method="POST" class="mt-4">
                        @csrf
                        <button type="button"
                                @click="confirmCancel()"
                                class="text-sm text-red-500 hover:text-red-700 font-semibold hover:bg-red-50 px-4 py-2 rounded-lg transition flex items-center justify-center gap-1 w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Batalkan Pesanan
                        </button>
                    </form>

                    {{-- Tombol Kembali / Bayar Nanti --}}
                    <div class="mt-2">
                        <button type="button" onclick="goBackLater()" class="text-xs text-gray-400 hover:text-gray-600 font-medium hover:underline transition py-2">
                            Kembali & Bayar Nanti
                        </button>
                    </div>

                    {{-- MODAL PILIH KUPON --}}
                    <div x-show="couponModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                            <div x-show="couponModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" @click="couponModalOpen = false"></div>
                            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                            <div x-show="couponModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="sm:flex sm:items-start">
                                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                            <h3 class="text-lg leading-6 font-bold text-gray-900" id="modal-title">Pilih Kupon Tersedia</h3>
                                            <div class="mt-4 space-y-3 max-h-96 overflow-y-auto pr-2">
                                                @if(isset($availableCoupons) && $availableCoupons->count() > 0)
                                                    @foreach($availableCoupons as $c)
                                                        <form action="{{ route('transaction.applyCoupon', $transaction->id) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="coupon_id" value="{{ $c->id }}">
                                                            <button type="submit" class="w-full group relative flex items-center p-3 border border-gray-200 rounded-xl hover:border-indigo-500 hover:bg-indigo-50 transition-all">
                                                                <div class="p-2 {{ $c->type == 'free_tax' ? 'bg-amber-100 text-amber-600' : 'bg-indigo-100 text-indigo-600' }} rounded-lg mr-4">
                                                                    <img src="{{ asset($c->type == 'free_tax' ? 'iconbenefits/tax.png' : 'iconsweb/discount.png') }}" class="w-6 h-6 object-contain">
                                                                </div>
                                                                <div class="text-left flex-1">
                                                                    <h4 class="font-bold text-gray-800">{{ $c->name }}</h4>
                                                                    <p class="text-xs text-gray-500">{{ $c->type == 'free_tax' ? 'Bebas Biaya Layanan' : 'Diskon ' . $c->value . '%' }}</p>
                                                                </div>
                                                                <div class="text-xs font-bold text-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity">Gunakan</div>
                                                            </button>
                                                        </form>
                                                    @endforeach
                                                @else
                                                    <div class="text-center py-8 text-gray-400"><p class="text-sm">Tidak ada kupon tersedia di inventaris.</p></div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse"><button type="button" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" @click="couponModalOpen = false">Tutup</button></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Script JS SweetAlert & Timer Logic --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // 1. SweetAlert Error Handler (Server Side Session)
        @if(session('insufficient_balance'))
            Swal.fire({
                icon: 'error',
                title: 'Saldo Tidak Cukup!',
                text: 'Saldo DANA Anda kurang. Silakan isi saldo terlebih dahulu.',
                showCancelButton: true,
                confirmButtonColor: '#111827', // Gray 900
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Isi Saldo Sekarang',
                cancelButtonText: 'Nanti Saja'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('topup.create') }}";
                }
            });
        @elseif(session('error'))
             Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: "{{ session('error') }}",
                confirmButtonColor: '#111827'
            });
        @elseif(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: "{{ session('success') }}",
                timer: 2000,
                showConfirmButton: false
            });
        @endif

        // 2. Logic Tombol Kembali
        function goBackLater() {
            Swal.fire({
                title: 'Bayar Nanti?',
                text: 'Transaksi akan tetap tersimpan di riwayat belanja Anda sampai kadaluarsa (24 Jam).',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#111827',
                cancelButtonColor: '#d1d5db', // Gray 300
                cancelButtonTextColor: '#374151', // Gray 700
                confirmButtonText: 'Ya, Kembali',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('buyer.orders') }}";
                }
            });
        }

        // 3. Logic Timer & QR Simulation
        function qrisPay({ serverNow, expireAt, transactionAmount }) {
            return {
                remaining: 0,
                time: "00:00:00",
                isScanned: false,
                expired: false,
                amount: transactionAmount,
                couponModalOpen: false,

                start() {
                    const sNow = new Date(serverNow).getTime();
                    const eAt = new Date(expireAt).getTime();

                    this.remaining = Math.floor((eAt - sNow) / 1000);

                    if (this.remaining <= 0) {
                        this.expired = true;
                        this.time = "Waktu Habis";
                        return;
                    }

                    this.updateTime();

                    const timer = setInterval(() => {
                        this.remaining--;
                        this.updateTime();

                        if (this.remaining <= 0) {
                            clearInterval(timer);
                            this.expired = true;
                            this.time = "Waktu Habis";
                        }
                    }, 1000);
                },

                updateTime() {
                    const h = String(Math.floor(this.remaining / 3600)).padStart(2, '0');
                    const m = String(Math.floor((this.remaining % 3600) / 60)).padStart(2, '0');
                    const s = String(this.remaining % 60).padStart(2, '0');
                    this.time = `${h}:${m}:${s}`;
                },

                scanQR() {
                    if (!this.expired) {
                        this.isScanned = true;
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                                toast.addEventListener('mouseenter', Swal.stopTimer)
                                toast.addEventListener('mouseleave', Swal.resumeTimer)
                            }
                        });
                        Toast.fire({
                            icon: 'success',
                            title: 'QR Code Terdeteksi!'
                        });
                    }
                },

                confirmPayment() {
                    if(!this.isScanned || this.expired) return;

                    // Format Rupiah untuk alert
                    let formattedAmount = new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        minimumFractionDigits: 0
                    }).format(this.amount);

                    Swal.fire({
                        title: 'Konfirmasi Pembayaran',
                        html: `Apakah Anda yakin sudah mentransfer sebesar <b class="text-green-600 text-xl">${formattedAmount}</b>?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#10B981', // Emerald 500
                        cancelButtonColor: '#ef4444',
                        confirmButtonText: 'Ya, Sudah Bayar!',
                        cancelButtonText: 'Cek Lagi'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Memproses...',
                                text: 'Mohon tunggu sebentar, sistem sedang memverifikasi.',
                                allowOutsideClick: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });
                            document.getElementById('payment-form').submit();
                        }
                    });
                },

                confirmCancel() {
                    Swal.fire({
                        title: 'Batalkan Pesanan?',
                        text: "Stok produk akan dikembalikan dan transaksi dibatalkan.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444',
                        cancelButtonColor: '#9ca3af',
                        confirmButtonText: 'Ya, Batalkan',
                        cancelButtonText: 'Tidak Jadi'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('cancel-form').submit();
                        }
                    });
                }
            }
        }
    </script>
</x-app-layout>
