<section class="space-y-6">

    <header class="flex items-start gap-4">
        <div class="p-3 rounded-xl bg-[#2e236c]/10">
            <i data-lucide="user" class="w-6 h-6 text-[#2e236c]"></i>
        </div>

        <div>
            <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                Profile Information
            </h2>
            <p class="mt-1 text-sm text-gray-600">
                Kelola informasi akun dan email Anda.
            </p>
        </div>
    </header>

    <div class="flex items-center gap-4">
        <div class="flex items-center justify-center w-16 h-16 text-xl font-bold rounded-full bg-[#2e236c]/20 text-[#2e236c]">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>

        <div class="text-sm text-gray-600">
            <p class="font-medium text-gray-900">{{ $user->name }}</p>
            <p>{{ $user->email }}</p>
        </div>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6" id="profileForm">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" value="Nama Lengkap" />

            <div class="relative mt-2">
                <i data-lucide="user" class="absolute w-4 h-4 text-gray-400 left-3 top-3"></i>

                <x-text-input
                    id="name"
                    name="name"
                    type="text"
                    class="block w-full pl-10 border-gray-300 rounded-lg focus:ring-[#2e236c] focus:border-[#2e236c]"
                    :value="old('name', $user->name)"
                    required
                    autofocus
                />
            </div>

            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Email" />

            <div class="relative mt-2">
                <i data-lucide="mail" class="absolute w-4 h-4 text-gray-400 left-3 top-3"></i>

                <x-text-input
                    id="email"
                    name="email"
                    type="email"
                    class="block w-full pl-10 border-gray-300 rounded-lg focus:ring-[#2e236c] focus:border-[#2e236c]"
                    :value="old('email', $user->email)"
                    required
                />
            </div>

            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                <div class="mt-3 p-3 text-sm border rounded-lg bg-yellow-50 border-yellow-200">
                    <p class="flex items-center gap-2 text-yellow-800">
                        <i data-lucide="alert-circle" class="w-4 h-4"></i>
                        Email belum diverifikasi
                    </p>

                    <button form="send-verification" class="mt-2 text-xs underline text-[#2e236c] hover:opacity-80">
                        Kirim ulang verifikasi
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="flex items-center gap-1 mt-2 text-xs text-green-600">
                            <i data-lucide="check-circle"></i>
                            Link verifikasi dikirim
                        </p>
                    @endif
                </div>
            @else
                <p class="flex items-center gap-1 mt-2 text-xs text-green-600">
                    <i data-lucide="check-circle"></i>
                    Email terverifikasi
                </p>
            @endif
        </div>

        <div class="flex items-center justify-between">
            <button
                type="submit"
                id="saveBtn"
                disabled
                class="flex items-center gap-2 px-5 py-2 text-sm text-white bg-gray-400 rounded-lg cursor-not-allowed transition"
            >
                <i data-lucide="save"></i>
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="flex items-center gap-1 text-sm text-green-600"
                >
                    <i data-lucide="check-circle"></i>
                    Berhasil disimpan
                </p>
            @endif
        </div>
    </form>

    <script>
        const el = id => document.getElementById(id)

        const nameInput = el('name')
        const emailInput = el('email')
        const saveBtn = el('saveBtn')

        const original = {
            name: @json($user->name ?? ''),
            email: @json($user->email ?? '')
        }

        const toggleButton = changed => {
            saveBtn.disabled = !changed
            saveBtn.classList.toggle('bg-gray-400', !changed)
            saveBtn.classList.toggle('cursor-not-allowed', !changed)
            saveBtn.classList.toggle('bg-[#2e236c]', changed)
            saveBtn.classList.toggle('hover:opacity-90', changed)
        }

        const hasChanged = () =>
            nameInput.value !== original.name ||
            emailInput.value !== original.email

        const handleChange = () => toggleButton(hasChanged())

        nameInput.addEventListener('input', handleChange)
        emailInput.addEventListener('input', handleChange)

        nameInput.addEventListener('blur', () => {
            nameInput.value = nameInput.value.replace(/\b\w/g, c => c.toUpperCase())
        })

        document.addEventListener('DOMContentLoaded', () => toggleButton(false))
    </script>

</section>
