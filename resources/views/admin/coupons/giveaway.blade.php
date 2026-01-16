<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            {{-- Flash Message --}}
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Berhasil!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100">
                <div class="p-8">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="p-3 bg-indigo-50 rounded-xl">
                            <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900">Kirim Giveaway Kupon</h2>
                            <p class="text-gray-500 text-sm">Kirim kupon diskon atau bebas pajak ke seluruh pengguna.</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.coupons.send') }}" method="POST" class="space-y-6">
                        @csrf

                        {{-- Nama Kupon --}}
                        <div>
                            <x-input-label for="name" :value="__('Nama Kupon')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" placeholder="Contoh: Flash Sale Admin, Spesial Tahun Baru" required />
                            <p class="text-xs text-gray-400 mt-1">Nama ini akan muncul di Inventaris user.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Tipe Kupon --}}
                            <div>
                                <x-input-label for="type" :value="__('Tipe Reward')" />
                                <select name="type" id="type" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" onchange="toggleValueInput()">
                                    <option value="discount_percent">Diskon Persen (%)</option>
                                    <option value="free_tax">Bebas Pajak (Free Tax)</option>
                                </select>
                            </div>

                            {{-- Nilai Kupon --}}
                            <div>
                                <x-input-label for="value" :value="__('Nilai (%)')" />
                                <x-text-input id="value" class="block mt-1 w-full" type="number" name="value" min="1" max="100" placeholder="10 - 100" required />
                            </div>
                        </div>

                        {{-- Pilihan Durasi --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="duration_type" :value="__('Jenis Durasi')" />
                                <select name="duration_type" id="duration_type" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" onchange="toggleDurationInput()">
                                    <option value="limited">Terbatas (Limited Time)</option>
                                    <option value="permanent">Selamanya (Permanent)</option>
                                </select>
                            </div>

                            <div id="days_input_container">
                                <x-input-label for="duration_days" :value="__('Masa Berlaku (Hari)')" />
                                <x-text-input id="duration_days" class="block mt-1 w-full" type="number" name="duration_days" value="7" min="1" required />
                                <p class="text-xs text-gray-400 mt-1">Berapa hari kupon aktif setelah diklaim.</p>
                            </div>
                        </div>

                        {{-- Pesan Inbox --}}
                        <div>
                            <x-input-label for="message_body" :value="__('Pesan Inbox')" />
                            <textarea id="message_body" name="message_body" rows="3" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required placeholder="Selamat! Anda mendapatkan kupon spesial dari Admin..."></textarea>
                        </div>

                        <div class="pt-4 border-t border-gray-100 flex justify-end">
                            <x-primary-button class="bg-indigo-600 hover:bg-indigo-700">
                                {{ __('Kirim ke Semua User') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleValueInput() {
            const type = document.getElementById('type').value;
            const valueInput = document.getElementById('value');

            if (type === 'free_tax') {
                valueInput.value = 100;
                valueInput.readOnly = true;
                valueInput.classList.add('bg-gray-100');
            } else {
                valueInput.value = '';
                valueInput.readOnly = false;
                valueInput.classList.remove('bg-gray-100');
            }
        }

        function toggleDurationInput() {
            const type = document.getElementById('duration_type').value;
            const container = document.getElementById('days_input_container');
            const input = document.getElementById('duration_days');

            if (type === 'permanent') {
                container.style.display = 'none'; // Sembunyikan input hari
                input.value = ''; // Kosongkan
                input.removeAttribute('required');
            } else {
                container.style.display = 'block'; // Tampilkan input hari
                input.setAttribute('required', 'required');
                if(!input.value) input.value = 7;
            }
        }
    </script>
</x-app-layout>
