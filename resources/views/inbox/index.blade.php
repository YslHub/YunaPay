<x-app-layout>
    <div class="bg-gray-50 min-h-screen py-8" x-data="inboxApp()">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- HEADER: Judul & Statistik --}}
            <div class="flex flex-col md:flex-row justify-between items-end md:items-center mb-8 gap-4">
                <div>
                    <h2 class="text-3xl font-black text-gray-900 flex items-center gap-3">
                        @php
                $defaultBack = route('dashboard');
                $previous = url()->previous();
                $current = url()->current();
                $backUrl = ($previous && $previous !== $current && $previous !== route('login')) ? $previous : $defaultBack;
            @endphp
            <a href="{{ $backUrl }}" wire:navigate class="p-2 rounded-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-600 transition shadow-sm" title="Kembali">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            </a>
                        <span class="bg-orange-100 text-orange-600 p-2 rounded-xl border border-orange-200 shadow-sm">📬</span>
                        Kotak Masuk
                    </h2>
                    <div class="flex items-center gap-3 mt-3 text-sm font-medium text-gray-500">
                        <span class="bg-white px-3 py-1 rounded-full border border-gray-200 shadow-sm">
                            Total: <b class="text-gray-800">{{ $totalMessages ?? 0 }}</b>
                        </span>
                        <span class="bg-orange-50 px-3 py-1 rounded-full border border-orange-100 shadow-sm text-orange-700">
                            Belum Dibaca: <b>{{ $unreadCount ?? 0 }}</b>
                        </span>
                    </div>
                </div>

                {{-- Tombol Tandai Baca --}}
                @if(isset($messages) && $messages->count() > 0)
                    <form action="{{ route('inbox.markAllRead') }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" class="group flex items-center gap-2 bg-white hover:bg-orange-50 text-gray-600 hover:text-orange-600 px-5 py-2.5 rounded-xl border border-gray-200 hover:border-orange-200 transition shadow-sm font-bold text-sm">
                            <svg class="w-4 h-4 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Tandai Semua Dibaca
                        </button>
                    </form>
                @endif
            </div>

            {{-- TOOLBAR FILTER --}}
            <div class="bg-white rounded-2xl p-1.5 shadow-sm border border-gray-200 mb-6 flex gap-2 sticky top-20 z-20 w-full md:w-fit overflow-x-auto">
                <button @click="setFilter('all')"
                    :class="filter === 'all' ? 'bg-gray-900 text-white shadow-md' : 'text-gray-500 hover:bg-gray-50'"
                    class="px-6 py-2 rounded-xl text-sm font-bold transition-all duration-200 flex-1 md:flex-none whitespace-nowrap">
                    Semua Pesan
                </button>
                <button @click="setFilter('unread')"
                    :class="filter === 'unread' ? 'bg-orange-500 text-white shadow-md' : 'text-gray-500 hover:bg-gray-50'"
                    class="px-6 py-2 rounded-xl text-sm font-bold transition-all duration-200 flex-1 md:flex-none relative whitespace-nowrap">
                    Belum Dibaca
                    @if(($unreadCount ?? 0) > 0)
                        <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full border-2 border-white animate-pulse"></span>
                    @endif
                </button>
                <button @click="setFilter('system')"
                    :class="filter === 'system' ? 'bg-blue-600 text-white shadow-md' : 'text-gray-500 hover:bg-gray-50'"
                    class="px-6 py-2 rounded-xl text-sm font-bold transition-all duration-200 flex-1 md:flex-none whitespace-nowrap">
                    Sistem Info
                </button>
            </div>

            {{-- ALERT NOTIFIKASI --}}
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3 animate-fade-in-down shadow-sm">
                    <div class="bg-green-100 p-1 rounded-full"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div>
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            {{-- LIST PESAN --}}
            <div class="space-y-3 min-h-[300px]">
                @forelse($messages as $message)
                    @php
                        // LOGIKA PENGIRIM:
                        // Cek apakah sender_id ada dan bukan tipe 'system'
                        $isSystem = $message->type === 'system' || is_null($message->sender_id);

                        // Nama Pengirim
                        $senderName = $isSystem ? 'Sistem YunaPay' : ($message->sender->name ?? 'Pengguna');

                        // Avatar Pengirim
                        $senderAvatar = (!$isSystem && isset($message->sender->avatar)) ? asset('storage/'.$message->sender->avatar) : null;

                        // ID Pengirim (untuk tombol Balas Chat)
                        $senderId = $isSystem ? null : $message->sender_id;

                        // Styling Icon
                        $iconBg = $isSystem ? 'bg-blue-50 text-blue-600' : 'bg-gray-100 text-gray-500';
                        // Jika belum dibaca, icon menyala
                        if(!$message->is_read) $iconBg = 'bg-gradient-to-br from-orange-400 to-red-500 text-white shadow-lg shadow-orange-500/30';
                    @endphp

                    {{-- ITEM PESAN --}}
                    <div class="group bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-gray-100 hover:border-orange-300 hover:shadow-md transition-all cursor-pointer relative overflow-hidden {{ !$message->is_read ? 'bg-orange-50/20' : '' }}"
                         :class="{ 'hidden': !checkFilter('{{ $message->is_read ? 'read' : 'unread' }}', '{{ $isSystem ? 'system' : 'user' }}') }"
                         @click="openMessage(
                            {{ $message->id }},
                            '{{ addslashes($message->subject) }}',
                            '{{ addslashes($senderName) }}',
                            '{{ $message->created_at->isoFormat('D MMM Y • HH:mm') }}',
                            {{ $message->is_read ? 'true' : 'false' }},
                            {{ $isSystem ? 'true' : 'false' }},
                            '{{ $senderId }}'
                         )">

                        {{-- Safe Content Storage --}}
                        <textarea id="msg-content-{{ $message->id }}" class="hidden">{!! htmlspecialchars($message->message) !!}</textarea>

                        {{-- Indikator Unread (Garis Kiri) --}}
                        @if(!$message->is_read)
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-orange-500"></div>
                        @endif

                        <div class="flex items-start gap-4">

                            {{-- AVATAR / ICON --}}
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 rounded-2xl {{ $iconBg }} flex items-center justify-center overflow-hidden border border-transparent {{ $senderAvatar ? 'border-gray-200' : '' }}">
                                    @if($senderAvatar)
                                        <img src="{{ $senderAvatar }}" class="w-full h-full object-cover">
                                    @elseif($isSystem)
                                        {{-- Icon Robot / Sistem --}}
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    @else
                                        {{-- Icon User Default --}}
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    @endif
                                </div>
                            </div>

                            {{-- KONTEN UTAMA --}}
                            <div class="flex-1 min-w-0 pt-1">
                                <div class="flex justify-between items-start mb-1">
                                    <div class="flex flex-col">
                                        {{-- Badge Pengirim --}}
                                        <div class="flex items-center gap-2 mb-1">
                                            @if($isSystem)
                                                <span class="text-[10px] font-bold uppercase tracking-wide bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded border border-blue-200 flex items-center gap-1">
                                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                    Sistem
                                                </span>
                                            @else
                                                <span class="text-[10px] font-bold uppercase tracking-wide bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded border border-gray-200 flex items-center gap-1">
                                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                                    User
                                                </span>
                                            @endif

                                            <span class="text-[10px] text-gray-400">• {{ $message->created_at->diffForHumans() }}</span>
                                        </div>

                                        {{-- Subject --}}
                                        <h4 class="text-base text-gray-900 leading-tight group-hover:text-orange-600 transition-colors {{ !$message->is_read ? 'font-black' : 'font-bold' }}">
                                            {{ $message->subject }}
                                        </h4>
                                    </div>
                                </div>

                                {{-- Preview Pesan --}}
                                <div class="flex justify-between items-end">
                                    <p class="text-sm text-gray-500 line-clamp-1 mt-1 font-medium flex-1">
                                        {{ Str::limit($message->message, 80) }}
                                    </p>

                                    {{-- Indikator "Dari: Nama User" --}}
                                    @if(!$isSystem)
                                        <span class="text-xs text-gray-400 ml-2 italic">Dari: {{ $senderName }}</span>
                                    @endif
                                </div>

                                {{-- LOGIKA TOMBOL KLAIM --}}
                                @if($message->type === 'gift_coupon' && $message->action_data)
                                    @php
                                        $couponData = json_decode($message->action_data);
                                        $isPermanent = ($couponData->duration_type ?? 'limited') === 'permanent';
                                    @endphp

                                    <div class="mt-4 p-4 bg-white border border-gray-200 rounded-xl shadow-sm relative overflow-hidden group" @click.stop>
                                        {{-- Dekorasi Background --}}
                                        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-bl from-indigo-100 to-transparent rounded-bl-full -mr-4 -mt-4"></div>

                                        <div class="flex justify-between items-center relative z-10">
                                            <div class="flex items-center gap-4">
                                                {{-- Icon --}}
                                                <div class="w-12 h-12 rounded-full {{ $isPermanent ? 'bg-amber-100 text-amber-600' : 'bg-indigo-100 text-indigo-600' }} flex items-center justify-center text-xl">
                                                    {{ $isPermanent ? '👑' : '⏳' }}
                                                </div>

                                                {{-- Detail Kupon --}}
                                                <div>
                                                    <h4 class="font-bold text-gray-800">{{ $couponData->name ?? 'Kupon' }}</h4>
                                                    <div class="flex items-center gap-2 text-xs mt-1">
                                                        {{-- Badge Tipe --}}
                                                        <span class="px-2 py-0.5 rounded-md font-bold {{ ($couponData->type ?? '') == 'free_tax' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                                            {{ ($couponData->type ?? '') == 'free_tax' ? 'Free Tax' : 'Diskon ' . ($couponData->value ?? 0) . '%' }}
                                                        </span>

                                                        {{-- Logika Teks Expired --}}
                                                        <span class="text-gray-500 flex items-center gap-1">
                                                            @if($isPermanent)
                                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                                Berlaku Selamanya
                                                            @else
                                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                                Valid {{ $couponData->duration_days ?? 0 }} Hari (Setelah Klaim)
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Tombol Klaim --}}
                                            <form action="{{ route('inbox.claim', $message->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-5 py-2 {{ $isPermanent ? 'bg-amber-500 hover:bg-amber-600' : 'bg-indigo-600 hover:bg-indigo-700' }} text-white text-xs font-bold rounded-lg shadow-md transition-all hover:scale-105">
                                                    KLAIM
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- TOMBOL HAPUS (Hover Only) --}}
                            <div class="flex-shrink-0 self-center opacity-0 group-hover:opacity-100 transition-opacity hidden md:block" @click.stop>
                                <form id="delete-form-{{ $message->id }}" action="{{ route('inbox.destroy', $message->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="button" onclick="confirmDeleteInbox('{{ $message->id }}')" class="p-2 text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-xl transition" title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-gray-300 flex flex-col items-center justify-center">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4 text-4xl opacity-40 grayscale">📭</div>
                        <h3 class="font-bold text-gray-800 text-lg">Kotak Masuk Kosong</h3>
                        <p class="text-gray-500 text-sm mt-1">Belum ada pesan baru untukmu.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $messages->links() }}
            </div>
        </div>

        {{-- MODAL DETAIL PESAN --}}
        <div x-show="isModalOpen" style="display: none;" class="fixed inset-0 z-[99] flex items-center justify-center px-4" x-cloak>
            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"
                 x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 @click="closeModal"></div>

            {{-- Content --}}
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg relative z-10 overflow-hidden transform transition-all"
                 x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0">

                {{-- Modal Header --}}
                <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-start"
                     :class="activeMessage.isSystem ? 'bg-blue-50' : 'bg-gray-50'">
                    <div>
                        {{-- Label Pengirim --}}
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-[10px] font-bold uppercase tracking-wide px-2 py-0.5 rounded border inline-block"
                                  :class="activeMessage.isSystem ? 'bg-blue-100 text-blue-700 border-blue-200' : 'bg-orange-100 text-orange-700 border-orange-200'"
                                  x-text="activeMessage.isSystem ? 'PESAN SISTEM' : 'PESAN PENGGUNA'">
                            </span>
                        </div>

                        <h3 class="text-xl font-black text-gray-900 leading-tight" x-text="activeMessage.subject"></h3>

                        <div class="flex items-center gap-2 mt-2 text-xs text-gray-500">
                            <span class="font-bold text-gray-700" x-text="activeMessage.sender"></span>
                            <span>•</span>
                            <span x-text="activeMessage.date"></span>
                        </div>
                    </div>
                    <button @click="closeModal" class="text-gray-400 hover:text-gray-600 bg-white p-2 rounded-full border border-gray-100 shadow-sm">&times;</button>
                </div>

                {{-- Modal Body --}}
                <div class="p-8 max-h-[60vh] overflow-y-auto custom-scrollbar">
                    <div class="prose prose-sm prose-orange max-w-none text-gray-700 font-medium leading-relaxed whitespace-pre-line"
                         x-html="activeMessage.body"></div>
                </div>

                {{-- Modal Footer --}}
                <div class="bg-gray-50 px-8 py-4 text-right border-t border-gray-100 flex justify-end gap-3 items-center">

                     {{-- TOMBOL BALAS CHAT (Hanya jika dari user & bukan sistem) --}}
                     <template x-if="!activeMessage.isSystem && activeMessage.senderId">
                        <a :href="'/chat/start/' + activeMessage.senderId" wire:navigate
                           class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-600/20 transition transform active:scale-95 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                            Balas Chat
                        </a>
                     </template>

                     <button @click="deleteActiveMessage()" class="text-red-500 hover:text-red-700 text-sm font-bold px-4 py-2 hover:bg-red-50 rounded-lg transition">Hapus</button>
                     <button @click="closeModal" class="bg-gray-900 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-gray-800 transition shadow-sm text-sm">Tutup</button>
                </div>
            </div>
        </div>

    </div>

    {{-- SCRIPTS --}}
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function inboxApp() {
            return {
                filter: 'all',
                isModalOpen: false,
                // Tambahkan 'senderId' untuk keperluan tombol Reply
                activeMessage: { id: null, subject: '', body: '', sender: '', date: '', isSystem: false, senderId: null },

                setFilter(val) { this.filter = val; },

                checkFilter(status, type) {
                    if (this.filter === 'all') return true;
                    if (this.filter === 'unread' && status === 'unread') return true;
                    if (this.filter === 'system' && type === 'system') return true;
                    return false;
                },

                openMessage(id, subject, sender, date, isRead, isSystem, senderId) {
                    let bodyContent = document.getElementById('msg-content-' + id).value;

                    this.activeMessage = { id, subject, body: bodyContent, sender, date, isSystem, senderId };
                    this.isModalOpen = true;

                    if (!isRead) {
                        fetch(`/inbox/${id}`, { headers: { "X-Requested-With": "XMLHttpRequest" } });
                    }
                },

                closeModal() {
                    this.isModalOpen = false;
                },

                deleteActiveMessage() {
                    this.isModalOpen = false;
                    confirmDeleteInbox(this.activeMessage.id);
                }
            }
        }

        function confirmDeleteInbox(id) {
            Swal.fire({
                title: 'Hapus Pesan?',
                text: "Pesan ini akan dihapus permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#f3f4f6',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-3xl p-4 font-sans',
                    title: 'text-xl font-black text-gray-800',
                    confirmButton: 'rounded-xl px-6 py-2.5 font-bold shadow-lg shadow-red-500/30',
                    cancelButton: 'rounded-xl px-6 py-2.5 font-bold text-gray-600 hover:bg-gray-200'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
    <style>
        .animate-fade-in-down { animation: fadeInDown 0.5s ease-out; }
        @keyframes fadeInDown { from { opacity: 0; transform: translate3d(0, -10px, 0); } to { opacity: 1; transform: translate3d(0, 0, 0); } }
        [x-cloak] { display: none !important; }
    </style>
    @endpush
</x-app-layout>
