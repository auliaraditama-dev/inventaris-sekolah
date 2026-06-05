@props(['title', 'icon'])

<li x-data="{ submenuOpen: false }">
    <button @click="submenuOpen = !submenuOpen"
        class="w-full flex items-center justify-between px-2 py-2 text-left hover:bg-black/20 rounded">
        <div><i data-lucide="{{ $icon }}" class="w-5 h-5 mr-2 inline flex-shrink-0"></i> {{ $title }}</div>
        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform" :class="{ 'rotate-180': submenuOpen }"></i>
    </button>
    <ul x-show="submenuOpen" x-transition class="pl-6 mt-1 space-y-1">
        {{ $slot }}
    </ul>
</li>
