@props(['item'])

<div class="bg-white rounded-xl shadow border p-4 flex flex-col justify-between hover:shadow-md transition duration-200">
    {{-- HEADER BARANG --}}
    <div class="flex justify-between items-start gap-3">
        <div class="flex flex-col">
            <p class="font-semibold text-gray-800 text-base">{{ $item->name }}</p>
            <p class="text-xs text-gray-400">SKU: {{ $item->sku }}</p>
            <span class="text-xs text-gray-500">{{ $item->category->name ?? '-' }}</span>
        </div>

        {{-- STATUS BADGE --}}
        <div>
            @if ($item->stock == 0)
                <span class="inline-block px-3 py-1 text-red-700 bg-red-100 text-xs rounded-full font-medium">
                    Habis
                </span>
            @elseif($item->stock <= 5)
                <span class="inline-block px-3 py-1 text-yellow-800 bg-yellow-100 text-xs rounded-full font-medium">
                    {{ $item->stock }} tersisa
                </span>
            @else
                <span class="inline-block px-3 py-1 text-green-800 bg-green-100 text-xs rounded-full font-medium">
                    {{ $item->stock }} tersedia
                </span>
            @endif
        </div>
    </div>

    {{-- ACTION ICONS --}}
    <div class="flex justify-end items-center gap-4 mt-4">
        {{-- Lihat --}}
        <a href="{{ route('items.show', $item->id) }}" class="text-gray-500 hover:text-gray-800 transition"
            title="Lihat">
            <i data-lucide="eye" class="w-5 h-5"></i>
        </a>

        @admin
            {{-- Edit --}}
            <a href="{{ route('items.edit', $item->id) }}" class="text-blue-500 hover:text-blue-700 transition"
                title="Edit">
                <i data-lucide="pencil" class="w-5 h-5"></i>
            </a>

            {{-- Modal Delete --}}
            <div x-data="{ openDelete: false }" class="inline-block">
                <button @click="openDelete=true" class="text-red-500 hover:text-red-700 transition" title="Hapus">
                    <i data-lucide="trash-2" class="w-5 h-5"></i>
                </button>

                <div x-show="openDelete" x-cloak x-transition.opacity
                    class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">
                    <div @click.outside="openDelete=false" class="bg-white rounded-xl shadow-lg w-full max-w-sm p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <i data-lucide="trash-2" class="w-5 h-5 text-red-600"></i>
                            <h2 class="text-lg font-semibold text-gray-800">Hapus Barang</h2>
                        </div>
                        <p class="text-sm text-gray-500 leading-relaxed">
                            Apakah kamu yakin ingin menghapus barang ini? Tindakan ini tidak bisa dibatalkan.
                        </p>
                        <div class="flex justify-end gap-3 mt-5">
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
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        if (window.lucide) lucide.createIcons();
    });
</script>
