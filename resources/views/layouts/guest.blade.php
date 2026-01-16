<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>

        {{-- [FIX] FAVICON (LOGO DI TITLE WEB) --}}
        <link rel="icon" href="{{ asset('iconsweb/Logo.png') }}" type="image/png">
        <link rel="shortcut icon" href="{{ asset('iconsweb/Logo.png') }}" type="image/png">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-50">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div>
                <a href="/" wire:navigate>
                    {{-- [UPDATE] Menggunakan Logo Gambar --}}
                    <img src="{{ asset('iconsweb/Logo.png') }}" class="w-20 h-20 object-contain drop-shadow-md" alt="YunaPay Logo">
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg border border-gray-100">
                {{ $slot }}
            </div>
        </div>
        @persist('music-player')
            <livewire:music-player />
        @endpersist
    </body>
</html>
