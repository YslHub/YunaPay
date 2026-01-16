<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Header with Back Button --}}
            <div class="mb-6 flex items-center justify-between">
                <h2 class="font-bold text-2xl text-gray-800">Detail Laporan #{{ $report->id }}</h2>
                <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-2 text-gray-600 hover:text-gray-900 transition font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Left Column: Evidence & Details --}}
                <div class="lg:col-span-2 space-y-8">

                    {{-- Card: Bukti Laporan --}}
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                            <h3 class="text-lg font-bold text-gray-800">Bukti & Alasan</h3>
                        </div>
                        <div class="p-6 space-y-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Alasan Pelaporan</label>
                                <div class="text-gray-900 font-medium text-lg">{{ $report->reason }}</div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Bukti Screenshot</label>
                            @if($report->proof_image)
                                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-2">
                                        <img src="{{ asset('storage/' . $report->proof_image) }}" class="w-full h-auto max-h-[500px] object-contain rounded-lg mx-auto">
                                    </div>
                                    <div class="mt-2 text-right">
                                        <a href="{{ asset('storage/' . $report->proof_image) }}" target="_blank" class="text-sm text-blue-600 hover:underline">Lihat Ukuran Penuh</a>
                                    </div>
                            @else
                                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-8 text-center text-gray-400 italic">
                                        Tidak ada bukti gambar yang disertakan.
                                    </div>
                            @endif
                            </div>
                        </div>
                    </div>

                    {{-- Logic Tampilan Target: Transaksi ATAU User --}}
                    @if($report->transaction)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                                <h3 class="text-lg font-bold text-gray-800">Target: Transaksi</h3>
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">Order #{{ $report->transaction->invoice_code }}</span>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                                        <p class="text-xs text-gray-500 mb-1">Produk</p>
                                        <p class="font-bold text-gray-800">{{ $report->transaction->product->name ?? 'Produk Dihapus' }}</p>
                                    </div>
                                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                                        @if(in_array($report->transaction->status, ['done', 'completed']))
                                            <p class="text-xs text-gray-500 mb-1">Nominal (Tanpa Pajak)</p>
                                            <p class="font-bold text-green-600 text-lg">Rp {{ number_format($report->transaction->amount - $report->transaction->buyer_tax_amount, 0, ',', '.') }}</p>
                                        @else
                                            <p class="text-xs text-gray-500 mb-1">Nominal (Full + Pajak)</p>
                                            <p class="font-bold text-green-600 text-lg">Rp {{ number_format($report->transaction->amount, 0, ',', '.') }}</p>
                                        @endif
                                    </div>
                                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                                        <p class="text-xs text-gray-500 mb-1">Status Transaksi</p>
                                        <p class="font-bold text-gray-800 uppercase">{{ $report->transaction->status }}</p>
                                    </div>
                                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-100">
                                        <p class="text-xs text-gray-500 mb-1">Tanggal Order</p>
                                        <p class="font-bold text-gray-800">{{ $report->transaction->created_at->setTimezone('Asia/Jakarta')->format('d M Y • H:i') }} WIB</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- [BARU] Profil Pelaku (Seller) --}}
                        @php
                            $seller = $report->transaction->product->shop->user ?? null;
                            $shop = $report->transaction->product->shop ?? null;
                        @endphp
                        @if($seller)
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mt-6">
                                <div class="p-6 border-b border-gray-100 bg-red-50/50 flex justify-between items-center">
                                    <h3 class="text-lg font-bold text-red-800">Profil Terlapor (Penjual)</h3>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">Seller</span>
                                </div>
                                <div class="p-6 flex items-center gap-6">
                                    <img src="{{ $seller->avatar ? asset('storage/'.$seller->avatar) : asset('IconNavigasi/AccountIconNone.png') }}"
                                         class="w-20 h-20 rounded-full border-2 border-gray-200 object-cover shadow-sm">
                                    <div>
                                        <h4 class="text-xl font-bold text-gray-900">{{ $seller->name }}</h4>
                                        <p class="text-gray-500">{{ $seller->email }}</p>
                                        <div class="flex flex-wrap items-center gap-2 mt-2">
                                            <span class="px-2 py-1 bg-gray-100 rounded text-xs font-bold text-gray-600 border border-gray-200">
                                                🏪 Toko: {{ $shop->name ?? 'N/A' }}
                                            </span>
                                            <a href="{{ route('admin.users.index', ['search' => $seller->email]) }}" class="text-xs text-blue-600 hover:underline font-medium">
                                                Lihat di Admin Users &rarr;
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @elseif($report->reportedUser)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                                <h3 class="text-lg font-bold text-gray-800">Target: Pengguna</h3>
                            </div>
                            <div class="p-6 flex items-center gap-6">
                                <img src="{{ $report->reportedUser->avatar ? asset('storage/'.$report->reportedUser->avatar) : asset('IconNavigasi/AccountIconNone.png') }}"
                                     class="w-20 h-20 rounded-full border-2 border-gray-200 object-cover shadow-sm">
                                <div>
                                    <h4 class="text-xl font-bold text-gray-900">{{ $report->reportedUser->name }}</h4>
                                    <p class="text-gray-500">{{ $report->reportedUser->email }}</p>
                                    <p class="text-xs text-gray-400 mt-1">Bergabung {{ $report->reportedUser->created_at->format('d M Y') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Right Column: Actions (Panel Eksekusi) --}}
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 sticky top-8 overflow-hidden">
                        <div class="p-6 border-b border-gray-100 bg-red-50">
                            <h3 class="text-lg font-bold text-red-700 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                Panel Eksekusi
                            </h3>
                        </div>

                        <div class="p-6 space-y-6">
                            {{-- 1. Chat Pelapor --}}
                            <div>
                                <p class="text-sm font-medium text-gray-700 mb-2">Investigasi</p>
                                <form action="{{ route('admin.reports.chat', $report->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2 shadow-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                        Chat Pelapor
                                    </button>
                                </form>
                                <p class="text-xs text-gray-400 mt-2 text-center">Membuka chat room dengan pelapor.</p>
                            </div>

                            <hr class="border-gray-100">

                            {{-- 2. Tindakan Lanjutan (Punish) --}}
                            <div>
                                <p class="text-sm font-medium text-gray-700 mb-2">Tindakan Lanjutan</p>
                                <a href="{{ route('admin.reports.punish', $report->id) }}" class="block w-full text-center bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-lg transition shadow-sm flex items-center justify-center gap-2">
                                    ⚖️ Eksekusi Target
                                </a>
                                <p class="text-xs text-gray-400 mt-2 text-center">
                                    Otomatis redirect ke Kelola Toko (jika ada) atau User.
                                </p>
                            </div>

                            <hr class="border-gray-100">

                            {{-- 3. FITUR BARU: Refund Dana --}}
                            @if($report->transaction)
                                @if($report->transaction->status !== 'refunded')
                                    <div>
                                        <p class="text-sm font-medium text-gray-700 mb-2">Resolusi Keuangan</p>
                                        <form id="refundForm" action="{{ route('admin.reports.refund', $report->id) }}" method="POST">
                                            @csrf
                                            <button type="button" onclick="confirmRefund()" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2 shadow-sm">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                                Refund Dana
                                            </button>
                                        </form>
                                        <p class="text-xs text-gray-400 mt-2 text-center">Kembalikan uang ke pembeli & tarik dari penjual.</p>
                                    </div>
                                @else
                                    <div class="bg-green-50 border border-green-200 rounded-lg p-3 text-center">
                                        <p class="text-sm font-bold text-green-700 flex items-center justify-center gap-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            Sudah Direfund
                                        </p>
                                        <p class="text-xs text-green-600 mt-1">Transaksi telah dibatalkan & dana dikembalikan.</p>
                                    </div>
                                @endif
                            @endif

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Script SweetAlert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmRefund() {
            Swal.fire({
                title: 'Konfirmasi Refund',
                text: "Yakin ingin REFUND transaksi ini? Saldo penjual akan ditarik dan dikembalikan ke pembeli.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#eab308', // Yellow-500
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Refund Sekarang!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('refundForm').submit();
                }
            })
        }
    </script>
</x-app-layout>
