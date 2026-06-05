<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Inventory System') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background: radial-gradient(circle at top, #1f2937, #020617);
        }

        .glass {
            backdrop-filter: blur(16px);
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .1);
        }

        .input-modern {
            @apply w-full px-4 py-3 rounded-xl bg-gray-900/40 border border-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition;
        }

        .btn-primary {
            @apply w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold transition;
        }

        .fade-in {
            animation: fadeIn .6s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center text-white px-4">

    <div class="fixed inset-0 bg-black/60 -z-10"></div>

    <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 shadow-2xl rounded-3xl overflow-hidden">

        <div class="hidden lg:flex flex-col justify-between p-10 bg-gradient-to-br from-indigo-700 to-purple-800">

            <div class="space-y-4">
                <h1 class="text-4xl font-bold leading-tight">Inventory System</h1>
                <p class="text-indigo-200">Kelola barang lebih cepat, aman, dan modern.</p>
            </div>

            <div class="space-y-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                        <i data-lucide="package"></i>
                    </div>
                    <p>Manajemen stok real-time</p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                        <i data-lucide="bar-chart-3"></i>
                    </div>
                    <p>Laporan otomatis</p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                        <i data-lucide="shield-check"></i>
                    </div>
                    <p>Keamanan tingkat tinggi</p>
                </div>
            </div>

            <div class="text-sm text-indigo-200">
                © {{ date('Y') }} Inventory App
            </div>
        </div>

        <div class="glass p-6 sm:p-10 lg:p-12 fade-in flex flex-col justify-center">
            {{ $slot }}
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('input').forEach(i => i.classList.add('input-modern'));
            document.querySelectorAll('button[type="submit"]').forEach(b => b.classList.add('btn-primary'));
            lucide.createIcons();
        });
    </script>

</body>

</html>
