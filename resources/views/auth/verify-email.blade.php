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

            <div class="text-[10px] text-gray-400 tracking-wider uppercase">Verify</div>
        </div>

        <div class="text-center mb-8">
            <h2 class="text-2xl font-semibold text-white">Verifikasi Email</h2>
            <p class="text-gray-400 text-sm mt-1">
                Cek email kamu dan klik link verifikasi
            </p>
        </div>

        <div class="mb-4 text-sm text-gray-400 text-center">
            {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-4 text-sm text-green-400 text-center">
                {{ __('A new verification link has been sent to your email.') }}
            </div>
        @endif

        <div class="mt-6 space-y-3">

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit"
                    class="w-full py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700
                    active:scale-95 transition-all duration-150
                    text-white text-sm font-semibold flex items-center justify-center gap-2">

                    <i data-lucide="send" class="w-4 h-4"></i>
                    Kirim Ulang Email
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full py-2.5 rounded-lg bg-white/10 hover:bg-white/20
                    border border-white/10
                    text-white text-sm font-medium
                    transition-all duration-150">

                    Logout
                </button>
            </form>

        </div>

    </div>

    <script>
        lucide.createIcons();
    </script>

</x-guest-layout>
