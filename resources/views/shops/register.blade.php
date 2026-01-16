<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Registrasi Seller') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl">

                <div class="bg-gradient-to-r from-orange-500 to-red-600 p-8 text-white text-center">
                    <div class="text-4xl mb-2">🤝</div>
                    <h3 class="text-2xl font-bold">Bergabung Menjadi Seller</h3>
                    <p class="opacity-90 text-sm">Jual item game & top up ke ribuan gamers.</p>
                </div>

                <div class="p-8">
                    <form action="{{ route('shop.store') }}" method="POST">
                        @csrf

                        <div class="mb-6">
                            <label class="block font-bold text-gray-700 mb-2">Nama Toko Anda</label>
                            <input type="text" name="name"
                                   class="w-full border-gray-300 rounded-xl focus:border-orange-500 focus:ring-orange-500 py-3 px-4"
                                   placeholder="Contoh: {{ Auth::user()->name }} Store"
                                   value="{{ old('name', Auth::user()->name . ' Store') }}" required>
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="mb-6">
                            <label class="block font-bold text-gray-700 mb-2">Syarat & Ketentuan</label>
                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 h-48 overflow-y-auto text-sm text-gray-600 leading-relaxed custom-scrollbar">
                                <p class="font-bold text-gray-800 mb-2">Dengan mendaftar, Anda menyetujui:</p>
                                <ul class="list-disc list-inside space-y-1">
                                    <li>Wajib memproses pesanan masuk maksimal <strong>1x24 Jam</strong>.</li>
                                    <li>Dilarang menjual item ilegal, carding, atau program cheat.</li>
                                    <li>Dana penjualan akan masuk ke <strong>Saldo Toko</strong> dan bisa dicairkan ke Saldo DANA.</li>
                                    <li>YunaPay berhak membekukan toko jika ditemukan indikasi penipuan.</li>
                                    <li>Setiap transaksi sukses dikenakan biaya admin <strong>2%</strong> (Simulasi).</li>
                                    <li>Menjaga etika dan kesopanan saat chat dengan pembeli.</li>
                                </ul>
                            </div>
                        </div>

                        <div class="mb-8 p-4 bg-orange-50 border border-orange-100 rounded-xl flex items-start gap-3">
                            <input type="checkbox" name="terms_agreement" id="terms" class="mt-1 rounded border-gray-300 text-orange-600 shadow-sm focus:ring-orange-500 cursor-pointer" required>
                            <label for="terms" class="text-sm text-gray-700 cursor-pointer select-none">
                                Saya telah membaca, memahami, dan menyetujui seluruh <strong>Syarat & Ketentuan</strong> yang berlaku di YunaPay.
                            </label>
                        </div>

                        <div class="flex justify-end gap-4 border-t pt-6">
                            <a href="{{ route('dashboard') }}" class="px-6 py-3 bg-gray-100 text-gray-600 rounded-xl font-bold hover:bg-gray-200 transition">
                                Batal
                            </a>
                            <button type="submit" class="px-6 py-3 bg-orange-600 text-white rounded-xl font-bold hover:bg-orange-700 shadow-lg hover:shadow-xl transition transform active:scale-95">
                                ✅ Buka Toko Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
