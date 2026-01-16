<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ url('/') }}" wire:navigate class="p-2 rounded-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-600 transition shadow-sm" title="Kembali">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
                <img src="{{ asset('iconsweb/Rupiah.png') }}" class="h-6 w-6 object-contain">
                <span>{{ __('Isi Saldo DANA') }}</span>
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-2xl p-8 border border-blue-100">

                <div class="text-center mb-8">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/72/Logo_dana_blue.svg/1200px-Logo_dana_blue.svg.png" class="h-8 mx-auto mb-2">
                    <h3 class="text-lg font-bold text-gray-700">Mau isi saldo berapa?</h3>
                </div>

                <form action="{{ route('topup.store') }}" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-600 mb-2">Nominal Top Up</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-blue-600 font-bold">Rp</span>
                            </div>
                            {{-- [UPDATE] Tambahkan max="50000000" --}}
                            <input type="number" name="amount"
                                   class="w-full pl-12 border-gray-300 rounded-xl focus:border-blue-500 focus:ring-blue-500 text-lg font-bold text-gray-800"
                                   placeholder="50.000"
                                   min="10000"
                                   max="50000000"
                                   required>
                        </div>
                        {{-- [UPDATE] Keterangan Limit --}}
                        <p class="text-xs text-gray-400 mt-2">Minimal Rp 10.000 - Maksimal Rp 50.000.000</p>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl shadow-md transition transform active:scale-95">
                        Lanjut ke Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- [BARU] Script SweetAlert untuk Error Limit --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if(session('error_limit'))
            Swal.fire({
                icon: 'error',
                title: 'Melebihi Batas!',
                text: "{{ session('error_limit') }}",
                confirmButtonText: 'Oke, Saya Kurangi',
                confirmButtonColor: '#d33',
            });
        @endif
    </script>
</x-app-layout>
