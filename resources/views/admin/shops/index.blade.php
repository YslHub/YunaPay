<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Semua Toko (Admin)') }}
            </h2>

            {{-- FITUR SEARCH BAR --}}
            <form method="GET" action="{{ route('admin.shops.index') }}" class="flex w-full md:w-auto gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari Toko / User / Email..."
                       class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm w-64">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-bold shadow transition flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.shops.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md text-sm font-bold shadow transition flex items-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-sm flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- JIKA PENCARIAN TIDAK DITEMUKAN --}}
            @if($pendingShops->isEmpty() && $shops->isEmpty() && request('search'))
                <div class="bg-white p-8 rounded-lg shadow text-center">
                    <p class="text-gray-500 text-lg">Tidak ditemukan toko atau user dengan kata kunci: <b>"{{ request('search') }}"</b></p>
                    <a href="{{ route('admin.shops.index') }}" class="text-indigo-600 hover:underline mt-2 block">Kembali ke semua toko</a>
                </div>
            @else

                {{-- TABEL REQUEST PENDING --}}
                @if($pendingShops->count() > 0)
                <div class="bg-yellow-50 border border-yellow-200 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-8">
                    <h3 class="font-bold text-lg mb-4 text-yellow-800 flex items-center gap-2">
                        <span>⏳</span> Permintaan Pembukaan Toko Baru
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse bg-white rounded-lg shadow-sm">
                            <thead class="bg-yellow-100 text-yellow-900 text-xs uppercase">
                                <tr>
                                    <th class="p-3">Nama Toko</th>
                                    <th class="p-3">Pemilik</th>
                                    <th class="p-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingShops as $shop)
                                <tr class="border-b border-yellow-100 hover:bg-yellow-50 transition">
                                    <td class="p-3 font-bold">{{ $shop->name }}</td>
                                    <td class="p-3">
                                        {{ $shop->user->name }}
                                        <div class="text-xs text-gray-500">{{ $shop->user->email }}</div>
                                    </td>
                                    <td class="p-3">
                                        <div class="flex justify-center gap-2">
                                            {{-- Form TERIMA --}}
                                            <form action="{{ route('admin.shop.approve', $shop->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="button" onclick="confirmAction(event, 'approve')" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-bold shadow">
                                                    ✔ Terima
                                                </button>
                                            </form>

                                            {{-- Form TOLAK (Button memanggil JS confirmReject) --}}
                                            <form action="{{ route('admin.shop.reject', $shop->id) }}" method="POST" id="form-reject-{{ $shop->id }}">
                                                @csrf @method('DELETE')
                                                {{-- Input Hidden untuk menampung alasan dari SweetAlert --}}
                                                <input type="hidden" name="reason" id="reject-reason-{{ $shop->id }}">

                                                <button type="button" onclick="confirmReject(event, {{ $shop->id }})" class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded text-xs font-bold shadow w-full">
                                                    ✖ Tolak
                                                </button>
                                            </form>

                                            <a href="{{ route('chat.start', $shop->user_id) }}" wire:navigate class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs font-bold shadow flex items-center">
                                                💬 Chat
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif

                {{-- TABEL DAFTAR TOKO (AKTIF/BANNED) --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-bold text-lg mb-4 text-gray-800 flex justify-between items-center">
                        <span>Daftar Toko (Aktif & Terhukum)</span>
                        <span class="text-xs font-normal text-gray-500 bg-gray-100 px-2 py-1 rounded">Total: {{ $shops->count() }}</span>
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="p-4 text-sm font-semibold text-gray-600">Nama Toko</th>
                                    <th class="p-4 text-sm font-semibold text-gray-600">Pemilik</th>
                                    <th class="p-4 text-sm font-semibold text-gray-600">Status</th>
                                    <th class="p-4 text-sm font-semibold text-gray-600 text-center w-1/3">Aksi (Hukuman)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($shops as $shop)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-4 font-bold text-gray-800">{{ $shop->name }}</td>
                                    <td class="p-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $shop->user->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $shop->user->email }}</div>
                                    </td>
                                    <td class="p-4">
                                        @if($shop->is_active)
                                            <span class="bg-green-100 text-green-800 text-xs font-bold px-2 py-1 rounded border border-green-200 inline-flex items-center gap-1">
                                                <span class="w-2 h-2 rounded-full bg-green-500"></span> Aktif
                                            </span>
                                        @else
                                            <span class="bg-red-100 text-red-800 text-xs font-bold px-2 py-1 rounded border border-red-200 inline-flex items-center gap-1">
                                                <span class="w-2 h-2 rounded-full bg-red-500"></span> BANNED
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-4">
                                        <form action="{{ route('admin.shop.toggle', $shop->id) }}" method="POST" class="bg-gray-50 p-3 rounded border border-gray-200 shadow-sm">
                                            @csrf @method('PATCH')

                                            @if($shop->is_active)
                                                {{-- Opsi Hukuman --}}
                                                <div class="flex flex-col gap-2">
                                                    <div class="flex gap-1">
                                                        <select name="duration" class="text-xs border-gray-300 rounded focus:ring-red-500 focus:border-red-500 w-1/3">
                                                            <option value="3">3 Hari</option>
                                                            <option value="7">7 Hari</option>
                                                            <option value="30">30 Hari</option>
                                                            <option value="forever" selected>Permanen</option>
                                                        </select>
                                                        <input type="text" name="reason" placeholder="Alasan Pelanggaran..." class="text-xs border-gray-300 rounded focus:ring-red-500 focus:border-red-500 w-2/3" required>
                                                    </div>
                                                    <button type="button" onclick="confirmAction(event, 'ban')" class="w-full bg-red-600 hover:bg-red-700 text-white py-1 rounded text-xs font-bold shadow transition flex justify-center items-center gap-1">
                                                        ⛔ Eksekusi Hukuman
                                                    </button>
                                                </div>
                                            @else
                                                {{-- Tombol Buka Blokir --}}
                                                <div class="text-center">
                                                    <p class="text-xs text-red-600 font-bold mb-2">
                                                        @if($shop->banned_until)
                                                            Bebas: {{ \Carbon\Carbon::parse($shop->banned_until)->format('d M Y, H:i') }}
                                                        @else
                                                            BANNED PERMANEN
                                                        @endif
                                                    </p>
                                                    <button type="button" onclick="confirmAction(event, 'unban')" class="w-full bg-green-500 hover:bg-green-600 text-white py-1 rounded text-xs font-bold shadow transition">
                                                        ✅ Cabut Hukuman (Aktifkan)
                                                    </button>
                                                </div>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            @endif
        </div>
    </div>

    {{-- SCRIPT SWEETALERT2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // 1. Fungsi Khusus TOLAK (Input Alasan)
        function confirmReject(event, shopId) {
            event.preventDefault(); // Mencegah submit langsung

            Swal.fire({
                title: 'Tolak Pengajuan Toko?',
                text: "Data toko akan DIHAPUS agar user bisa mendaftar ulang. Wajib sertakan alasan:",
                icon: 'warning',
                input: 'text',
                inputPlaceholder: 'Contoh: KTP Buram / Nama Toko Tidak Pantas',
                showCancelButton: true,
                confirmButtonColor: '#4B5563', // Gray
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Tolak & Hapus',
                cancelButtonText: 'Batal',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Anda harus menulis alasan penolakan!'
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Masukkan alasan ke input hidden
                    document.getElementById('reject-reason-' + shopId).value = result.value;
                    // Submit form
                    document.getElementById('form-reject-' + shopId).submit();
                }
            });
        }

        // 2. Fungsi Umum (Approve, Ban, Unban)
        function confirmAction(event, type) {
            event.preventDefault();
            const button = event.target;
            const form = button.closest('form');

            // Validasi Input Alasan untuk BAN
            if (type === 'ban') {
                const reasonInput = form.querySelector('input[name="reason"]');
                if (reasonInput && !reasonInput.value.trim()) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Alasan Kosong',
                        text: 'Harap isi alasan pelanggaran terlebih dahulu!',
                        confirmButtonColor: '#EF4444'
                    });
                    return;
                }
            }

            let config = {};

            switch(type) {
                case 'approve':
                    config = {
                        title: 'Terima Toko Ini?',
                        text: 'Toko akan aktif dan user bisa mulai berjualan.',
                        icon: 'success',
                        confirmBtnColor: '#10B981',
                        confirmBtnText: 'Ya, Terima'
                    };
                    break;
                case 'ban':
                    config = {
                        title: 'Bekukan Toko?',
                        text: 'Toko akan dinonaktifkan sesuai durasi yang dipilih.',
                        icon: 'error',
                        confirmBtnColor: '#DC2626',
                        confirmBtnText: 'Ya, Hukum'
                    };
                    break;
                case 'unban':
                    config = {
                        title: 'Aktifkan Kembali?',
                        text: 'Status banned akan dicabut.',
                        icon: 'question',
                        confirmBtnColor: '#10B981',
                        confirmBtnText: 'Ya, Aktifkan'
                    };
                    break;
            }

            Swal.fire({
                title: config.title,
                text: config.text,
                icon: config.icon,
                showCancelButton: true,
                confirmButtonColor: config.confirmBtnColor,
                cancelButtonColor: '#6B7280',
                confirmButtonText: config.confirmBtnText,
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
</x-app-layout>

<!--
[PROMPT_SUGGESTION]Tambahkan konfirmasi sweetalert2 pada tombol terima dan tolak di halaman admin toko.[/PROMPT_SUGGESTION]
[PROMPT_SUGGESTION]Bagaimana cara menambahkan fitur pencarian toko berdasarkan nama toko atau nama pemilik di halaman admin toko?[/PROMPT_SUGGESTION]
-->
