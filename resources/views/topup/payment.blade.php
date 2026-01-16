<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Scan QRIS') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white text-center p-8 rounded-2xl shadow-xl border border-gray-200 relative overflow-hidden">

                <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-blue-500 to-purple-500"></div>

                <h3 class="text-xl font-bold text-gray-800 mb-1">Top Up DANA</h3>
                <p class="text-gray-500 text-sm mb-6">Scan QR di bawah ini untuk membayar</p>

                <div class="bg-gray-50 p-4 rounded-xl border border-dashed border-gray-300 inline-block mb-6 relative group cursor-pointer">
                    <div onclick="document.getElementById('pay-form').submit();" class="absolute inset-0 bg-black/5 group-hover:bg-black/10 flex items-center justify-center transition rounded-xl">
                        <span class="bg-white px-3 py-1 rounded-full shadow text-xs font-bold text-gray-700 group-hover:scale-110 transition">Klik untuk Bayar</span>
                    </div>

                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=TOPUP-DANA-{{ rand(1000,9999) }}" class="w-48 h-48 mx-auto rounded-lg">
                </div>

                <div class="text-3xl font-bold text-blue-600 mb-8">
                    Rp {{ number_format($amount, 0, ',', '.') }}
                </div>

                <form id="pay-form" action="{{ route('topup.success') }}" method="POST">
                    @csrf
                    <input type="hidden" name="amount" value="{{ $amount }}">

                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-xl shadow-md flex items-center justify-center gap-2 transition transform active:scale-95">
                        <span>✅ Saya Sudah Bayar</span>
                    </button>
                </form>

                <p class="text-xs text-gray-400 mt-4">Pembayaran otomatis terverifikasi (Simulasi).</p>
            </div>
        </div>
    </div>
</x-app-layout>
