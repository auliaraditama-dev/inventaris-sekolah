<li x-data="{ open: false }">
    <button @click="open = !open" class="w-full flex items-center gap-3 px-4 py-3 rounded hover:bg-gray-700 text-gray-300"
        :class="!sidebarOpen ? 'justify-center' : ''">
        <i data-lucide="clipboard" class="w-5 h-5 transition-transform duration-300"
            :class="sidebarOpen ? 'scale-100 opacity-100' : 'scale-90 opacity-70'"></i>
        <span x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-x-2" x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 -translate-x-2">
            Riwayat
        </span>
        <i data-lucide="chevron-down" x-show="sidebarOpen"
            class="w-4 h-4 ml-auto transform transition-transform duration-300" :class="open && 'rotate-180'"></i>
    </button>

    <!-- Submenu -->
    <ul x-show="open && sidebarOpen" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 max-h-0" x-transition:enter-end="opacity-100 max-h-40"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 max-h-40"
        x-transition:leave-end="opacity-0 max-h-0" class="ml-8 space-y-1 overflow-hidden">
        <li>
            <a href="{{ route('stock.in') }}"
                class="flex items-center gap-2 px-4 py-2 text-sm text-gray-400 hover:text-white">
                <i data-lucide="download" class="w-4 h-4"></i>
                Barang Masuk
            </a>
        </li>
        <li>
            <a href="{{ route('stock.out') }}"
                class="flex items-center gap-2 px-4 py-2 text-sm text-gray-400 hover:text-white">
                <i data-lucide="upload" class="w-4 h-4"></i>
                Barang Keluar
            </a>
        </li>
        @admin
        <li>
            <a href="{{ route('items.trash') }}"
                class="flex items-center gap-2 px-4 py-2 text-sm text-gray-400 hover:text-white">
                <i data-lucide="trash" class="w-4 h-4"></i>
                Barang Terhapus
            </a>
        </li>
        @endadmin
    </ul>
</li>
