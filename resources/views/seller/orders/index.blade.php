<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                @php
                $defaultBack = route('dashboard');
                $previous = url()->previous();
                $current = url()->current();
                $backUrl = ($previous && $previous !== $current && $previous !== route('login')) ? $previous : $defaultBack;
            @endphp
            <a href="{{ $backUrl }}" wire:navigate class="p-2 rounded-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-600 transition shadow-sm" title="Kembali">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Pesanan Masuk') }}
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6"
                 x-data="{
                    activeTab: 'all',
                    search: '',
                    showCouponModal: false,
                    selectedOrderId: null,
                    submitCoupon(couponId) {
                        let form = document.getElementById('applyCouponForm');
                        form.action = '{{ url('/seller/orders') }}/' + this.selectedOrderId + '/apply-tax-voucher';
                        document.getElementById('couponIdInput').value = couponId;
                        form.submit();
                    }
                 }">

                {{-- 1. FILTER TABS & PENCARIAN --}}
                <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
                    {{-- Tabs Filter --}}
                    <div class="flex gap-2 overflow-x-auto pb-2 w-full md:w-auto no-scrollbar">
                        @php
                            $tabs = [
                                'all' => 'Semua',
                                'paid' => 'Perlu Diproses',
                                'processing' => 'Sedang Diproses',
                                'sent' => 'Dikirim',
                                'done' => 'Selesai',
                                'cancelled' => 'Dibatalkan'
                            ];
                        @endphp
                        @foreach($tabs as $key => $label)
                            <button @click="activeTab = '{{ $key }}'"
                                :class="activeTab === '{{ $key }}' ? 'bg-gray-900 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                                class="px-4 py-2 rounded-lg text-xs font-bold whitespace-nowrap transition">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>

                    {{-- Search Bar --}}
                    <div class="relative w-full md:w-64">
                        <input type="text" x-model="search" placeholder="Cari Nama Produk..."
                            class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>

                @if($orders->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-100 border-b text-gray-600 text-sm uppercase">
                            <tr>
                                <th class="p-4">Invoice</th>
                                <th class="p-4">Produk</th>
                                <th class="p-4">Pembeli & Catatan</th>
                                <th class="p-4">Rincian Dana</th>
                                <th class="p-4"></th>Status</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-sm">
                            @foreach($orders as $order)
                            <tr class="hover:bg-gray-50 transition"
                                x-show="(activeTab === 'all' || activeTab === '{{ $order->status }}') &&
                                        ('{{ strtolower($order->product->name) }}'.includes(search.toLowerCase()))">
                                <td class="p-4">
                                    <div class="font-mono font-bold text-blue-600">
                                        #{{ $order->invoice_code }}
                                    </div>
                                    <div class="text-xs text-gray-400 font-normal mt-1">
                                        {{ $order->created_at->setTimezone('Asia/Jakarta')->format('d M Y H:i') }} WIB
                                    </div>
                                </td>

                                <td class="p-4">
                                    <div class="flex items-start gap-3">
                                        @if($order->product->game->currency_icon)
                                            <div class="flex-shrink-0 w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center border border-gray-200">
                                                <img src="{{ asset($order->product->game->currency_icon) }}" class="w-6 h-6 object-contain">
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-bold text-gray-800 text-base">
                                                {{ $order->product->name }}
                                            </div>
                                            <div class="text-xs text-gray-500 font-medium bg-gray-100 px-2 py-0.5 rounded inline-block mt-1">
                                                {{ $order->product->game->name }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="p-4">
                                    {{-- 2. LINK PROFILE PEMBELI --}}
                                    <a href="{{ route('profile.show', $order->user->name) }}" wire:navigate class="font-bold text-blue-600 hover:underline flex items-center gap-1" title="Lihat Profil Pembeli">
                                        {{ $order->user->name }}
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                    </a>

                                    <div class="mt-1">
                                        <span class="text-xs font-bold text-gray-500 uppercase">ID:</span>
                                        <div class="flex items-center gap-1 mt-0.5">
                                            <span class="text-xs font-mono bg-yellow-50 text-yellow-800 border border-yellow-200 px-2 py-1 rounded select-all">
                                                {{ $order->note_for_seller ?? '-' }}
                                            </span>
                                            {{-- 3. FITUR COPY ID --}}
                                            <button onclick="copyToClipboard('{{ $order->note_for_seller ?? '' }}')" class="text-gray-400 hover:text-blue-600 transition" title="Salin ID/Catatan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                            </button>
                                        </div>
                                    </div>
                                </td>

                                <td class="p-4">
                                    @php
                                        $productPrice = $order->amount - ($order->buyer_tax_amount ?? 0);
                                        $sellerTax = $order->seller_tax_amount ?? 0;
                                        $netIncome = $productPrice - $sellerTax;
                                    @endphp
                                    <div class="flex flex-col gap-1 text-sm min-w-[140px]">
                                        <div class="flex justify-between gap-2 text-gray-600">
                                            <span class="text-xs">Harga:</span>
                                            <span class="font-medium">Rp {{ number_format($productPrice, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between gap-2 text-red-500" title="Pajak Admin / Layanan">
                                            <span class="text-xs">Tax:</span>
                                            @if($sellerTax == 0)
                                                <span class="text-xs font-bold text-green-600">GRATIS ✨</span>
                                            @else
                                                <span class="text-xs">- Rp {{ number_format($sellerTax, 0, ',', '.') }}</span>
                                            @endif
                                        </div>
                                        <div class="border-t border-dashed border-gray-300 mt-1 pt-1 flex justify-between gap-2 text-green-700 font-bold bg-green-50 px-1.5 py-0.5 rounded">
                                            <span class="text-xs">Net:</span>
                                            <span>Rp {{ number_format($netIncome, 0, ',', '.') }}</span>
                                        </div>

                                        {{-- TOMBOL GUNAKAN VOUCHER --}}
                                        @if($sellerTax > 0 && !in_array($order->status, ['done', 'cancelled']))
                                            <button type="button" @click="showCouponModal = true; selectedOrderId = '{{ $order->id }}'" class="mt-2 w-full flex items-center justify-center gap-1 px-2 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 rounded text-[10px] font-bold transition-all group" title="Pilih Kupon Bebas Pajak">
                                                <svg class="w-3 h-3 text-amber-500 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                                                Pilih Kupon
                                            </button>
                                        @endif
                                    </div>
                                </td>

                                <td class="p-4">
                                    @php
                                        $colors = [
                                            'pending' => 'bg-gray-100 text-gray-600',
                                            'paid' => 'bg-blue-100 text-blue-700',
                                            'processing' => 'bg-yellow-100 text-yellow-700',
                                            'sent' => 'bg-purple-100 text-purple-700',
                                            'done' => 'bg-green-100 text-green-700',
                                            'cancelled' => 'bg-red-100 text-red-700',
                                        ];
                                        $labels = [
                                            'pending' => 'Menunggu Bayar',
                                            'paid' => 'Sudah Dibayar',
                                            'processing' => 'Sedang Diproses',
                                            'sent' => 'Dikirim',
                                            'done' => 'Selesai',
                                            'cancelled' => 'Dibatalkan',
                                        ];
                                    @endphp
                                    <span class="text-xs font-bold uppercase px-2 py-1 rounded {{ $colors[$order->status] ?? 'bg-gray-100' }}">
                                        {{ $labels[$order->status] ?? $order->status }}
                                    </span>
                                </td>

                                <td class="p-4 text-center">
                                    <form id="order-form-{{ $order->id }}" action="{{ route('seller.order.update', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        @if($order->status == 'pending')
                                            <div class="flex flex-col gap-2 items-center">
                                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-gray-100 text-gray-500 text-[10px] font-bold border border-gray-200">
                                                    ⏳ Menunggu Pembayaran
                                                </span>
                                                <button type="button" onclick="confirmSellerAction('{{ $order->id }}', 'cancelled')" class="text-red-400 hover:text-red-600 text-[10px] font-bold underline">
                                                    Batalkan
                                                </button>
                                            </div>

                                        @elseif($order->status == 'paid')
                                            <div class="flex flex-col gap-2">
                                                <button type="button" onclick="confirmSellerAction('{{ $order->id }}', 'processing')" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-xs font-bold transition shadow-md transform active:scale-95 flex items-center justify-center gap-2 w-full">
                                                    <span>⚡Proses Pesanan</span>
                                                </button>

                                                <button type="button" onclick="confirmSellerAction('{{ $order->id }}', 'cancelled')" class="bg-white border border-red-200 text-red-500 px-4 py-2 rounded-lg hover:bg-red-50 text-xs font-bold transition w-full">
                                                    Tolak & Refund
                                                </button>
                                            </div>

                                        @elseif($order->status == 'processing')
                                            <div class="mb-2 text-[10px] text-yellow-600 font-bold bg-yellow-50 px-2 py-1 rounded border border-yellow-100 text-center">
                                                Sedang Diproses...
                                            </div>
                                            <button type="button" onclick="confirmSellerAction('{{ $order->id }}', 'sent')" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 text-xs font-bold transition shadow-md transform active:scale-95 w-full flex items-center justify-center gap-2">
                                                <span>🚀 Kirim Barang</span>
                                            </button>

                                            <button type="button" onclick="confirmSellerAction('{{ $order->id }}', 'cancelled')" class="mt-2 bg-white border border-red-200 text-red-500 px-4 py-2 rounded-lg hover:bg-red-50 text-xs font-bold transition w-full">
                                                Batalkan Pesanan
                                            </button>

                                        @elseif($order->status == 'sent')
                                            <div class="p-2 bg-purple-50 border border-purple-100 rounded-lg text-xs text-purple-700 font-medium text-center">
                                                ✅ Barang Dikirim
                                                <div class="text-[10px] opacity-75 mt-1">Menunggu konfirmasi pembeli</div>
                                            </div>

                                        @elseif($order->status == 'done')
                                            <div class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold border border-green-200">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                Selesai
                                            </div>

                                        @elseif($order->status == 'cancelled')
                                            <div class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold border border-red-200">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                Dibatalkan
                                            </div>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                    <div class="text-center py-16">
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-4xl text-gray-400">
                            📭
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">Belum ada pesanan</h3>
                        <p class="text-gray-500 text-sm">Pesanan baru akan muncul di sini.</p>
                    </div>
                @endif

                {{-- MODAL PILIH KUPON --}}
                <div x-show="showCouponModal"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm"
                    x-transition.opacity
                    style="display: none;">

                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6 relative transform transition-all"
                        @click.away="showCouponModal = false">

                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-800">Pilih Kupon Bebas Pajak</h3>
                            <button @click="showCouponModal = false" class="text-gray-400 hover:text-gray-600">✕</button>
                        </div>

                        <div class="space-y-3 max-h-[60vh] overflow-y-auto pr-2 custom-scrollbar">
                            @forelse($coupons as $coupon)
                                <div class="border border-dashed border-amber-300 bg-amber-50 rounded-xl p-4 relative hover:bg-amber-100 transition cursor-pointer group"
                                    @click="submitCoupon('{{ $coupon->id }}')">
                                    <div class="flex justify-between items-center">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ asset('iconbenefits/tax.png') }}" class="w-10 h-10 object-contain" alt="Tax Free">
                                            <div>
                                                <div class="font-bold text-amber-800">{{ $coupon->name }}</div>
                                                <div class="text-xs text-amber-600 mt-1">
                                                    Exp: {{ $coupon->expired_at ? \Carbon\Carbon::parse($coupon->expired_at)->format('d M Y') : 'Selamanya' }}
                                                </div>
                                            </div>
                                        </div>
                                        <button class="bg-amber-500 text-white px-3 py-1.5 rounded-lg text-xs font-bold shadow-sm group-hover:bg-amber-600 transition">
                                            Gunakan
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8 text-gray-400">
                                    <div class="text-4xl mb-2">🎫</div>
                                    <p class="text-sm">Tidak ada kupon tersedia.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmSellerAction(orderId, status) {
            let title = '';
            let text = '';
            let color = '#3085d6';
            let btnText = 'Ya, Lanjutkan';
            let icon = 'question';

            // Tentukan Pesan Berdasarkan Status
            if (status === 'processing') {
                title = 'Proses Pesanan?';
                text = 'Pesanan akan ditandai sedang diproses. Pastikan Anda siap mengerjakannya.';
                color = '#2563eb'; // Blue
                btnText = 'Ya, Proses Sekarang!';
                icon = 'info';
            }
            else if (status === 'sent') {
                title = 'Kirim Pesanan?';
                text = 'Pastikan Anda SUDAH mengirim item/akun ke pembeli sebelum menekan tombol ini.';
                color = '#9333ea'; // Purple
                btnText = 'Ya, Barang Sudah Dikirim';
                icon = 'warning';
            }
            else if (status === 'cancelled') {
                title = 'Tolak / Batalkan?';
                text = 'Dana akan dikembalikan sepenuhnya ke pembeli. Stok produk akan dikembalikan.';
                color = '#d33'; // Red
                btnText = 'Ya, Batalkan Pesanan';
                icon = 'warning';
            }

            // Tampilkan SweetAlert
            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                showCancelButton: true,
                confirmButtonColor: color,
                cancelButtonColor: '#6b7280',
                confirmButtonText: btnText,
                cancelButtonText: 'Kembali',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Cari Form
                    const form = document.getElementById('order-form-' + orderId);

                    // Buat input hidden status secara manual karena tombol type="button" tidak mengirim value
                    let input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'status';
                    input.value = status;
                    form.appendChild(input);

                    // Submit Form
                    form.submit();
                }
            });
        }

        function copyToClipboard(text) {
            if (!text || text === '-') return;
            navigator.clipboard.writeText(text).then(() => {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });
                Toast.fire({ icon: 'success', title: 'ID Disalin!' });
            });
        }
    </script>

    {{-- Hidden Form untuk Submit Kupon --}}
    <form id="applyCouponForm" method="POST" action="" style="display: none;">
        @csrf
        <input type="hidden" name="coupon_id" id="couponIdInput">
    </form>
</x-app-layout>
