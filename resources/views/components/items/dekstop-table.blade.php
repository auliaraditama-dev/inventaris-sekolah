@props(['items', 'categories'])

<div class="overflow-x-auto bg-white rounded-xl shadow border">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wider sticky top-0 z-10">
            <tr>
                <th class="px-6 py-3 text-left">Barang</th>
                <th class="px-6 py-3 text-left hidden md:table-cell">Kategori</th>
                <th class="px-6 py-3 text-left">Stok</th>
                <th class="px-6 py-3 text-right">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">
            @forelse($items as $item)
                <tr class="hover:bg-gray-50 transition-colors duration-200">
                    {{-- NAMA & SKU --}}
                    <td class="px-6 py-4 flex items-center gap-3">
                        <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-blue-100 text-blue-600">
                            <i data-lucide="package" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">{{ $item->name }}</p>
                            <p class="text-xs text-gray-400">SKU: {{ $item->sku }}</p>
                        </div>
                    </td>

                    {{-- KATEGORI --}}
                    <td class="px-6 py-4 hidden md:table-cell">
                        <span class="bg-gray-100 text-gray-700 text-xs px-3 py-1 rounded-full">
                            {{ $item->category->name ?? '-' }}
                        </span>
                    </td>

                    {{-- STOK --}}
                    <td class="px-6 py-4">
                        @if ($item->stock == 0)
                            <span class="flex items-center gap-2 text-red-600 text-sm">
                                <i data-lucide="x-circle" class="w-4 h-4"></i> Habis
                            </span>
                        @elseif($item->stock <= 5)
                            <span class="flex items-center gap-2 text-yellow-600 text-sm">
                                <i data-lucide="alert-triangle" class="w-4 h-4"></i> {{ $item->stock }} tersisa
                            </span>
                        @else
                            <span class="flex items-center gap-2 text-green-600 text-sm">
                                <i data-lucide="check-circle" class="w-4 h-4"></i> {{ $item->stock }} tersedia
                            </span>
                        @endif
                    </td>

                    {{-- AKSI --}}
                    <td class="px-6 py-4 flex justify-end items-center gap-2">
                        {{-- Lihat --}}
                        <a href="{{ route('items.show', $item->id) }}"
                            class="flex items-center gap-1 px-3 py-1 text-sm bg-gray-200 rounded-lg hover:bg-gray-300 text-gray-700 transition">
                            <i data-lucide="eye" class="w-4 h-4"></i> Lihat
                        </a>

                        {{-- Edit & Delete --}}
                        @admin
                            <a href="{{ route('items.edit', $item->id) }}"
                                class="flex items-center gap-1 px-3 py-1 text-sm bg-blue-500 rounded-lg hover:bg-blue-600 text-white transition">
                                <i data-lucide="pencil" class="w-4 h-4"></i> Edit
                            </a>

                            {{-- Modal Delete --}}
                            <div x-data="{ openDelete: false }" class="inline-block">
                                <button @click="openDelete=true"
                                    class="flex items-center gap-1 px-3 py-1 text-sm bg-red-500 rounded-lg hover:bg-red-600 text-white transition">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus
                                </button>

                                <div x-show="openDelete" x-cloak x-transition.opacity
                                    class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">
                                    <div @click.outside="openDelete=false"
                                        class="bg-white rounded-xl shadow-lg w-full max-w-sm p-6">
                                        <h2 class="text-lg font-semibold mb-2 text-gray-800">Hapus Barang</h2>
                                        <p class="text-sm text-gray-500 mb-4">
                                            Apakah kamu yakin ingin menghapus barang ini? Tindakan ini tidak bisa
                                            dibatalkan.
                                        </p>
                                        <div class="flex justify-end gap-3">
                                            <button @click="openDelete=false"
                                                class="px-4 py-2 text-sm bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                                                Batal
                                            </button>
                                            <form action="{{ route('items.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-4 py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endadmin
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-16 text-gray-400">
                        <div class="flex flex-col items-center gap-3">
                            <i data-lucide="package-search" class="w-10 h-10 text-gray-300"></i>
                            <p class="text-sm font-medium">Belum ada data barang</p>
                            @admin
                                <a href="{{ route('items.create') }}"
                                    class="mt-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition">
                                    Tambah Barang
                                </a>
                            @endadmin
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        if (window.lucide) lucide.createIcons();
    });
</script>
