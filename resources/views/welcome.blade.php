<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventaris Sekolah</title>

    <link rel="preload" href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" as="style">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @endif

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-gradient-to-b from-gray-50 via-gray-100 to-gray-200 text-gray-900 min-h-screen">

    <header class="fixed w-full z-50 bg-[#1E1B4B]/95 text-white shadow-md backdrop-blur-sm" x-data="{ open: false }">
        <div class="max-w-7xl mx-auto px-4 lg:px-12 flex justify-between items-center h-16">
            <h1 class="text-lg lg:text-xl font-bold">Inventaris Sekolah</h1>

            <nav class="hidden lg:flex space-x-6 items-center text-sm">
                <a href="#fitur" class="hover:text-gray-300 transition">Fitur</a>
                <a href="#alur-sistem" class="hover:text-gray-300 transition">Sistem</a>
                <a href="#about" class="hover:text-gray-300 transition">Tentang</a>
                <a href="#faq" class="hover:text-gray-300 transition">FAQ</a>
                <a href="/login"
                    class="px-4 py-2 bg-white text-[#2E236C] rounded-lg shadow hover:scale-105 transition">Login</a>
                <a href="/register"
                    class="px-4 py-2 border border-white rounded hover:bg-white hover:text-[#2E236C] transition">Register</a>
            </nav>

            <button @click="open = !open" aria-label="Toggle menu" class="lg:hidden p-2 border rounded">☰</button>
        </div>

        <div x-show="open" x-transition class="lg:hidden bg-[#1E1B4B]/95 px-4 pb-4">
            <a href="#fitur" class="block py-2 text-sm hover:text-gray-300 transition">Fitur</a>
            <a href="#alur-sistem" class="block py-2 text-sm hover:text-gray-300 transition">Sistem</a>
            <a href="#about" class="block py-2 text-sm hover:text-gray-300 transition">Tentang</a>
            <a href="#faq" class="block py-2 text-sm hover:text-gray-300 transition">FAQ</a>
            <a href="/login"
                class="block py-2 mt-2 text-center bg-white text-[#2E236C] rounded hover:scale-105 transition">Login</a>
            <a href="/register"
                class="block py-2 mt-2 text-center border border-white text-white rounded hover:bg-white hover:text-[#2E236C] transition">Register</a>
        </div>
    </header>

    <main class="pt-28">
        <x-landing.hero />
        <x-landing.fitur :fiturs="$fiturs" />
        <x-landing.keunggulan :keunggulan="$keunggulan" />
        <x-landing.alur :alurSteps="$alurSteps" />
        <x-landing.preview :barang="$barang" />
        <x-landing.statistik :stats="$stats" />
        <x-landing.aktivitas :aktivitas="$aktivitas" />
        <x-landing.about :aboutFeatures="$aboutFeatures" />
        <x-landing.faq :faq="$faq" />
        <x-landing.cta />
    </main>

    <footer class="bg-[#1E1B4B] text-white py-16">
        <div class="max-w-7xl mx-auto px-4 lg:px-12 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="space-y-4">
                <h4 class="font-bold text-xl">Sistem Inventaris Sekolah</h4>
                <p class="text-gray-300 text-sm">Platform modern untuk mengelola inventaris, peminjaman, dan stok
                    sekolah secara efisien.</p>
            </div>
            <div class="space-y-2">
                <h5 class="font-semibold mb-2">Menu Cepat</h5>
                <ul class="space-y-1 text-gray-300 text-sm">
                    <li><a href="#fitur" class="hover:text-white transition">Fitur</a></li>
                    <li><a href="#about" class="hover:text-white transition">Tentang</a></li>
                    <li><a href="#alur-sistem" class="hover:text-white transition">Sistem</a></li>
                    <li><a href="#faq" class="hover:text-white transition">FAQ</a></li>
                    <li><a href="/login" class="hover:text-white transition">Login</a></li>
                    <li><a href="/register" class="hover:text-white transition">Register</a></li>
                </ul>
            </div>
            <div class="space-y-4">
                <h5 class="font-semibold mb-2">Kontak</h5>
                <p class="text-gray-300 text-sm">Email: smkn5telkom@gmail.com</p>
                <p class="text-gray-300 text-sm">Telepon: +62 812 3456 7890</p>
                <!-- Sosial Media -->
                <div class="flex items-center gap-4 mt-2">
                    <a href="https://instagram.com/sekolah" target="_blank"
                        class="text-pink-500 hover:text-pink-400 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2.2c3.2 0 3.584.012 4.85.07 1.17.055 1.97.24 2.43.405.59.21 1.012.46 1.456.904.445.445.694.866.904 1.456.165.46.35 1.26.405 2.43.058 1.266.07 1.65.07 4.85s-.012 3.584-.07 4.85c-.055 1.17-.24 1.97-.405 2.43-.21.59-.46 1.012-.904 1.456-.445.445-.866.694-1.456.904-.46.165-1.26.35-2.43.405-1.266.058-1.65.07-4.85.07s-3.584-.012-4.85-.07c-1.17-.055-1.97-.24-2.43-.405-.59-.21-1.012-.46-1.456-.904-.445-.445-.694-.866-.904-1.456-.165-.46-.35-1.26-.405-2.43C2.212 15.584 2.2 15.2 2.2 12s.012-3.584.07-4.85c.055-1.17.24-1.97.405-2.43.21-.59.46-1.012.904-1.456.445-.445.866-.694 1.456-.904.46-.165 1.26-.35 2.43-.405C8.416 2.212 8.8 2.2 12 2.2zm0 1.8a4.4 4.4 0 1 0 0 8.8 4.4 4.4 0 0 0 0-8.8zm5.5-.9a1.1 1.1 0 1 1 0 2.2 1.1 1.1 0 0 1 0-2.2z" />
                        </svg>
                    </a>
                    <a href="https://facebook.com/sekolah" target="_blank"
                        class="text-blue-500 hover:text-blue-400 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879v-6.987H7.898v-2.892h2.54V9.797c0-2.507 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.242 0-1.63.772-1.63 1.562v1.875h2.773l-.443 2.892h-2.33v6.987C18.343 21.128 22 16.991 22 12z" />
                        </svg>
                    </a>
                    <a href="https://twitter.com/sekolah" target="_blank"
                        class="text-sky-500 hover:text-sky-400 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M23 3a10.9 10.9 0 01-3.14 1.53A4.48 4.48 0 0022.4.36a9.1 9.1 0 01-2.88 1.1 4.52 4.52 0 00-7.72 4.13A12.85 12.85 0 013 2.1a4.52 4.52 0 001.4 6.03 4.48 4.48 0 01-2.05-.57v.06a4.52 4.52 0 003.63 4.43 4.52 4.52 0 01-2.04.08 4.52 4.52 0 004.21 3.13 9.05 9.05 0 01-5.6 1.94A9.32 9.32 0 010 19.54a12.8 12.8 0 006.95 2.04c8.34 0 12.9-6.91 12.9-12.9l-.01-.59A9.18 9.18 0 0023 3z" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-12 border-t border-white/20 pt-6 text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} Sistem Inventaris Sekolah. All rights reserved.
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/@ryangjchandler/alpine-tooltip@latest/dist/cdn.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            lucide.replace();
        });

        AOS.init({
            duration: 700,
            once: true,
            offset: 80,
            easing: 'ease-out-cubic'
        });
    </script>

</body>

</html>
