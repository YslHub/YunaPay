<div
    x-data="{
        isOpen: localStorage.getItem('musicPlayerOpen') === 'true',
        togglePlayer() {
            this.isOpen = !this.isOpen;
            localStorage.setItem('musicPlayerOpen', this.isOpen);
        }
    }"
    class="fixed bottom-4 right-4 z-50 flex flex-col items-end gap-2"
>
    {{-- Minimized Button --}}
    <button
        x-show="!isOpen"
        x-cloak
        @click="togglePlayer()"
        class="w-12 h-12 bg-[#0f0f13] border border-white/10 text-orange-500 rounded-full shadow-2xl flex items-center justify-center hover:scale-110 transition-transform duration-300 ring-1 ring-white/5"
    >
        <svg class="w-6 h-6 animate-[spin_4s_linear_infinite]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" /></svg>
    </button>

    <div
        x-show="isOpen"
        x-cloak
        x-transition
        {{-- Inisialisasi Data dari File JS eksternal --}}
        x-data="musicPlayer({{ Js::from($initialTracks) }})"
        class="bg-[#0f0f13]/90 border border-white/10 text-white p-4 rounded-2xl shadow-2xl flex flex-col gap-3 w-80 sm:w-96 backdrop-blur-xl transition-all duration-300 ring-1 ring-white/5 relative"
    >
        {{-- Close Button --}}
        <button @click="togglePlayer()" class="absolute -top-2 -right-2 bg-gray-800 text-white rounded-full p-1 shadow-md hover:bg-gray-700 border border-gray-600 z-10">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </button>

    {{-- [FIX] Style dipindah ke dalam DIV agar tidak error Multiple Root Elements --}}
    <style>
        @keyframes marquee { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }
        .animate-marquee { display: inline-block; padding-left: 100%; animation: marquee 10s linear infinite; }
    </style>

    {{-- Audio Engine --}}
    <audio
        x-ref="audio"
        preload="auto"
        @timeupdate="updateTime()"
        @loadedmetadata="updateDuration()"
        @ended="handleEnded()"
        class="hidden"
    ></audio>

    {{-- Top Row: Info & Volume --}}
    <div class="flex items-center gap-4">
        {{-- Cover Art --}}
        <div class="relative w-14 h-14 shrink-0 group rounded-lg overflow-hidden shadow-lg border border-white/10">
             <img :src="currentTrack.cover"
                  class="w-full h-full object-cover"
                  :class="{ 'animate-[spin_4s_linear_infinite]': isPlaying }"
                  alt="Cover">
             {{-- Center Dot for Vinyl Effect --}}
             <div class="absolute inset-0 flex items-center justify-center">
                 <div class="w-2 h-2 bg-black rounded-full border border-gray-600"></div>
             </div>
        </div>

        {{-- Text Info --}}
        <div class="flex-1 min-w-0">
            {{-- Title Scrolling Effect if too long --}}
            <div class="overflow-hidden relative h-5">
                <h4 x-text="currentTrack.title" class="text-sm font-bold text-white whitespace-nowrap absolute animate-marquee"></h4>
            </div>
            <p x-text="currentTrack.artist" class="text-xs text-gray-400 truncate mt-0.5"></p>
        </div>

        {{-- Volume Mini --}}
        <div class="flex items-center gap-2 group">
            <button @click="volume = volume > 0 ? 0 : 0.5; updateVolume()" class="text-gray-400 hover:text-white">
                <template x-if="volume == 0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" clip-rule="evenodd"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/></svg>
                </template>
                <template x-if="volume > 0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path></svg>
                </template>
            </button>
            <input
                type="range"
                x-model="volume"
                @input="updateVolume()"
                min="0" max="1" step="0.01"
                class="w-12 h-1 bg-gray-700 rounded-lg appearance-none cursor-pointer accent-orange-500 hover:h-1.5 transition-all"
            >
        </div>
    </div>

    {{-- Middle: Progress Bar (Duration Only) --}}
    <div class="flex flex-col gap-1.5 px-1">
        <div class="w-full h-1 bg-gray-700 rounded-lg overflow-hidden">
            <div class="h-full bg-orange-500 transition-all duration-300" :style="'width: ' + (duration ? (currentTime / duration) * 100 : 0) + '%'"></div>
        </div>
        <div class="flex justify-between text-[10px] text-gray-400 font-mono font-medium">
            <span x-text="formatTime(currentTime)">0:00</span>
            <span x-text="formatTime(duration)">0:00</span>
        </div>
    </div>

    {{-- Bottom: Controls --}}
    <div class="flex items-center justify-center gap-6">
        {{-- Previous --}}
        <button @click="prev()" class="text-gray-400 hover:text-white transition transform hover:scale-110 active:scale-95">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M6 6h2v12H6zm3.5 6l8.5 6V6z"/></svg>
        </button>

        {{-- Play/Pause --}}
        <button @click="togglePlay()" class="w-12 h-12 flex items-center justify-center bg-gradient-to-br from-orange-500 to-pink-500 rounded-full text-white shadow-lg shadow-orange-500/30 transform hover:scale-105 active:scale-95 transition-all">
            <template x-if="isPlaying">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
            </template>
            <template x-if="!isPlaying">
                <svg class="w-6 h-6 ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
            </template>
        </button>

        {{-- Next --}}
        <button @click="next()" class="text-gray-400 hover:text-white transition transform hover:scale-110 active:scale-95">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M6 18l8.5-6L6 6v12zM16 6v12h2V6h-2z"/></svg>
        </button>
    </div>

    {{-- Extra Controls: Loop & Shuffle (Opsional, kecil di pojok) --}}
    <div class="absolute top-2 right-8 flex gap-1">
        <button @click="isRepeat = !isRepeat" :class="isRepeat ? 'text-orange-400' : 'text-gray-600'" class="hover:text-white p-1">
            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
        </button>
    </div>
    </div>
</div>
