<x-app-layout>
    <div class="max-w-6xl mx-auto py-6 px-4">
        <div class="mb-6 flex items-center justify-between">
            <x-slot name="header">
                <h2 class="font-bold text-2xl text-red-600 flex items-center gap-2">
                    <i data-lucide="trash" class="w-6 h-6"></i>
                    Barang Dihapus
                </h2>
            </x-slot>
            <a href="{{ route('items.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gray-600 hover:bg-gray-700 text-white text-sm transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
            </a>
        </div>

        <div class="hidden md:block bg-white rounded-2xl shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">Nama</th>
                            <th class="px-6 py-3">SKU</th>
                            <th class="px-6 py-3">Kategori</th>
                            <th class="px-6 py-3">Stok</th>
                            <th class="px-6 py-3">Dihapus</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($items as $item)
                            @php
                                $stock = $item->stock;
                                $stockClass =
                                    $stock == 0
                                        ? 'bg-red-100 text-red-700'
                                        : ($stock <= 5
                                            ? 'bg-yellow-100 text-yellow-700'
                                            : 'bg-green-100 text-green-700');
                            @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 font-medium text-gray-800">{{ $item->name }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $item->sku }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $item->category->name ?? '-' }}</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="{{ $stockClass }} px-3 py-1 rounded text-xs font-medium">{{ $stock }}</span>
                                </td>
                                <td class="px-6 py-4 text-gray-500 text-xs">{{ $item->deleted_at->format('d M Y H:i') }}
                                </td>
                                <td class="px-6 py-4 text-right flex justify-end gap-2">
                                    <form action="{{ route('items.restore', $item->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-green-500 hover:bg-green-600 text-white text-xs transition">
                                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i> Restore
                                        </button>
                                    </form>

                                    @if ($item->borrowItems()->whereHas('borrow', fn($q) => $q->whereNull('returned_at'))->exists())
                                        <button type="button"
                                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-gray-400 text-white text-xs cursor-not-allowed"
                                            onclick="showBorrowedNotification('{{ $item->name }}')">
                                            <i data-lucide="alert-triangle" class="w-4 h-4"></i> Tidak Bisa Hapus
                                        </button>
                                    @else
                                        <button type="button"
                                            class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs transition"
                                            onclick="openDeleteModal({{ $item->id }}, '{{ $item->name }}')">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-10 text-gray-400">
                                    <div class="flex flex-col items-center gap-2">
                                        <i data-lucide="trash-2" class="w-8 h-8"></i>
                                        <p>Tidak ada data di trash</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="md:hidden space-y-4">
            @forelse ($items as $item)
                @php
                    $stock = $item->stock;
                    $stockClass =
                        $stock == 0
                            ? 'bg-red-100 text-red-700'
                            : ($stock <= 5
                                ? 'bg-yellow-100 text-yellow-700'
                                : 'bg-green-100 text-green-700');
                @endphp
                <div class="bg-white rounded-2xl shadow p-4 space-y-2">
                    <div class="flex justify-between items-center">
                        <h2 class="text-lg font-semibold text-gray-800">{{ $item->name }}</h2>
                        <span class="text-gray-500 text-xs">{{ $item->deleted_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex flex-col gap-1 text-gray-600 text-sm">
                        <p><span class="font-medium">SKU:</span> {{ $item->sku }}</p>
                        <p><span class="font-medium">Kategori:</span> {{ $item->category->name ?? '-' }}</p>
                        <p><span class="font-medium">Stok:</span>
                            <span
                                class="{{ $stockClass }} px-2 py-1 rounded text-xs font-medium">{{ $stock }}</span>
                        </p>
                    </div>
                    <div class="flex gap-2 pt-2">
                        <form action="{{ route('items.restore', $item->id) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit"
                                class="w-full py-2 rounded-lg bg-green-500 hover:bg-green-600 text-white text-sm font-medium transition">
                                Restore
                            </button>
                        </form>

                        @if ($item->borrowItems()->whereHas('borrow', fn($q) => $q->whereNull('returned_at'))->exists())
                            <button type="button"
                                class="w-full py-2 rounded-lg bg-gray-400 text-white text-sm font-medium cursor-not-allowed"
                                onclick="showBorrowedNotification('{{ $item->name }}')">
                                Tidak Bisa Hapus
                            </button>
                        @else
                            <button type="button"
                                class="w-full py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-medium transition"
                                onclick="openDeleteModal({{ $item->id }}, '{{ $item->name }}')">
                                Hapus
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="flex flex-col items-center gap-2 py-10 text-gray-400">
                    <i data-lucide="trash-2" class="w-10 h-10"></i>
                    <p>Tidak ada data di trash</p>
                </div>
            @endforelse
        </div>

        @if ($items->hasPages())
            <div class="mt-4">{{ $items->links() }}</div>
        @endif
    </div>

    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center h-full px-4">
            <div id="deleteModalContent"
                class="bg-white rounded-xl w-full max-w-md p-6 space-y-4 transform transition-all scale-95 opacity-0">
                <h3 class="text-lg font-semibold text-gray-800">Hapus Permanen</h3>
                <p id="deleteMessage" class="text-gray-600"></p>
                <div class="flex justify-end gap-2">
                    <button type="button"
                        class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400 text-sm font-medium"
                        onclick="closeDeleteModal()">Batal</button>
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-medium">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div id="borrowedNotification" class="fixed inset-0 bg-black bg-opacity-40 hidden z-50">
        <div class="flex items-center justify-center h-full">
            <div class="bg-white px-6 py-4 rounded-xl shadow-lg text-center max-w-xs transform scale-95 transition-all">
                <p id="borrowedMessage" class="text-gray-800 font-medium text-sm"></p>
                <button onclick="closeBorrowedNotification()"
                    class="mt-2 px-4 py-1 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function openDeleteModal(id, name) {
            const modal = document.getElementById('deleteModal');
            const modalContent = document.getElementById('deleteModalContent');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
            document.getElementById('deleteMessage').innerText =
                "Apakah Anda yakin ingin menghapus permanen: " + name + "?";
            document.getElementById('deleteForm').action = "{{ url('items-force-delete') }}/" + id;
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            const modalContent = document.getElementById('deleteModalContent');
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');
            setTimeout(() => modal.classList.add('hidden'), 150);
        }

        function showBorrowedNotification(name) {
            const notif = document.getElementById('borrowedNotification');
            notif.querySelector('#borrowedMessage').innerText =
                "Barang '" + name + "' sedang dipinjam, tidak bisa dihapus!";
            notif.classList.remove('hidden');
            setTimeout(() => {
                notif.querySelector('div').classList.remove('scale-95');
                notif.querySelector('div').classList.add('scale-100');
            }, 10);
        }

        function closeBorrowedNotification() {
            const notif = document.getElementById('borrowedNotification');
            notif.querySelector('div').classList.add('scale-95');
            setTimeout(() => notif.classList.add('hidden'), 150);
        }
    </script>
</x-app-layout>
