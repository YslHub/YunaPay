<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>

        {{-- [FIX] FAVICON --}}
        <link rel="icon" href="{{ asset('iconsweb/Logo.png') }}" type="image/png">
        <link rel="shortcut icon" href="{{ asset('iconsweb/Logo.png') }}" type="image/png">

        {{--
            [FIX] ALPINE JS DIHAPUS
            Di Livewire 3, Alpine.js sudah ter-bundle otomatis.
            Menambahkan CDN manual di sini akan menyebabkan konflik (double instance).
        --}}

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <style>
            /* [FIX] ANTI-BLINK SYSTEM */
            [x-cloak] { display: none !important; }

            /* Scrollbar Custom */
            ::-webkit-scrollbar { width: 4px; height: 4px; }
            ::-webkit-scrollbar-track { background: transparent; }
            ::-webkit-scrollbar-thumb { background: rgba(251, 146, 60, 0.5); border-radius: 10px; }
            ::-webkit-scrollbar-thumb:hover { background: rgba(234, 88, 12, 0.8); }
            * { scrollbar-width: thin; scrollbar-color: rgba(251, 146, 60, 0.5) transparent; }
            .no-scrollbar::-webkit-scrollbar { display: block; }

            /* Animasi Teks Mengkilap */
            @keyframes shineMove { 0% { background-position: 0% 50%; } 100% { background-position: 200% 50%; } }
            .shining-text { background-size: 200% auto; -webkit-background-clip: text; background-clip: text; color: transparent; animation: shineMove 3s linear infinite; font-weight: 900; }

            /* --- LOGIKA VISIBILITAS SIDEBAR (CSS MURNI) --- */
            #main-sidebar {
                transform: translateX(-100%);
                width: 0;
                opacity: 0;
                transition: none;
            }
            #main-content {
                margin-left: 0;
                width: 100%;
                transition: none;
            }

            /* Jika Class 'sidebar-open' ada di HTML, baru tampilkan */
            html.sidebar-open #main-sidebar {
                transform: translateX(0);
                width: 16rem; /* w-64 */
                opacity: 1;
            }
            html.sidebar-open #main-content {
                margin-left: 16rem;
            }

            /* Class untuk mengaktifkan animasi (setelah page load) */
            body.enable-animation #main-sidebar,
            body.enable-animation #main-content {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
        </style>

        {{-- SCRIPT KRUSIAL: Jalan sebelum render body --}}
        <script>
            (function() {
                const saved = localStorage.getItem('sidebarOpen');
                const shouldOpen = saved === 'true' || saved === null;
                if (shouldOpen) {
                    document.documentElement.classList.add('sidebar-open');
                }
            })();
        </script>
    </head>

   <body class="font-sans antialiased bg-gray-50"
          x-data="{
              sidebarOpen: localStorage.getItem('sidebarOpen') === 'true', // [FIX] Baca langsung dari storage saat init
              init() {
                  // Set class awal berdasarkan storage
                  if (this.sidebarOpen) document.documentElement.classList.add('sidebar-open');
                  else document.documentElement.classList.remove('sidebar-open');

                  // Restore scroll position
                  const sidebarEl = document.getElementById('sidebar-nav');
                  if (sidebarEl) {
                      const savedScroll = sessionStorage.getItem('sidebarScrollTop');
                      if (savedScroll) sidebarEl.scrollTop = savedScroll;
                      sidebarEl.addEventListener('scroll', () => {
                          sessionStorage.setItem('sidebarScrollTop', sidebarEl.scrollTop);
                      });
                  }

                  // Enable animasi setelah load agar tidak flickering
                  setTimeout(() => { document.body.classList.add('enable-animation'); }, 100);

                  // Watcher: Simpan ke storage setiap kali berubah
                  this.$watch('sidebarOpen', val => {
                      localStorage.setItem('sidebarOpen', val);
                      if (val) document.documentElement.classList.add('sidebar-open');
                      else document.documentElement.classList.remove('sidebar-open');
                  });
              }
          }">

        <div class="flex min-h-screen">
            <aside id="main-sidebar" class="fixed inset-y-0 left-0 z-50 bg-white border-r border-gray-200 overflow-hidden shadow-xl">
                @include('layouts.sidebar')
            </aside>

            <div id="main-content" class="flex-1 flex flex-col min-h-screen w-full">
                @include('layouts.navigation')

                @isset($header)
                    <header class="bg-white shadow-sm border-b border-gray-100 z-10 relative">
                        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main class="flex-1 p-6">
                    {{ $slot }}
                </main>
            </div>
        </div>

        {{-- Script Global SweetAlert --}}
        <script>
                @if(session('level_up'))
                    Swal.fire({
                        title: '🎉 LEVEL UP!',
                        html: `
                            <div class="flex flex-col items-center animate-fade-in-up">
                                <p class="text-lg text-gray-600 mb-4">Selamat! Kamu mencapai</p>
                                <div class="relative mb-4">
                                    <div class="absolute inset-0 bg-yellow-400 blur-2xl opacity-20 rounded-full animate-pulse"></div>
                                    <img src="{{ session('level_up')['icon'] }}" class="w-40 h-40 object-contain relative z-10 drop-shadow-xl transform hover:scale-110 transition duration-500">
                                </div>
                                <h2 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-orange-500 to-red-600 mb-1">
                                    {{ session('level_up')['name'] }}
                                </h2>
                                <span class="text-gray-500 font-mono font-bold text-xl tracking-widest">LEVEL {{ session('level_up')['level'] }}</span>
                            </div>
                        `,
                        width: 500, padding: '2em', background: '#fff', showConfirmButton: true, confirmButtonText: 'MANTAP! 🔥', confirmButtonColor: '#f97316'
                    });
                @endif

                @if(session()->has('topup_success'))
                    const topupAmount = {{ session('topup_success') }};
                    Swal.fire({ title: 'Top Up Berhasil!', text: 'Saldo DANA senilai Rp ' + new Intl.NumberFormat('id-ID').format(topupAmount) + ' masuk.', icon: 'success', confirmButtonColor: '#3085d6' });
                    @php session()->forget('topup_success'); @endphp
                @endif

                @if(session('success'))
                    Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true }).fire({ icon: 'success', title: "{{ session('success') }}" });
                @endif
        </script>

        {{-- Music player component --}}
        @persist('music-player')
            <livewire:music-player />
        @endpersist
        @stack('scripts')
    </body>
</html>
