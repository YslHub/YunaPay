<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
            <span class="text-sm font-normal text-gray-500">
                ({{ Auth::user()->role === 'admin' ? 'Administrator' : (Auth::user()->role === 'moderator' ? 'Moderator' : 'Member') }})
            </span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- ================================================================= --}}
            {{-- 1. NOTIFIKASI TOKO DIBEKUKAN (Khusus Seller kena Ban)            --}}
            {{-- ================================================================= --}}
            @php
                $shop = Auth::user()->shop;
            @endphp

            @if($shop && !$shop->is_active)
                <div class="bg-red-600 text-white p-6 rounded-xl shadow-lg mb-8 border-4 border-red-800">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="text-4xl">🚫</div>
                        <div>
                            <h3 class="text-2xl font-bold">TOKO ANDA DIBEKUKAN!</h3>
                            <p>Anda tidak dapat berjualan. Cek alasan di Inbox.</p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('inbox.index') }}" wire:navigate class="bg-white text-red-600 px-4 py-2 rounded font-bold hover:bg-gray-100">
                            📩 Cek Pesan & Alasan
                        </a>
                        <a href="{{ route('appeal.create') }}" wire:navigate class="bg-transparent border border-white text-white px-4 py-2 rounded font-bold hover:bg-red-700 flex items-center gap-2">
                            ⚖️ Ajukan Banding
                        </a>
                    </div>
                </div>
            @endif

            {{-- ================================================================= --}}
            {{-- 2. ADMIN & MODERATOR PANEL                                        --}}
            {{-- ================================================================= --}}
            @if(Auth::user()->role === 'admin' || Auth::user()->role === 'moderator')
                @php
                    $unreadCount = \App\Models\InboxMessage::where('user_id', Auth::id())->where('is_read', false)->count();
                @endphp

                {{-- A. Admin Control Center --}}
                <div class="bg-gray-900 text-white overflow-hidden shadow-lg sm:rounded-xl p-6 mb-8 flex flex-col md:flex-row justify-between items-center border border-gray-700 relative gap-4">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-gray-700 rounded-full opacity-20 blur-xl"></div>

                    <div class="z-10">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="bg-red-600 text-xs font-bold px-2 py-0.5 rounded">
                                {{ Auth::user()->role === 'admin' ? 'ADMIN MODE' : 'MODERATOR MODE' }}
                            </span>
                        </div>
                        <h3 class="text-xl font-bold">Control Center</h3>
                        <p class="text-gray-400 text-sm">Kelola sistem, toko, dan pesan masuk.</p>
                    </div>

                    <div class="flex flex-wrap gap-3 z-10">
                        <a href="{{ route('inbox.index') }}" wire:navigate class="relative bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-bold transition flex items-center gap-2 shadow-lg text-sm border border-blue-500">
                            📩 Kotak Masuk
                            @if($unreadCount > 0)
                                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center border-2 border-gray-900">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </a>

                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.game.create') }}" wire:navigate class="bg-white text-gray-900 hover:bg-gray-100 px-4 py-2 rounded-lg font-bold transition flex items-center gap-2 shadow-lg text-sm">
                                🎮 Tambah Game
                            </a>

                            <a href="{{ route('admin.music.index') }}" wire:navigate class="bg-purple-600 text-white hover:bg-purple-700 px-4 py-2 rounded-lg font-bold transition flex items-center gap-2 shadow-lg text-sm border border-purple-500">
                                🎵 Music Player
                            </a>
                        @endif

                        <a href="{{ route('admin.shops.index') }}" wire:navigate class="bg-red-600 text-white hover:bg-red-700 px-4 py-2 rounded-lg font-bold transition flex items-center gap-2 shadow-lg text-sm border border-red-500">
                            👮‍♂️ Kelola Seller
                        </a>

                        <a href="{{ route('admin.users.index') }}" wire:navigate class="bg-yellow-500 text-white hover:bg-yellow-600 px-4 py-2 rounded-lg font-bold transition flex items-center gap-2 shadow-lg text-sm border border-yellow-400">
                            👥 Kelola User
                        </a>
                    </div>
                </div>

                {{-- B. TABEL PEMERIKSAAN PRODUK (Compact & Searchable) --}}
                {{-- Gunakan $products dari controller (hasil paginate) --}}
                @if(isset($products))
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8 border border-gray-200">

                    {{-- HEADER & SEARCH BAR --}}
                    <div class="p-4 border-b border-gray-200 flex flex-col md:flex-row justify-between items-center gap-4 bg-gray-50">
                        <h3 class="font-bold text-lg text-gray-800 flex items-center gap-2">
                            <span>🛡️</span> Pemeriksaan Produk
                        </h3>

                        <form method="GET" action="{{ route('dashboard') }}" class="flex w-full md:w-auto gap-2">
                            <div class="relative w-full md:w-64">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </span>
                                <input type="text" name="search_product" value="{{ request('search_product') }}"
                                       placeholder="Cari Produk / Game / Toko..."
                                       class="pl-10 w-full text-xs border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm py-2">
                            </div>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 rounded-md text-xs font-bold shadow transition">
                                Cari
                            </button>
                            @if(request('search_product'))
                                <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-2 rounded-md text-xs font-bold shadow transition flex items-center">
                                    ✖
                                </a>
                            @endif
                        </form>
                    </div>

                    {{-- TABEL DATA COMPACT --}}
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-gray-100 border-b border-gray-200">
                                <tr>
                                    <th class="p-3 text-xs font-bold text-gray-600 uppercase w-16 text-center">Img</th>
                                    <th class="p-3 text-xs font-bold text-gray-600 uppercase">Detail Produk</th>
                                    <th class="p-3 text-xs font-bold text-gray-600 uppercase">Toko (Seller)</th>
                                    <th class="p-3 text-xs font-bold text-gray-600 uppercase">Harga</th>
                                    <th class="p-3 text-xs font-bold text-gray-600 uppercase text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($products as $product)
                                    <tr class="hover:bg-gray-50 transition">
                                        {{-- 1. GAMBAR KECIL --}}
                                        <td class="p-2 text-center">
                                            <div class="w-10 h-10 rounded bg-gray-100 overflow-hidden border border-gray-200 mx-auto">
                                                @if($product->image_path)
                                                    <img src="{{ asset('storage/'.$product->image_path) }}" class="w-full h-full object-cover">
                                                @else
                                                    <img src="{{ asset($product->game->thumbnail) }}" class="w-full h-full object-cover opacity-50">
                                                @endif
                                            </div>
                                        </td>

                                        {{-- 2. DETAIL PRODUK (Nama & Game digabung) --}}
                                        <td class="p-2">
                                            <div class="text-sm font-bold text-gray-800 line-clamp-1" title="{{ $product->name }}">
                                                {{ $product->name }}
                                            </div>
                                            <div class="flex items-center gap-1 mt-0.5">
                                                <span class="bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded-[4px] text-[10px] font-bold">
                                                    {{ $product->game->name }}
                                                </span>
                                                <span class="text-[10px] text-gray-400">
                                                    {{ $product->category->name ?? 'Item' }}
                                                </span>
                                            </div>
                                        </td>

                                        {{-- 3. TOKO --}}
                                        <td class="p-2">
                                            <div class="text-xs font-bold text-gray-700 truncate max-w-[150px]">
                                                {{ $product->shop->name }}
                                            </div>
                                            <div class="text-[10px] text-gray-400 truncate max-w-[150px]">
                                                {{ $product->shop->user->email }}
                                            </div>
                                        </td>

                                        {{-- 4. HARGA --}}
                                        <td class="p-2 font-mono text-sm text-green-600 font-bold">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </td>

                                        {{-- 5. AKSI --}}
                                        <td class="p-2 text-center">
                                            @if(Auth::user()->role === 'admin')
                                                <button onclick="adminDeleteProduct('{{ $product->id }}', '{{ $product->name }}', '{{ $product->shop->name }}')"
                                                    class="bg-white border border-red-200 text-red-600 hover:bg-red-50 hover:border-red-400 px-3 py-1 rounded text-xs font-bold transition flex items-center justify-center gap-1 mx-auto shadow-sm"
                                                    title="Hapus Produk">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                    </svg>
                                                    Hapus
                                                </button>

                                                <form id="admin-delete-product-{{ $product->id }}" action="{{ route('admin.product.destroy', $product->id) }}" method="POST" class="hidden">
                                                    @csrf @method('DELETE')
                                                    <input type="hidden" name="reason" id="reason-product-{{ $product->id }}">
                                                </form>
                                            @else
                                                <span class="text-[10px] text-gray-400 italic">View Only</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center p-6 text-gray-400">
                                            Tidak ada produk ditemukan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- PAGINATION --}}
                    @if($products->hasPages())
                        <div class="p-2 border-t border-gray-100 bg-gray-50 text-xs">
                            {{ $products->links() }}
                        </div>
                    @endif
                </div>
                @endif

                {{-- C. Daftar Master Game --}}
                <div class="bg-white overflow-hidden sm:rounded-2xl border border-gray-100 mb-8">
                    @php
                        $games = \App\Models\Game::withCount('products')->get();
                    @endphp

                    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4 bg-gradient-to-r from-white to-gray-50">
                        <div>
                            <h3 class="font-bold text-xl text-gray-800 flex items-center gap-2">
                                🎮 Daftar Game (Master Data)
                                <span class="bg-purple-100 text-purple-600 text-xs px-2 py-1 rounded-full">{{ $games->count() }} Game</span>
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">Kelola daftar game yang tersedia di platform.</p>
                        </div>
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.game.create') }}" wire:navigate class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                </svg>
                                Tambah Game
                            </a>
                        @endif
                    </div>

                    @if($games->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead class="bg-gray-50 text-gray-500 uppercase text-xs font-bold tracking-wider">
                                    <tr>
                                        <th class="px-6 py-4 border border-gray-200">Game</th>
                                        <th class="px-6 py-4 border border-gray-200">Mata Uang</th>
                                        <th class="px-6 py-4 text-center border border-gray-200">Total Produk</th>
                                        <th class="px-6 py-4 text-center border border-gray-200">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($games as $game)
                                    <tr class="group hover:bg-purple-50/50 transition duration-150">
                                        <td class="px-6 py-4 border border-gray-200">
                                            <div class="flex items-center gap-4">
                                                <div class="w-12 h-12 rounded-lg bg-gray-100 border border-gray-200 overflow-hidden flex-shrink-0 relative">
                                                    <img src="{{ asset($game->thumbnail) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                                </div>
                                                <div>
                                                    <div class="font-bold text-gray-800 text-sm">{{ $game->name }}</div>
                                                    <div class="text-xs text-gray-400 mt-0.5 font-mono">{{ $game->slug }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 border border-gray-200">
                                            <div class="flex items-center gap-2">
                                                @if($game->currency_icon)
                                                    <img src="{{ asset($game->currency_icon) }}" class="w-5 h-5 object-contain" title="Icon Currency">
                                                @endif
                                                <span class="text-sm font-medium text-gray-600">{{ $game->currency_name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-center border border-gray-200">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                                {{ $game->products_count }} Item
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center border border-gray-200">
                                            @if(Auth::user()->role === 'admin')
                                                <div class="flex items-center justify-center gap-2">
                                                    <a href="{{ route('admin.game.edit', $game->id) }}" wire:navigate class="p-2 bg-white border border-gray-200 rounded-lg text-blue-600 hover:bg-blue-50 hover:border-blue-300 transition shadow-sm" title="Edit Game">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                    </a>
                                                    <button type="button" onclick="confirmDeleteGame('{{ $game->id }}', '{{ $game->name }}')"
                                                            class="p-2 bg-white border border-gray-200 rounded-lg text-red-600 hover:bg-red-50 hover:border-red-300 transition shadow-sm disabled:opacity-50 disabled:cursor-not-allowed"
                                                            title="Hapus Game"
                                                            @if($game->products_count > 0) disabled @endif>
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                    <form id="delete-game-{{ $game->id }}" action="{{ route('admin.game.destroy', $game->id) }}" method="POST" class="hidden">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-gray-400 italic text-xs">No Access</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mx-6 mb-6 mt-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm">
                            <p class="font-bold">Note: Game yang memiliki produk aktif tidak bisa di hapus</p>
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-12 text-center">
                            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h4 class="text-lg font-bold text-gray-600">Belum ada game</h4>
                            <p class="text-gray-400 text-sm mt-1">Tambahkan game master data agar seller bisa berjualan.</p>
                        </div>
                    @endif
                </div>
            @endif


            {{-- ================================================================= --}}
            {{-- 3. LOGIKA TOKO / SELLER (User Biasa / Admin juga bisa punya toko) --}}
            {{-- ================================================================= --}}
            @if(!$shop)
                {{-- KONDISI BELUM PUNYA TOKO --}}
                @if(Auth::user()->role === 'admin' || Auth::user()->role === 'moderator')
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 text-center border-2 border-dashed border-gray-300 bg-gray-50">
                        <div class="mb-4 text-5xl">⚡</div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ Auth::user()->role === 'admin' ? 'Admin' : 'Moderator' }} Quick Create</h3>
                        <p class="text-gray-500 mb-6 text-sm">Anda bisa membuat toko langsung tanpa validasi.</p>

                        <form action="{{ route('shop.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="name" value="{{ Auth::user()->name }} Store">
                            <input type="hidden" name="terms_agreement" value="on">
                            <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-6 py-3 rounded-lg font-bold transition shadow-lg flex items-center gap-2 mx-auto">
                                <span>🛠️ Buat Toko Sekarang</span>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-10 text-center">
                        <div class="mb-6 inline-block p-4 bg-orange-50 rounded-full">
                            <span class="text-6xl">🏪</span>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-800 mb-3">Ingin Mulai Berjualan?</h3>
                        <p class="text-gray-500 mb-8 max-w-lg mx-auto leading-relaxed">
                            Bergabunglah sebagai Seller di YunaPay. Kelola produkmu, dapatkan penghasilan, dan cairkan dana.
                        </p>
                        <a href="{{ route('shop.register') }}" wire:navigate class="inline-flex items-center gap-2 bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-600 hover:to-red-600 text-white px-8 py-4 rounded-xl font-bold transition shadow-lg transform hover:-translate-y-1">
                            <span>📝 Daftar Jadi Seller</span>
                        </a>
                    </div>
                @endif

            @elseif($shop->status == 'pending')
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-10 text-center">
                    <div class="mb-6 inline-block p-4 bg-yellow-50 rounded-full text-yellow-600 animate-pulse">
                        <span class="text-6xl">⏳</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Pendaftaran Sedang Diproses</h3>
                    <p class="text-gray-500 mb-6 max-w-md mx-auto">
                        Admin sedang meninjau toko <strong>{{ $shop->name }}</strong>.
                    </p>
                    <a href="{{ route('home') }}" wire:navigate class="text-blue-600 hover:underline font-bold">Kembali Belanja</a>
                </div>

            @else
                {{-- 4. DASHBOARD SELLER (Sudah Punya Toko Aktif) --}}
                <div class="container mt-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-8">
                        <div class="flex flex-col md:flex-row justify-between items-center gap-6">

                            {{-- Kiri: Info Toko --}}
                            <div class="flex items-center gap-5 w-full md:w-auto">
                                <div class="w-16 h-16 rounded-2xl bg-gray-50 border border-gray-100 flex items-center justify-center text-3xl">
                                    🏪
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-800">{{ $shop->name }}</h3>
                                    <div class="flex items-center gap-3 mt-1 text-sm text-gray-500">
                                        <span class="flex items-center gap-1 bg-gray-100 px-2 py-0.5 rounded-md border border-gray-200 font-medium">
                                            📦 {{ $shop->products->count() }} Produk
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Kanan: Tombol Aksi --}}
                            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto justify-start md:justify-end">
                                <a href="{{ route('product.create') }}" wire:navigate class="flex items-center gap-2 px-5 py-2.5 bg-gray-900 hover:bg-gray-800 text-white rounded-xl font-bold transition shadow-sm">
                                    <span>+</span> Tambah Produk
                                </a>
                                <a href="{{ route('seller.orders.index') }}" wire:navigate class="flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 hover:border-gray-300 rounded-xl font-bold transition shadow-sm">
                                    📦 Pesanan
                                </a>
                                <a href="{{ route('seller.withdraw.index') }}" wire:navigate class="flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 hover:border-gray-300 rounded-xl font-bold transition shadow-sm">
                                    📊 Laporan
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100">
                        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4 bg-gradient-to-r from-white to-gray-50">
                            <div>
                                <h3 class="font-bold text-xl text-gray-800 flex items-center gap-2">
                                    📦 Etalase Produk Saya
                                    <span class="bg-blue-100 text-blue-600 text-xs px-2 py-1 rounded-full">{{ $shop->products->count() }} Item</span>
                                </h3>
                                <p class="text-sm text-gray-500 mt-1">Kelola stok, harga, dan tampilan produk Anda.</p>
                            </div>
                            <a href="{{ route('product.create') }}" wire:navigate class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                </svg>
                                Tambah Produk
                            </a>
                        </div>

                        @if($shop->products->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs font-bold tracking-wider">
                                        <tr>
                                            <th class="px-6 py-4">Produk</th>
                                            <th class="px-6 py-4">Game</th>
                                            <th class="px-6 py-4">Harga</th>
                                            <th class="px-6 py-4 text-center">Stok</th>
                                            <th class="px-6 py-4 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($shop->products as $product)
                                        <tr class="group hover:bg-blue-50/50 transition duration-150">
                                            {{-- PRODUK --}}
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-4">
                                                    <div class="w-12 h-12 rounded-lg bg-gray-100 border border-gray-200 overflow-hidden flex-shrink-0 relative">
                                                        @if($product->image_path)
                                                            <img src="{{ asset('storage/'.$product->image_path) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                                        @else
                                                            <img src="{{ asset($product->game->thumbnail ?? 'IconNavigasi/GameIconNone.png') }}" class="w-full h-full object-cover opacity-60 grayscale group-hover:grayscale-0 transition-all">
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <div class="font-bold text-gray-800 text-sm line-clamp-1 group-hover:text-indigo-600 transition-colors">{{ $product->name }}</div>
                                                        <div class="text-xs text-gray-500 mt-0.5 flex items-center gap-1">
                                                            <span class="px-1.5 py-0.5 rounded bg-gray-100 border border-gray-200 text-[10px] font-semibold uppercase tracking-wide">
                                                                {{ $product->category->name ?? 'Item' }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>

                                            {{-- GAME --}}
                                            <td class="px-6 py-4">
                                                <div class="flex items-center gap-2">
                                                    @if($product->game)
                                                        <img src="{{ asset($product->game->thumbnail) }}" class="w-6 h-6 rounded-full border border-gray-200" title="{{ $product->game->name }}">
                                                        <span class="text-sm font-medium text-gray-600">{{ $product->game->name }}</span>
                                                    @else
                                                        <span class="text-sm text-red-500 italic">Game Dihapus</span>
                                                    @endif
                                                </div>
                                            </td>

                                            {{-- HARGA --}}
                                            <td class="px-6 py-4">
                                                <div class="font-mono font-bold text-green-600">
                                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                                </div>
                                            </td>

                                            {{-- STOK --}}
                                            <td class="px-6 py-4 text-center">
                                                @if($product->stock <= 5)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-200 animate-pulse">
                                                        {{ $product->stock }} (Menipis)
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200">
                                                        {{ $product->stock }} Tersedia
                                                    </span>
                                                @endif
                                            </td>

                                            {{-- AKSI --}}
                                            <td class="px-6 py-4 text-center">
                                                <div class="flex items-center justify-center gap-2">
                                                    <a href="{{ route('product.edit', $product->id) }}" wire:navigate class="p-2 bg-white border border-gray-200 rounded-lg text-blue-600 hover:bg-blue-50 hover:border-blue-300 transition shadow-sm" title="Edit Produk">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                    </a>

                                                    <button type="button" onclick="confirmDeleteProduct('{{ $product->id }}', '{{ route('product.edit', $product->id) }}')" class="p-2 bg-white border border-gray-200 rounded-lg text-red-600 hover:bg-red-50 hover:border-red-300 transition shadow-sm" title="Hapus Produk">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>

                                                    <form id="delete-form-{{ $product->id }}" action="{{ route('product.destroy', $product->id) }}" method="POST" class="hidden">
                                                        @csrf @method('DELETE')
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="flex flex-col items-center justify-center py-16 text-center">
                                <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                </div>
                                <h4 class="text-lg font-bold text-gray-600">Belum ada produk</h4>
                                <p class="text-gray-400 text-sm mt-1 max-w-xs">Mulai tambahkan produk game Anda untuk mendapatkan penghasilan.</p>
                                <a href="{{ route('product.create') }}" wire:navigate class="mt-6 px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-full font-bold text-sm shadow-lg transition">
                                    + Tambah Produk Pertama
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>

{{-- ================================================================= --}}
{{-- SCRIPTS (SweetAlert2)                                            --}}
{{-- ================================================================= --}}

{{-- 1. Script Hapus Produk (Seller) --}}
<script>
    function confirmDeleteProduct(id, editUrl) {
        Swal.fire({
            title: 'Anda Yakin?',
            text: "Data penjualan & rating produk ini akan hilang.",
            icon: 'warning',
            showCancelButton: true,
            showDenyButton: true,
            confirmButtonColor: '#d33',
            denyButtonColor: '#3085d6',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            denyButtonText: 'Edit Saja',
            cancelButtonText: 'Batal',
            footer: '<span style="color: #555;">(Lebih baik diedit jika hanya ingin mengubah stok/harga)</span>'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            } else if (result.isDenied) {
                window.location.href = editUrl;
            }
        })
    }
</script>

{{-- 2. Script Hapus Produk (Admin Moderasi) --}}
<script>
    function adminDeleteProduct(id, productName, shopName) {
        Swal.fire({
            title: 'Hapus Produk Pelanggaran?',
            html: `<div class="text-left text-sm text-gray-600">
                    <p>Produk: <b>${productName}</b></p>
                    <p>Seller: <b>${shopName}</b></p>
                    <p class="mt-2 text-red-500 text-xs">⚠️ Transaksi aktif akan direfund. Seller akan dapat peringatan.</p>
                   </div>`,
            input: 'textarea',
            inputLabel: 'Alasan Penghapusan (Wajib)',
            inputPlaceholder: 'Contoh: Penipuan / Gambar tidak senonoh / Ilegal',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus & Warn',
            cancelButtonText: 'Batal',
            inputValidator: (value) => { if (!value) return 'Wajib isi alasan pelanggaran!' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('reason-product-' + id).value = result.value;
                document.getElementById('admin-delete-product-' + id).submit();
            }
        })
    }
</script>

{{-- 3. Script Hapus Game (Admin) --}}
<script>
    function confirmDeleteGame(id, name) {
        Swal.fire({
            title: 'Hapus Game ' + name + '?',
            text: "Semua produk dalam game ini juga akan terhapus!",
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus Permanen',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-game-' + id).submit();
            }
        })
    }
</script>

{{-- 4. Global Toast Notifications --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(session()->has('topup_success'))
            Swal.fire({
                title: 'Top Up Berhasil!',
                text: 'Saldo Rp {{ number_format(session("topup_success"), 0, ",", ".") }} masuk ke akun.',
                icon: 'success',
                confirmButtonText: 'Mantap!'
            });
        @endif

        @if(session('success'))
            Swal.mixin({
                toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true
            }).fire({
                icon: 'success', title: "{{ session('success') }}"
            });
        @endif

        @if(session('error'))
            Swal.mixin({
                toast: true, position: 'top-end', showConfirmButton: false, timer: 4000, timerProgressBar: true
            }).fire({
                icon: 'error', title: "{{ session('error') }}"
            });
        @endif
    });
</script>
