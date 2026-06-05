<x-app-layout>
    <x-slot name="header">
        <h2 class="flex items-center gap-2 text-lg sm:text-xl font-semibold text-black">
            <i data-lucide="user"></i>
            Profile Inventaris
        </h2>
    </x-slot>

    @php
        $stats = [
            [
                'label' => 'Total Barang',
                'value' => $totalItems ?? 0,
                'color' => 'text-gray-900',
                'icon' => 'boxes',
                'iconColor' => 'text-[#2e236c]',
            ],
            [
                'label' => 'Dipinjam',
                'value' => $borrowedItems ?? 0,
                'color' => 'text-yellow-500',
                'icon' => 'arrow-up-right',
                'iconColor' => 'text-yellow-500',
            ],
            [
                'label' => 'Dikembalikan',
                'value' => $returnedItems ?? 0,
                'color' => 'text-green-500',
                'icon' => 'check-circle',
                'iconColor' => 'text-green-500',
            ],
        ];
    @endphp

    <div x-data="profilePage()" x-init="init()" x-cloak
        class="min-h-screen py-6 sm:py-10 bg-gray-900 rounded-none sm:rounded-2xl">
        <div class="max-w-7xl px-4 sm:px-6 mx-auto space-y-6">

            <!-- HEADER -->
            <div class="p-4 sm:p-6 text-white shadow-lg bg-[#2e236c] rounded-xl sm:rounded-2xl">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

                    <div
                        class="flex flex-col sm:flex-row items-center sm:items-start gap-4 sm:gap-5 text-center sm:text-left">

                        <!-- LOADING -->
                        <template x-if="loading">
                            <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-5">
                                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-white/20 animate-pulse"></div>
                                <div class="space-y-2">
                                    <div class="w-32 h-4 bg-white/20 rounded animate-pulse"></div>
                                    <div class="w-40 h-3 bg-white/10 rounded animate-pulse"></div>
                                    <div class="w-24 h-3 bg-white/10 rounded animate-pulse"></div>
                                </div>
                            </div>
                        </template>

                        <!-- DATA -->
                        <template x-if="!loading">
                            <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-5">
                                <div
                                    class="flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 text-xl sm:text-2xl font-bold rounded-full bg-white/20">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>

                                <div class="space-y-1">
                                    <h3
                                        class="flex items-center justify-center sm:justify-start gap-2 text-lg sm:text-xl font-semibold">
                                        <i data-lucide="badge-check" class="w-5 h-5"></i>
                                        {{ auth()->user()->name }}
                                    </h3>

                                    <p
                                        class="flex items-center justify-center sm:justify-start gap-2 text-xs sm:text-sm text-white/70 break-all">
                                        <i data-lucide="mail" class="w-4 h-4"></i>
                                        {{ auth()->user()->email }}
                                    </p>

                                    <span
                                        class="inline-flex items-center justify-center sm:justify-start gap-1 px-3 py-1 mt-2 text-xs rounded-full bg-white/10">
                                        <i data-lucide="shield" class="w-3 h-3"></i>
                                        {{ auth()->user()->role ?? 'User' }}
                                    </span>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- BUTTON -->
                    <div class="flex flex-col sm:flex-row gap-2 sm:gap-3 w-full sm:w-auto">
                        <a href="#form-profile"
                            class="w-full sm:w-auto flex justify-center items-center gap-2 px-4 py-2 text-sm font-medium bg-white text-[#2e236c] rounded-lg">
                            <i data-lucide="edit" class="w-4 h-4"></i>
                            Edit
                        </a>

                        <a href="{{ route('dashboard') }}"
                            class="w-full sm:w-auto flex justify-center items-center gap-2 px-4 py-2 text-sm text-white bg-gray-800 rounded-lg">
                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <!-- STATS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                @foreach ($stats as $stat)
                    <div class="flex items-center justify-between p-4 sm:p-5 bg-white shadow rounded-xl">

                        <!-- LOADING -->
                        <template x-if="loading">
                            <div class="flex items-center justify-between w-full">
                                <div class="space-y-2">
                                    <div class="w-24 h-3 bg-gray-200 rounded animate-pulse"></div>
                                    <div class="w-16 h-6 bg-gray-300 rounded animate-pulse"></div>
                                </div>
                                <div class="w-8 h-8 bg-gray-200 rounded animate-pulse"></div>
                            </div>
                        </template>

                        <!-- DATA -->
                        <template x-if="!loading">
                            <div class="flex items-center justify-between w-full">
                                <div>
                                    <p class="text-xs sm:text-sm text-gray-500">{{ $stat['label'] }}</p>
                                    <h3 class="text-xl sm:text-2xl font-bold {{ $stat['color'] }}">
                                        {{ $stat['value'] }}
                                    </h3>
                                </div>
                                <i data-lucide="{{ $stat['icon'] }}"
                                    class="w-6 h-6 sm:w-8 sm:h-8 {{ $stat['iconColor'] }}"></i>
                            </div>
                        </template>

                    </div>
                @endforeach
            </div>

            <!-- MAIN -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- LEFT -->
                <div class="space-y-6 lg:col-span-2">

                    <!-- PROFILE -->
                    <div id="form-profile" class="p-4 sm:p-6 bg-white shadow rounded-2xl">
                        <h3 class="flex items-center gap-2 mb-4 text-base sm:text-lg font-semibold text-gray-900">
                            <i data-lucide="user-cog"></i>
                            Informasi Profile
                        </h3>

                        <div x-show="!loading">
                            @include('profile.partials.update-profile-information-form')
                        </div>

                        <div x-show="loading" class="space-y-3">
                            <div class="h-4 bg-gray-200 rounded animate-pulse"></div>
                            <div class="h-4 bg-gray-200 rounded animate-pulse"></div>
                            <div class="h-4 bg-gray-200 rounded animate-pulse"></div>
                        </div>
                    </div>

                    <!-- PASSWORD -->
                    <div class="p-4 sm:p-6 bg-white shadow rounded-2xl">
                        <h3 class="flex items-center gap-2 mb-4 text-base sm:text-lg font-semibold text-gray-900">
                            <i data-lucide="lock"></i>
                            Update Password
                        </h3>

                        <div x-show="!loading">
                            @include('profile.partials.update-password-form')
                        </div>

                        <div x-show="loading" class="space-y-3">
                            <div class="h-4 bg-gray-200 rounded animate-pulse"></div>
                            <div class="h-4 bg-gray-200 rounded animate-pulse"></div>
                        </div>
                    </div>

                    <!-- DELETE -->
                    <div class="p-4 sm:p-6 bg-white border border-red-200 shadow rounded-2xl">
                        <h3 class="flex items-center gap-2 mb-4 text-base sm:text-lg font-semibold text-red-600">
                            <i data-lucide="trash-2"></i>
                            Hapus Akun
                        </h3>

                        <div x-show="!loading">
                            @include('profile.partials.delete-user-form')
                        </div>

                        <div x-show="loading" class="h-4 bg-red-100 rounded animate-pulse"></div>
                    </div>

                </div>

                <!-- RIGHT -->
                <div class="space-y-6">
                    <div class="p-4 sm:p-6 text-white shadow bg-[#2e236c] rounded-2xl">
                        <h3 class="flex items-center gap-2 mb-3 text-sm font-semibold">
                            <i data-lucide="info"></i>
                            Info Akun
                        </h3>

                        <div class="space-y-2 text-xs sm:text-sm">
                            <p class="flex items-center gap-2">
                                <i data-lucide="check-circle" class="w-4 h-4"></i>
                                Status: Aktif
                            </p>

                            <p class="flex items-center gap-2">
                                <i data-lucide="calendar" class="w-4 h-4"></i>
                                {{ auth()->user()->created_at->format('d M Y') }}
                            </p>

                            <p class="flex items-center gap-2">
                                <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                                {{ count($activities ?? []) }} Aktivitas
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <script>
        function profilePage() {
            return {
                loading: true,
                init() {
                    setTimeout(() => {
                        this.loading = false
                        this.renderIcons()
                    }, 1200)
                },
                renderIcons() {
                    this.$nextTick(() => {
                        if (window.lucide) {
                            lucide.createIcons()
                        }
                    })
                }
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons()
        })
    </script>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</x-app-layout>
