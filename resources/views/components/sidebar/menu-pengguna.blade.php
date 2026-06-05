<li x-show="sidebarOpen" class="px-4 py-2 text-gray-400 uppercase text-xs font-semibold">Pengguna</li>
<li>
    <a href="{{ route('users.index') }}"
        class="flex items-center gap-3 px-4 py-3 rounded hover:bg-gray-700
                        {{ request()->routeIs('users.*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}"
        :class="!sidebarOpen ? 'justify-center' : ''">
        <i data-lucide="users" class="w-5 h-5 transition-transform duration-300"
            :class="sidebarOpen ? 'scale-100 opacity-100' : 'scale-90 opacity-70'"></i>
        <span x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-x-2" x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 -translate-x-2">
            Data Pengguna
        </span>
    </a>
</li>
