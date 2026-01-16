@props(['users', 'title', 'icon', 'valueField', 'formatMoney' => false])

<div class="card-3d-wrapper relative h-full group shine-overflow rounded-[2.5rem]">

    <div class="absolute inset-0 bg-gradient-to-br from-[#1e1e2d]/90 to-[#151521]/95 backdrop-blur-xl border border-white/10 rounded-[2.5rem] shadow-2xl"></div>

    <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-transparent via-[#7289da] to-transparent opacity-50 group-hover:opacity-100 group-hover:h-[2px] group-hover:blur-[2px] transition-all duration-500"></div>

    <div class="shine-effect absolute inset-0 rounded-[2.5rem] pointer-events-none z-50"></div>

    <div class="relative z-10 p-6 flex flex-col h-full font-sans">

        <div class="pop-out-header flex items-center gap-4 mb-8">
            <div class="relative">
                <div class="absolute inset-0 bg-[#7289da] blur-lg opacity-20 rounded-full group-hover:opacity-40 transition"></div>
                <img src="{{ asset($icon) }}" alt="Icon" class="relative w-12 h-12 object-contain drop-shadow-[0_5px_15px_rgba(0,0,0,0.5)] transform group-hover:scale-110 transition duration-300">
            </div>
            <div class="flex flex-col">
                <h3 class="text-xl font-black text-white tracking-wide uppercase leading-none drop-shadow-md group-hover:text-[#7289da] transition-colors">{{ $title }}</h3>
                <span class="text-[10px] text-gray-400 font-bold tracking-[0.2em] uppercase mt-1">Top 10 Champions</span>
            </div>
        </div>

        @if($users->isEmpty())
            <div class="flex-1 flex flex-col items-center justify-center text-center opacity-40 min-h-[250px] pop-out-content">
                <img src="{{ asset('IconNavigasi/dashboard.png') }}" class="w-16 h-16 mb-4 grayscale opacity-50">
                <p class="text-gray-500 text-xs font-bold uppercase tracking-widest">No Data Available</p>
            </div>
        @else
            <div class="pop-out-content flex items-end justify-center gap-3 mb-8 min-h-[230px]">

                {{-- JUARA 2 --}}
                <div class="w-1/3 flex flex-col items-center relative -mb-4 group/rank2">
                    @if(isset($users[1]))
                        <div class="relative mb-2 transition-transform duration-300 group-hover/rank2:-translate-y-2">
                            <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-[#2b2d31] text-gray-300 text-[10px] font-bold px-2.5 py-0.5 rounded-full border border-gray-500 shadow-lg z-20">#2</div>

                            {{-- LINK AVATAR --}}
                            <a href="{{ route('profile.show', ['username' => $users[1]->name]) }}" wire:navigate class="block relative w-14 h-14 p-[2px] rounded-full bg-gradient-to-tr from-gray-300 via-gray-500 to-gray-300 shadow-[0_0_15px_rgba(192,192,192,0.3)] hover:scale-105 transition">
                                <img src="{{ $users[1]->avatar ? asset('storage/'.$users[1]->avatar) : asset('IconNavigasi/AccountIconNone.png') }}"
                                     class="w-full h-full rounded-full object-cover aspect-square bg-[#1e1e2d]"
                                     onerror="this.onerror=null;this.src='{{ asset('IconNavigasi/AccountIconNone.png') }}';">
                            </a>

                            <img src="{{ asset('ranks/'.str_replace(' ', '', ucfirst($users[1]->rank_name ?? 'Bronze')).'.png') }}"
                                 class="absolute -bottom-1 -right-1 w-6 h-6 drop-shadow-lg z-30 transform group-hover/rank2:scale-110 transition"
                                 onerror="this.src='{{ asset('ranks/Bronze.png') }}'">
                        </div>
                        <div class="text-center">
                            {{-- LINK NAMA --}}
                            <a href="{{ route('profile.show', ['username' => $users[1]->name]) }}" wire:navigate class="block text-[10px] text-gray-300 font-bold truncate w-20 mx-auto bg-black/20 rounded-full px-2 py-0.5 backdrop-blur-sm hover:text-white hover:bg-[#7289da] transition">
                                {{ $users[1]->name }}
                            </a>
                            <p class="text-[9px] text-[#C0C0C0] font-bold mt-1 tracking-wider">
                                {{ $formatMoney ? 'Rp '.number_format($users[1]->$valueField, 0, ',', '.') : number_format($users[1]->$valueField) }}
                            </p>
                        </div>
                    @endif
                </div>

                {{-- JUARA 1 (FLOATING) --}}
                <div class="w-1/3 flex flex-col items-center relative z-20 animate-float-3d">
                    @if(isset($users[0]))
                        <div class="relative mb-3 transition-transform duration-300 hover:scale-105">
                            <div class="absolute -top-10 left-1/2 -translate-x-1/2 text-4xl animate-bounce drop-shadow-[0_0_20px_rgba(255,215,0,0.6)]">👑</div>

                            {{-- LINK AVATAR --}}
                            <a href="{{ route('profile.show', ['username' => $users[0]->name]) }}" wire:navigate class="block relative w-20 h-20 p-[3px] rounded-full bg-gradient-to-b from-[#FFD700] via-[#FDB931] to-[#FFD700] shadow-[0_0_30px_rgba(255,215,0,0.5)]">
                                <div class="absolute inset-0 rounded-full bg-[#FFD700] blur-md opacity-40 animate-pulse"></div>
                                <img src="{{ $users[0]->avatar ? asset('storage/'.$users[0]->avatar) : asset('IconNavigasi/AccountIconNone.png') }}"
                                     class="relative w-full h-full rounded-full object-cover aspect-square bg-[#1e1e2d] border-2 border-[#1e1e2d]"
                                     onerror="this.onerror=null;this.src='{{ asset('IconNavigasi/AccountIconNone.png') }}';">
                            </a>

                            <img src="{{ asset('ranks/'.str_replace(' ', '', ucfirst($users[0]->rank_name ?? 'Bronze')).'.png') }}"
                                 class="absolute -bottom-2 -right-2 w-8 h-8 drop-shadow-[0_4px_8px_rgba(0,0,0,0.8)] z-30"
                                 onerror="this.src='{{ asset('ranks/Bronze.png') }}'">
                        </div>
                        <div class="text-center relative">
                            <div class="absolute inset-0 bg-[#FFD700] blur-xl opacity-20"></div>
                            {{-- LINK NAMA --}}
                            <a href="{{ route('profile.show', ['username' => $users[0]->name]) }}" wire:navigate class="block relative text-xs text-white font-black truncate w-24 mx-auto text-shimmer bg-gradient-to-r from-white via-[#FDB931] to-white bg-clip-text text-transparent hover:scale-105 transition">
                                {{ $users[0]->name }}
                            </a>
                            <p class="relative text-[10px] text-[#FFD700] font-bold mt-1 bg-[#FFD700]/10 px-3 py-0.5 rounded-full border border-[#FFD700]/30 inline-block shadow-[0_0_15px_rgba(255,215,0,0.2)]">
                                {{ $formatMoney ? 'Rp '.number_format($users[0]->$valueField, 0, ',', '.') : number_format($users[0]->$valueField) }}
                            </p>
                        </div>
                    @endif
                </div>

                {{-- JUARA 3 --}}
                <div class="w-1/3 flex flex-col items-center relative -mb-4 group/rank3">
                    @if(isset($users[2]))
                        <div class="relative mb-2 transition-transform duration-300 group-hover/rank3:-translate-y-2">
                            <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-[#2b2d31] text-[#CD7F32] text-[10px] font-bold px-2.5 py-0.5 rounded-full border border-[#CD7F32] shadow-lg z-20">#3</div>

                            {{-- LINK AVATAR --}}
                            <a href="{{ route('profile.show', ['username' => $users[2]->name]) }}" wire:navigate class="block relative w-14 h-14 p-[2px] rounded-full bg-gradient-to-tr from-[#8B4513] via-[#CD7F32] to-[#8B4513] shadow-[0_0_15px_rgba(205,127,50,0.3)] hover:scale-105 transition">
                                <img src="{{ $users[2]->avatar ? asset('storage/'.$users[2]->avatar) : asset('IconNavigasi/AccountIconNone.png') }}"
                                     class="w-full h-full rounded-full object-cover aspect-square bg-[#1e1e2d]"
                                     onerror="this.onerror=null;this.src='{{ asset('IconNavigasi/AccountIconNone.png') }}';">
                            </a>

                            <img src="{{ asset('ranks/'.str_replace(' ', '', ucfirst($users[2]->rank_name ?? 'Bronze')).'.png') }}"
                                 class="absolute -bottom-1 -right-1 w-6 h-6 drop-shadow-lg z-30 transform group-hover/rank3:scale-110 transition"
                                 onerror="this.src='{{ asset('ranks/Bronze.png') }}'">
                        </div>
                        <div class="text-center">
                            {{-- LINK NAMA --}}
                            <a href="{{ route('profile.show', ['username' => $users[2]->name]) }}" wire:navigate class="block text-[10px] text-gray-300 font-bold truncate w-20 mx-auto bg-black/20 rounded-full px-2 py-0.5 backdrop-blur-sm hover:text-white hover:bg-[#7289da] transition">
                                {{ $users[2]->name }}
                            </a>
                            <p class="text-[9px] text-[#CD7F32] font-bold mt-1 tracking-wider">
                                {{ $formatMoney ? 'Rp '.number_format($users[2]->$valueField, 0, ',', '.') : number_format($users[2]->$valueField) }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="pop-out-content grid grid-cols-12 px-4 py-2 text-[9px] font-bold text-gray-500 uppercase tracking-widest border-b border-white/5 mb-2">
                <div class="col-span-2 text-center">#</div>
                <div class="col-span-6 text-left pl-2">Player</div>
                <div class="col-span-4 text-right">Score</div>
            </div>

            <div class="pop-out-content flex-1 overflow-y-auto custom-scrollbar pr-1 space-y-1 relative z-10 max-h-[180px]">
                @foreach($users->skip(3) as $index => $user)
                    <div class="grid grid-cols-12 items-center p-2.5 rounded-xl bg-white/5 hover:bg-white/10 hover:shadow-[0_5px_15px_rgba(0,0,0,0.3)] hover:-translate-y-0.5 transition-all duration-300 group/list border border-transparent hover:border-white/10 cursor-default">
                        <div class="col-span-2 text-center text-[10px] font-bold text-gray-500 group-hover/list:text-white transition-colors">
                            {{ $loop->iteration + 3 }}
                        </div>
                        <div class="col-span-6 flex items-center gap-3 pl-2">
                            {{-- LINK AVATAR LIST --}}
                            <a href="{{ route('profile.show', ['username' => $user->name]) }}" wire:navigate class="relative w-7 h-7 shrink-0 block hover:scale-110 transition">
                                <img src="{{ $user->avatar ? asset('storage/'.$user->avatar) : asset('IconNavigasi/AccountIconNone.png') }}"
                                     class="w-full h-full rounded-full object-cover aspect-square border border-white/10 group-hover/list:border-[#7289da] transition-colors"
                                     onerror="this.onerror=null;this.src='{{ asset('IconNavigasi/AccountIconNone.png') }}';">
                                <img src="{{ asset('ranks/'.str_replace(' ', '', ucfirst($user->rank_name ?? 'Bronze')).'.png') }}"
                                     class="absolute -bottom-1 -right-1 w-3.5 h-3.5 drop-shadow-md"
                                     onerror="this.src='{{ asset('ranks/Bronze.png') }}'">
                            </a>
                            {{-- LINK NAMA LIST --}}
                            <a href="{{ route('profile.show', ['username' => $user->name]) }}" wire:navigate class="text-[10px] font-medium text-gray-300 truncate group-hover/list:text-white transition-colors hover:underline">
                                {{ $user->name }}
                            </a>
                        </div>
                        <div class="col-span-4 text-right text-[9px] font-bold text-[#7289da] truncate group-hover/list:text-[#00b0f4] group-hover/list:drop-shadow-[0_0_5px_rgba(0,176,244,0.5)] transition-all">
                            {{ $formatMoney ? 'Rp '.number_format($user->$valueField, 0, ',', '.') : number_format($user->$valueField) }}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
