@props([])

<div class="flex flex-col items-center gap-4 py-12 text-center">
    <div class="w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center bg-gray-100 rounded-full">
        <i data-lucide="package-search" class="w-8 h-8 sm:w-10 sm:h-10 text-gray-300"></i>
    </div>
    <p class="text-base sm:text-lg font-semibold text-gray-600">
        Oops! Belum ada barang di inventaris.
    </p>
    <p class="text-xs sm:text-sm text-gray-400 max-w-xs">
        Segera tambahkan barang baru untuk mulai mengelola inventaris sekolah.
    </p>
    @admin
        <a href="{{ route('items.create') }}"
            class="mt-3 inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 sm:px-5 py-2 rounded-lg text-sm shadow transition">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Barang
        </a>
    @endadmin
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        if (window.lucide) lucide.createIcons();
    });
</script>
