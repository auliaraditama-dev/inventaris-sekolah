<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-indigo-700 flex items-center gap-2">
            <i data-lucide="clipboard-list" class="w-6 h-6"></i>
            Daftar Peminjaman
        </h2>
    </x-slot>

    <div class="space-y-6">

        {{-- Filter & Search --}}
        <x-borrow-filter-search :routeName="route('borrows.index')" searchName="search" statusName="status" />

        {{-- Flash Messages --}}
        @foreach (['success', 'error'] as $msg)
            @if (session($msg))
                <div
                    class="p-3 rounded-lg {{ $msg === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ session($msg) }}
                </div>
            @endif
        @endforeach

        {{-- Table Desktop --}}
        <div class="overflow-x-auto bg-white rounded-xl shadow border">
            <div class="hidden md:block">
                <table class="w-full text-sm">
                    <thead class="bg-indigo-50 text-gray-700 uppercase text-xs tracking-wider sticky top-0 z-10">
                        <tr>
                            <th class="px-4 py-3 text-left">User</th>
                            <th class="px-4 py-3 text-left">Barang</th>
                            <th class="px-4 py-3 text-center">Jumlah</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3">Tanggal Pinjam</th>
                            <th class="px-4 py-3">Tanggal Kembali</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($borrows as $borrow)
                            @foreach ($borrow->items ?? [] as $borrowItem)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">{{ $borrow->user->name }}</td>
                                    <td class="px-4 py-3">{{ $borrowItem->item->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center">{{ $borrowItem->amount }}</td>
                                    <td class="px-4 py-3 text-center">
                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-yellow-100 text-yellow-700',
                                                'borrowed' => 'bg-blue-100 text-blue-700',
                                                'returned' => 'bg-green-100 text-green-700',
                                                'rejected' => 'bg-red-100 text-red-700',
                                            ];
                                        @endphp
                                        <span
                                            class="px-2 py-1 rounded text-xs {{ $statusColors[$borrow->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($borrow->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">{{ $borrow->borrowed_at->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3">{{ $borrow->returned_at?->format('d/m/Y') ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center flex justify-center gap-1">
                                        {{-- Approve Button --}}
                                        @if ($borrow->status === 'pending' && auth()->user()->role !== 'siswa')
                                            <form action="{{ route('borrows.approve', $borrow) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="px-2 py-1 bg-blue-600 text-white rounded text-xs">Setujui</button>
                                            </form>

                                            {{-- Reject Button --}}
                                            <form action="{{ route('borrows.reject', $borrow) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="px-2 py-1 bg-red-600 text-white rounded text-xs">Tolak</button>
                                            </form>
                                        @endif

                                        {{-- Return Button --}}
                                        @if ($borrow->status === 'borrowed')
                                            <form action="{{ route('borrows.return', $borrow) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="px-2 py-1 bg-green-600 text-white rounded text-xs">Kembalikan</button>
                                            </form>
                                        @endif

                                        {{-- PDF --}}
                                        <a href="{{ route('borrows.pdf', $borrow->id) }}" target="_blank"
                                            class="px-2 py-1 bg-indigo-600 text-white rounded text-xs">PDF</a>
                                    </td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-6 text-gray-400">
                                    <div class="flex flex-col items-center gap-2">
                                        <i data-lucide="inbox" class="w-6 h-6"></i>
                                        Belum ada data peminjaman
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile --}}
            <div class="md:hidden divide-y">
                @forelse($borrows as $borrow)
                    @foreach ($borrow->items ?? [] as $borrowItem)
                        <div class="p-4">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-semibold">{{ $borrowItem->item->name ?? '-' }}</span>
                                <span
                                    class="text-sm {{ $statusColors[$borrow->status] ?? 'bg-gray-100 text-gray-700' }} px-2 py-1 rounded">
                                    {{ ucfirst($borrow->status) }}
                                </span>
                            </div>
                            <div class="flex flex-col text-xs text-gray-600 gap-1 mb-2">
                                <span>User: {{ $borrow->user->name }}</span>
                                <span>Jumlah: {{ $borrowItem->amount }}</span>
                                <span>Pinjam: {{ $borrow->borrowed_at->format('d/m/Y') }}</span>
                                <span>Kembali: {{ $borrow->returned_at?->format('d/m/Y') ?? '-' }}</span>
                            </div>
                            <div class="flex gap-2">
                                @if ($borrow->status === 'pending' && auth()->user()->role !== 'siswa')
                                    <form action="{{ route('borrows.approve', $borrow) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="flex-1 px-2 py-1 bg-blue-600 text-white rounded text-xs">Setujui</button>
                                    </form>

                                    <form action="{{ route('borrows.reject', $borrow) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="flex-1 px-2 py-1 bg-red-600 text-white rounded text-xs">Tolak</button>
                                    </form>
                                @endif

                                @if ($borrow->status === 'borrowed')
                                    <form action="{{ route('borrows.return', $borrow) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="flex-1 px-2 py-1 bg-green-600 text-white rounded text-xs">Kembalikan</button>
                                    </form>
                                @endif
                                <a href="{{ route('borrows.pdf', $borrow->id) }}" target="_blank"
                                    class="flex-1 px-2 py-1 bg-indigo-600 text-white rounded text-xs text-center">PDF</a>
                            </div>
                        </div>
                    @endforeach
                @empty
                    <div class="p-6 text-center text-gray-400">
                        <i data-lucide="inbox" class="w-6 h-6 mx-auto mb-2"></i>
                        Belum ada peminjaman
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $borrows->withQueryString()->links() }}
        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            window.lucide && lucide.createIcons();
        });
    </script>
</x-app-layout>
