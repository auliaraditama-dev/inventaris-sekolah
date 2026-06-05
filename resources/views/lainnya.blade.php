{{-- resources/views/lainnya.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-4xl text-gray-900">Lainnya</h2>
        <p class="text-gray-500 mt-1">Semua informasi tambahan dan panduan penggunaan sistem inventaris sekolah.</p>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6 space-y-16">

        {{-- FAQ Section --}}
        <section>
            <h3 class="text-3xl font-extrabold text-indigo-600 mb-6 flex items-center gap-3">
                <!-- FAQ Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 10h.01M12 14h.01M16 10h.01M12 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                FAQ
            </h3>
            <div class="space-y-4">
                <!-- Accordion FAQ -->
                @php
                    $faqs = [
                        [
                            'question' => 'Bagaimana cara meminjam barang?',
                            'answer' => 'Login ke sistem, pilih barang, klik "Pinjam", tunggu persetujuan admin.',
                        ],
                        [
                            'question' => 'Bagaimana jika barang rusak?',
                            'answer' => 'Laporkan segera lewat menu peminjaman atau hubungi admin.',
                        ],
                        [
                            'question' => 'Berapa lama maksimal peminjaman?',
                            'answer' => 'Maksimal 7 hari untuk setiap barang, kecuali ada aturan khusus dari sekolah.',
                        ],
                        [
                            'question' => 'Bagaimana cara mengembalikan barang?',
                            'answer' =>
                                'Kembali ke admin, admin akan memverifikasi kondisi barang dan menutup peminjaman.',
                        ],
                        [
                            'question' => 'Apakah ada denda keterlambatan?',
                            'answer' => 'Ya, denda dapat dikenakan sesuai aturan sekolah.',
                        ],
                    ];
                @endphp
                @foreach ($faqs as $faq)
                    <div class="bg-indigo-50 rounded-xl shadow p-4 cursor-pointer hover:bg-indigo-100 transition"
                        x-data="{ open: false }">
                        <div @click="open = !open" class="flex justify-between items-center">
                            <h4 class="font-semibold text-lg">{{ $faq['question'] }}</h4>
                            <svg xmlns="http://www.w3.org/2000/svg" :class="{ 'rotate-180': open }"
                                class="h-5 w-5 transition-transform" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                        <div x-show="open" x-transition class="mt-2 text-gray-700">
                            {{ $faq['answer'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- About Section --}}
        <section>
            <h3 class="text-3xl font-extrabold text-purple-600 mb-6 flex items-center gap-3">
                <!-- Info Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-600" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 1010 10A10 10 0 0012 2z" />
                </svg>
                About
            </h3>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-purple-50 p-6 rounded-xl shadow hover:shadow-lg transition duration-300">
                    <h4 class="font-semibold text-xl mb-2">Sistem Inventaris Sekolah</h4>
                    <p class="text-gray-800">Sistem ini dibuat untuk mempermudah manajemen inventaris, pencatatan
                        peminjaman, dan laporan stok barang. Dibangun dengan Laravel & Tailwind CSS. Versi saat ini:
                        1.0.0</p>
                </div>
                <div class="bg-purple-50 p-6 rounded-xl shadow hover:shadow-lg transition duration-300">
                    <h4 class="font-semibold text-xl mb-2">Sejarah & Produksi</h4>
                    <p class="text-gray-800">Dikembangkan oleh siswa sebagai project sekolah untuk digitalisasi inventaris. Memiliki
                        fitur dashboard, laporan otomatis, notifikasi stok habis, dan keamanan berbasis role admin.</p>
                </div>
            </div>
        </section>

        {{-- Sosial Media Section --}}
        <section>
            <h3 class="text-3xl font-extrabold text-green-600 mb-6 flex items-center gap-3">
                <!-- Share Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 12v.01M12 12v.01M20 12v.01M4 6v.01M12 6v.01M20 6v.01M4 18v.01M12 18v.01M20 18v.01" />
                </svg>
                Sosial Media
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <a href="https://instagram.com/sekolah" target="_blank"
                    class="bg-pink-100 text-pink-600 p-4 rounded-xl flex items-center justify-center gap-2 hover:scale-105 transition transform shadow hover:shadow-lg">
                    <!-- Instagram SVG -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 2.2c3.2 0 3.584.012 4.85.07 1.17.055 1.97.24 2.43.405.59.21 1.012.46 1.456.904.445.445.694.866.904 1.456.165.46.35 1.26.405 2.43.058 1.266.07 1.65.07 4.85s-.012 3.584-.07 4.85c-.055 1.17-.24 1.97-.405 2.43-.21.59-.46 1.012-.904 1.456-.445.445-.866.694-1.456.904-.46.165-1.26.35-2.43.405-1.266.058-1.65.07-4.85.07s-3.584-.012-4.85-.07c-1.17-.055-1.97-.24-2.43-.405-.59-.21-1.012-.46-1.456-.904-.445-.445-.694-.866-.904-1.456-.165-.46-.35-1.26-.405-2.43C2.212 15.584 2.2 15.2 2.2 12s.012-3.584.07-4.85c.055-1.17.24-1.97.405-2.43.21-.59.46-1.012.904-1.456.445-.445.866-.694 1.456-.904.46-.165 1.26-.35 2.43-.405C8.416 2.212 8.8 2.2 12 2.2zm0 1.8c-3.17 0-3.548.012-4.8.07-1.04.05-1.605.22-1.977.367-.487.2-.835.44-1.2.805-.365.365-.605.713-.805 1.2-.147.372-.317.937-.367 1.977-.058 1.252-.07 1.63-.07 4.8s.012 3.548.07 4.8c.05 1.04.22 1.605.367 1.977.2.487.44.835.805 1.2.365.365.713.605 1.2.805.372.147.937.317 1.977.367 1.252.058 1.63.07 4.8.07s3.548-.012 4.8-.07c1.04-.05 1.605-.22 1.977-.367.487-.2.835-.44 1.2-.805.365-.365.605-.713.805-1.2.147-.372.317-.937.367-1.977.058-1.252.07-1.63.07-4.8s-.012-3.548-.07-4.8c-.05-1.04-.22-1.605-.367-1.977-.2-.487-.44-.835-.805-1.2-.365-.365-.713-.605-1.2-.805-.372-.147-.937-.317-1.977-.367-1.252-.058-1.63-.07-4.8-.07zM12 5.8a6.2 6.2 0 1 1 0 12.4 6.2 6.2 0 0 1 0-12.4zm0 1.8a4.4 4.4 0 1 0 0 8.8 4.4 4.4 0 0 0 0-8.8zm5.5-.9a1.1 1.1 0 1 1 0 2.2 1.1 1.1 0 0 1 0-2.2z" />
                    </svg>
                    Instagram
                </a>
                <a href="https://facebook.com/sekolah" target="_blank"
                    class="bg-blue-100 text-blue-600 p-4 rounded-xl flex items-center justify-center gap-2 hover:scale-105 transition transform shadow hover:shadow-lg">
                    <!-- Facebook SVG -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879v-6.987H7.898v-2.892h2.54V9.797c0-2.507 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.242 0-1.63.772-1.63 1.562v1.875h2.773l-.443 2.892h-2.33v6.987C18.343 21.128 22 16.991 22 12z" />
                    </svg>
                    Facebook
                </a>
                <a href="https://twitter.com/sekolah" target="_blank"
                    class="bg-sky-100 text-sky-600 p-4 rounded-xl flex items-center justify-center gap-2 hover:scale-105 transition transform shadow hover:shadow-lg">
                    <!-- Twitter SVG -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M23 3a10.9 10.9 0 01-3.14 1.53A4.48 4.48 0 0022.4.36a9.1 9.1 0 01-2.88 1.1 4.52 4.52 0 00-7.72 4.13A12.85 12.85 0 013 2.1a4.52 4.52 0 001.4 6.03 4.48 4.48 0 01-2.05-.57v.06a4.52 4.52 0 003.63 4.43 4.52 4.52 0 01-2.04.08 4.52 4.52 0 004.21 3.13 9.05 9.05 0 01-5.6 1.94A9.32 9.32 0 010 19.54a12.8 12.8 0 006.95 2.04c8.34 0 12.9-6.91 12.9-12.9l-.01-.59A9.18 9.18 0 0023 3z" />
                    </svg>
                    Twitter
                </a>
            </div>
        </section>

        {{-- Produksi / Info Tambahan --}}
        <section>
            <h3 class="text-3xl font-extrabold text-yellow-600 mb-6 flex items-center gap-3">
                <!-- Production Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-yellow-600" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 17v-2a4 4 0 014-4h4m2 6v-2a4 4 0 00-4-4h-1m-6 6h6" />
                </svg>
                Produksi / Info Tambahan
            </h3>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-yellow-50 p-6 rounded-xl shadow hover:shadow-lg transition duration-300">
                    <h4 class="font-semibold text-xl mb-2">Tim Pengembang</h4>
                    <p class="text-gray-800">Dikembangkan oleh siswa sebagai project sekolah dengan fokus pada keamanan, kecepatan, dan
                        kemudahan penggunaan. Semua fitur diuji untuk kelancaran operasional inventaris.</p>
                </div>
                <div class="bg-yellow-50 p-6 rounded-xl shadow hover:shadow-lg transition duration-300">
                    <h4 class="font-semibold text-xl mb-2">Fitur Baru</h4>
                    <ul class="list-disc ml-6 text-gray-800 space-y-1">
                        <li>Dashboard interaktif</li>
                        <li>Notifikasi stok habis</li>
                        <li>Laporan peminjaman otomatis</li>
                        <li>Role admin & user berbeda</li>
                        <li>Riwayat barang & arsip</li>
                    </ul>
                </div>
            </div>
        </section>

    </div>

    <!-- AlpineJS for FAQ accordion -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</x-app-layout>
