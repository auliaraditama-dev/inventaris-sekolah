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

            <div class="text-[10px] text-gray-400 tracking-wider uppercase">Register</div>
        </div>

        <div class="text-center mb-8">
            <h2 class="text-2xl font-semibold text-white">Buat Akun</h2>
            <p class="text-gray-400 text-sm mt-1">Silakan daftar untuk melanjutkan</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5" onsubmit="handleSubmit()">
            @csrf

            <div class="space-y-1">
                <label class="text-sm text-gray-300">Nama</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </span>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                        oninput="validateInput(this)"
                        class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-gray-900/40 border border-gray-700 text-white text-sm focus:ring-2 focus:ring-indigo-500 transition">
                </div>
                <p class="text-xs text-red-400 hidden"></p>
                <x-input-error :messages="$errors->get('name')" class="text-xs text-red-400" />
            </div>

            <div class="space-y-1">
                <label class="text-sm text-gray-300">Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </span>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        oninput="validateInput(this)"
                        class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-gray-900/40 border border-gray-700 text-white text-sm focus:ring-2 focus:ring-indigo-500 transition">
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
                    <input id="password" type="password" name="password" required minlength="6"
                        oninput="validateInput(this); checkStrength(this); updateButtonState()"
                        class="w-full pl-10 pr-10 py-2.5 rounded-lg bg-gray-900/40 border border-gray-700 text-white text-sm focus:ring-2 focus:ring-indigo-500 transition">
                    <button type="button" onclick="togglePassword(this)"
                        class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-white">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                    </button>
                </div>

                <div class="h-1 w-full bg-gray-700 rounded mt-2 overflow-hidden">
                    <div id="strengthBar" class="h-full w-0 transition-all duration-300"></div>
                </div>

                <p id="strengthText" class="text-[11px] mt-1 text-gray-400"></p>

                <p class="text-xs text-red-400 hidden"></p>
                <x-input-error :messages="$errors->get('password')" class="text-xs text-red-400" />
            </div>

            <div class="space-y-1">
                <label class="text-sm text-gray-300">Konfirmasi Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                    </span>
                    <input id="confirmPassword" type="password" name="password_confirmation" required
                        oninput="validateInput(this); checkMatch(); updateButtonState()"
                        class="w-full pl-10 pr-10 py-2.5 rounded-lg bg-gray-900/40 border border-gray-700 text-white text-sm focus:ring-2 focus:ring-indigo-500 transition">
                    <button type="button" onclick="togglePassword(this)"
                        class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-white">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                    </button>
                </div>

                <p id="matchText" class="text-[11px] mt-1"></p>

                <p class="text-xs text-red-400 hidden"></p>
                <x-input-error :messages="$errors->get('password_confirmation')" class="text-xs text-red-400" />
            </div>

            <button type="submit" id="registerBtn"
                class="w-full py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700
                active:scale-95 transition-all duration-150
                text-white text-sm font-semibold flex items-center justify-center gap-2
                disabled:opacity-50 disabled:cursor-not-allowed">

                <span id="btnText" class="flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    Register
                </span>

                <svg id="btnLoading" class="animate-spin w-4 h-4 hidden" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" stroke="white" stroke-width="4" fill="none"
                        stroke-linecap="round" />
                </svg>
            </button>

        </form>

        <p class="text-center text-xs text-gray-400 mt-8">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-indigo-400 hover:underline">
                Login sekarang
            </a>
        </p>

    </div>

    <script>
        let passwordStrength = 0
        let passwordMatch = false

        const togglePassword = btn => {
            const input = btn.closest('div').querySelector('input')
            const icon = btn.querySelector('i')
            input.type = input.type === 'password' ? 'text' : 'password'
            icon.setAttribute('data-lucide', input.type === 'text' ? 'eye-off' : 'eye')
            lucide.createIcons()
        }

        const handleSubmit = () => {
            const btn = document.getElementById('registerBtn')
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

        const checkStrength = input => {
            const bar = document.getElementById('strengthBar')
            const text = document.getElementById('strengthText')
            const val = input.value
            let strength = 0

            if (val.length >= 6) strength++
            if (/[A-Z]/.test(val)) strength++
            if (/[0-9]/.test(val)) strength++
            if (/[^A-Za-z0-9]/.test(val)) strength++

            passwordStrength = strength

            if (strength <= 1) {
                bar.style.width = '33%'
                bar.className = 'h-full bg-red-500'
                text.textContent = 'Lemah'
            } else if (strength <= 3) {
                bar.style.width = '66%'
                bar.className = 'h-full bg-yellow-400'
                text.textContent = 'Sedang'
            } else {
                bar.style.width = '100%'
                bar.className = 'h-full bg-green-500 shadow-[0_0_10px_rgba(34,197,94,0.8)]'
                text.textContent = 'Kuat'
            }
        }

        const checkMatch = () => {
            const pass = document.getElementById('password').value
            const confirm = document.getElementById('confirmPassword').value
            const text = document.getElementById('matchText')

            if (!confirm) {
                text.textContent = ''
                passwordMatch = false
                return
            }

            if (pass === confirm) {
                text.textContent = 'Password cocok'
                text.className = 'text-green-400 text-[11px] mt-1'
                passwordMatch = true
            } else {
                text.textContent = 'Password tidak cocok'
                text.className = 'text-red-400 text-[11px] mt-1'
                passwordMatch = false
            }
        }

        const updateButtonState = () => {
            const btn = document.getElementById('registerBtn')
            btn.disabled = passwordStrength < 4 || !passwordMatch
        }
    </script>

</x-guest-layout>
