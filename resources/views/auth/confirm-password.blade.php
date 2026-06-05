<x-guest-layout>

    <div class="max-w-md mx-auto w-full">

        <div class="flex items-center justify-between mb-6">
            <button onclick="history.back()"
                class="group inline-flex items-center gap-2 px-2.5 py-1.5 rounded-lg
                bg-white/10 hover:bg-white/20 border border-white/10
                text-[11px] font-medium text-white/80 hover:text-white
                transition-all duration-200 backdrop-blur
                active:scale-95 focus:outline-none focus:ring-2 focus:ring-indigo-500">

                <span
                    class="flex items-center justify-center w-6 h-6 rounded-md bg-white/10
                    group-hover:bg-white/20 transition-all duration-200 group-hover:-translate-x-0.5">
                    <i data-lucide="arrow-left" class="w-3 h-3"></i>
                </span>

                <span class="tracking-wide">Kembali</span>
            </button>

            <div class="text-[10px] text-gray-400 tracking-wider uppercase">Confirm</div>
        </div>

        <div class="text-center mb-8">
            <h2 class="text-2xl font-semibold text-white">Konfirmasi Password</h2>
            <p class="text-gray-400 text-sm mt-1">
                Masukkan password untuk melanjutkan
            </p>
        </div>

        <div class="mb-4 text-sm text-gray-400 text-center">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </div>

        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
            @csrf

            <div class="space-y-1">
                <label class="text-sm text-gray-300">Password</label>

                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                    </span>

                    <input id="password" type="password" name="password" required
                        class="w-full pl-10 pr-10 py-2.5 rounded-lg bg-gray-900/40 border border-gray-700 text-white text-sm focus:ring-2 focus:ring-indigo-500 transition">

                    <button type="button" onclick="togglePassword(this)"
                        class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-white">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                    </button>
                </div>

                <x-input-error :messages="$errors->get('password')" class="text-xs text-red-400" />
            </div>

            <button type="submit"
                class="w-full py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700
                active:scale-95 transition-all duration-150
                text-white text-sm font-semibold flex items-center justify-center gap-2">

                <i data-lucide="shield-check" class="w-4 h-4"></i>
                Konfirmasi
            </button>

        </form>

    </div>

    <script>
        function togglePassword(btn) {
            const input = btn.closest('div').querySelector('input');
            const icon = btn.querySelector('i');
            input.type = input.type === 'password' ? 'text' : 'password';
            icon.setAttribute('data-lucide', input.type === 'text' ? 'eye-off' : 'eye');
            lucide.createIcons();
        }

        lucide.createIcons();
    </script>

</x-guest-layout>
