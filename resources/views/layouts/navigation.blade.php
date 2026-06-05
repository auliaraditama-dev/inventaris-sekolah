<nav x-data="{ open: false }" class="bg-[#2e236c] text-white shadow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between h-16 items-center">
        {{-- Logo --}}
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
            <i data-lucide="box" class="w-6 h-6"></i>
            <span class="font-bold text-lg">{{ config('app.name', 'InventoryApp') }}</span>
        </a>

        {{-- Desktop Menu --}}
        <div class="hidden lg:flex lg:items-center lg:space-x-4">
            @auth
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-[#2E236C] hover:bg-[#251B59] focus:outline-none transition">
                            <div>{{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})</div>
                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="text-gray-900">Profile</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-400">Log
                                Out</x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            @endauth
        </div>

        {{-- Mobile Button --}}
        <div class="flex lg:hidden">
            <button @click="open = !open" class="p-2 rounded-md text-white hover:text-yellow-300 hover:bg-[#251B59]">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="open" x-transition.opacity class="lg:hidden fixed inset-0 z-50 bg-[#251B59] overflow-y-auto">
        {{-- Close Button --}}
        <div class="flex justify-end p-4">
            <button @click="open = false" class="p-2 rounded-md text-white hover:text-yellow-300 hover:bg-[#2E236C]">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- User Info --}}
        <div class="px-4 pt-4 pb-2 border-b border-indigo-800 flex items-center space-x-3">
            <div
                class="flex items-center justify-center rounded-full bg-blue-500 text-white font-bold w-10 h-10 text-base">
                {{ collect(explode(' ', Auth::user()->name))->map(fn($n) => strtoupper($n[0]))->join('') }}
            </div>
            <div>
                <div class="font-medium text-white">{{ Auth::user()->name }}</div>
                <div class="text-sm text-gray-200">{{ ucfirst(Auth::user()->role) }}</div>
            </div>
        </div>

        {{-- Menu List --}}
        <ul class="pl-6 mt-1 space-y-1 max-h-screen overflow-y-auto">
            @php $roles = Auth::user()->role; @endphp

            {{-- Dashboard --}}
            <li>
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    <div class="flex items-center"><i data-lucide="home" class="w-5 h-5 mr-2"></i> Dashboard</div>
                </x-responsive-nav-link>
            </li>

            {{-- Data Barang --}}
            @if (in_array($roles, ['admin', 'staff', 'siswa']))
                <li>
                    <x-responsive-nav-link :href="route('items.index')" :active="request()->routeIs('items.*')">
                        <div class="flex items-center"><i data-lucide="box" class="w-5 h-5 mr-2"></i> Data Barang
                        </div>
                    </x-responsive-nav-link>
                </li>
            @endif

            {{-- Peminjaman --}}
            @if (in_array($roles, ['admin', 'staff', 'siswa']))
                <li x-data="{ submenuOpen: false }">
                    <button @click="submenuOpen = !submenuOpen"
                        class="w-full flex items-center justify-between px-2 py-2 text-left hover:bg-black/20 rounded">
                        <div class="flex items-center">
                            <i data-lucide="clipboard-list" class="w-5 h-5 mr-2"></i>
                            Peminjaman
                        </div>
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform"
                            :class="{ 'rotate-180': submenuOpen }"></i>
                    </button>

                    <ul x-show="submenuOpen" x-transition class="pl-6 mt-1 space-y-1">
                        <li>
                            <x-responsive-nav-link :href="route('borrows.index')" :active="request()->routeIs('borrows.index')">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="list" class="w-4 h-4"></i>
                                    Daftar Peminjaman
                                </div>
                            </x-responsive-nav-link>
                        </li>

                        <li>
                            <x-responsive-nav-link :href="route('borrows.create')" :active="request()->routeIs('borrows.create')">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                                    Tambah Peminjaman
                                </div>
                            </x-responsive-nav-link>
                        </li>
                    </ul>
                </li>
            @endif

            {{-- Riwayat --}}
            @if (in_array($roles, ['admin', 'staff']))
                <li x-data="{ submenuOpen: false }">
                    <button @click="submenuOpen = !submenuOpen"
                        class="w-full flex items-center justify-between px-2 py-2 text-left hover:bg-black/20 rounded">
                        <div class="flex items-center">
                            <i data-lucide="clock" class="w-5 h-5 mr-2"></i>
                            Riwayat
                        </div>
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform"
                            :class="{ 'rotate-180': submenuOpen }"></i>
                    </button>

                    <ul x-show="submenuOpen" x-transition class="pl-6 mt-1 space-y-1">

                        <li>
                            <x-responsive-nav-link :href="route('stock.in')" :active="request()->routeIs('stock.in')">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="arrow-down-circle" class="w-4 h-4"></i>
                                    Stock Masuk
                                </div>
                            </x-responsive-nav-link>
                        </li>

                        <li>
                            <x-responsive-nav-link :href="route('stock.out')" :active="request()->routeIs('stock.out')">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="arrow-up-circle" class="w-4 h-4"></i>
                                    Stock Keluar
                                </div>
                            </x-responsive-nav-link>
                        </li>

                        @if ($roles === 'admin')
                            <li>
                                <x-responsive-nav-link :href="route('items.trash')" :active="request()->routeIs('items.trash')">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        Barang Dihapus
                                    </div>
                                </x-responsive-nav-link>
                            </li>
                        @endif

                    </ul>
                </li>
            @endif

            {{-- Laporan --}}
            @admin
                <li x-data="{ submenuOpen: false }">
                    <button @click="submenuOpen = !submenuOpen"
                        class="w-full flex items-center justify-between px-2 py-2 text-left hover:bg-black/20 rounded">
                        <div class="flex items-center">
                            <i data-lucide="file-text" class="w-5 h-5 mr-2"></i>
                            Laporan
                        </div>
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform"
                            :class="{ 'rotate-180': submenuOpen }"></i>
                    </button>

                    <ul x-show="submenuOpen" x-transition class="pl-6 mt-1 space-y-1">
                        <li>
                            <x-responsive-nav-link :href="route('laporan.bulanan')">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="calendar" class="w-4 h-4"></i>
                                    Rekap Bulanan
                                </div>
                            </x-responsive-nav-link>
                        </li>
                        <li>
                            <x-responsive-nav-link :href="route('laporan.tahunan')">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="calendar" class="w-4 h-4"></i>
                                    Rekap Tahunan
                                </div>
                            </x-responsive-nav-link>
                        </li>
                    </ul>
                </li>
            @endadmin

            {{-- Pengaturan --}}
            <li x-data="{ submenuOpen: false }">
                <button @click="submenuOpen = !submenuOpen"
                    class="w-full flex items-center justify-between px-2 py-2 text-left hover:bg-black/20 rounded">
                    <div class="flex items-center">
                        <i data-lucide="settings" class="w-5 h-5 mr-2"></i>
                        Pengaturan
                    </div>
                    <i data-lucide="chevron-down" class="w-4 h-4 transition-transform"
                        :class="{ 'rotate-180': submenuOpen }"></i>
                </button>

                <ul x-show="submenuOpen" x-transition class="pl-6 mt-1 space-y-1">
                    <li>
                        <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">
                            <div class="flex items-center gap-2">
                                <i data-lucide="user" class="w-4 h-4"></i>
                                Profile
                            </div>
                        </x-responsive-nav-link>
                    </li>
                    <li>
                        <x-responsive-nav-link :href="route('lainnya')" :active="request()->routeIs('profile.edit')">
                            <div class="flex items-center">
                                <i data-lucide="grid" class="w-5 h-5 mr-2"></i>
                                Lainnya
                            </div>
                        </x-responsive-nav-link>
                    </li>
                </ul>
            </li>

            {{-- Pengguna --}}
            @admin
                <li>
                    <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                        <div class="flex items-center"><i data-lucide="users" class="w-5 h-5 mr-2"></i> Pengguna
                        </div>
                    </x-responsive-nav-link>
                </li>
            @endadmin

            {{-- Logout --}}
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-400">
                        <div class="flex items-center"><i data-lucide="log-out" class="w-5 h-5 mr-2"></i> Log Out
                        </div>
                    </x-responsive-nav-link>
                </form>
            </li>
        </ul>
    </div>

    <script>
        document.addEventListener("alpine:init", () => {
            lucide.createIcons();
        });
    </script>
</nav>
