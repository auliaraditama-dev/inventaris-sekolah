@php
    use SimpleSoftwareIO\QrCode\Facades\QrCode;
@endphp

<x-app-layout>
    <div class="max-w-4xl mx-auto py-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Detail Barang</h1>
        <div class="bg-white rounded-2xl shadow p-6 grid md:grid-cols-2 gap-8">

            <div class="space-y-5">
                <div>
                    <p class="text-sm text-gray-500">Nama Barang</p>
                    <p class="text-lg font-semibold">{{ $item->name }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">SKU</p>
                    <p class="text-lg font-semibold">{{ $item->sku }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Kategori</p>
                    <p class="text-lg font-semibold">{{ $item->category->name ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Stok</p>
                    @php
                        $stock = $item->stock;
                        $stockClass =
                            $stock == 0
                                ? 'bg-red-100 text-red-700'
                                : ($stock <= 5
                                    ? 'bg-yellow-100 text-yellow-700'
                                    : 'bg-green-100 text-green-700');
                        $stockText = $stock == 0 ? 'Habis' : ($stock <= 5 ? "$stock (Menipis)" : "$stock (Aman)");
                    @endphp
                    <span class="{{ $stockClass }} px-3 py-1 rounded text-sm">{{ $stockText }}</span>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Deskripsi</p>
                    <p class="text-gray-700">{{ $item->description ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Tanggal Dibuat</p>
                    <p class="text-gray-700">{{ $item->created_at->format('d M Y') }}</p>
                </div>

                <div class="flex flex-wrap gap-3 mt-4">
                    @auth
                        @if (in_array(auth()->user()->role, ['siswa', 'staff']))
                            <a href="{{ route('borrows.create', ['item_id' => $item->id]) }}"
                                class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded shadow transition">Pinjam</a>
                        @endif
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('items.edit', $item->id) }}"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shadow transition">Edit</a>

                            <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded shadow transition"
                                onclick="openModal('deleteModal')">
                                Hapus
                            </button>
                        @endif
                    @endauth
                    <a href="{{ route('items.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow transition">Kembali</a>
                </div>
            </div>

            <div class="flex flex-col items-center justify-center space-y-4 text-center">
                <h2 class="font-semibold text-lg">QR Code Barang</h2>
                <div class="bg-gray-100 p-6 rounded-xl shadow-inner">
                    {!! QrCode::size(200)->generate(route('items.scan', ['qr' => $item->qr_code])) !!}
                </div>
                <p class="text-sm text-gray-500">Scan QR ini untuk melakukan peminjaman barang</p>
            </div>

        </div>
    </div>

    <div id="deleteModal"
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 opacity-0 pointer-events-none transition-opacity duration-300">
        <div
            class="bg-white rounded-2xl shadow-lg p-6 max-w-md w-full transform scale-95 transition-transform duration-300">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Hapus Barang</h3>
            <p class="text-gray-600 mb-6">Apakah kamu yakin ingin menghapus barang <span
                    class="font-medium">{{ $item->name }}</span> ini?</p>
            <div class="flex justify-end gap-3">
                <button onclick="closeModal('deleteModal')"
                    class="px-4 py-2 rounded bg-gray-300 hover:bg-gray-400 transition">Batal</button>
                <form action="{{ route('items.destroy', $item->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-4 py-2 rounded bg-red-500 hover:bg-red-600 text-white transition">Hapus</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove('opacity-0', 'pointer-events-none');
            modal.querySelector('div').classList.remove('scale-95');
            modal.querySelector('div').classList.add('scale-100');
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            const modalContent = modal.querySelector('div');
            modalContent.classList.remove('scale-100');
            modalContent.classList.add('scale-95');
            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0');

            setTimeout(() => {
                modal.classList.add('pointer-events-none');
            }, 300);
        }
    </script>
</x-app-layout>
