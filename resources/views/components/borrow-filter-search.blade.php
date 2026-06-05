@props(['searchName' => 'search', 'statusName' => 'status', 'routeName' => null])

<form method="GET" class="flex flex-col md:flex-row gap-3 items-start md:items-center">
    <div class="relative w-full md:w-64">
        <i data-lucide="search" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
        <input type="text" name="{{ $searchName }}" value="{{ request($searchName) }}"
            placeholder="Cari user / barang..."
            class="pl-9 border rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
    </div>

    <div class="relative w-full md:w-44">
        <i data-lucide="filter" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
        <select name="{{ $statusName }}"
            class="pl-9 border rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            <option value="">Semua Status</option>
            <option value="pending" {{ request($statusName) == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="borrowed" {{ request($statusName) == 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
            <option value="returned" {{ request($statusName) == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
            <option value="rejected" {{ request($statusName) == 'rejected' ? 'selected' : '' }}>Ditolak</option>
        </select>
    </div>

    <div class="flex gap-2 mt-2 md:mt-0">
        <button type="submit"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg flex items-center gap-2 hover:bg-indigo-700">
            <i data-lucide="search" class="w-4 h-4"></i>
            Cari
        </button>
        <a href="{{ $routeName ?? url()->current() }}" class="text-sm text-red-500 flex items-center gap-1">
            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
            Reset
        </a>
    </div>
</form>
