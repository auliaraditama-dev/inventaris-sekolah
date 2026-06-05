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

            <div class="text-[10px] text-gray-400 tracking-wider uppercase">Reset</div>
        </div>

        <div class="text-center mb-8">
            <h2 class="text-2xl font-semibold text-white">Reset Password</h2>
            <p class="text-gray-400 text-sm mt-1">
                Masukkan email untuk menerima link reset password
            </p>
        </div>

        <x-auth-session-status class="mb-4 text-green-400 text-sm" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf

            <div class="space-y-1">
                <label class="text-sm text-gray-300">Email</label>

                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </span>

                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-gray-900/40 border border-gray-700 text-white text-sm focus:ring-2 focus:ring-indigo-500 transition">
                </div>

                <x-input-error :messages="$errors->get('email')" class="text-xs text-red-400" />
            </div>

            <button type="submit"
                class="w-full py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700
                active:scale-95 transition-all duration-150
                text-white text-sm font-semibold flex items-center justify-center gap-2">

                <i data-lucide="send" class="w-4 h-4"></i>
                Kirim Link Reset
            </button>

        </form>

        <p class="text-center text-xs text-gray-400 mt-8">
            Sudah ingat password?
            <a href="{{ route('login') }}" class="text-indigo-400 hover:underline">
                Login
            </a>
        </p>

    </div>

    <script>
        lucide.createIcons();
    </script>

</x-guest-layout>
