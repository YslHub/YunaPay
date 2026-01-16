<section>
    <header class="mb-6 border-b border-gray-700 pb-4">
        <h2 class="text-lg font-bold text-white">
            {{ __('Keamanan Akun') }}
        </h2>
        <p class="mt-1 text-sm text-gray-400">
            {{ __('Pastikan akun Anda aman dengan menggunakan kata sandi yang kuat.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="current_password" :value="__('Kata Sandi Saat Ini')" class="text-gray-100" />
            <input type="password" id="current_password" name="current_password" autocomplete="current-password"
                class="mt-1 block w-full bg-[#0f172a] border border-gray-600 text-white rounded-lg focus:ring-indigo-500 focus:border-indigo-500 p-2.5 transition" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Kata Sandi Baru')" class="text-gray-100" />
            <input type="password" id="password" name="password" autocomplete="new-password"
                class="mt-1 block w-full bg-[#0f172a] border border-gray-600 text-white rounded-lg focus:ring-indigo-500 focus:border-indigo-500 p-2.5 transition" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Kata Sandi')" class="text-gray-100" />
            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                class="mt-1 block w-full bg-[#0f172a] border border-gray-600 text-white rounded-lg focus:ring-indigo-500 focus:border-indigo-500 p-2.5 transition" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-gray-700">
            <button type="submit" class="px-6 py-2.5 bg-gray-700 hover:bg-gray-600 text-white font-bold rounded-lg transition-all">
                {{ __('Update Password') }}
            </button>
        </div>
    </form>
</section>
