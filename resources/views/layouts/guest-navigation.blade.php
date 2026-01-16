<nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            {{-- [UPDATE] Menggunakan Logo Gambar --}}
            <a href="/" class="text-2xl font-bold text-orange-500 flex items-center gap-2">
                <img src="{{ asset('iconsweb/Logo.png') }}" class="w-8 h-8 object-contain" alt="YunaPay Logo">
                <span>YunaPay</span>
            </a>

            @if (Route::currentRouteName() == 'login')
                <a href="{{ route('register') }}" class="text-sm font-bold text-orange-500 hover:underline">
                    Belum punya akun? Daftar
                </a>
            @else
                <a href="{{ route('login') }}" class="text-sm font-bold text-orange-500 hover:underline">
                    Sudah punya akun? Masuk
                </a>
            @endif
        </div>
    </div>
</nav>
