@props([
    'searchName' => 'search',
    'stockName' => 'stock',
    'routeName' => null,
    'total' => 0,
])

<div class="bg-white rounded-2xl shadow-lg p-6 space-y-5">
    {{-- ================= SEARCH FORM ================= --}}
    <form method="GET" class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex flex-col md:flex-row items-start md:items-center gap-3 w-full md:w-auto">
            <div class="relative w-full md:w-64">
                <i data-lucide="search" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                <input type="text" name="{{ $searchName }}" value="{{ request($searchName) }}"
                    placeholder="Cari barang..."
                    class="pl-9 border border-gray-200 rounded-xl px-3 py-2 w-full shadow-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none transition duration-300">
            </div>

            <button type="submit"
                class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-xl shadow hover:bg-indigo-700 transition duration-300">
                <i data-lucide="search" class="w-4 h-4"></i>
                Cari
            </button>
        </div>

        <div class="text-sm text-gray-500 mt-2 md:mt-0">
            Total Data: <span class="font-semibold text-gray-700">{{ $total }}</span>
        </div>
    </form>

    {{-- ================= STOCK QUICK FILTER ================= --}}
    <div class="flex flex-wrap gap-2 mt-3">
        @php
            $currentStock = request($stockName);
        @endphp
        <a href="{{ $routeName ?? route('items.index') }}"
            class="px-4 py-1 rounded-full text-xs font-medium transition duration-300 {{ $currentStock == null ? 'bg-indigo-100 text-indigo-700 shadow' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            Semua
        </a>
        <a href="?{{ $stockName }}=safe"
            class="px-4 py-1 rounded-full text-xs font-medium transition duration-300 {{ $currentStock == 'safe' ? 'bg-green-200 text-green-800 shadow' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
            Stok Aman
        </a>
        <a href="?{{ $stockName }}=low"
            class="px-4 py-1 rounded-full text-xs font-medium transition duration-300 {{ $currentStock == 'low' ? 'bg-yellow-200 text-yellow-800 shadow' : 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' }}">
            Stok Menipis
        </a>
        <a href="?{{ $stockName }}=empty"
            class="px-4 py-1 rounded-full text-xs font-medium transition duration-300 {{ $currentStock == 'empty' ? 'bg-red-200 text-red-800 shadow' : 'bg-red-100 text-red-700 hover:bg-red-200' }}">
            Stok Habis
        </a>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        if (window.lucide) lucide.createIcons();
    });
</script>
