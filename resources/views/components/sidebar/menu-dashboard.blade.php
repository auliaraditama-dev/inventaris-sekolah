<li>
    <a href="{{ route('dashboard') }}"
        class="flex items-center gap-3 px-4 py-3 rounded hover:bg-gray-700
                        {{ request()->routeIs('dashboard') ? 'bg-gray-700 text-white' : 'text-gray-300' }}"
        :class="!sidebarOpen ? 'justify-center' : ''">
        <i data-lucide="layout-dashboard" class="w-5 h-5 transition-transform duration-300"
            :class="sidebarOpen ? 'scale-100 opacity-100' : 'scale-90 opacity-70'"></i>
        <span x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-x-2" x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 -translate-x-2">
            Dashboard
        </span>
    </a>
</li>
