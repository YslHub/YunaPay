<x-app-layout>
    {{-- SWEETALERT --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- LIGHT THEME INVENTORY --}}
    <style>
        .ticket-jagged-left {
            background-image: radial-gradient(circle at 0 50%, transparent 10px, white 11px);
            background-position: 0 50%;
            background-size: 100% 100%;
        }
        .ticket-jagged-right {
            background-image: radial-gradient(circle at 100% 50%, transparent 10px, white 11px);
            background-position: 0 50%;
            background-size: 100% 100%;
        }
        /* Custom Ticket Masking for Tailwind doesn't support complex radial gradients easily inline */
        .ticket-mask {
            mask-image: radial-gradient(circle at 0 16px, transparent 16px, black 17px), radial-gradient(circle at 100% 16px, transparent 16px, black 17px);
            mask-position: 0 0, 0 0;
            mask-size: 50% 100%, 50% 100%;
            mask-repeat: no-repeat, no-repeat;
            mask-position: left top, right top; /* Fallback */
            mask-composite: intersect; /* Modern browsers */
        }
        /* Simple Hole Punch effect using pseudo elements on a container */
        .ticket-container {
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
        }
        .punch-hole-left {
            position: absolute;
            left: -12px;
            top: 50%;
            transform: translateY(-50%);
            width: 24px;
            height: 24px;
            background-color: #f9fafb; /* Matches background gray-50/white mix */
            border-radius: 50%;
            z-index: 20;
        }
        .punch-hole-right {
            position: absolute;
            right: -12px;
            top: 50%;
            transform: translateY(-50%);
            width: 24px;
            height: 24px;
            background-color: #f9fafb; /* Matches background */
            border-radius: 50%;
            z-index: 20;
        }
    </style>

    <div class="min-h-screen bg-gray-50 py-12 font-sans">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-10 border-b border-gray-200 pb-6">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-white rounded-2xl shadow-sm border border-gray-100">
                        <img src="{{ asset('IconNavigasi/Inventaris.png') }}" class="w-8 h-8">
                    </div>
                    <div>
                        <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Kupon Saya</h2>
                        <p class="text-gray-500 text-sm">Voucher eksklusif dari pencapaian Rank Journey Anda.</p>
                    </div>
                </div>
                <div class="hidden md:block">
                    <span class="px-4 py-2 bg-white rounded-full text-xs font-bold text-gray-500 border border-gray-200 shadow-sm">
                        Total Kupon: {{ $coupons->count() }}
                    </span>
                </div>
            </div>

            @if($coupons->isEmpty())
                <div class="flex flex-col items-center justify-center py-24 bg-white border-2 border-dashed border-gray-200 rounded-[2.5rem] text-center">
                    <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mb-6 border border-gray-100">
                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Belum Ada Tiket</h3>
                    <p class="text-gray-500 mt-2 max-w-sm">Tingkatkan rank Anda untuk mendapatkan tiket diskon dan voucher spesial.</p>
                    <a href="{{ route('rank.journey') }}" class="mt-6 px-8 py-3 bg-gray-900 text-white rounded-xl font-bold hover:bg-black transition-all shadow-lg shadow-gray-200">
                        Buka Rank Journey
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach($coupons as $coupon)
                        @php
                            $isActive = $coupon->status == 'active';
                            $isFreeTax = $coupon->type == 'free_tax';

                            // Color Logic
                            if ($isActive) {
                                if ($isFreeTax) {
                                    $theme = 'amber'; // Kuning Emas untuk Tax
                                    $gradient = 'from-amber-400 to-yellow-500';
                                    $textClass = 'text-amber-600';
                                    $bgClass = 'bg-amber-50';
                                    $borderClass = 'border-amber-100';
                                } else {
                                    $theme = 'indigo'; // Ungu/Biru untuk Diskon
                                    $gradient = 'from-indigo-500 to-purple-600';
                                    $textClass = 'text-indigo-600';
                                    $bgClass = 'bg-indigo-50';
                                    $borderClass = 'border-indigo-100';
                                }
                            } else {
                                $theme = 'gray';
                                $gradient = 'from-gray-400 to-gray-500';
                                $textClass = 'text-gray-500';
                                $bgClass = 'bg-gray-100';
                                $borderClass = 'border-gray-200';
                            }
                        @endphp

                        {{-- TICKET CONTAINER --}}
                        <div class="ticket-container relative flex w-full h-48 group transition-transform hover:-translate-y-1 duration-300">

                            {{-- LEFT PART (MAIN CONTENT) --}}
                            <div class="flex-grow bg-white rounded-l-2xl border-y border-l {{ $borderClass }} relative overflow-hidden flex flex-col justify-between p-5">
                                {{-- Background Pattern --}}
                                <div class="absolute right-0 top-0 w-32 h-32 {{ $bgClass }} rounded-full blur-2xl opacity-50 -mr-10 -mt-10 pointer-events-none"></div>

                                {{-- Tombol Hapus Kupon --}}
                                <form action="{{ route('coupon.destroy', $coupon->id) }}" method="POST" class="absolute top-2 right-2 z-20">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete(this)" class="p-1 bg-white/60 hover:bg-red-50 text-gray-400 hover:text-red-500 rounded-full transition shadow-sm backdrop-blur-sm" title="Hapus Kupon">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>

                                {{-- Header --}}
                                <div class="flex justify-between items-start z-10">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg {{ $bgClass }} flex items-center justify-center border {{ $borderClass }}">
                                            <img src="{{ asset($isFreeTax ? 'iconbenefits/tax.png' : 'iconsweb/discount.png') }}" class="w-6 h-6 object-contain {{ $isActive ? '' : 'grayscale opacity-50' }}">
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-900 leading-tight">{{ $coupon->name }}</h4>
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400">
                                                {{ $coupon->duration_type == 'permanent' ? 'Lifetime Access' : 'Limited Time' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Value Display --}}
                                <div class="z-10 mt-2">
                                    <div class="text-4xl font-black {{ $textClass }} tracking-tighter">
                                        @if($isFreeTax)
                                            FREE TAX
                                        @else
                                            {{ $coupon->value }}% <span class="text-lg text-gray-400 font-bold ml-1">OFF</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-gray-400 font-medium mt-1">Berlaku untuk semua transaksi</p>
                                </div>

                                {{-- Footer --}}
                                <div class="z-10 mt-auto pt-3 border-t border-dashed border-gray-200 flex items-center gap-2">
                                    @if($isActive)
                                        <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                                        <span class="text-xs font-bold text-gray-600">
                                            @if($coupon->duration_type == 'limited')
                                                Exp: {{ \Carbon\Carbon::parse($coupon->expires_at)->diffForHumans() }}
                                            @else
                                                Aktif Selamanya
                                            @endif
                                        </span>
                                    @else
                                        <div class="w-2 h-2 rounded-full bg-gray-400"></div>
                                        <span class="text-xs font-bold text-gray-400 uppercase">{{ $coupon->status }}</span>
                                    @endif
                                </div>
                            </div>

                            {{-- SEPARATOR (DASHED LINE & HOLES) --}}
                            <div class="relative w-8 bg-white border-y {{ $borderClass }} flex flex-col items-center justify-center overflow-hidden">
                                {{-- Holes mimicking perforation --}}
                                <div class="punch-hole-left shadow-inner border-r border-gray-200"></div>
                                <div class="absolute h-[80%] border-l-2 border-dashed border-gray-300 left-1/2 -translate-x-1/2"></div>
                                <div class="punch-hole-right shadow-inner border-l border-gray-200"></div>
                            </div>

                            {{-- RIGHT PART (STUB / ACTION) --}}
                            <div class="w-24 bg-gradient-to-br {{ $gradient }} rounded-r-2xl flex flex-col items-center justify-center text-white relative overflow-hidden shadow-sm">
                                {{-- Stub Content --}}
                                <div class="rotate-90 whitespace-nowrap text-xs font-bold tracking-[0.2em] uppercase opacity-90 absolute">
                                    {{ $isActive ? 'VOUCHER' : 'EXPIRED' }}
                                </div>

                                {{-- Circular cutouts decoration on corners --}}
                                <div class="absolute -top-3 -right-3 w-6 h-6 bg-gray-50 rounded-full"></div>
                                <div class="absolute -bottom-3 -right-3 w-6 h-6 bg-gray-50 rounded-full"></div>
                            </div>

                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Info Footer --}}
            <div class="mt-12 text-center">
                <p class="text-xs text-gray-400">
                    Tiket diskon akan otomatis digunakan saat checkout jika memenuhi syarat.
                </p>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(button) {
            Swal.fire({
                title: 'Hapus Kupon?',
                text: "Kupon yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#9ca3af',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    button.closest('form').submit();
                }
            });
        }
    </script>
</x-app-layout>
