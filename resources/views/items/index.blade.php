<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Inventaris Barang</h1>
                <p class="text-sm text-gray-500">Manajemen data barang sekolah</p>
            </div>
            @admin
                <a href="{{ route('items.create') }}"
                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-full shadow-md text-sm font-medium transition-all duration-200">
                    <i data-lucide="plus" class="w-4 h-4"></i> Tambah Barang
                </a>
            @endadmin
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $stats = [
                    [
                        'label' => 'Total Barang',
                        'count' => $items->total(),
                        'icon' => 'package',
                        'color' => 'text-gray-400',
                    ],
                    [
                        'label' => 'Stok Aman',
                        'count' => $items->where('stock', '>', 5)->count(),
                        'icon' => 'check-circle',
                        'color' => 'text-green-500',
                    ],
                    [
                        'label' => 'Stok Menipis',
                        'count' => $items->whereBetween('stock', [1, 5])->count(),
                        'icon' => 'alert-triangle',
                        'color' => 'text-yellow-500',
                    ],
                    [
                        'label' => 'Stok Habis',
                        'count' => $items->where('stock', 0)->count(),
                        'icon' => 'x-circle',
                        'color' => 'text-red-500',
                    ],
                ];
                $colorMap = [
                    'text-green-500' => 'text-green-600',
                    'text-yellow-500' => 'text-yellow-500',
                    'text-red-500' => 'text-red-600',
                    'text-gray-400' => 'text-gray-800',
                ];
            @endphp
            @foreach ($stats as $stat)
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <p class="text-sm text-gray-500">{{ $stat['label'] }}</p>
                    <div class="mt-3 flex items-center justify-between">
                        <p class="text-3xl font-bold {{ $colorMap[$stat['color']] ?? 'text-gray-800' }}">
                            {{ $stat['count'] }}
                        </p>
                        <div class="{{ $stat['color'] }}">
                            <i data-lucide="{{ $stat['icon'] }}" class="w-7 h-7"></i>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <x-items.filter :total="$items->total()" :routeName="route('items.index')" />

        <div class="hidden md:block">
            <x-items.dekstop-table :items="$items" />
        </div>

        <div class="md:hidden">
            @forelse($items as $item)
                <x-items.mobile-card :item="$item" />
            @empty
                <x-items.mobile-empty />
            @endforelse
        </div>

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mt-6">
            <div class="text-sm text-gray-500">
                Menampilkan
                <span class="font-medium text-gray-700">{{ $items->firstItem() ?? 0 }}</span> sampai
                <span class="font-medium text-gray-700">{{ $items->lastItem() ?? 0 }}</span> dari
                <span class="font-medium text-gray-700">{{ $items->total() }}</span> data
            </div>
            <div>{{ $items->links() }}</div>
        </div>
    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
</x-app-layout>
