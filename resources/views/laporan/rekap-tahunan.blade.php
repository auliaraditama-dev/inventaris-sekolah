<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 17v-6h6v6m-6 0v6h6v-6m-6 0H3m6 0h6" />
                </svg>
                <h2 class="font-bold text-xl text-gray-800 leading-tight">Rekap Tahunan</h2>
            </div>
            <nav class="text-sm text-gray-500">
                Home / Laporan / Tahunan
            </nav>
        </div>
    </x-slot>

    <div class="space-y-6 py-6">

        {{-- Filter & Export Card --}}
        <div
            class="bg-white shadow-md rounded-lg p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4 transition hover:shadow-lg">
            <form method="GET" class="flex flex-wrap gap-3 items-center w-full md:w-auto">
                <div class="flex items-center gap-2">
                    <label for="tahun" class="font-medium text-gray-700">Tahun:</label>
                    <input type="number" name="tahun" id="tahun" value="{{ $tahun }}"
                        class="border border-gray-300 rounded px-3 py-1 w-24 focus:ring-2 focus:ring-blue-400 transition">
                </div>
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-1 rounded flex items-center gap-1 hover:bg-blue-700 transition">
                    Filter
                </button>
                @if (request()->has('tahun'))
                    <a href="{{ route('laporan.tahunan', ['tahun' => $tahun, 'export' => 'pdf']) }}"
                        class="bg-red-600 text-white px-4 py-1 rounded flex items-center gap-1 hover:bg-red-700 transition">
                        Export PDF
                    </a>
                @endif
            </form>
        </div>

        {{-- Cards Desktop --}}
        <div class="hidden md:grid grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($data as $borrows)
                <div
                    class="bg-white rounded-lg shadow-md border border-gray-200 p-4 transition hover:shadow-xl flex flex-col">
                    <div class="flex justify-between items-center mb-3">
                        <span
                            class="font-bold text-gray-800 text-lg truncate">{{ $borrows->first()->user_name ?? '-' }}</span>
                        <span
                            class="text-xs px-3 py-1 rounded-full font-semibold {{ $borrows->first()->status == 'approved' ? 'bg-green-200 text-green-800' : ($borrows->first()->status == 'pending' ? 'bg-yellow-200 text-yellow-800' : 'bg-red-200 text-red-800') }}">{{ ucfirst($borrows->first()->status) }}</span>
                    </div>
                    <div class="flex-1 overflow-auto max-h-60">
                        @foreach ($borrows as $borrow)
                            <div class="flex items-center gap-2 text-sm text-gray-700 mb-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6" />
                                </svg>
                                <span class="truncate"><strong>Barang:</strong> {{ $borrow->item_name ?? '-' }}</span>
                            </div>
                            <div class="text-sm text-gray-700 mb-1"><strong>Jumlah:</strong>
                                {{ $borrow->amount ?? '-' }}</div>
                            <div class="text-sm text-gray-700 mb-1"><strong>Tanggal:</strong>
                                {{ \Carbon\Carbon::parse($borrow->borrowed_at ?? $borrow->created_at)->format('d/m/Y') }}
                            </div>
                            <div class="text-sm text-gray-700 mb-1"><strong>Keterangan:</strong>
                                {{ $borrow->note ?? '-' }}</div>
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

        {{-- Mobile Card --}}
        <div class="md:hidden space-y-4">
            @forelse($data as $borrows)
                <div class="bg-white p-4 rounded-lg shadow-md border border-gray-200 transition hover:shadow-xl">
                    <div class="flex justify-between items-center mb-3">
                        <span class="font-bold text-gray-800 text-lg">{{ $borrows->first()->user_name ?? '-' }}</span>
                        <span
                            class="text-xs px-3 py-1 rounded-full font-semibold {{ $borrows->first()->status == 'approved' ? 'bg-green-200 text-green-800' : ($borrows->first()->status == 'pending' ? 'bg-yellow-200 text-yellow-800' : 'bg-red-200 text-red-800') }}">{{ ucfirst($borrows->first()->status) }}</span>
                    </div>
                    <div class="flex-1 overflow-auto max-h-60">
                        @foreach ($borrows as $borrow)
                            <div class="flex items-center gap-2 text-sm text-gray-700 mb-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6" />
                                </svg>
                                <span class="truncate"><strong>Barang:</strong> {{ $borrow->item_name ?? '-' }}</span>
                            </div>
                            <div class="text-sm text-gray-700 mb-1"><strong>Jumlah:</strong>
                                {{ $borrow->amount ?? '-' }}</div>
                            <div class="text-sm text-gray-700 mb-1"><strong>Tanggal:</strong>
                                {{ \Carbon\Carbon::parse($borrow->borrowed_at ?? $borrow->created_at)->format('d/m/Y') }}
                            </div>
                            <div class="text-sm text-gray-700 mb-1"><strong>Keterangan:</strong>
                                {{ $borrow->note ?? '-' }}</div>
                            @if (!$loop->last)
                                <hr class="my-2 border-gray-200">
                            @endif
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="text-center text-gray-400">Data tidak ditemukan</div>
            @endforelse
        </div>

    </div>
</x-app-layout>
