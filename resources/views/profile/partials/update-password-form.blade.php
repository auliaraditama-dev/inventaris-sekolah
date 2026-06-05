<section class="space-y-6">

    <header class="flex items-start gap-4">
        <div class="p-3 rounded-xl bg-[#2e236c]/10">
            <i data-lucide="lock" class="w-6 h-6 text-[#2e236c]"></i>
        </div>

        <div>
            <h2 class="text-lg font-semibold text-gray-900">Update Password</h2>
            <p class="text-sm text-gray-600">Gunakan password yang kuat untuk keamanan maksimal.</p>
        </div>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" value="Password Saat Ini" />

            <div class="relative mt-2">
                <i data-lucide="key" class="absolute w-4 h-4 left-3 top-3 text-gray-400"></i>

                <x-text-input id="update_password_current_password" name="current_password" type="password"
                    class="w-full pl-10 pr-10 rounded-lg border-gray-300 focus:ring-[#2e236c]" />

                <button type="button" onclick="togglePassword('update_password_current_password', this)"
                    class="absolute right-3 top-3 text-gray-400">
                    <i data-lucide="eye"></i>
                </button>
            </div>
        </div>

        <div>
            <x-input-label for="update_password_password" value="Password Baru" />

            <div class="relative mt-2">
                <i data-lucide="lock" class="absolute w-4 h-4 left-3 top-3 text-gray-400"></i>

                <x-text-input id="update_password_password" name="password" type="password"
                    class="w-full pl-10 pr-10 rounded-lg border-gray-300 focus:ring-[#2e236c]" />

                <button type="button" onclick="togglePassword('update_password_password', this)"
                    class="absolute right-3 top-3 text-gray-400">
                    <i data-lucide="eye"></i>
                </button>
            </div>

            <div class="mt-3 space-y-2">
                <div class="w-full h-2 bg-gray-200 rounded-full">
                    <div id="strength-bar" class="h-2 rounded-full transition-all duration-300"></div>
                </div>
                <p id="strength-text" class="text-xs"></p>
            </div>

            <div class="mt-3 space-y-1 text-xs">
                <p id="rule-length">• Minimal 8 karakter</p>
                <p id="rule-upper">• Huruf besar</p>
                <p id="rule-number">• Angka</p>
                <p id="rule-symbol">• Simbol</p>
            </div>
        </div>

        <div>
            <div class="relative mt-2">
                <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password"
                    class="w-full pr-10 rounded-lg border-gray-300 focus:ring-[#2e236c]" />

                <button type="button"
                    onclick="togglePassword('update_password_password_confirmation', this)"
                    class="absolute right-3 top-3 text-gray-400">
                    <i data-lucide="eye"></i>
                </button>
            </div>

            <p id="match-text" class="mt-2 text-xs"></p>
        </div>

        <div class="flex items-center justify-between">
            <button id="submitBtn" type="submit"
                class="flex items-center gap-2 px-5 py-2 text-sm text-white bg-gray-400 rounded-lg cursor-not-allowed">
                <i data-lucide="save"></i>
                Simpan Password
            </button>

            @if (session('status') === 'password-updated')
                <p class="flex items-center gap-1 text-sm text-green-600">
                    <i data-lucide="check-circle"></i>
                    Berhasil
                </p>
            @endif
        </div>
    </form>

    <script>
        const state = {
            strong: false,
            match: false
        }

        const el = {
            btn: document.getElementById('submitBtn'),
            pass: document.getElementById('update_password_password'),
            confirm: document.getElementById('update_password_password_confirmation'),
            bar: document.getElementById('strength-bar'),
            text: document.getElementById('strength-text'),
            matchText: document.getElementById('match-text')
        }

        const rules = {
            length: v => v.length >= 8,
            upper: v => /[A-Z]/.test(v),
            number: v => /[0-9]/.test(v),
            symbol: v => /[^A-Za-z0-9]/.test(v)
        }

        const toggleClass = (id, valid) => {
            const el = document.getElementById(id)
            el.className = `${valid ? 'text-green-500' : 'text-gray-400'} text-xs transition`
        }

        const updateButton = () => {
            const active = state.strong && state.match

            el.btn.disabled = !active
            el.btn.classList.toggle('bg-[#2e236c]', active)
            el.btn.classList.toggle('hover:opacity-90', active)
            el.btn.classList.toggle('bg-gray-400', !active)
            el.btn.classList.toggle('cursor-not-allowed', !active)
            el.btn.classList.toggle('opacity-50', !active)
        }

        const checkStrength = v => {
            let score = 0

            Object.entries(rules).forEach(([key, fn]) => {
                const valid = fn(v)
                toggleClass(`rule-${key}`, valid)
                if (valid) score++
            })

            const config = [
                { w: '25%', c: 'bg-red-500', t: 'Lemah', s: false },
                { w: '60%', c: 'bg-yellow-500', t: 'Sedang', s: true },
                { w: '100%', c: 'bg-green-500', t: 'Kuat', s: true }
            ][score <= 1 ? 0 : score <= 3 ? 1 : 2]

            el.bar.style.width = config.w
            el.bar.className = `h-2 rounded-full transition-all duration-300 ${config.c}`
            el.text.textContent = config.t
            el.text.className = `text-xs ${config.c.replace('bg', 'text')}`

            state.strong = config.s
            updateButton()
        }

        const checkMatch = () => {
            const v = el.pass.value
            const c = el.confirm.value

            if (!c) {
                el.matchText.textContent = ''
                state.match = false
            } else if (v === c) {
                el.matchText.textContent = 'Password cocok'
                el.matchText.className = 'text-xs text-green-500'
                state.match = true
            } else {
                el.matchText.textContent = 'Password tidak cocok'
                el.matchText.className = 'text-xs text-red-500'
                state.match = false
            }

            updateButton()
        }

        const togglePassword = (id, btn) => {
            const input = document.getElementById(id)
            const icon = btn.querySelector('i')

            const show = input.type === 'password'
            input.type = show ? 'text' : 'password'
            icon.setAttribute('data-lucide', show ? 'eye-off' : 'eye')

            lucide.createIcons()
        }

        el.pass.addEventListener('input', e => {
            checkStrength(e.target.value)
            checkMatch()
        })

        el.confirm.addEventListener('input', checkMatch)

        document.querySelector('form').addEventListener('submit', e => {
            if (!(state.strong && state.match)) {
                e.preventDefault()
                el.btn.classList.add('animate-shake')
                setTimeout(() => el.btn.classList.remove('animate-shake'), 400)
            }
        })

        updateButton()
    </script>

</section>
