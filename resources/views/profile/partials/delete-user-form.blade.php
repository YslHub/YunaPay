<section class="space-y-6">
    <header class="border-b border-red-900/50 pb-4">
        <h2 class="text-lg font-bold text-red-500">
            {{ __('Zona Bahaya') }}
        </h2>
        <p class="mt-1 text-sm text-gray-400">
            {{ __('Setelah akun dihapus, semua data (History Topup, Rank, Saldo) akan hilang permanen.') }}
        </p>
    </header>

    {{-- Tombol Trigger SweetAlert --}}
    <div class="flex items-center justify-between bg-red-900/10 p-4 rounded-lg border border-red-900/30">
        <span class="text-sm text-red-400 font-medium">Ingin menghapus akun Anda?</span>
        <button onclick="confirmDeleteAccount()" class="px-4 py-2 bg-red-600 hover:bg-red-500 text-white text-sm font-bold rounded-lg transition shadow-lg shadow-red-600/20">
            {{ __('Hapus Akun Saya') }}
        </button>
    </div>

    {{-- Hidden Form (Dipanggil via JS) --}}
    <form id="delete-account-form" method="post" action="{{ route('profile.destroy') }}" class="hidden">
        @csrf
        @method('delete')
        <input type="password" name="password" id="delete-password-input">
    </form>
</section>
