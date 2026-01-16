<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                @php
                    $defaultBack = route('dashboard');
                    $previous = url()->previous();
                    $current = url()->current();
                    $backUrl = ($previous && $previous !== $current && $previous !== route('login')) ? $previous : $defaultBack;
                @endphp
                <a href="{{ $backUrl }}" wire:navigate class="group flex items-center justify-center w-10 h-10 rounded-full bg-white border border-gray-200 text-gray-500 hover:border-orange-500 hover:text-orange-500 transition-all duration-300 shadow-sm" title="Kembali">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                </a>
                <div>
                    <h2 class="font-bold text-2xl text-gray-800 leading-tight tracking-tight">
                        {{ __('Edit Produk') }}
                    </h2>
                    <p class="text-sm text-gray-500">Perbarui detail item: {{ $product->name }}</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50/50">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- ALERT SAFETY LOCK --}}
            @if($hasActiveTransaction)
                <div class="mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg shadow-sm flex items-start gap-3">
                    <svg class="h-6 w-6 text-yellow-500 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                    <div>
                        <h3 class="text-yellow-800 font-bold">Safety Lock Aktif</h3>
                        <p class="text-sm text-yellow-700">Produk ini memiliki transaksi aktif. Anda hanya dapat mengubah <b>STOK</b> demi keamanan pembeli.</p>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm flex items-start gap-3">
                    <svg class="h-6 w-6 text-red-500 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <div>
                        <h3 class="text-red-800 font-bold">Gagal Menyimpan</h3>
                        <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data"
                  x-data="{
                      isTopUp: {{ $product->category->slug === 'top-up' ? 'true' : 'false' }},
                      originalImage: '{{ $product->image_path ? asset('storage/' . $product->image_path) : ($product->game->thumbnail ? asset($product->game->thumbnail) : asset('images/default-product.png')) }}',
                      imagePreview: '{{ $product->image_path ? asset('storage/' . $product->image_path) : ($product->game->thumbnail ? asset($product->game->thumbnail) : asset('images/default-product.png')) }}',
                      fileName: null
                  }">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white overflow-hidden shadow-xl shadow-gray-200/50 sm:rounded-2xl border border-gray-100">
                            <div class="p-6 sm:p-8 space-y-6">
                                <div class="flex items-center gap-2 pb-2 border-b border-gray-100">
                                    <div class="w-8 h-8 rounded-lg bg-orange-100 flex items-center justify-center text-orange-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    </div>
                                    <h3 class="font-bold text-lg text-gray-800">Informasi Dasar</h3>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                    <div class="group">
                                        <label class="block font-semibold text-xs text-gray-500 uppercase tracking-wider mb-2">Game</label>
                                        <div class="relative">
                                            <select name="game_id" class="w-full bg-gray-50 border-gray-200 text-gray-800 rounded-xl shadow-sm focus:border-orange-500 focus:ring-orange-500 transition-all py-3 pl-4 pr-10 appearance-none cursor-pointer {{ $hasActiveTransaction ? 'cursor-not-allowed opacity-60' : 'hover:bg-gray-100' }}" {{ $hasActiveTransaction ? 'disabled' : '' }}>
                                                @foreach($games as $game)
                                                    <option value="{{ $game->id }}" {{ $product->game_id == $game->id ? 'selected' : '' }}>{{ $game->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="group">
                                        <label class="block font-semibold text-xs text-gray-500 uppercase tracking-wider mb-2">Kategori</label>
                                        <div class="relative">
                                            <select name="category_id" @if(!$hasActiveTransaction) @change="isTopUp = $event.target.options[$event.target.selectedIndex].dataset.slug === 'top-up'" @endif
                                                    class="w-full bg-gray-50 border-gray-200 text-gray-800 rounded-xl shadow-sm focus:border-orange-500 focus:ring-orange-500 transition-all py-3 pl-4 pr-10 appearance-none cursor-pointer {{ $hasActiveTransaction ? 'cursor-not-allowed opacity-60' : 'hover:bg-gray-100' }}" {{ $hasActiveTransaction ? 'disabled' : '' }}>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" data-slug="{{ $category->slug }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block font-semibold text-xs text-gray-500 uppercase tracking-wider mb-2">Nama Produk</label>
                                    <input type="text" name="name" value="{{ $product->name }}" class="w-full bg-gray-50 border-gray-200 rounded-xl shadow-sm focus:border-orange-500 focus:ring-orange-500 py-3 px-4 transition-all placeholder-gray-400 font-medium {{ $hasActiveTransaction ? 'bg-gray-100 cursor-not-allowed' : '' }}" {{ $hasActiveTransaction ? 'readonly' : 'required' }}>
                                </div>

                                <div>
                                    <label class="block font-semibold text-xs text-gray-500 uppercase tracking-wider mb-2">Deskripsi</label>
                                    <textarea name="description" rows="4" class="w-full bg-gray-50 border-gray-200 rounded-xl shadow-sm focus:border-orange-500 focus:ring-orange-500 py-3 px-4 transition-all placeholder-gray-400 {{ $hasActiveTransaction ? 'bg-gray-100 cursor-not-allowed' : '' }}" {{ $hasActiveTransaction ? 'readonly' : 'required' }}>{{ $product->description }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">

                        <div class="bg-white overflow-hidden shadow-xl shadow-gray-200/50 sm:rounded-2xl border border-gray-100 p-6">
                            <div class="flex items-center gap-2 pb-4 mb-4 border-b border-gray-100">
                                <div class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center text-green-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </div>
                                <h3 class="font-bold text-lg text-gray-800">Harga & Stok</h3>
                            </div>

                            <div class="space-y-5">
                                <div>
                                    <label class="block font-semibold text-xs text-gray-500 uppercase tracking-wider mb-2">Harga (Rp)</label>
                                    <div class="relative">
                                        <span class="absolute left-4 top-3.5 text-gray-400 font-bold">Rp</span>
                                        <input type="number" name="price" value="{{ (int)$product->price }}" class="w-full bg-gray-50 border-gray-200 rounded-xl shadow-sm focus:border-orange-500 focus:ring-orange-500 py-3 pl-10 pr-4 transition-all font-bold text-gray-800 {{ $hasActiveTransaction ? 'bg-gray-100 cursor-not-allowed' : '' }}" {{ $hasActiveTransaction ? 'readonly' : 'required' }}>
                                    </div>
                                </div>

                                <div>
                                    <label class="block font-semibold text-xs text-gray-500 uppercase tracking-wider mb-2">Stok</label>
                                    <div class="flex items-center border border-gray-200 rounded-xl bg-gray-50 overflow-hidden focus-within:ring-2 focus-within:ring-orange-500 focus-within:border-orange-500">
                                        <button type="button" onclick="this.nextElementSibling.stepDown()" class="px-3 py-3 text-gray-500 hover:bg-gray-200 transition">-</button>
                                        <input type="number" name="stock" value="{{ $product->stock }}" class="w-full border-none bg-transparent text-center font-bold text-gray-800 focus:ring-0 p-0" required>
                                        <button type="button" onclick="this.previousElementSibling.stepUp()" class="px-3 py-3 text-gray-500 hover:bg-gray-200 transition">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white overflow-hidden shadow-xl shadow-gray-200/50 sm:rounded-2xl border border-gray-100 p-6 transition-all duration-300"
                             :class="{'opacity-50 grayscale': isTopUp}">
                            <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-100">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center text-purple-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    </div>
                                    <h3 class="font-bold text-lg text-gray-800">Gambar</h3>
                                </div>
                                <span x-show="isTopUp" class="text-xs font-bold text-orange-500 bg-orange-50 px-2 py-1 rounded">Tidak Perlu</span>
                            </div>

                            <div x-show="!isTopUp" x-transition>
                                <div class="relative w-full h-48 border-2 border-dashed border-gray-300 rounded-xl bg-gray-50 hover:bg-gray-100 transition-colors flex flex-col items-center justify-center cursor-pointer group overflow-hidden">
                                    @if(!$hasActiveTransaction)
                                    <input type="file" name="product_image" x-ref="fileInput" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                           @change="
                                               const file = $event.target.files[0];
                                               if(file){
                                                   fileName = file.name;
                                                   const reader = new FileReader();
                                                   reader.onload = (e) => imagePreview = e.target.result;
                                                   reader.readAsDataURL(file);
                                               }
                                           ">
                                    @endif

                                    <div x-show="!imagePreview" class="text-center p-4 group-hover:scale-105 transition-transform duration-300">
                                        <svg class="mx-auto h-10 w-10 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <p class="mt-2 text-sm text-gray-500 font-medium">Klik untuk ganti</p>
                                        <p class="text-xs text-gray-400">PNG, JPG (Max 5MB)</p>
                                    </div>

                                    <img x-show="imagePreview" :src="imagePreview" class="absolute inset-0 w-full h-full object-cover">

                                    @if(!$hasActiveTransaction)
                                    <div x-show="imagePreview" class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-20 pointer-events-none">
                                        <span class="text-white font-bold text-sm">Ganti Gambar</span>
                                    </div>

                                    <button type="button" x-show="imagePreview && imagePreview !== originalImage"
                                            @click.prevent="imagePreview = originalImage; fileName = null; $refs.fileInput.value = null"
                                            class="absolute top-2 right-2 z-30 bg-white/90 text-red-500 p-1.5 rounded-full hover:bg-red-500 hover:text-white transition-colors shadow-sm backdrop-blur-sm" title="Kembalikan ke Awal">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                    @endif
                                </div>
                            </div>

                            <div x-show="isTopUp" class="text-center py-8 text-gray-400">
                                <p class="text-sm italic">Kategori Top Up menggunakan gambar default game.</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4 pt-2">
                            <a href="{{ route('dashboard') }}" wire:navigate class="px-6 py-3 text-gray-600 font-bold hover:text-gray-800 transition">Batal</a>
                            <button type="submit" class="px-8 py-3 bg-gradient-to-r from-orange-500 to-red-500 text-white font-bold rounded-xl hover:from-orange-600 hover:to-red-600 transition-all shadow-lg shadow-orange-500/30 transform hover:-translate-y-0.5">
                                {{ $hasActiveTransaction ? 'Update Stok Saja' : 'Simpan Perubahan' }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
