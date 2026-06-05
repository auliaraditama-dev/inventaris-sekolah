<li class="mt-auto">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full text-left block px-4 py-3 rounded hover:bg-red-600 text-red-300">
            <i data-lucide="log-out" class="w-5 h-5 inline transition-transform duration-300"
                :class="sidebarOpen ? 'scale-100 opacity-100' : 'scale-90 opacity-70'"></i>
            <span x-show="sidebarOpen">Logout</span>
        </button>
    </form>
</li>
