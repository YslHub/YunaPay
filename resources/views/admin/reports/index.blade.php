<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="mb-6 flex items-center justify-between">
                <h2 class="font-bold text-2xl text-gray-800">Laporan Masuk (Moderasi)</h2>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-gray-600 hover:text-gray-900 transition font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Dashboard
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-100">
                                <tr>
                                    <th class="px-6 py-4 font-bold">ID</th>
                                    <th class="px-6 py-4 font-bold">Pelapor</th>
                                    <th class="px-6 py-4 font-bold">Terlapor</th>
                                    <th class="px-6 py-4 font-bold">Masalah</th>
                                    <th class="px-6 py-4 font-bold">Status</th>
                                    <th class="px-6 py-4 font-bold text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($reports as $report)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-mono text-xs">#{{ $report->id }}</td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-800">{{ $report->reporter->name }}</div>
                                        <div class="text-xs text-gray-400">{{ $report->created_at->diffForHumans() }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($report->transaction)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-bold bg-blue-50 text-blue-700 border border-blue-100">
                                                🏪 Toko
                                            </span>
                                            <div class="mt-1 font-bold text-gray-800">{{ $report->transaction->product->shop->name ?? 'Toko Dihapus' }}</div>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-bold bg-purple-50 text-purple-700 border border-purple-100">
                                                👤 User
                                            </span>
                                            <div class="mt-1 font-bold text-gray-800">{{ $report->reportedUser->name ?? 'User Dihapus' }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="max-w-xs truncate" title="{{ $report->reason }}">
                                            {{ $report->reason }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @php
                                            $statusClass = match($report->status) {
                                                'open' => 'bg-red-100 text-red-800 border-red-200',
                                                'investigating' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                                'resolved' => 'bg-green-100 text-green-800 border-green-200',
                                                'rejected' => 'bg-gray-100 text-gray-800 border-gray-200',
                                                default => 'bg-gray-100 text-gray-800'
                                            };
                                            $statusLabel = match($report->status) {
                                                'open' => 'Baru',
                                                'investigating' => 'Diproses',
                                                'resolved' => 'Selesai',
                                                'rejected' => 'Ditolak',
                                                default => ucfirst($report->status)
                                            };
                                        @endphp
                                        <span class="px-2.5 py-0.5 text-xs font-bold rounded-full border {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('admin.reports.show', $report->id) }}"
                                               class="text-white bg-blue-600 hover:bg-blue-700 font-bold rounded-lg text-xs px-3 py-2 transition shadow-sm">
                                                Periksa
                                            </a>

                                            @if($report->status == 'open' || $report->status == 'investigating')
                                                <form action="{{ route('admin.reports.reject', $report->id) }}" method="POST">
                                                    @csrf
                                                    <button type="button" onclick="confirmReject(this)" class="text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 font-bold rounded-lg text-xs px-3 py-2 transition shadow-sm">
                                                        Tolak
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- TOMBOL HAPUS --}}
                                            <form action="{{ route('admin.reports.destroy', $report->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmDelete(this)" class="text-white bg-red-600 hover:bg-red-700 font-bold rounded-lg text-xs px-3 py-2 transition shadow-sm ml-1" title="Hapus Laporan">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 011.414.586l5.414 5.414a1 1 0 01.586 1.414V19a2 2 0 01-2 2z"></path></svg>
                                            <p>Tidak ada laporan masuk saat ini.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $reports->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmReject(btn) {
            Swal.fire({
                title: 'Tolak Laporan?',
                text: "Status laporan akan berubah menjadi Rejected.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Tolak!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    btn.closest('form').submit();
                }
            })
        }

        function confirmDelete(btn) {
            Swal.fire({
                title: 'Hapus Laporan?',
                text: "Data laporan ini akan dihapus permanen dan tidak bisa dikembalikan!",
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    btn.closest('form').submit();
                }
            })
        }
    </script>
</x-app-layout>
