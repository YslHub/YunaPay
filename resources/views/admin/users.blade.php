<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3">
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
                    {{ __('Kelola Pengguna') }}
                    @if(Auth::user()->role === 'moderator')
                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded ml-2 align-middle">Mode View Only</span>
                    @endif
                </h2>
            </div>

            {{-- SEARCH BAR --}}
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex w-full md:w-auto gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari Nama / Email / Role..."
                       class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm w-64">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-bold shadow transition flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.users.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md text-sm font-bold shadow transition flex items-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- NOTIFIKASI SUCCESS/ERROR --}}
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            {{-- CONTENT UTAMA --}}
            @if($users->isEmpty() && request('search'))
                {{-- JIKA HASIL PENCARIAN KOSONG --}}
                <div class="bg-white p-10 rounded-lg shadow text-center">
                    <div class="text-gray-400 mb-4">
                        <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Tidak Ditemukan</h3>
                    <p class="text-gray-500 mt-1">Tidak ada user dengan kata kunci: <b>"{{ request('search') }}"</b></p>
                    <a href="{{ route('admin.users.index') }}" class="inline-block mt-4 text-indigo-600 hover:text-indigo-800 font-bold hover:underline">
                        &larr; Kembali ke Daftar User
                    </a>
                </div>
            @else
                {{-- TABEL USER --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold text-gray-700 text-lg">Daftar Pengguna</h3>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded font-bold">Total: {{ $users->count() }} User</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="p-4 text-gray-600 font-bold text-sm uppercase">Nama User</th>
                                    <th class="p-4 text-gray-600 font-bold text-sm uppercase">Email</th>
                                    <th class="p-4 text-gray-600 font-bold text-sm uppercase">Role</th>
                                    <th class="p-4 text-gray-600 font-bold text-sm uppercase text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($users as $user)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-4 font-bold text-gray-800 flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs uppercase">
                                            {{ substr($user->name, 0, 2) }}
                                        </div>
                                        {{ $user->name }}
                                    </td>
                                    <td class="p-4 text-gray-600 text-sm">{{ $user->email }}</td>

                                    {{-- KOLOM ROLE: HANYA ADMIN YANG BISA EDIT --}}
                                    <td class="p-4">
                                        @if(Auth::user()->role === 'admin')
                                            <form action="{{ route('admin.users.role', $user->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <select name="role" onchange="this.form.submit()"
                                                        class="text-xs border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 py-1 px-2 cursor-pointer font-bold shadow-sm
                                                        {{ $user->role == 'admin' ? 'text-purple-700 bg-purple-50 border-purple-200' : ($user->role == 'moderator' ? 'text-blue-700 bg-blue-50 border-blue-200' : 'text-gray-700') }}">
                                                    <option value="member" {{ $user->role == 'member' ? 'selected' : '' }}>Member</option>
                                                    <option value="moderator" {{ $user->role == 'moderator' ? 'selected' : '' }}>Moderator</option>
                                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                                </select>
                                            </form>
                                        @else
                                            {{-- Moderator hanya melihat label static --}}
                                            <span class="uppercase text-xs font-bold px-2 py-1 rounded border
                                                {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-700 border-purple-200' : ($user->role == 'moderator' ? 'bg-blue-100 text-blue-700 border-blue-200' : 'bg-gray-100 text-gray-600 border-gray-200') }}">
                                                {{ $user->role }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- KOLOM AKSI: HANYA ADMIN YANG BISA HAPUS --}}
                                    <td class="p-4 text-center">
                                        @if(Auth::user()->role === 'admin')
                                            <button onclick="confirmDeleteUser('{{ $user->id }}', '{{ $user->name }}')"
                                                    class="bg-white border border-red-200 text-red-600 hover:bg-red-50 hover:border-red-400 px-3 py-1 rounded text-xs font-bold transition flex items-center justify-center gap-1 mx-auto shadow-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                Hapus
                                            </button>

                                            <form id="delete-user-{{ $user->id }}" action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="hidden">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="reason" id="reason-user-{{ $user->id }}">
                                            </form>
                                        @else
                                            <span class="text-gray-400 text-xs italic flex items-center justify-center gap-1 cursor-not-allowed" title="Akses Terbatas">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                                Locked
                                            </span>
                                        @endif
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
        function confirmDeleteUser(id, name) {
            Swal.fire({
                title: 'Hapus User ' + name + '?',
                text: "Akun akan dihapus permanen. Aksi ini tidak dapat dibatalkan.",
                input: 'text', // Ubah ke text input agar lebih simpel
                inputPlaceholder: 'Tulis alasan penghapusan (Wajib)',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33', // Merah
                cancelButtonColor: '#6B7280', // Abu-abu
                confirmButtonText: 'Ya, Hapus Akun',
                cancelButtonText: 'Batal',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Anda wajib mengisi alasan penghapusan!'
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('reason-user-' + id).value = result.value;
                    document.getElementById('delete-user-' + id).submit();
                }
            })
        }
    </script>
</x-app-layout>
