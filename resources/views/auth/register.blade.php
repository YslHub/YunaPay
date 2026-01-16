<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - YunaPay</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans text-gray-900 antialiased">
    @include('layouts.guest-navigation')

    <div class="min-h-[80vh] flex flex-col sm:justify-center items-center pt-6 sm:pt-0">

        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-md overflow-hidden sm:rounded-xl border border-gray-100">

            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Bergabung dengan YunaPay</h2>
                <p class="text-gray-500 text-sm">Mulai jualan & belanja kebutuhan game.</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700 mb-1" for="name">Nama Lengkap</label>
                    <input id="name" class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500 shadow-sm" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700 mb-1" for="email">Email</label>
                    <input id="email" class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500 shadow-sm" type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700 mb-1" for="password">Password</label>
                    <input id="password" class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500 shadow-sm" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="mb-6">
                    <label class="block font-medium text-sm text-gray-700 mb-1" for="password_confirmation">Konfirmasi Password</label>
                    <input id="password_confirmation" class="w-full rounded-lg border-gray-300 focus:border-orange-500 focus:ring-orange-500 shadow-sm" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end mt-4">
                    <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-4 rounded-lg transition shadow-lg">
                        Daftar Sekarang
                    </button>
                </div>
                <div class="flex items-center justify-between mt-3">
                    <a href="{{ route('login') }}" class="w-full block text-center bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-4 rounded-lg transition shadow-lg">Sudah punya akun? Masuk</a>
                </div>
                <div class="mt-4 text-center">
                    <p class="text-sm text-gray-600">
                        Dengan mendaftar, kamu menyetujui <a href="#" class="text-orange-500 hover:underline">Syarat & Ketentuan</a> kami.
                    </p>
                </div>
            </form>
        </div>
    </div>
 <livewire:music-player />
</body>
</html>
