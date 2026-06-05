<section id="preview-barang" class="px-4 lg:px-12 py-16" x-data="{ items: @js($barang ?? []) }">
    <h2 class="text-2xl font-bold text-center mb-12" data-aos="fade-up">Preview Data Barang</h2>

    <div class="overflow-x-auto bg-white/60 backdrop-blur-lg rounded-2xl shadow border border-white/40"
        data-aos="fade-up">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-[#2E236C] text-white">
                <tr>
                    <th class="px-6 py-3">Nama Barang</th>
                    <th class="px-6 py-3">Kategori</th>
                    <th class="px-6 py-3">Stok</th>
                    <th class="px-6 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                <template x-for="item in items" :key="item.id">
                    <tr class="border-b">
                        <td class="px-6 py-3" x-text="item.name"></td>
                        <td class="px-6 py-3" x-text="item.category"></td>
                        <td class="px-6 py-3" x-text="item.stock"></td>
                        <td class="px-6 py-3 font-semibold"
                            :class="{ 'text-green-600': item.status=='Tersedia', 'text-yellow-500': item.status=='Dipinjam', 'text-red-500': item.status=='Habis' }"
                            x-text="item.status">
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
</section>
