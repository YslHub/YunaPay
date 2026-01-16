<div class="bg-[#1e293b] rounded-2xl shadow-xl border border-gray-700 p-6">
    <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2 border-b border-gray-700 pb-2">
        <span>🏆</span> Badges Koleksi
    </h3>

    <div class="grid grid-cols-3 gap-3">
        @forelse($user->badges ?? [] as $badge)
            <div class="group relative flex flex-col items-center justify-center p-3 bg-[#0f172a] rounded-xl border border-gray-600 hover:border-indigo-500 transition shiny-badge cursor-help">
                <img src="{{ asset($badge['image_path'] ?? $badge['image'] ?? '') }}"
                     alt="{{ $badge['name'] ?? '' }}"
                     class="w-12 h-12 object-contain drop-shadow-md group-hover:scale-110 transition duration-300">

                {{-- Tooltip Hover --}}
                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-3 hidden group-hover:block w-48 bg-gray-900/95 text-white text-xs p-3 rounded-lg shadow-xl border border-gray-500 backdrop-blur-md z-50 text-center tooltip-animate pointer-events-none">
                    <p class="font-bold text-indigo-400 mb-1 text-sm">{{ $badge['name'] ?? 'Badge' }}</p>
                    <p class="text-gray-300 leading-tight text-[10px]">{{ $badge['description'] ?? 'Pencapaian khusus.' }}</p>
                    <div class="absolute top-full left-1/2 -translate-x-1/2 border-8 border-transparent border-t-gray-900/95"></div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-6 text-gray-500 text-sm italic border border-dashed border-gray-700 rounded-xl">
                Belum ada badge yang didapatkan.
            </div>
        @endforelse
    </div>

    <div class="mt-6 pt-4 border-t border-gray-700">
        <button type="button" onclick="showBadgeGuide()" class="w-full py-2.5 px-4 bg-[#0f172a] hover:bg-indigo-900/30 border border-gray-600 hover:border-indigo-500 rounded-lg text-xs font-medium text-gray-300 hover:text-white transition flex items-center justify-center gap-2 group">
            <span class="group-hover:animate-bounce">💡</span> Bagaimana cara mendapatkan badges?
        </button>
    </div>
</div>
