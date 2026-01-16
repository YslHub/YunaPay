<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - YunaPay</title>
    {{-- Favicon agar tab browser ada logonya --}}
    <link rel="icon" href="{{ asset('iconsweb/Logo.png') }}" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans text-gray-900 antialiased">

    @include('layouts.guest-navigation')

    <div class="min-h-[80vh] flex flex-col sm:justify-center items-center pt-6 sm:pt-0">

        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-md overflow-hidden sm:rounded-xl border border-gray-100">

            {{-- [BARU] Bagian Logo YunaPay --}}
            <div class="flex justify-center mb-4">
                <a href="{{ route('home') }}" wire:navigate>
                    <img src="{{ asset('iconsweb/Logo.png') }}"
                         alt="Logo YunaPay"
                         class="w-24 h-24 object-contain drop-shadow-md hover:scale-105 transition-transform duration-300"
                         onerror="this.style.display='none'"> {{-- Jika gagal load, sembunyikan agar tidak jadi hantu --}}
                </a>
            </div>

            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Selamat Datang Kembali!</h2>
                <p class="text-gray-500 text-sm">Masuk untuk mengelola toko & belanja.</p>
            </div>

            @if (session('status'))
                <div class="mb-4 bg-orange-100 border border-orange-400 text-orange-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline font-bold">{{ session('status') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700 mb-1" for="email">Email</label>
                    <input id="email" class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500 shadow-sm" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700 mb-1" for="password">Password</label>
                    <input id="password" class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500 shadow-sm" type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="block mt-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-orange-600 shadow-sm focus:ring-orange-500" name="remember">
                        <span class="ms-2 text-sm text-gray-600">Ingat Saya</span>
                    </label>
                </div>

                <div class="flex items-center justify-between mt-6">
                    <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-4 rounded-lg transition shadow-lg">
                        Masuk
                    </button>
                </div>
                  <div class="flex items-center justify-between mt-3">
                    <a href="{{ route('register') }}" wire:navigate class="w-full block text-center bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-4 rounded-lg transition shadow-lg">
                        Belum punya akun? Daftar
                    </a>
                  </div>
                @if (Route::has('password.request'))
                    <div class="mt-3 text-center">
                        <a class="inline-block align-baseline font-bold text-sm text-gray-500 hover:text-blue-800 hover:underline" href="{{ route('password.request') }}" wire:navigate>
                            Lupa Password Anda?
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        @if(session('register_success'))
            Swal.fire({
                title: 'Berhasil!',
                text: "{{ session('register_success') }}",
                icon: 'success',
                confirmButtonText: 'OK, Masuk Sekarang',
                confirmButtonColor: '#f97316' // Warna Orange YunaPay
            });
        @endif
    </script>

    @persist('music-player')
        <livewire:music-player />
    @endpersist
</body>
</html>
