<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 sm:gap-0">
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i data-lucide="home" class="w-6 h-6 text-indigo-600"></i>
                Dashboard Staff
            </h1>
            <span class="text-sm text-gray-500">{{ now()->format('l, d M Y') }}</span>
        </div>

        @if ($taskSummary['pending'] > 0 || $taskSummary['not_returned'] > 0)
            <div
                class="bg-white border-l-4 border-indigo-500 shadow rounded-lg p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 hover:shadow-lg transition">
                <div class="flex items-start gap-3">
                    <i data-lucide="bell" class="w-6 h-6 text-indigo-500 mt-1"></i>
                    <div class="text-sm">
                        <p class="font-semibold text-gray-800">Ada tugas yang perlu diproses</p>
                        <div class="flex flex-wrap gap-4 mt-1 text-gray-600">
                            @if ($taskSummary['pending'] > 0)
                                <span><b class="text-yellow-600">{{ $taskSummary['pending'] }}</b> menunggu
                                    approval</span>
                            @endif
                            @if ($taskSummary['not_returned'] > 0)
                                <span><b class="text-red-600">{{ $taskSummary['not_returned'] }}</b> belum
                                    dikembalikan</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex gap-2">
                    @if ($taskSummary['pending'] > 0)
                        <a href="{{ route('borrows.index', ['status' => 'pending']) }}"
                            class="px-3 py-1.5 text-xs bg-yellow-500 text-white rounded hover:bg-yellow-600">Approve</a>
                    @endif
                    @if ($taskSummary['not_returned'] > 0)
                        <a href="{{ route('borrows.index', ['status' => 'borrowed']) }}"
                            class="px-3 py-1.5 text-xs bg-red-500 text-white rounded hover:bg-red-600">Return</a>
                    @endif
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            @php
                $cards = [
                    [
                        'label' => 'Peminjaman Hari Ini',
                        'value' => $todayBorrows,
                        'icon' => 'package',
                        'color' => 'text-indigo-500',
                    ],
                    [
                        'label' => 'Pending Hari Ini',
                        'value' => $todayPending,
                        'icon' => 'clock',
                        'color' => 'text-yellow-500',
                    ],
                    [
                        'label' => 'Selesai Hari Ini',
                        'value' => $todayReturned,
                        'icon' => 'check-circle',
                        'color' => 'text-green-500',
                    ],
                    [
                        'label' => 'Progress',
                        'value' => $progress . '%',
                        'icon' => 'activity',
                        'color' => 'text-green-500',
                    ],
                ];
            @endphp

            @foreach ($cards as $card)
                <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition flex flex-col gap-3">
                    <p class="text-sm text-gray-500">{{ $card['label'] }}</p>
                    <p class="text-2xl font-bold {{ $card['label'] !== 'Progress' ? $card['color'] : '' }}">
                        {{ $card['value'] }}</p>
                    @if ($card['label'] === 'Progress')
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full transition-all"
                                style="width: {{ $progress }}%"></div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
            <h2 class="font-semibold mb-4 flex items-center gap-2 text-gray-700">
                <i data-lucide="activity" class="w-5 h-5 text-indigo-500"></i>
                Aktivitas Mingguan
            </h2>
            <div class="w-full h-64">
                <canvas id="activityChart"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h2 class="font-semibold mb-4 flex items-center gap-2 text-gray-700">
                    <i data-lucide="check-circle" class="w-5 h-5 text-indigo-500"></i>
                    Tugas Hari Ini
                </h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span>Verifikasi Peminjaman</span>
                        <a href="{{ route('borrows.index', ['status' => 'pending']) }}"
                            class="text-yellow-500 font-semibold hover:underline">
                            {{ $taskSummary['pending'] }}
                        </a>
                    </div>
                    <div class="flex justify-between">
                        <span>Belum Dikembalikan</span>
                        <a href="{{ route('borrows.index', ['status' => 'borrowed']) }}"
                            class="text-red-500 font-semibold hover:underline">
                            {{ $taskSummary['not_returned'] }}
                        </a>
                    </div>
                    <div class="flex justify-between">
                        <span>Pengembalian Hari Ini</span>
                        <span class="text-blue-500 font-semibold">{{ $taskSummary['return_today'] }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Stok Hampir Habis</span>
                        <span class="text-orange-500 font-semibold">{{ $taskSummary['low_stock'] }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition col-span-2">
                <h2 class="font-semibold mb-4 flex items-center gap-2 text-gray-700">
                    <i data-lucide="clock" class="w-5 h-5 text-indigo-500"></i>
                    Aktivitas Terbaru
                </h2>
                <div class="space-y-3 max-h-72 overflow-y-auto">
                    @forelse($activities as $log)
                        <div class="flex items-start gap-3 border-b pb-2">
                            <i data-lucide="{{ $log->type == 'in' ? 'arrow-down-circle' : 'arrow-up-circle' }}"
                                class="w-5 h-5 mt-1 {{ $log->type == 'in' ? 'text-green-500' : 'text-red-500' }}"></i>
                            <div class="text-sm">
                                <p>{{ $log->type == 'in' ? 'Barang Masuk' : 'Barang Keluar' }} -
                                    {{ $log->item->name ?? '-' }}</p>
                                <span class="text-gray-400 text-xs">{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-gray-400">
                            <i data-lucide="inbox" class="w-6 h-6 mx-auto mb-2"></i>
                            Belum ada aktivitas
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="overflow-x-auto bg-white rounded-xl shadow border">
            <div class="hidden md:block">
                <table class="w-full text-sm">
                    <thead class="bg-indigo-50 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-left">User</th>
                            <th class="px-4 py-3 text-left">Barang</th>
                            <th class="px-4 py-3 text-center">Jumlah</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($tasks as $borrow)
                            @foreach ($borrow->items as $item)
                                <tr class="hover:bg-indigo-50 transition">
                                    <td class="px-4 py-3 font-medium">{{ $borrow->user->name }}</td>
                                    <td class="px-4 py-3">{{ optional($item->item)->name ?? 'Barang dihapus' }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <span
                                            class="px-2 py-1 text-xs rounded text-white
                                        {{ $item->amount <= 2 ? 'bg-red-500' : ($item->amount <= 5 ? 'bg-yellow-500' : 'bg-green-500') }}">
                                            {{ $item->amount }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center">@include('components.borrow-status', ['status' => $borrow->status])</td>
                                    <td class="px-4 py-3">{{ $borrow->borrowed_at->format('d M Y') }}</td>
                                    <td class="px-4 py-3 text-center">@include('components.borrow-actions', ['borrow' => $borrow])</td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-6 text-gray-400">
                                    <div class="flex flex-col items-center gap-2">
                                        <i data-lucide="check-circle" class="w-6 h-6"></i>
                                        Tidak ada tugas saat ini
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="md:hidden divide-y">
                @forelse($tasks as $borrow)
                    @foreach ($borrow->items as $item)
                        <div class="p-4 space-y-2 border-b hover:bg-indigo-50 transition rounded-lg">
                            <div class="flex justify-between items-center">
                                <h3 class="font-semibold text-gray-800">{{ $borrow->user->name }}</h3>
                                @include('components.borrow-status', ['status' => $borrow->status])
                            </div>
                            <p class="text-sm text-gray-600">{{ optional($item->item)->name ?? '-' }}</p>
                            <div class="flex justify-between text-xs text-gray-500">
                                <span>Jumlah: {{ $item->amount }}</span>
                                <span>{{ $borrow->borrowed_at->format('d M') }}</span>
                            </div>
                            <div class="flex gap-2 mt-2">@include('components.borrow-actions', ['borrow' => $borrow])</div>
                        </div>
                    @endforeach
                @empty
                    <div class="p-6 text-center text-gray-400">
                        <i data-lucide="check-circle" class="w-6 h-6 mx-auto mb-2"></i>
                        Tidak ada tugas
                    </div>
                @endforelse
            </div>
        </div>

        @if ($pending > 5)
            <div class="bg-yellow-100 border border-yellow-300 text-yellow-700 p-4 rounded-lg flex items-center gap-2">
                <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                Banyak peminjaman pending, segera proses!
            </div>
        @endif

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            new Chart(document.getElementById('activityChart'), {
                type: 'line',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        data: @json($chartData),
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        borderColor: '#6366F1',
                        backgroundColor: 'rgba(99,102,241,0.1)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
            if (window.lucide) lucide.createIcons();
        });
    </script>
</x-app-layout>
