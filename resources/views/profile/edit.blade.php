<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            {{-- PERBAIKAN: Link langsung ke 'home' (Welcome Blade) dan pakai wire:navigate agar musik ON --}}
            <a href="{{ route('home') }}" wire:navigate class="group flex items-center gap-2 px-4 py-2 bg-gray-800 hover:bg-gray-700 border border-gray-600 rounded-lg text-white transition-all shadow-lg hover:shadow-indigo-500/20" title="Kembali ke Halaman Depan">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span class="text-sm font-semibold">Kembali</span>
            </a>
            <h2 class="font-bold text-xl text-white leading-tight flex items-center gap-2">
                <span class="text-orange-400"> EDIT PROFILE</span> {{ __('Pengaturan Akun') }}
            </h2>
        </div>
    </x-slot>

    {{-- Wrapper Utama --}}
    <div x-data>

    {{-- Main Container --}}
    <div class="py-12 bg-[#f5f5f5] min-h-screen text-gray-200">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- KOLOM KIRI: Profil, Rank, Badges --}}
                <div class="lg:col-span-1 space-y-6">

                    {{-- 1. KARTU PROFIL --}}
                    <div class="bg-[#1e293b] rounded-2xl shadow-xl border border-gray-700 overflow-hidden relative">
                        <div class="h-28 bg-gradient-to-r from-orange-600 to-yellow-600"></div>
                        <div class="px-6 pb-6 relative text-center">
                            <div class="relative -mt-16 inline-block">
                                <img id="sidebar-avatar" src="{{ $user->avatar ? asset('storage/'.$user->avatar) : asset('IconNavigasi/AccountIconNone.png') }}" class="w-32 h-32 rounded-full object-cover border-4 border-[#1e293b] bg-[#1e293b] shadow-2xl" alt="Profile">
                            </div>
                            <div class="mt-4">
                                <h3 class="text-xl font-bold text-white tracking-wide">{{ $user->name }}</h3>
                                <p class="text-sm text-gray-400 font-medium">{{ $user->email }}</p>
                            </div>
                            <div class="mt-6 pt-6 border-t border-gray-700 text-left">
                                <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Bio</h4>
                                <p class="text-sm text-gray-300 leading-relaxed italic">"{{ $user->bio ?: 'Belum ada deskripsi profil.' }}"</p>
                            </div>
                            <div class="mt-6">
                                {{-- Tombol Lihat Profil Publik --}}
                                <a href="{{ Route::has('profile.show') ? route('profile.show', ['username' => $user->name]) : '#' }}" wire:navigate class="flex items-center justify-center gap-2 w-full py-2.5 bg-orange-600 hover:bg-yellow-500 text-white rounded-lg font-semibold transition shadow-lg shadow-orange-500/20 group">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    Lihat Profil
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- 2. RANK SECTION (PARTIAL) --}}
                    @include('profile.partials.rank-section')

                    {{-- 3. BADGES SECTION (PARTIAL) --}}
                    @include('profile.partials.badges-section')
                </div>

                {{-- KOLOM KANAN: Form Edit --}}
                <div class="lg:col-span-2 space-y-8">
                    {{-- Edit Profile Info --}}
                    <div class="p-6 sm:p-8 bg-[#1e293b] rounded-2xl shadow-xl border border-gray-700">
                        @include('profile.partials.update-profile-information-form')
                    </div>

                    {{-- Informasi Toko --}}
                    @if($user->shop)
                    <div class="p-6 sm:p-8 bg-[#1e293b] rounded-2xl shadow-xl border border-gray-700">
                        <section>
                            <header class="mb-6 border-b border-gray-700 pb-4">
                                <h2 class="text-lg font-bold text-white">{{ __('Informasi Toko') }}</h2>
                                <p class="mt-1 text-sm text-gray-400">{{ __("Update nama toko dan deskripsi toko Anda.") }}</p>
                            </header>
                            <form method="post" action="{{ route('profile.shop.update') }}" class="space-y-6">
                                @csrf @method('patch')
                                <div>
                                    <x-input-label for="shop_name" :value="__('Nama Toko')" class="text-gray-400" />
                                    <input type="text" id="shop_name" name="shop_name" value="{{ old('shop_name', $user->shop->name ?? '') }}" required class="mt-1 block w-full bg-[#0f172a] border border-gray-600 text-white rounded-lg focus:ring-indigo-500 focus:border-indigo-500 p-2.5 transition" />
                                    <x-input-error class="mt-2" :messages="$errors->get('shop_name')" />
                                </div>
                                <div>
                                    <x-input-label for="shop_description" :value="__('Deskripsi Toko')" class="text-gray-400" />
                                    <textarea id="shop_description" name="shop_description" rows="4" class="mt-1 block w-full bg-[#0f172a] border border-gray-600 text-white rounded-lg focus:ring-indigo-500 focus:border-indigo-500 p-2.5 transition resize-none">{{ old('shop_description', $user->shop->description ?? '') }}</textarea>
                                    <x-input-error class="mt-2" :messages="$errors->get('shop_description')" />
                                </div>
                                <div class="flex items-center gap-4 pt-4 border-t border-gray-700">
                                    <button type="submit" class="px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg shadow-lg shadow-green-500/30 transition-all transform hover:-translate-y-0.5">{{ __('Simpan Toko') }}</button>
                                </div>
                            </form>
                        </section>
                    </div>
                    @endif

                    {{-- Update Password --}}
                    <div class="p-6 sm:p-8 bg-[#1e293b] rounded-2xl shadow-xl border border-gray-700">
                        @include('profile.partials.update-password-form')
                    </div>

                    {{-- Delete Account --}}
                    <div class="p-6 sm:p-8 bg-[#1e293b] rounded-2xl shadow-xl border border-red-900/50">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const outputForm = document.getElementById('avatar-preview-form');
                const outputSidebar = document.getElementById('sidebar-avatar');
                if(outputForm) outputForm.src = reader.result;
                if(outputSidebar) outputSidebar.src = reader.result;
            }
            if(event.target.files[0]){
                reader.readAsDataURL(event.target.files[0]);
            }
        }

        function showBadgeGuide() {
            const badges = [
                { img: 'badges/trusted.png', name: 'Trusted', desc: 'Seller: Harus mendapatkan 1000 produk terjual.' },
                { img: 'badges/prof.png', name: 'Professional', desc: 'Seller: Harus mendapatkan 500 produk terjual.' },
                { img: 'badges/super.png', name: 'SuperStars', desc: 'Seller: Mendapatkan total 5000 bintang review.' },
                { img: 'badges/game.png', name: 'Gamecoholic', desc: 'Semua User: Menghabiskan uang Rp 1 Juta.' },
                { img: 'badges/OG.png', name: 'OG User', desc: 'Semua User: Akun lama sudah aktif selama 1 tahun.' },
                { img: 'badges/money.png', name: 'Spender', desc: 'Semua User: Menghabiskan uang Rp 100 Ribu.' },
                { img: 'badges/ruler.png', name: 'The Ruler', desc: '<span class="text-red-400 font-bold">Eksklusif untuk Admin & Moderator.</span>' }
            ];

            let htmlContent = '<div class="flex flex-col gap-3 text-left max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">';
            badges.forEach(badge => {
                htmlContent += `
                    <div class="flex items-center gap-3 p-3 bg-[#0f172a] rounded-lg border border-gray-700 hover:border-indigo-500 transition">
                        <img src="/${badge.img}" class="w-12 h-12 object-contain">
                        <div>
                            <h4 class="text-indigo-400 font-bold text-sm">${badge.name} Badge</h4>
                            <p class="text-gray-400 text-xs leading-relaxed">${badge.desc}</p>
                        </div>
                    </div>`;
            });
            htmlContent += '</div>';

            Swal.fire({
                title: 'Panduan Mendapatkan Badges',
                html: htmlContent,
                icon: 'info',
                background: '#1e293b',
                color: '#fff',
                showConfirmButton: true,
                confirmButtonColor: '#4f46e5',
                confirmButtonText: 'Siap Berburu!',
                width: '600px',
                customClass: { popup: 'border border-gray-700 shadow-2xl rounded-2xl' }
            });
        }

        @if (session('status') === 'profile-updated' || session('status') === 'password-updated')
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Disimpan!',
                text: 'Perubahan profil telah diterapkan.',
                toast: true,
                position: 'bottom-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#1e293b',
                color: '#fff'
            });
        @endif

        function confirmDeleteAccount() {
            Swal.fire({
                title: 'Hapus Akun Permanen?',
                text: "Tindakan ini tidak dapat dibatalkan. Semua data akan hilang.",
                icon: 'warning',
                background: '#1e293b',
                color: '#fff',
                input: 'password',
                inputPlaceholder: 'Masukkan password Anda',
                inputAttributes: {
                    autocapitalize: 'off',
                    style: 'background-color: #0f172a; color: white; border: 1px solid #334155;'
                },
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                confirmButtonColor: '#ef4444',
                cancelButtonText: 'Batal',
                cancelButtonColor: '#64748b',
                preConfirm: (password) => {
                    if (!password) { Swal.showValidationMessage('Password wajib diisi!') }
                    else {
                        document.getElementById('delete-password-input').value = password;
                        document.getElementById('delete-account-form').submit();
                    }
                }
            });
        }

        @if ($errors->userDeletion->isNotEmpty())
            Swal.fire({ icon: 'error', title: 'Gagal', text: '{{ $errors->userDeletion->first('password') }}', background: '#1e293b', color: '#fff' });
        @endif
    </script>
    </div>
</x-app-layout>
