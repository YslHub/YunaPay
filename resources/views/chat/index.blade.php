<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ session('/', route('home')) }}" wire:navigate class="p-2 rounded-full hover:bg-gray-100 text-gray-600 transition" title="Kembali">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Chat') }}
            </h2>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto py-6 px-4 sm:px-6 lg:px-8 h-[calc(100vh-140px)]">

        {{-- Flash Message --}}
        @if(session('success'))
            <div class="hidden" id="flash-success-msg">{{ session('success') }}</div>
        @endif

        <div class="bg-white border border-gray-200 rounded-2xl shadow-lg h-full overflow-hidden flex flex-col">

            <!-- Header List -->
            <div class="bg-[#008069] text-white p-4 flex justify-between items-center shrink-0">
                <h3 class="font-bold text-lg">Pesan Masuk</h3>
                <span class="bg-white/20 px-2 py-1 rounded text-xs">
                    {{ $conversations->count() }} Percakapan
                </span>
            </div>

            <!-- List Percakapan -->
            <div class="flex-1 overflow-y-auto">
                @forelse($conversations as $chat)
                    @php
                        $opponent = $chat->opponent;
                        $lastMessage = $chat->messages->last();
                        $isUnread = $lastMessage && $lastMessage->sender_id != Auth::id() && !$lastMessage->is_read;

                        // Ambil Data Rank Lawan Bicara
                        $rank = \App\Helpers\RankHelper::getRank($opponent);
                    @endphp

                    {{-- Container Relative --}}
                    <div class="relative group border-b border-gray-100 last:border-0">

                        <a href="{{ route('chat.show', $chat->id) }}" wire:navigate
                           class="block hover:bg-gray-50 transition p-4 pr-14">

                            <div class="flex items-center gap-4">
                                <!-- Avatar dengan Rank -->
                                <div class="relative shrink-0">
                                    <div class="w-12 h-12 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-sm border-2 {{ str_replace('bg-', 'border-', $rank['bg']) }} bg-gray-800 overflow-hidden">
                                        <img src="{{ ($opponent->shop && $opponent->shop->logo) ? asset('storage/'.$opponent->shop->logo) : ($opponent->avatar ? asset('storage/'.$opponent->avatar) : asset('IconNavigasi/AccountIconNone.png')) }}"
                                             onerror="this.onerror=null;this.src='{{ asset('IconNavigasi/AccountIconNone.png') }}';"
                                             class="w-full h-full object-cover"
                                             alt="{{ $opponent->name }}">
                                    </div>

                                    <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-white rounded-full border border-gray-200 flex items-center justify-center shadow-sm overflow-hidden">
                                        <img src="{{ $rank['icon'] }}" class="w-full h-full object-cover" title="{{ $rank['name'] }}">
                                    </div>
                                </div>

                                <!-- Info Chat -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-baseline mb-1">
                                        <div class="flex items-center gap-1.5 min-w-0">
                                            <h4 class="text-gray-900 font-semibold truncate">
                                                {{ $opponent->name }}
                                            </h4>
                                            <span class="text-[9px] px-1.5 py-0.5 rounded border bg-white {{ str_replace('bg-', 'border-', $rank['bg']) }} {{ $rank['color'] }} font-bold hidden sm:inline-block">
                                                {{ $rank['name'] }}
                                            </span>
                                        </div>

                                        @if($lastMessage)
                                            <span class="text-xs text-gray-400 shrink-0 ml-2">
                                                {{ $lastMessage->created_at->setTimezone('Asia/Jakarta')->format('H:i T') }}
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex justify-between items-center">
                                        <p class="text-sm text-gray-600 truncate w-[90%] flex items-center gap-1">
                                            @if($lastMessage)
                                                @if($lastMessage->sender_id == Auth::id())
                                                    <span class="{{ $lastMessage->is_read ? 'text-blue-500' : 'text-gray-400' }} shrink-0">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M18 7l-1.41-1.41-6.34 6.34 1.41 1.41L18 7zm4.24-1.41L11.66 16.17 7.48 12l-1.41 1.41L11.66 19l12-12-1.42-1.41zM.41 13.41L6 19l1.41-1.41L1.83 12 .41 13.41z"/></svg>
                                                    </span>
                                                @endif

                                                {{-- [BARU] LOGIKA PREVIEW PESAN (GAMBAR vs TEKS) --}}
                                                @if($lastMessage->is_revoked)
                                                    <span class="italic text-gray-400">🚫 Pesan telah dihapus</span>
                                                @elseif($lastMessage->attachment)
                                                    <span class="text-gray-500">📷 [ Gambar ]</span>
                                                    @if($lastMessage->body)
                                                        <span class="truncate">{{ $lastMessage->body }}</span>
                                                    @endif
                                                @else
                                                    <span class="truncate">{{ $lastMessage->body }}</span>
                                                @endif

                                            @else
                                                <span class="italic text-gray-400">Mulai percakapan baru...</span>
                                            @endif
                                        </p>

                                        @if($isUnread)
                                            <span class="w-5 h-5 bg-[#25D366] text-white text-[10px] font-bold flex items-center justify-center rounded-full shrink-0 animate-pulse">
                                                !
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>

                        <!-- Tombol Hapus -->
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-200 z-10">
                            <form id="delete-chat-{{ $chat->id }}" action="{{ route('chat.destroy', $chat->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDeleteChat('{{ $chat->id }}', '{{ $opponent->name }}')"
                                        class="bg-white text-gray-400 hover:text-red-500 hover:bg-red-50 p-2 rounded-full shadow-sm border border-gray-200 transition"
                                        title="Hapus Chat">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>

                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center h-full text-center p-6 text-gray-400">
                        <div class="text-6xl mb-4 opacity-30">💬</div>
                        <p>Belum ada percakapan.</p>
                        <p class="text-sm mt-1">Cari produk dan hubungi penjual untuk memulai chat.</p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>

    {{-- SCRIPT SWEETALERT --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDeleteChat(id, name) {
            Swal.fire({
                title: 'Hapus Percakapan?',
                text: "Chat dengan " + name + " akan dihapus permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-chat-' + id).submit();
                }
            })
        }

        document.addEventListener('DOMContentLoaded', function() {
            const successMsg = document.getElementById('flash-success-msg');
            if(successMsg) {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.onmouseenter = Swal.stopTimer;
                        toast.onmouseleave = Swal.resumeTimer;
                    }
                });
                Toast.fire({
                    icon: 'success',
                    title: successMsg.innerText
                });
            }
        });
    </script>
</x-app-layout>
