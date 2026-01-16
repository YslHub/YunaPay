<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('🏦 Pengelolaan Kas Pajak (TAX)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto">

                <div class="bg-gray-900 text-white rounded-2xl shadow-2xl p-8 mb-8 text-center border border-gray-700 relative overflow-hidden">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-green-500 rounded-full opacity-10 blur-3xl"></div>

                    <h5 class="text-gray-400 text-xs uppercase tracking-widest mb-2 font-bold">Total Kas Terkumpul</h5>
                    <h1 class="text-6xl font-black text-green-400 mb-8 drop-shadow-md">
                        <span class="text-2xl text-green-600">Rp</span> {{ number_format($taxData->total_tax_collected, 0, ',', '.') }}
                    </h1>

                    @php
                        // Hitung estimasi pembagian jika data collected terpisah masih 0
                        $total = $taxData->total_tax_collected ?? 0;
                        $buyerPct = $taxData->buyer_tax_percent ?? 0;
                        $sellerPct = $taxData->seller_tax_percent ?? 0;
                        $totalPct = $buyerPct + $sellerPct;

                        // Jika data di DB ada (>0) gunakan itu, jika tidak hitung berdasarkan rasio persentase
                        $buyerCollected = ($taxData->buyer_tax_collected ?? 0) > 0 ? $taxData->buyer_tax_collected : ($totalPct > 0 ? $total * ($buyerPct / $totalPct) : 0);
                        $sellerCollected = ($taxData->seller_tax_collected ?? 0) > 0 ? $taxData->seller_tax_collected : ($totalPct > 0 ? $total * ($sellerPct / $totalPct) : 0);
                    @endphp

                    <div class="grid grid-cols-2 gap-4 mb-8 max-w-lg mx-auto">
                        <div class="bg-gray-800/50 p-4 rounded-xl border border-gray-700 backdrop-blur-sm">
                            <h6 class="text-gray-400 text-[10px] uppercase tracking-widest mb-1">Dari Pembeli</h6>
                            <p class="text-xl font-bold text-white">
                                <span class="text-sm text-green-600">Rp</span> {{ number_format($buyerCollected, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="bg-gray-800/50 p-4 rounded-xl border border-gray-700 backdrop-blur-sm">
                            <h6 class="text-gray-400 text-[10px] uppercase tracking-widest mb-1">Dari Penjual</h6>
                            <p class="text-xl font-bold text-white">
                                <span class="text-sm text-green-600">Rp</span> {{ number_format($sellerCollected, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    @if(Auth::user()->role === 'admin')
                        <div class="bg-gray-800/50 p-6 rounded-xl border border-gray-700">
                            <label class="block text-gray-400 text-sm mb-3">Pilih Metode Pencairan:</label>

                            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                                <select id="withdraw-method" class="bg-gray-900 border-gray-600 text-white rounded-lg focus:ring-green-500 focus:border-green-500 text-sm px-4 py-2.5">
                                    <option value="admin_balance">💰 Masuk ke Saldo Saya</option>
                                    <option value="split_moderators">👥 Bagi Rata ke Moderator</option>
                                </select>

                                <form id="withdraw-form" action="{{ route('admin.tax.withdraw') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="method" id="form-method" value="admin_balance">
                                    <button type="button" onclick="confirmWithdraw()"
                                            class="w-full sm:w-auto bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white px-8 py-2.5 rounded-lg font-bold transition-all shadow-lg active:scale-95 flex items-center justify-center gap-2">
                                        💸 Cairkan Dana
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                        <h5 class="font-bold text-gray-700 mb-0">⚙️ Pengaturan Persentase Global</h5>
                    </div>
                    <div class="p-6">
                        @if(Auth::user()->role === 'admin')
                            <form action="{{ route('admin.tax.update') }}" method="POST">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Pajak Pembeli (%)</label>
                                        <input type="number" step="0.01" name="buyer_tax"
                                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                                               value="{{ $taxData->buyer_tax_percent }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Pajak Penjual (%)</label>
                                        <input type="number" step="0.01" name="seller_tax"
                                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500"
                                               value="{{ $taxData->seller_tax_percent }}">
                                    </div>
                                </div>
                                <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition shadow-md">
                                    Simpan Perubahan Tarif
                                </button>
                            </form>
                        @else
                            <div class="grid grid-cols-2 gap-4 text-center">
                                <div class="p-4 bg-gray-50 rounded-lg">
                                    <small class="text-gray-500 block mb-1">Pajak Pembeli</small>
                                    <span class="text-2xl font-bold text-gray-800">{{ $taxData->buyer_tax_percent }}%</span>
                                </div>
                                <div class="p-4 bg-gray-50 rounded-lg">
                                    <small class="text-gray-500 block mb-1">Pajak Penjual</small>
                                    <span class="text-2xl font-bold text-gray-800">{{ $taxData->seller_tax_percent }}%</span>
                                </div>
                            </div>
                            <div class="mt-4 p-3 bg-blue-50 text-blue-700 rounded-lg text-xs flex items-center gap-2">
                                <span>ℹ️</span> Moderator hanya dapat memantau saldo kas, tidak dapat mengubah tarif pajak.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function confirmWithdraw() {
            const method = document.getElementById('withdraw-method').value;
            const amount = "{{ number_format($taxData->total_tax_collected, 0, ',', '.') }}";
            const methodName = method === 'split_moderators' ? 'Bagi Rata ke Moderator' : 'Masuk ke Saldo Saya';

            Swal.fire({
                title: 'Konfirmasi Pencairan',
                html: `
                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 text-center">
                        <p class="text-gray-500 text-sm">Nominal Pencairan:</p>
                        <h2 class="text-2xl font-bold text-green-600 mb-3">Rp ${amount}</h2>
                        <div class="flex items-center justify-center gap-2 text-gray-700 font-medium">
                            <span>Metode:</span>
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs">${methodName}</span>
                        </div>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Cairkan Sekarang! 🔥',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-method').value = method;
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });
                    document.getElementById('withdraw-form').submit();
                }
            });
        }
    </script>
    @endpush
</x-app-layout>
