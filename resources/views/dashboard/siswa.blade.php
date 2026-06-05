<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i data-lucide="home" class="w-6 h-6 text-indigo-600"></i>
                Histori Peminjaman Saya
            </h1>
            <span class="text-sm text-gray-500">{{ now()->format('l, d M Y') }}</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div
                class="bg-white p-5 rounded-2xl shadow-lg hover:shadow-xl transition flex items-center gap-4 border border-gray-100 transform hover:-translate-y-1">
                <div class="p-3 rounded-xl bg-indigo-100 flex items-center justify-center">
                    <i data-lucide="package" class="w-6 h-6 text-indigo-600"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Peminjaman Saya</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $myBorrows }}</p>
                </div>
            </div>

            <div
                class="bg-white p-5 rounded-2xl shadow-lg hover:shadow-xl transition flex items-center gap-4 border border-gray-100 transform hover:-translate-y-1">
                <div class="p-3 rounded-xl bg-green-100 flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-6 h-6 text-green-600"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Peminjaman Selesai</p>
                    <p class="text-2xl font-bold text-green-700">{{ $completedBorrows }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-xl transition border border-gray-100 mt-4">
            <h2 class="font-semibold mb-4 flex items-center gap-2 text-gray-700">
                <i data-lucide="activity" class="w-5 h-5 text-indigo-500"></i>
                Progress Peminjaman Mingguan
            </h2>
            <div class="w-full h-64">
                <canvas id="borrowChart"></canvas>
            </div>
        </div>

        <div
            class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition border border-gray-100 overflow-hidden mt-4">
            <div class="hidden md:block">
                <table class="w-full text-sm border-separate border-spacing-y-2">
                    <thead class="bg-indigo-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 text-left">Barang</th>
                            <th class="px-4 py-3 text-center">Jumlah</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3">Tanggal Pinjam</th>
                            <th class="px-4 py-3">Tanggal Kembali</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentBorrows as $borrow)
                            @foreach ($borrow->items as $item)
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'borrowed' => 'bg-blue-100 text-blue-700',
                                        'returned' => 'bg-green-100 text-green-700',
                                    ];
                                @endphp
                                <tr class="hover:bg-indigo-50 transition rounded-lg">
                                    <td class="px-4 py-3 font-medium text-gray-800">
                                        {{ optional($item->item)->name ?? 'Barang dihapus' }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <span
                                            class="px-2 py-1 text-xs rounded-lg bg-gray-100">{{ $item->amount }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span
                                            class="px-2 py-1 text-xs rounded-full font-medium {{ $statusColors[$borrow->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($borrow->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">{{ $borrow->borrowed_at->format('d M Y') }}</td>
                                    <td class="px-4 py-3 text-gray-600">
                                        {{ optional($borrow->returned_at)->format('d M Y') ?? '-' }}</td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-10 text-gray-400">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="p-3 bg-gray-100 rounded-full">
                                            <i data-lucide="inbox" class="w-6 h-6"></i>
                                        </div>
                                        <p class="font-medium">Belum ada peminjaman</p>
                                        <p class="text-xs text-gray-500">Silakan lakukan peminjaman terlebih dahulu</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="md:hidden divide-y">
                @forelse($recentBorrows as $borrow)
                    @foreach ($borrow->items as $item)
                        <div class="p-4 space-y-3 hover:bg-gray-50 transition rounded-xl">
                            <div class="flex justify-between items-start">
                                <h3 class="font-semibold text-gray-800">{{ optional($item->item)->name ?? '-' }}</h3>
                                <span
                                    class="px-2 py-1 text-[10px] rounded-full font-medium {{ $statusColors[$borrow->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($borrow->status) }}
                                </span>
                            </div>
                            <div class="flex justify-between text-xs text-gray-500">
                                <span>Jumlah: {{ $item->amount }}</span>
                                <span>{{ $borrow->borrowed_at->format('d M') }}</span>
                            </div>
                            <div class="text-xs text-gray-500">
                                Kembali: <span
                                    class="font-medium text-gray-700">{{ optional($borrow->returned_at)->format('d M Y') ?? '-' }}</span>
                            </div>
                        </div>
                    @endforeach
                @empty
                    <div class="p-10 text-center text-gray-400">
                        <div class="flex flex-col items-center gap-3">
                            <div class="p-3 bg-gray-100 rounded-full">
                                <i data-lucide="inbox" class="w-6 h-6"></i>
                            </div>
                            <p class="font-medium">Belum ada peminjaman</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const ctx = document.getElementById('borrowChart');
            if (ctx) {
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: @json($chartLabels),
                        datasets: [{
                            label: 'Jumlah Peminjaman',
                            data: @json($chartData),
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            borderColor: '#6366F1',
                            backgroundColor: 'rgba(99,102,241,0.1)',
                            pointBackgroundColor: '#6366F1',
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            pointHoverBackgroundColor: '#4F46E5'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false
                            }
                        },
                        interaction: {
                            mode: 'nearest',
                            axis: 'x',
                            intersect: false
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }
            if (window.lucide) lucide.createIcons();
        });
    </script>
</x-app-layout>
