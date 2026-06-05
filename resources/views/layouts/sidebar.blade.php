<aside x-data="{
    sidebarOpen: localStorage.getItem('sidebarOpen') !== 'false'
}" :class="sidebarOpen ? 'w-64' : 'w-16'"
    class="bg-gray-900 text-white transition-all duration-300 relative flex flex-col h-full">

    <button @click="sidebarOpen = !sidebarOpen; localStorage.setItem('sidebarOpen', sidebarOpen)"
        class="absolute -right-4 top-6 w-8 h-8 flex items-center justify-center rounded-full bg-gray-800 shadow z-50">
        <span x-show="sidebarOpen">❮</span>
        <span x-show="!sidebarOpen">❯</span>
    </button>

    <div class="p-4 text-xl font-bold text-center border-b border-gray-700 flex items-center justify-center">
        <span x-show="sidebarOpen">InventoryApp</span>
        <span x-show="!sidebarOpen" class="block mx-auto">
            <i data-lucide="box" class="w-6 h-6 text-white transition-transform duration-300"
                :class="sidebarOpen ? 'scale-100 opacity-100' : 'scale-90 opacity-70'"></i>
        </span>
    </div>

    <div class="p-4 border-b border-gray-700 flex items-center space-x-2">
        <div class="flex items-center justify-center rounded-full bg-blue-500 text-white font-bold transition-all duration-300"
            :class="sidebarOpen ? 'w-10 h-10 text-base' : 'w-8 h-8 text-sm'">
            {{ collect(explode(' ', Auth::user()->name))->map(fn($n) => strtoupper($n[0]))->join('') }}
        </div>

        <div x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-x-2" x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 -translate-x-2" class="flex flex-col">
            <span class="font-semibold text-gray-200">{{ Auth::user()->name }}</span>
            <span class="text-xs text-green-400">● Online</span>
        </div>
    </div>

    <nav class="mt-6 flex-1 overflow-y-auto">
        <ul class="space-y-1">
            <li x-show="sidebarOpen" class="px-4 py-2 text-gray-400 uppercase text-xs font-semibold">
                Main Navigation
            </li>

            <li>
                @include('components.sidebar.menu-dashboard')
            </li>

            <li>
                @admin
                    @include('components.sidebar.menu-barang')
                @endadmin
                @staff
                    @include('components.sidebar.menu-barang')
                @endstaff
                @siswa
                    @include('components.sidebar.menu-barang')
                @endsiswa
            </li>

            <li>
                @admin
                    @include('components.sidebar.menu-peminjaman')
                @endadmin
                @staff
                    @include('components.sidebar.menu-peminjaman')
                @endstaff
                @siswa
                    @include('components.sidebar.menu-peminjaman')
                @endsiswa
            </li>

            <li>
                @admin
                    @include('components.sidebar.menu-riwayat')
                @endadmin
                @staff
                    @include('components.sidebar.menu-riwayat')
                @endstaff
            </li>

            @admin
                <li x-data="{ open: false }">
                    @include('components.sidebar.menu-laporan')
                </li>
            @endadmin

            @staff
                <li x-data="{ open: false }">
                    @include('components.sidebar.menu-laporan')
                </li>
            @endstaff

            <li x-data="{ open: false }">
                @include('components.sidebar.menu-pengaturan')
            </li>

            @admin
                <li x-data="{ open: false }">
                    @include('components.sidebar.menu-pengguna')
                </li>
            @endadmin

            <li>
                @include('components.sidebar.menu-logout')
            </li>
        </ul>
    </nav>
</aside>
