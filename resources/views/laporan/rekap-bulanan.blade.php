<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 17v-6h6v6m-6 0v6h6v-6m-6 0H3m6 0h6" />
                </svg>
                <h2 class="font-bold text-xl text-gray-800 leading-tight">Rekap Bulanan</h2>
            </div>
            <nav class="text-sm text-gray-500">
                Home / Laporan / Bulanan
            </nav>
        </div>
    </x-slot>

    <div class="space-y-6 py-6">

        {{-- Filter & Export Card --}}
        <div
            class="bg-white shadow-md rounded-lg p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4 transition hover:shadow-lg">
            <form method="GET" class="flex flex-wrap gap-3 items-center w-full md:w-auto">
                <div class="flex items-center gap-2">
                    <label for="bulan" class="font-medium text-gray-700">Bulan:</label>
                    <select name="bulan" id="bulan"
                        class="border border-gray-300 rounded px-3 py-1 focus:ring-2 focus:ring-green-400 transition">
                        @foreach (range(1, 12) as $m)
                            <option value="{{ $m }}" @selected($bulan == $m)>
                                {{ str_pad($m, 2, '0', STR_PAD_LEFT) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <label for="tahun" class="font-medium text-gray-700">Tahun:</label>
                    <input type="number" name="tahun" id="tahun" value="{{ $tahun }}"
                        class="border border-gray-300 rounded px-3 py-1 w-24 focus:ring-2 focus:ring-green-400 transition">
                </div>
                <button type="submit"
                    class="bg-green-600 text-white px-4 py-1 rounded flex items-center gap-1 hover:bg-green-700 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7v10m8-10v10m-5-5h5" />
                    </svg>
                    Filter
                </button>
                @admin
                @if (request()->has('bulan') || request()->has('tahun'))
                    <a href="{{ route('laporan.bulanan', ['bulan' => $bulan, 'tahun' => $tahun, 'export' => 'pdf']) }}"
                        class="bg-red-600 text-white px-4 py-1 rounded flex items-center gap-1 hover:bg-red-700 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Export PDF
                    </a>
                @endif
                @endadmin
            </form>
        </div>

        {{-- Desktop & Mobile Card Final Blade --}}
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($data as $borrows)
                @php
                    $firstBorrow = $borrows->first();
                    $statusColor =
                        $firstBorrow->status == 'approved'
                            ? 'green'
                            : ($firstBorrow->status == 'pending'
                                ? 'yellow'
                                : 'red');
                    $headerColor =
                        $statusColor == 'green'
                            ? 'bg-green-100'
                            : ($statusColor == 'yellow'
                                ? 'bg-yellow-100'
                                : 'bg-red-100');
                    $textColor =
                        $statusColor == 'green'
                            ? 'text-green-800'
                            : ($statusColor == 'yellow'
                                ? 'text-yellow-800'
                                : 'text-red-800');
                @endphp
                <div
                    class="bg-white rounded-lg shadow-md border border-gray-200 flex flex-col transition hover:shadow-xl">

                    {{-- Card Header --}}
                    <div class="px-4 py-2 rounded-t-lg {{ $headerColor }} flex justify-between items-center">
                        <span class="font-bold text-gray-800 truncate">{{ $firstBorrow->user_name ?? '-' }}</span>
                        <span class="text-xs px-3 py-1 rounded-full font-semibold {{ $textColor }}"
                            title="Status Pinjam">
                            {{ ucfirst($firstBorrow->status) }}
                        </span>
                    </div>

                    {{-- Card Body --}}
                    <div class="p-4 flex-1 overflow-auto max-h-60 space-y-2">
                        @foreach ($borrows as $borrow)
                            <div class="flex items-center gap-2 text-sm text-gray-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6" />
                                </svg>
                                <span class="truncate"><strong>Barang:</strong> {{ $borrow->item_name ?? '-' }}</span>
                            </div>
                            <div class="text-sm text-gray-700"><strong>Jumlah:</strong> {{ $borrow->amount ?? '-' }}
                            </div>
                            <div class="text-sm text-gray-700"><strong>Tanggal:</strong>
                                {{ \Carbon\Carbon::parse($borrow->borrowed_at ?? $borrow->created_at)->format('d/m/Y') }}
                            </div>
                            <div class="text-sm text-gray-700"><strong>Keterangan:</strong> {{ $borrow->note ?? '-' }}
                            </div>
                            @if (!$loop->last)
                                <hr class="my-2 border-gray-200">
                            @endif
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center text-gray-400">Data tidak ditemukan</div>
            @endforelse
        </div>

    </div>
</x-app-layout>
