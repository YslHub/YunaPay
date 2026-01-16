<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ session('/', route('dashboard')) }}" wire:navigate class="p-2 rounded-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-600 transition shadow-sm" title="Kembali">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Tambah Master Game (Admin)') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">

                <form action="{{ route('admin.game.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-2">Nama Game</label>
                        <input type="text" name="name" placeholder="Contoh: Genshin Impact" class="w-full border-gray-300 rounded-lg" value="{{ old('name') }}" required>
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700 mb-2">Nama Mata Uang (Currency)</label>
                        <input type="text" name="currency_name" placeholder="Contoh: Genesis Crystal" class="w-full border-gray-300 rounded-lg" value="{{ old('currency_name') }}" required>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        {{-- 1. COVER GAME --}}
                        <div>
                            <label class="block font-medium text-sm text-gray-700 mb-2">Cover Game (Kotak Besar)</label>

                            {{-- Area Preview (Awalnya Hidden) --}}
                            <div class="mb-2">
                                <img id="preview-thumbnail" src="" class="w-full h-32 object-cover rounded-lg border border-gray-200 hidden">
                            </div>

                            <input type="file" name="thumbnail"
                                   onchange="previewImage(this, 'preview-thumbnail')"
                                   class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100"
                                   required>
                            <p class="text-[10px] text-gray-400 mt-1">Maksimal 15MB (JPG, PNG)</p>
                        </div>

                        {{-- 2. ICON CURRENCY --}}
                        <div>
                            <label class="block font-medium text-sm text-gray-700 mb-2">Icon Currency (Kecil)</label>

                            {{-- Area Preview (Awalnya Hidden) --}}
                            <div class="mb-2">
                                <img id="preview-icon" src="" class="w-12 h-12 object-contain border border-gray-200 rounded p-1 hidden">
                            </div>

                            <input type="file" name="currency_icon"
                                   onchange="previewImage(this, 'preview-icon')"
                                   class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <p class="text-[10px] text-gray-400 mt-1">Maksimal 15MB (JPG, PNG)</p>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gray-800 text-white font-bold py-3 rounded-lg hover:bg-gray-900 transition shadow-lg">
                        Simpan Game Baru
                    </button>

                </form>

            </div>
        </div>
    </div>

    {{-- SCRIPT PREVIEW IMAGE & SWEETALERT --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Fungsi Preview Image
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden'); // Munculkan gambar
                }

                reader.readAsDataURL(input.files[0]);
            } else {
                preview.src = "";
                preview.classList.add('hidden'); // Sembunyikan jika batal pilih
            }
        }

        // Script SweetAlert (Error/Success Handling)
        document.addEventListener('DOMContentLoaded', function () {
            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Menambah Game',
                    html: `
                        <ul style="text-align: left;">
                            @foreach ($errors->all() as $error)
                                <li>- {{ $error }}</li>
                            @endforeach
                        </ul>
                    `,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Perbaiki'
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan',
                    text: "{{ session('error') }}",
                    confirmButtonColor: '#d33'
                });
            @endif
        });
    </script>
</x-app-layout>
