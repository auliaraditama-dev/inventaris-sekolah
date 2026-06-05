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

            <div class="text-[10px] text-gray-400 tracking-wider uppercase">Login</div>
        </div>

        <div class="text-center mb-8">
            <h2 class="text-2xl font-semibold text-white">Masuk ke Akun</h2>
            <p class="text-gray-400 text-sm mt-1">Silakan login untuk melanjutkan</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5" onsubmit="handleSubmit()">
            @csrf

            <div class="space-y-1">
                <label class="text-sm text-gray-300">Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </span>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        oninput="validateInput(this)"
                        class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-gray-900/40 border border-gray-700 text-white text-sm
                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 placeholder-gray-500 transition"
                        placeholder="Masukkan email">
                </div>
                <p class="text-xs text-red-400 hidden"></p>
                <x-input-error :messages="$errors->get('email')" class="text-xs text-red-400" />
            </div>

            <div class="space-y-1">
                <label class="text-sm text-gray-300">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                    </span>
                    <input type="password" name="password" required minlength="6" oninput="validateInput(this)"
                        class="w-full pl-10 pr-10 py-2.5 rounded-lg bg-gray-900/40 border border-gray-700 text-white text-sm
                        focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 placeholder-gray-500 transition"
                        placeholder="Masukkan password">
                    <button type="button" onclick="togglePassword(this)"
                        class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-white">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                    </button>
                </div>
                <p class="text-xs text-red-400 hidden"></p>
                <x-input-error :messages="$errors->get('password')" class="text-xs text-red-400" />
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 text-gray-300">
                    <input type="checkbox" name="remember"
                        class="rounded border-gray-600 bg-gray-800 focus:ring-indigo-500">
                    Remember me
                </label>

                <a href="{{ route('password.request') }}" class="text-indigo-400 hover:underline">
                    Forgot?
                </a>
            </div>

            <button type="submit" id="loginBtn"
                class="w-full py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700
                active:scale-95 transition-all duration-150
                text-white text-sm font-semibold flex items-center justify-center gap-2">

                <span id="btnText" class="flex items-center gap-2">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    Login
                </span>

                <svg id="btnLoading" class="animate-spin w-4 h-4 hidden" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" stroke="white" stroke-width="4" fill="none"
                        stroke-linecap="round" />
                </svg>
            </button>

        </form>

        {{-- <div class="flex items-center my-8">
            <div class="flex-1 h-px bg-gray-700"></div>
            <span class="px-3 text-xs text-gray-500">ATAU</span>
            <div class="flex-1 h-px bg-gray-700"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <button
                class="py-2 rounded-lg bg-white/10 hover:bg-white/20 transition flex items-center justify-center gap-2 text-xs">
                <i data-lucide="chrome" class="w-4 h-4"></i> Google
            </button>
            <button
                class="py-2 rounded-lg bg-white/10 hover:bg-white/20 transition flex items-center justify-center gap-2 text-xs">
                <i data-lucide="github" class="w-4 h-4"></i> GitHub
            </button>
        </div> --}}

        <p class="text-center text-xs text-gray-400 mt-8">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-indigo-400 hover:underline">
                Daftar sekarang
            </a>
        </p>

        <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-white">
            <div class="p-2.5 bg-white/5 rounded-lg flex items-center gap-2">
                <i data-lucide="smartphone" class="w-4 h-4"></i> Responsive
            </div>
            <div class="p-2.5 bg-white/5 rounded-lg flex items-center gap-2">
                <i data-lucide="sparkles" class="w-4 h-4"></i> Modern UI
            </div>
            <div class="p-2.5 bg-white/5 rounded-lg flex items-center gap-2">
                <i data-lucide="lock" class="w-4 h-4"></i> Secure
            </div>
            <div class="p-2.5 bg-white/5 rounded-lg flex items-center gap-2">
                <i data-lucide="zap" class="w-4 h-4"></i> Fast
            </div>
        </div>

    </div>

    <script>
        const togglePassword = btn => {
            const input = btn.closest('div').querySelector('input')
            const icon = btn.querySelector('i')
            input.type = input.type === 'password' ? 'text' : 'password'
            icon.setAttribute('data-lucide', input.type === 'text' ? 'eye-off' : 'eye')
            lucide.createIcons()
        }

        const handleSubmit = () => {
            const btn = document.getElementById('loginBtn')
            document.getElementById('btnText').classList.add('hidden')
            document.getElementById('btnLoading').classList.remove('hidden')
            btn.disabled = true
        }

        const validateInput = input => {
            const errorText = input.closest('.space-y-1').querySelector('p')
            if (!input.checkValidity()) {
                errorText.classList.remove('hidden')
                errorText.textContent = input.validationMessage
                input.classList.add('border-red-500')
            } else {
                errorText.classList.add('hidden')
                input.classList.remove('border-red-500')
            }
        }
    </script>

</x-guest-layout>
