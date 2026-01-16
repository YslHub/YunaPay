<section>
    <header class="mb-6 border-b border-gray-700 pb-4">
        <h2 class="text-lg font-bold text-white">
            {{ __('Informasi Profil') }}
        </h2>
        <p class="mt-1 text-sm text-gray-400">
            {{ __("Perbarui foto profil, nama tampilan, dan bio Anda.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('patch')

        {{-- 1. AVATAR UPLOAD --}}
        <div class="flex items-center gap-6">
            <div class="relative group">
                <img id="avatar-preview-form"
                     src="{{ $user->avatar ? asset('storage/'.$user->avatar) : asset('IconNavigasi/AccountIconNone.png') }}"
                     class="w-20 h-20 rounded-2xl object-cover bg-[#0f172a] border-2 border-gray-600 group-hover:border-indigo-500 transition-colors"
                     alt="Avatar">

                {{-- Overlay Upload --}}
                <label for="avatar" class="absolute inset-0 flex items-center justify-center bg-black/60 rounded-2xl opacity-0 group-hover:opacity-100 cursor-pointer transition-all duration-200">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                </label>
                <input type="file" id="avatar" name="avatar" class="hidden" accept="image/*" onchange="previewImage(event)">
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-300">Foto Profil</p>
                <p class="text-xs text-gray-500 mb-2">Klik gambar untuk mengubah (Max 2MB).</p>
                <label for="avatar" class="text-xs text-indigo-400 hover:text-indigo-300 cursor-pointer font-bold uppercase tracking-wide">
                    Upload Baru
                </label>
                <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6">
            {{-- 2. NAMA --}}
            <div>
                <x-input-label for="name" :value="__('Nama Lengkap')" class="text-gray-400" />
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                    class="mt-1 block w-full bg-[#0f172a] border border-gray-600 text-white rounded-lg focus:ring-indigo-500 focus:border-indigo-500 p-2.5 transition" />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            {{-- 3. EMAIL --}}
            <div>
                <x-input-label for="email" :value="__('Email Address')" class="text-gray-400" />
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="mt-1 block w-full bg-[#0f172a] border border-gray-600 text-white rounded-lg focus:ring-indigo-500 focus:border-indigo-500 p-2.5 transition" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-2 text-xs text-yellow-500">
                        {{ __('Email belum diverifikasi.') }}
                        <button form="send-verification" class="underline hover:text-yellow-400 font-bold">
                            {{ __('Kirim Ulang Verifikasi.') }}
                        </button>
                    </div>
                @endif
            </div>

            {{-- 4. BIO --}}
            <div>
                <x-input-label for="bio" :value="__('Bio / Tentang Saya')" class="text-gray-400" />
                <textarea id="bio" name="bio" rows="4" placeholder="Tulis deskripsi singkat tentang profil Anda..."
                    class="mt-1 block w-full bg-[#0f172a] border border-gray-600 text-white rounded-lg focus:ring-indigo-500 focus:border-indigo-500 p-2.5 transition resize-none">{{ old('bio', $user->bio) }}</textarea>
                <p class="text-xs text-gray-500 mt-1 text-right">Maksimal 500 karakter.</p>
                <x-input-error class="mt-2" :messages="$errors->get('bio')" />
            </div>
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-gray-700">
            <button type="submit" class="px-6 py-2.5 bg-orange-600 hover:bg-yellow-700 text-white font-bold rounded-lg shadow-lg shadow-yellow-500/30 transition-all transform hover:-translate-y-0.5">
                {{ __('Simpan Perubahan') }}
            </button>
        </div>
    </form>
</section>
<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            const output = document.getElementById('avatar-preview-form');
            output.src = reader.result;
        };
        if(event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
