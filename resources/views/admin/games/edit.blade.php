<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Master Game') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">

                <form action="{{ route('admin.game.update', $game->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT') {{-- PENTING UNTUK UPDATE --}}

                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-2">Nama Game</label>
                        <input type="text" name="name" value="{{ old('name', $game->name) }}" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-2">Nama Mata Uang (Currency)</label>
                        <input type="text" name="currency_name" value="{{ old('currency_name', $game->currency_name) }}" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        {{-- Thumbnail --}}
                        <div>
                            <label class="block font-medium text-sm text-gray-700 mb-2">Cover Game</label>

                            {{-- Preview Gambar Lama --}}
                            <div class="mb-2">
                                <img src="{{ asset($game->thumbnail) }}" class="w-full h-32 object-cover rounded-lg border border-gray-200">
                            </div>

                            <input type="file" name="thumbnail" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <p class="text-[10px] text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengubah.</p>
                        </div>

                        {{-- Icon Currency --}}
                        <div>
                            <label class="block font-medium text-sm text-gray-700 mb-2">Icon Currency</label>

                            <div class="mb-2">
                                @if($game->currency_icon)
                                    <img src="{{ asset($game->currency_icon) }}" class="w-12 h-12 object-contain border border-gray-200 rounded p-1">
                                @else
                                    <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center text-xs text-gray-400">No Icon</div>
                                @endif
                            </div>

                            <input type="file" name="currency_icon" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <a href="{{ route('dashboard') }}" wire:navigate class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg font-bold hover:bg-gray-200 transition">Batal</a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition shadow-lg">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
