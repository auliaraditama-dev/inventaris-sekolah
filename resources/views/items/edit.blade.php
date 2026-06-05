@php
    use SimpleSoftwareIO\QrCode\Facades\QrCode;
@endphp

<x-app-layout>
    <div class="max-w-6xl mx-auto py-8 space-y-8">

        {{-- HEADER --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                    <i data-lucide="edit" class="w-6 h-6"></i> Edit Barang
                </h1>
                <p class="text-gray-500 text-sm">Perbarui informasi barang inventaris sekolah</p>
            </div>
            <a href="{{ route('items.index') }}"
                class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg flex items-center gap-2 text-sm">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
            </a>
        </div>

        {{-- GRID LAYOUT --}}
        <div class="grid lg:grid-cols-3 gap-8">

            {{-- INFO & QR --}}
            <div class="space-y-6">

                {{-- INFO BARANG --}}
                <div class="bg-white rounded-2xl shadow p-6 border">
                    <h2 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <i data-lucide="box"></i> Informasi Barang
                    </h2>
                    <div class="space-y-3 text-sm">
                        <p><span class="text-gray-500">Nama:</span> <span
                                class="font-semibold text-gray-800">{{ $item->name }}</span></p>
                        <p><span class="text-gray-500">SKU:</span> <span
                                class="font-semibold text-gray-800">{{ $item->sku }}</span></p>
                        <p><span class="text-gray-500">Kategori:</span> <span
                                class="font-semibold">{{ $item->category->name ?? '-' }}</span></p>
                    </div>
                </div>

                {{-- QR CODE --}}
                <div class="bg-white rounded-2xl shadow p-6 border text-center">
                    <h2 class="font-semibold text-gray-700 mb-4 flex items-center justify-center gap-2">
                        <i data-lucide="qr-code"></i> QR Code
                    </h2>
                    <div class="flex justify-center">{!! QrCode::size(180)->generate(route('items.scan', ['qr' => $item->qr_code])) !!}</div>
                    <p class="text-xs text-gray-500 mt-3">Scan untuk peminjaman barang</p>
                </div>

            </div>

            {{-- FORM EDIT --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow p-8 border">
                    <h2 class="text-lg font-semibold text-gray-700 mb-6 flex items-center gap-2">
                        <i data-lucide="settings"></i> Form Edit Barang
                    </h2>

                    <form action="{{ route('items.update', $item->id) }}" method="POST" class="space-y-6">
                        @csrf @method('PUT')

                        {{-- INPUT GRID --}}
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="text-sm text-gray-600">Nama Barang</label>
                                <input type="text" name="name" value="{{ old('name', $item->name) }}"
                                    class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-indigo-400">
                            </div>
                            <div>
                                <label class="text-sm text-gray-600">SKU</label>
                                <input type="text" name="sku" value="{{ old('sku', $item->sku) }}"
                                    class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-indigo-400">
                            </div>
                            <div>
                                <label class="text-sm text-gray-600">Kategori</label>
                                <select name="category_id"
                                    class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-indigo-400">
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-sm text-gray-600">Stok</label>
                                <input type="number" name="stock" value="{{ old('stock', $item->stock) }}"
                                    class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-indigo-400">
                            </div>
                        </div>

                        {{-- STATUS STOK --}}
                        <p class="text-sm text-gray-500 mb-2">Status Stok</p>
                        <span
                            class="px-3 py-1 rounded text-xs {{ $item->stock == 0 ? 'bg-red-100 text-red-700' : ($item->stock <= 5 ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700') }}">
                            {{ $item->stock == 0 ? 'Stok Habis' : ($item->stock <= 5 ? 'Stok Menipis' : 'Stok Aman') }}
                        </span>

                        {{-- DESKRIPSI --}}
                        <div>
                            <label class="text-sm text-gray-600">Deskripsi</label>
                            <textarea name="description" rows="4"
                                class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-indigo-400">{{ old('description', $item->description) }}</textarea>
                        </div>

                        {{-- TOMBOL --}}
                        <div class="flex gap-3 pt-4">
                            <button type="submit"
                                class="bg-indigo-500 hover:bg-indigo-600 text-white px-3 sm:px-5 py-2 rounded-lg flex items-center justify-center gap-1 sm:gap-2">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                <span class="text-[10px] sm:text-sm">Simpan</span>
                                <span class="hidden sm:inline">Perubahan</span>
                            </button>
                            <a href="{{ route('items.show', $item->id) }}"
                                class="bg-gray-500 hover:bg-gray-600 text-white px-3 sm:px-5 py-2 rounded-lg flex items-center justify-center gap-1 sm:gap-2">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                                <span class="text-[10px] sm:text-sm">Detail</span>
                                <span class="hidden sm:inline">Barang</span>
                            </a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
</x-app-layout>
