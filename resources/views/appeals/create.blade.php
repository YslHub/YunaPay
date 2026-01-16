<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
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
                {{ __('Ajukan Banding') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            {{-- Pop-up Notifikasi Sukses --}}
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 transform scale-90"
                    x-transition:enter-end="opacity-100 transform scale-100"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-start="opacity-100 transform scale-100"
                    x-transition:leave-end="opacity-0 transform scale-90"
                    class="bg-green-500 text-white px-4 py-3 rounded-lg shadow-lg mb-6" role="alert">
                    <p class="font-bold">Berhasil!</p>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">

                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            ⚠️
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                Jelaskan mengapa toko Anda <strong>{{ $shop->name }}</strong> harus diaktifkan kembali. Sertakan bukti jika ada.
                            </p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('appeal.store') }}" method="POST">
                    @csrf

                    <div class="mb-6">
                        <label class="block font-medium text-sm text-gray-700 mb-2">Alasan Banding</label>
                        <textarea name="message" rows="6" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-orange-500" placeholder="Contoh: Halo Admin, saya rasa ada kesalahpahaman. Transaksi yang dilaporkan sebenarnya..." required></textarea>
                        @error('message')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3">
                      <a href="{{ session('/', route('dashboard')) }}" wire:navigate class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
    Batal
</a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition">
                            Kirim Permohonan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
