<x-app-layout>

    <x-slot name="header">
        <h2 class="font-bold text-2xl text-green-600 flex items-center gap-2">
            <i data-lucide="arrow-down-circle" class="w-6 h-6"></i>
            Stock Masuk
        </h2>
    </x-slot>

    <div class="space-y-6">
        <!-- STATISTIC -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div class="bg-white p-5 rounded-xl shadow border flex items-center gap-4">
                <div class="bg-green-100 p-3 rounded-lg">
                    <i data-lucide="activity" class="w-6 h-6 text-green-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total Transaksi</p>
                    <h3 class="text-2xl font-bold text-green-600">
                        {{ $logs->count() }}
                    </h3>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl shadow border flex items-center gap-4">
                <div class="bg-green-100 p-3 rounded-lg">
                    <i data-lucide="package-plus" class="w-6 h-6 text-green-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total Barang Masuk</p>
                    <h3 class="text-2xl font-bold text-green-600">
                        {{ $logs->sum('amount') }}
                    </h3>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl shadow border flex items-center gap-4">
                <div class="bg-green-100 p-3 rounded-lg">
                    <i data-lucide="calendar" class="w-6 h-6 text-green-600"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Hari Ini</p>
                    <h3 class="text-2xl font-bold text-green-600">
                        {{ $logs->where('created_at', '>=', now()->startOfDay())->count() }}
                    </h3>
                </div>
            </div>

        </div>


        <!-- SEARCH -->
        <form method="GET" class="flex gap-3">

            <div class="relative">
                <i data-lucide="search" class="w-4 h-4 absolute left-3 top-3 text-gray-400"></i>

                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang..."
                    class="border rounded-lg pl-9 pr-3 py-2 w-72 shadow-sm">
            </div>

            <button class="bg-green-600 text-white px-4 py-2 rounded-lg flex items-center gap-2 hover:bg-green-700">
                <i data-lucide="filter" class="w-4 h-4"></i>
                Cari
            </button>

        </form>


        <!-- TABLE -->
        <div class="bg-white shadow rounded-xl overflow-hidden border">

            <table class="w-full text-sm">

                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left">Barang</th>
                        <th class="px-4 py-3 text-left">Jumlah</th>
                        <th class="px-4 py-3 text-left">Kondisi</th>
                        <th class="px-4 py-3 text-left">Sumber</th>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse ($logs as $log)
                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-4 py-3 font-semibold flex items-center gap-2">
                                <i data-lucide="package" class="w-4 h-4 text-gray-500"></i>
                                {{ $log->item->name ?? 'Barang sudah dihapus' }}
                            </td>

                            <td class="px-4 py-3">
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-semibold">
                                    +{{ $log->amount }}
                                </span>
                            </td>

                            <td class="px-4 py-3 capitalize">
                                {{ $log->condition }}
                            </td>

                            <td class="px-4 py-3">

                                @if ($log->reference_type == 'create')
                                    <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">
                                        Tambah Barang
                                    </span>
                                @elseif($log->reference_type == 'return')
                                    <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded text-xs">
                                        Pengembalian
                                    </span>
                                @elseif($log->reference_type == 'restore')
                                    <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">
                                        Restore
                                    </span>
                                @elseif($log->reference_type == 'update')
                                    <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded text-xs">
                                        Update Stok
                                    </span>
                                @else
                                    <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs">
                                        Sistem
                                    </span>
                                @endif

                            </td>

                            <td class="px-4 py-3 text-gray-500 flex items-center gap-2">
                                <i data-lucide="clock" class="w-4 h-4"></i>
                                {{ $log->created_at->format('d M Y H:i') }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center py-8 text-gray-400">
                                Tidak ada data stock masuk
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</x-app-layout>
