<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 sm:gap-0">
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i data-lucide="home" class="w-6 h-6 text-indigo-600"></i>
                Dashboard Admin
            </h1>
            <span class="text-sm text-gray-500">{{ now()->format('l, d M Y') }}</span>
        </div>

        @php
            $stats = [
                ['label' => 'Total Barang', 'value' => $totalItems, 'icon' => 'package', 'color' => 'text-indigo-600'],
                ['label' => 'Total Stok', 'value' => $totalStock, 'icon' => 'layers', 'color' => 'text-green-600'],
                [
                    'label' => 'Total Peminjaman',
                    'value' => $totalBorrow,
                    'icon' => 'clipboard-list',
                    'color' => 'text-yellow-600',
                ],
                ['label' => 'Total User', 'value' => $totalUsers, 'icon' => 'users', 'color' => 'text-blue-600'],
            ];
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            @foreach ($stats as $stat)
                <div
                    class="bg-white p-5 rounded-2xl shadow-lg flex justify-between items-center hover:scale-105 transition-transform duration-200">
                    <div>
                        <p class="text-sm text-gray-500">{{ $stat['label'] }}</p>
                        <p class="text-2xl font-bold">{{ $stat['value'] }}</p>
                    </div>
                    <i data-lucide="{{ $stat['icon'] }}" class="w-7 h-7 {{ $stat['color'] }}"></i>
                </div>
            @endforeach
        </div>

        <div class="bg-white p-4 sm:p-6 rounded-xl shadow border">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <h3 class="text-sm font-semibold text-gray-700 flex items-center gap-2">
                    <i data-lucide="filter" class="w-4 h-4"></i> Filter Data
                </h3>
                <div class="flex flex-col lg:flex-row lg:items-center gap-3 w-full lg:w-auto">
                    <a href="{{ route('dashboard') }}"
                        class="text-sm text-red-500 hover:underline whitespace-nowrap">Reset</a>

                    <div x-data="{ open: false }" class="relative w-full sm:w-auto">
                        <button @click="open = !open"
                            class="w-full sm:w-auto px-4 py-2 bg-gray-800 text-white rounded-lg flex items-center justify-center gap-2 hover:bg-gray-700 transition">
                            <i data-lucide="calendar" class="w-4 h-4"></i> Pilih Range
                        </button>
                        <div x-show="open" @click.outside="open=false" x-transition
                            class="absolute right-0 mt-2 w-full sm:w-52 bg-white border shadow-xl rounded-xl z-50 overflow-hidden">
                            @foreach (['month_prev' => 'Bulan Lalu', 'month_now' => 'Bulan Ini', 'week_prev' => 'Minggu Lalu', 'week_now' => 'Minggu Ini', '30' => '30 Hari'] as $key => $label)
                                <a href="{{ request()->url() }}?range={{ $key }}"
                                    class="block px-4 py-2 text-sm hover:bg-gray-100 {{ request('range') == $key ? 'bg-gray-100 font-semibold' : '' }}">
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <form method="GET" class="flex flex-col sm:flex-row sm:items-center gap-2 w-full sm:w-auto">
                        <input type="date" name="start" value="{{ request('start') }}"
                            class="border rounded-lg px-3 py-2 text-sm">
                        <span class="hidden sm:block text-gray-400">-</span>
                        <input type="date" name="end" value="{{ request('end') }}"
                            class="border rounded-lg px-3 py-2 text-sm">
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition">
                            Terapkan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="bg-white p-4 sm:p-5 rounded-xl border">
            <h3 class="text-lg font-bold mb-4 flex items-center gap-2">
                <i data-lucide="trending-up"></i> Grafik Stock Masuk & Keluar
            </h3>
            <div class="w-full h-72">
                <canvas id="stockChart"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
            <div class="bg-white p-6 rounded-xl shadow">
                <h2 class="font-semibold mb-4 flex items-center gap-2"><i data-lucide="bar-chart"></i> Statistik
                    Peminjaman</h2>
                <div class="w-full h-64"><canvas id="borrowChart"></canvas></div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow overflow-x-auto">
                <h2 class="font-semibold mb-4 flex items-center gap-2"><i data-lucide="award"></i> Barang Paling Sering
                    Dipinjam</h2>
                <table class="w-full text-sm min-w-[300px]">
                    <thead>
                        <tr class="border-b text-gray-500">
                            <th class="py-2 text-left">Barang</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topItems as $item)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2">{{ $item->name ?? '-' }}</td>
                                <td class="text-right font-semibold">{{ $item->borrow_items_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center py-3 text-gray-400">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
            <div class="bg-white p-6 rounded-xl shadow">
                <h2 class="font-semibold mb-4 flex items-center gap-2"><i data-lucide="activity"></i> Aktivitas Terbaru
                </h2>
                <div class="space-y-3 max-h-72 overflow-y-auto">
                    @forelse ($activities as $log)
                        <div class="flex items-start gap-3 border-b pb-2">
                            <i data-lucide="{{ $log->type == 'in' ? 'arrow-down-circle' : 'arrow-up-circle' }}"
                                class="w-5 h-5 mt-1"></i>
                            <div class="text-sm">
                                <p>{{ $log->type == 'in' ? 'Stock Masuk' : 'Stock Keluar' }} -
                                    {{ $log->item->name ?? 'Barang dihapus' }} ({{ $log->amount }})</p>
                                <span class="text-gray-400 text-xs">{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-400 text-sm">Belum ada aktivitas</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow overflow-x-auto">
                <h2 class="font-semibold mb-4 flex items-center gap-2"><i data-lucide="clock"></i> Peminjaman Terbaru
                </h2>
                <table class="w-full text-sm min-w-[300px]">
                    <thead>
                        <tr class="border-b text-gray-500">
                            <th>User</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentBorrows as $borrow)
                            <tr class="border-b hover:bg-gray-50">
                                <td>{{ $borrow->user->name ?? '-' }}</td>
                                <td>{{ $borrow->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center py-3 text-gray-400">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($lowStockItems->count() > 0)
            <div class="bg-red-100 border border-red-300 text-red-700 p-4 rounded-lg mt-6 flex flex-col gap-2">
                <h2 class="font-semibold flex items-center gap-2"><i data-lucide="alert-triangle"></i> Barang Stok Habis
                </h2>
                <ul class="list-disc ml-5">
                    @foreach ($lowStockItems as $item)
                        <li>{{ $item->name }} (stok: {{ $item->stock }})</li>
                    @endforeach
                </ul>
            </div>
        @endif

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-zoom@2.0.1"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@2.2.1"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            if (window.lucide) lucide.createIcons();

            const labels = @json($dates);
            const todayIndex = labels.indexOf(new Date().toISOString().split('T')[0]);

            new Chart(document.getElementById('stockChart'), {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                            label: 'Stock Masuk',
                            data: @json($stockIn),
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            backgroundColor: 'rgba(59,130,246,0.2)',
                            borderColor: 'rgb(59,130,246)'
                        },
                        {
                            label: 'Stock Keluar',
                            data: @json($stockOut),
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            backgroundColor: 'rgba(220,38,38,0.2)',
                            borderColor: 'rgb(220,38,38)'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        zoom: {
                            pan: {
                                enabled: true,
                                mode: 'x'
                            },
                            zoom: {
                                wheel: {
                                    enabled: true
                                },
                                pinch: {
                                    enabled: true
                                },
                                mode: 'x'
                            }
                        },
                        annotation: {
                            annotations: todayIndex !== -1 ? {
                                todayLine: {
                                    type: 'line',
                                    xMin: todayIndex,
                                    xMax: todayIndex,
                                    borderColor: 'red',
                                    borderWidth: 2,
                                    label: {
                                        enabled: true,
                                        content: 'Hari Ini'
                                    }
                                }
                            } : {}
                        }
                    }
                }
            });

            new Chart(document.getElementById('borrowChart'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($borrowStats->pluck('month')) !!},
                    datasets: [{
                        label: 'Jumlah Peminjaman',
                        data: {!! json_encode($borrowStats->pluck('total')) !!},
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        });
    </script>
</x-app-layout>
