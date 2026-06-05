<section class="space-y-6">

    <header class="flex items-start gap-4">
        <div class="p-3 bg-red-100 rounded-xl">
            <i data-lucide="alert-triangle" class="w-6 h-6 text-red-600"></i>
        </div>

        <div>
            <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                Hapus Akun
            </h2>

            <p class="mt-1 text-sm leading-relaxed text-gray-600">
                Semua data inventaris, riwayat peminjaman, dan aktivitas akan dihapus permanen.
                Pastikan kamu sudah menyimpan data penting sebelum melanjutkan.
            </p>
        </div>
    </header>

    <div class="flex items-center justify-between p-4 border rounded-xl bg-red-50 border-red-200">
        <div class="flex items-center gap-2 text-sm text-red-700">
            <i data-lucide="shield-alert" class="w-4 h-4"></i>
            Aksi ini tidak bisa dibatalkan
        </div>

        <button
            x-data
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="inline-flex items-center gap-2 px-4 py-2 text-sm text-white transition bg-red-600 rounded-lg hover:bg-red-700"
        >
            <i data-lucide="trash-2" class="w-4 h-4"></i>
            Hapus Akun
        </button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 space-y-6" id="deleteForm">
            @csrf
            @method('delete')

            <div class="flex items-center gap-3">
                <div class="p-3 bg-red-100 rounded-xl">
                    <i data-lucide="alert-octagon" class="w-6 h-6 text-red-600"></i>
                </div>

                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        Konfirmasi Hapus Akun
                    </h2>
                    <p class="text-sm text-gray-500">
                        Tindakan ini permanen dan tidak dapat dikembalikan
                    </p>
                </div>
            </div>

            <div class="p-4 text-sm text-red-700 border rounded-xl bg-red-50 border-red-200">
                Semua data termasuk:
                <ul class="mt-2 space-y-1 list-disc list-inside">
                    <li>Data barang</li>
                    <li>Riwayat peminjaman</li>
                    <li>Aktivitas akun</li>
                </ul>
                akan dihapus secara permanen.
            </div>

            <div>
                <x-input-label for="password" value="Password" class="text-gray-700" />

                <div class="relative mt-2">
                    <i data-lucide="lock" class="absolute w-4 h-4 text-gray-400 left-3 top-3"></i>

                    <x-text-input
                        id="password"
                        name="password"
                        type="password"
                        class="block w-full pl-10 pr-10 border-gray-300 rounded-lg focus:ring-[#2e236c] focus:border-[#2e236c]"
                        placeholder="Masukkan password"
                    />

                    <button
                        type="button"
                        id="togglePassword"
                        class="absolute text-gray-400 right-3 top-3"
                    >
                        <i data-lucide="eye"></i>
                    </button>
                </div>

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="flex justify-end gap-3">
                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300"
                >
                    <i data-lucide="x"></i>
                    Batal
                </button>

                <button
                    type="submit"
                    id="deleteBtn"
                    disabled
                    class="flex items-center gap-2 px-4 py-2 text-sm text-white bg-gray-400 rounded-lg cursor-not-allowed"
                >
                    <i data-lucide="trash"></i>
                    Hapus Permanen
                </button>
            </div>

        </form>
    </x-modal>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('password');
            const btn = document.getElementById('deleteBtn');
            const form = document.getElementById('deleteForm');
            const toggle = document.getElementById('togglePassword');

            const updateState = () => {
                const active = input.value.length > 0;

                btn.disabled = !active;
                btn.classList.toggle('bg-gray-400', !active);
                btn.classList.toggle('cursor-not-allowed', !active);
                btn.classList.toggle('bg-red-600', active);
                btn.classList.toggle('hover:bg-red-700', active);
            };

            const togglePassword = () => {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';

                const icon = toggle.querySelector('i');
                icon.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');

                lucide.createIcons();
            };

            input.addEventListener('input', updateState);
            toggle.addEventListener('click', togglePassword);

            document.addEventListener('open-modal', e => {
                if (e.detail === 'confirm-user-deletion') {
                    setTimeout(() => input.focus(), 200);
                }
            });

            form.addEventListener('submit', () => {
                btn.innerHTML = `<i data-lucide="loader" class="animate-spin"></i> Menghapus...`;
                btn.disabled = true;
                lucide.createIcons();
            });
        });
    </script>

</section>
