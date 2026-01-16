<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                @php
                $defaultBack = route('dashboard');
                $previous = url()->previous();
                $current = url()->current();
                $backUrl = ($previous && $previous !== $current && $previous !== route('login')) ? $previous : $defaultBack;
            @endphp
            <a href="{{ $backUrl }}" wire:navigate class="p-2 rounded-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-600 transition shadow-sm" title="Kembali">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Laporan Keuangan & Pencairan') }}
                </h2>
            </div>
        </div>
    </x-slot>

    {{-- LOGIKA STATISTIK VIEW --}}
    @php
        $user = Auth::user();
        $shop = $user->shop;

        // Nama Bulan Indonesia
        $namaBulan = now()->locale('id')->monthName;

        // Total Saldo Dicairkan (Approved Only)
        $totalWithdrawn = \App\Models\Withdrawal::where('user_id', $user->id)
            ->where('status', 'approved')
            ->sum('amount');

        // Statistik Toko (Realtime)
        $allShopProducts = $shop->products->pluck('id');

        // [BARU] Hitung Total Produk Aktif
        $productsCount = $shop->products->count();

        // [FIX] Hitung Ulang Statistik Bulan Ini (Hanya Produk Aktif / Tidak Dihapus)
        // Menggunakan $allShopProducts yang hanya berisi ID produk aktif (non-deleted)
        $monthlyQuery = \App\Models\Transaction::whereIn('product_id', $allShopProducts)
            ->where('status', 'done')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);

        $productsSoldCount = (clone $monthlyQuery)->sum('quantity');
        $totalSold = (clone $monthlyQuery)->sum('amount');

        $topProducts = (clone $monthlyQuery)
            ->select('product_id', \Illuminate\Support\Facades\DB::raw('SUM(quantity) as total_qty'), \Illuminate\Support\Facades\DB::raw('SUM(amount) as total_revenue'))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->with('product')
            ->get();

        $allTransactions = \App\Models\Transaction::whereIn('product_id', $allShopProducts)->where('status', 'done');

        $stat_sold = (clone $allTransactions)->sum('quantity');
        $stat_buyers = (clone $allTransactions)->distinct('user_id')->count('user_id');

        $avgRating = \App\Models\Review::whereIn('product_id', $allShopProducts)->avg('rating');
        $stat_rating = $avgRating ? number_format($avgRating, 1) : '5.0';
        $stat_shipping = "± 10 Menit";

        // Helper Rank
        $rank = \App\Helpers\RankHelper::getRank($user);
        $rankName = $rank['name'];
        $isAnimated = in_array($rankName, ['Diamond', 'Master', 'Godlike', 'Honored One', 'Trusted One']);
        $rankStyle = '';
        if ($isAnimated) {
            if ($rankName == 'Diamond') $rankStyle = 'background-image: linear-gradient(90deg, #0e7490, #22d3ee, #0e7490);';
            elseif ($rankName == 'Master') $rankStyle = 'background-image: linear-gradient(90deg, #581c87, #c084fc, #581c87);';
            elseif ($rankName == 'Godlike') $rankStyle = 'background-image: linear-gradient(90deg, #7f1d1d, #f87171, #dc2626, #7f1d1d);';
            elseif ($rankName == 'Honored One') $rankStyle = 'background-image: linear-gradient(90deg, #4c1d95, #e9d5ff, #4c1d95);';
            elseif ($rankName == 'Trusted One') $rankStyle = 'background-image: linear-gradient(90deg, #ff0000, #ffa500, #ffff00, #008000, #0000ff, #4b0082, #ee82ee, #ff0000); animation-duration: 2s;';
        }
    @endphp

    {{-- Style Animasi --}}
    <style>
        @keyframes shineMove { 0% { background-position: 0% 50%; } 100% { background-position: 200% 50%; } }
        .shining-text { background-size: 200% auto; -webkit-background-clip: text; background-clip: text; color: transparent; animation: shineMove 3s linear infinite; font-weight: 800; }
    </style>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Notifikasi --}}
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative shadow-sm flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            {{-- GRID 5 KARTU STATISTIK (DITAMBAH 1 KARTU TOTAL PRODUK) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6 mb-8">

                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-green-500 relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="text-gray-500 text-sm font-bold uppercase tracking-wide">Saldo Toko Aktif</div>
                        <div class="text-xl lg:text-2xl font-black text-green-600 mt-2 flex items-center break-all">
                            {{-- INI ADALAH SALDO HASIL PENJUALAN --}}
                            <span class="text-xs mr-1">Rp</span> {{ number_format($user->balance ?? 0, 0, ',', '.') }}
                        </div>
                        <p class="text-[10px] text-gray-400 mt-2 font-medium">Siap dicairkan</p>
                    </div>
                    <div class="absolute right-0 top-0 h-full w-20 bg-gradient-to-l from-green-50 to-transparent opacity-50"></div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-purple-500 relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="text-gray-500 text-sm font-bold uppercase tracking-wide">Total Dicairkan</div>
                        <div class="text-xl lg:text-2xl font-black text-purple-600 mt-2 flex items-center break-all">
                            <span class="text-xs mr-1">Rp</span> {{ number_format($totalWithdrawn, 0, ',', '.') }}
                        </div>
                        <p class="text-[10px] text-gray-400 mt-2 font-medium">Masuk Saldo DANA</p>
                    </div>
                    <div class="absolute right-0 top-0 h-full w-20 bg-gradient-to-l from-purple-50 to-transparent opacity-50"></div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-blue-500 relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="text-gray-500 text-sm font-bold uppercase tracking-wide">Penjualan {{ $namaBulan }}</div>
                        <div class="text-xl lg:text-2xl font-black text-blue-600 mt-2 flex items-center break-all">
                            <span class="text-xs mr-1">Rp</span> {{ number_format($totalSold, 0, ',', '.') }}
                        </div>
                        <p class="text-[10px] text-gray-400 mt-2 font-medium">Omzet kotor</p>
                    </div>
                    <div class="absolute right-0 top-0 h-full w-20 bg-gradient-to-l from-blue-50 to-transparent opacity-50"></div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-yellow-500 relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="text-gray-500 text-sm font-bold uppercase tracking-wide">Terjual Bulan Ini</div>
                        <div class="text-xl lg:text-2xl font-black text-yellow-600 mt-2 flex items-center">
                            <span>{{ $productsSoldCount }} Unit</span>
                        </div>
                        <p class="text-[10px] text-gray-400 mt-2 font-medium">Periode {{ $namaBulan }}</p>
                    </div>
                    <div class="absolute right-0 top-0 h-full w-20 bg-gradient-to-l from-yellow-50 to-transparent opacity-50"></div>
                </div>

                {{-- [BARU] KARTU TOTAL PRODUK --}}
                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-indigo-500 relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="text-gray-500 text-sm font-bold uppercase tracking-wide">Total Etalase</div>
                        <div class="text-xl lg:text-2xl font-black text-indigo-600 mt-2 flex items-center">
                            <span>{{ $productsCount }} Produk</span>
                        </div>
                        <p class="text-[10px] text-gray-400 mt-2 font-medium">Produk Aktif</p>
                    </div>
                    <div class="absolute right-0 top-0 h-full w-20 bg-gradient-to-l from-indigo-50 to-transparent opacity-50"></div>
                </div>

            </div>

            {{-- GRID UTAMA (KIRI: FORM, KANAN: STATS) --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- KIRI: FORM PENCAIRAN --}}
                <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100 h-fit">
                    <h3 class="font-bold text-xl mb-1 text-gray-800 flex items-center gap-2">
                        <span class="p-1.5 bg-blue-50 rounded-lg text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </span>
                        Cairkan Saldo
                    </h3>
                    <p class="text-sm text-gray-500 mb-6">Tarik penghasilan ke Saldo DANA (Instan).</p>

                    <form action="{{ route('seller.withdraw.store') }}" method="POST" class="space-y-5">
                        @csrf

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nominal Pencairan</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 font-bold">Rp</span>
                                </div>
                                {{-- [FIXED] Menggunakan $user->balance (Saldo Toko) --}}
                                <input type="number" name="amount" placeholder="Min. 10.000" min="10000" max="{{ $user->balance }}"
                                       class="pl-10 w-full border-gray-300 rounded-xl shadow-sm focus:border-blue-500 focus:ring-blue-500 font-bold text-lg py-3" required>
                            </div>
                            <div class="flex justify-between mt-1">
                                <p class="text-xs text-gray-400 font-bold">Maksimal: Rp {{ number_format($user->balance, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Metode Pencairan</label>
                            <select name="bank_name" class="w-full border-gray-300 bg-gray-50 rounded-xl shadow-sm focus:border-blue-500 focus:ring-blue-500 py-3">
                                <option value="DANA_VIRTUAL">Dompet DANA (Akun Ini)</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Nomor HP</label>
                                <input type="text" name="account_number" value="{{ $user->phone ?? '-' }}" class="w-full border-gray-200 bg-gray-50 text-gray-500 rounded-xl shadow-sm cursor-not-allowed" readonly>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Atas Nama</label>
                                <input type="text" name="account_name" value="{{ $user->name }}" class="w-full border-gray-200 bg-gray-50 text-gray-500 rounded-xl shadow-sm cursor-not-allowed" readonly>
                            </div>
                        </div>

                        <div class="bg-green-50 p-4 rounded-xl border border-green-100 text-xs text-green-800 flex gap-3 items-start">
                            <span class="text-lg">⚡</span>
                            <p class="leading-relaxed"><strong>Instan:</strong> Saldo akan langsung dipindahkan ke Dompet DANA Anda dan bisa digunakan untuk belanja.</p>
                        </div>

                        <button type="submit" class="w-full bg-gray-900 text-white font-bold py-4 rounded-xl hover:bg-gray-800 transition shadow-lg transform hover:-translate-y-0.5 flex justify-center items-center gap-2"
                            @if(($user->balance ?? 0) < 10000) disabled class="opacity-50 cursor-not-allowed" @endif>
                            <span>Cairkan Sekarang</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </button>
                    </form>
                </div>

                {{-- KANAN: LIST PRODUK & STATISTIK --}}
                <div class="flex flex-col gap-6">

                    {{-- LIST PRODUK TERLARIS --}}
                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
                        <h3 class="font-bold text-lg mb-4 text-gray-800 flex items-center gap-2">
                            <span class="bg-yellow-100 text-yellow-600 p-1.5 rounded-lg">
                                <img src="{{ asset('iconsweb/money.png') }}" class="w-5 h-5 object-contain" onerror="this.style.display='none'">
                            </span>
                            Produk Terlaris ({{ $namaBulan }})
                        </h3>

                        @if($topProducts->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead class="text-[10px] text-gray-400 uppercase border-b border-gray-100 tracking-wider">
                                        <tr>
                                            <th class="py-2 font-bold">Produk</th>
                                            <th class="py-2 font-bold text-center">Jual</th>
                                            <th class="py-2 font-bold text-right">Omzet</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-sm divide-y divide-gray-50">
                                        @foreach($topProducts as $item)
                                        <tr class="group hover:bg-gray-50 transition">
                                            <td class="py-3 pr-2">
                                                <div class="font-bold text-gray-700 line-clamp-1 group-hover:text-blue-600">{{ $item->product->name }}</div>
                                                <div class="text-[10px] text-gray-400">{{ $item->product->game->name ?? '-' }}</div>
                                            </td>
                                            <td class="py-3 text-center">
                                                <span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded font-bold text-xs border border-yellow-200 shadow-sm">
                                                    {{ $item->total_qty }}
                                                </span>
                                            </td>
                                            <td class="py-3 text-right font-bold text-green-600">
                                                Rp {{ number_format($item->total_revenue, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-10 text-gray-400 border border-dashed border-gray-200 rounded-xl bg-gray-50">
                                <p class="text-3xl mb-2 opacity-50">📉</p>
                                <p class="text-xs font-medium">Belum ada penjualan sukses bulan ini.</p>
                            </div>
                        @endif
                    </div>

                    {{-- STATISTIK REALTIME --}}
                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 flex-1">
                        <h3 class="font-bold text-lg mb-4 text-gray-800 border-b border-gray-100 pb-2 flex items-center gap-2">
                            <span class="bg-blue-100 text-blue-600 p-1.5 rounded-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                            </span>
                            Performa Toko
                        </h3>

                        <div class="grid grid-cols-2 gap-4 text-center">
                            <div class="flex flex-col items-center justify-center p-3 bg-yellow-50 rounded-xl border border-yellow-100 hover:border-yellow-300 transition">
                                <div class="flex items-center gap-1 text-2xl text-yellow-500 font-black mb-1">
                                    <img src="{{ asset('iconsweb/Stars.png') }}" class="w-6 h-6 object-contain" onerror="this.style.display='none'">
                                    <span>{{ $stat_rating }}</span>
                                </div>
                                <div class="text-gray-500 text-[10px] font-bold uppercase tracking-wider">Rating</div>
                            </div>

                            <div class="flex flex-col items-center justify-center p-3 bg-green-50 rounded-xl border border-green-100 hover:border-green-300 transition">
                                <div class="flex items-center gap-1 text-2xl text-green-600 font-black mb-1">
                                    <img src="{{ asset('iconsweb/Trophy.png') }}" class="w-6 h-6 object-contain" onerror="this.style.display='none'">
                                    <span>{{ $stat_sold }}</span>
                                </div>
                                <div class="text-gray-500 text-[10px] font-bold uppercase tracking-wider">Terjual</div>
                            </div>

                            <div class="flex flex-col items-center justify-center p-3 bg-blue-50 rounded-xl border border-blue-100 hover:border-blue-300 transition">
                                <div class="flex items-center gap-1 text-2xl text-blue-600 font-black mb-1">
                                    <img src="{{ asset('iconsweb/Unit.png') }}" class="w-6 h-6 object-contain" onerror="this.style.display='none'">
                                    <span>{{ $stat_buyers }}</span>
                                </div>
                                <div class="text-gray-500 text-[10px] font-bold uppercase tracking-wider">Pelanggan</div>
                            </div>

                            <div class="flex flex-col items-center justify-center p-3 bg-purple-50 rounded-xl border border-purple-100 hover:border-purple-300 transition">
                                <div class="flex items-center gap-1 text-xl text-purple-600 font-black mb-1 mt-1">
                                    <img src="{{ asset('iconsweb/Clock.png') }}" class="w-5 h-5 object-contain" onerror="this.style.display='none'">
                                    <span>{{ $stat_shipping }}</span>
                                </div>
                                <div class="text-gray-500 text-[10px] font-bold uppercase tracking-wider mt-0.5">Waktu Kirim</div>
                            </div>

                            {{-- Rank Card --}}
                            <div class="col-span-2 flex flex-col items-center justify-center p-3 rounded-xl border transition hover:shadow-md {{ str_replace('bg-', 'border-', $rank['bg']) }} bg-white mt-1 relative overflow-hidden group">
                                <div class="absolute inset-0 opacity-10 bg-gradient-to-r from-transparent via-white to-transparent group-hover:animate-shine"></div>
                                <div class="flex items-center gap-2 text-2xl font-bold mb-1 {{ $rank['color'] }}">
                                    <img src="{{ $rank['icon'] }}" class="w-8 h-8 object-contain drop-shadow-sm">
                                    <span class="{{ $isAnimated ? 'shining-text' : '' }}" style="{{ $isAnimated ? $rankStyle : '' }}">{{ $rank['name'] }}</span>
                                </div>
                                <div class="text-gray-400 text-[10px] font-bold uppercase tracking-widest">Level Toko {{ $user->level }}</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
