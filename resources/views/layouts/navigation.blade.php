<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 sticky top-0 z-40 shadow-sm">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex items-center gap-4">

                {{-- Tombol Toggle Sidebar --}}
               {{-- Tombol Toggle Sidebar --}}
                <button @click="sidebarOpen = !sidebarOpen" class="relative p-2 rounded-md text-gray-500 hover:text-orange-500 hover:bg-orange-50 transition focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                    </svg>

                    {{-- GLOBAL NOTIFICATION DOT --}}
                    {{-- Muncul jika ada Chat / Inbox / Orderan / Klaim Harian --}}
                    @if(isset($totalNotif) && $totalNotif > 0)
                        <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-red-600 rounded-full animate-ping"></span>
                        <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-red-600 rounded-full border border-white"></span>
                    @endif
                </button>

                {{-- Link Navigasi Desktop --}}
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    {{-- [UPDATE] wire:navigate --}}
                    <a href="{{ route('home') }}" wire:navigate class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-orange-500 hover:border-orange-500 transition duration-150 ease-in-out">
                        Belanja
                    </a>
                    @auth
                        {{-- [UPDATE] wire:navigate --}}
                        <a href="{{ route('dashboard') }}" wire:navigate class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-orange-500 hover:border-orange-500 transition duration-150 ease-in-out">
                            Dashboard
                        </a>
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    {{-- LOGIC PHP: HITUNG JUMLAH ITEM --}}
                    @php
                        $initialCart = \DB::table('carts')->where('user_id', Auth::id())->count();
                        $initialWishlist = \DB::table('wishlists')->where('user_id', Auth::id())->count();
                    @endphp

                    <div class="flex items-center"
                         x-data="{
                             cartCount: {{ $initialCart }},
                             wishlistCount: {{ $initialWishlist }},
                             updateCounts() {
                                 axios.get('{{ route('api.navbar') }}?t=' + new Date().getTime())
                                     .then(res => {
                                         this.cartCount = res.data.cart_count;
                                         this.wishlistCount = res.data.wishlist_count;
                                     })
                                     .catch(err => console.error(err));
                             }
                         }"
                         x-init="updateCounts()"
                         @cart-updated.window="updateCounts()"
                         @wishlist-updated.window="updateCounts()"
                         @wishlist-toggled.window="updateCounts()"
                         @wishlist-added.window="updateCounts()"
                    >

                        {{-- Icon Favorit (Link ke Tab Wishlist) --}}
                        {{-- [UPDATE] wire:navigate --}}
                        <a href="{{ route('cart.index') }}?tab=wishlist" wire:navigate class="relative mr-3 p-2 text-gray-400 hover:text-pink-500 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                            <span x-show="wishlistCount > 0"
                                  x-transition.scale
                                  class="absolute top-1 right-1 w-2 h-2 bg-pink-500 rounded-full animate-pulse"
                                  style="display: none;"></span>
                        </a>

                        {{-- Icon Keranjang (Link ke Tab Cart) --}}
                        {{-- [UPDATE] wire:navigate --}}
                        <a href="{{ route('cart.index') }}" wire:navigate class="relative mr-4 p-2 text-gray-400 hover:text-orange-500 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span x-show="cartCount > 0"
                                  x-text="cartCount"
                                  x-transition.scale
                                  class="absolute top-0 right-0 bg-orange-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full border border-white"
                                  style="display: none;">
                            </span>
                        </a>
                    </div>

                    {{-- 2. INFO SALDO & TOMBOL TOP UP --}}
                    <div class="flex items-center gap-3 mr-4 border-l pl-4 border-gray-200">

                        {{-- Saldo Penjual --}}
                        @if(Auth::user()->shop)
                            <div class="flex flex-col items-end hidden md:flex">
                                <div class="text-sm font-bold text-green-600 bg-green-50 border border-green-200 px-3 py-1 rounded-full flex items-center gap-1">
                                    <img src="{{ asset('iconsweb/Total.png') }}" class="h-4 w-4 object-contain">
                                    <span>Rp {{ number_format(Auth::user()->balance, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endif

                        {{-- Saldo DANA --}}
                        <div class="flex flex-col items-end">
                            <div class="text-sm font-bold text-blue-600 bg-blue-50 border border-blue-200 px-3 py-1 rounded-full flex items-center gap-1">
                                <img src="{{ asset('iconsweb/Rupiah.png') }}" class="h-4 w-4 object-contain">
                                <span>Rp {{ number_format(Auth::user()->dana_balance, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        {{-- Tombol Plus --}}
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                            <button @click="open = ! open" class="bg-blue-600 text-white rounded-full w-8 h-8 flex items-center justify-center hover:bg-blue-700 transition shadow-sm">
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" /></svg>
                            </button>
                            <div x-show="open" class="absolute right-0 z-50 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 py-1" style="display: none;">
                                {{-- [UPDATE] wire:navigate --}}
                                <a href="{{ route('topup.create') }}" wire:navigate class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 font-bold">➕ Isi Saldo</a>
                            </div>
                        </div>
                    </div>

                    {{-- 3. DROPDOWN PROFIL --}}
                    <div class="ms-3 relative">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                    <div class="mr-2">{{ Auth::user()->name }}</div>

                                    {{-- LOGIKA GAMBAR NAVBAR --}}
                                    <img class="h-8 w-8 rounded-full object-cover"
                                         src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('IconNavigasi/AccountIconNone.png') }}"
                                         onerror="this.onerror=null;this.src='{{ asset('IconNavigasi/AccountIconNone.png') }}';"
                                         alt="{{ Auth::user()->name }}" />
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                {{-- [UPDATE] wire:navigate --}}
                                <x-dropdown-link :href="route('profile.edit')" wire:navigate>{{ __('Profile') }}</x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @else
                    {{-- [UPDATE] wire:navigate --}}
                    <a href="{{ route('login') }}" wire:navigate class="text-sm font-medium text-gray-500 hover:text-gray-900">Masuk</a>
                    <a href="{{ route('register') }}" wire:navigate class="ml-4 bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg font-bold text-sm">Daftar</a>
                @endauth
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')" wire:navigate>
                {{ __('Belanja') }}
            </x-responsive-nav-link>
            @auth
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.index')" wire:navigate>
                    {{ __('Keranjang & Favorit') }}
                </x-responsive-nav-link>
            @endauth
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')" wire:navigate>
                        {{ __('Profile') }}
                    </x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="mt-3 space-y-1 px-4">
                    <a href="{{ route('login') }}" wire:navigate class="block text-gray-600 font-bold py-2">Masuk</a>
                    <a href="{{ route('register') }}" wire:navigate class="block text-orange-600 font-bold py-2">Daftar</a>
                </div>
            @endauth
        </div>
    </div>
</nav>
