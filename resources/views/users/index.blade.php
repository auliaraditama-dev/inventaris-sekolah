<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-black flex items-center gap-2">
            <i data-lucide="users" class="w-5 h-5"></i> Daftar Users
        </h2>
    </x-slot>

    <!-- LOADING BAR -->
    <div x-show="loading" class="fixed top-0 left-0 h-1 bg-blue-600 z-50"
        style="width: 100%; animation: loadingBar 1s linear infinite;">
    </div>

    <style>
        @keyframes loadingBar {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }
    </style>

    <div class="py-6" x-data="userController()" x-init="init()">
        <div id="user-container" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- STATS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl shadow p-4 flex items-center gap-3">
                    <i data-lucide="users" class="w-6 h-6 text-gray-500"></i>
                    <div>
                        <div class="text-gray-500 text-sm">Total Users</div>
                        <div class="text-2xl font-bold">{{ $totalUsers }}</div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-4 flex items-center gap-3">
                    <i data-lucide="shield" class="w-6 h-6 text-red-600"></i>
                    <div>
                        <div class="text-sm text-gray-500">Admins</div>
                        <div class="text-2xl font-bold text-red-600">{{ $totalAdmins }}</div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-4 flex items-center gap-3">
                    <i data-lucide="user-check" class="w-6 h-6 text-yellow-500"></i>
                    <div>
                        <div class="text-sm text-gray-500">Staff</div>
                        <div class="text-2xl font-bold text-yellow-500">{{ $totalStaff }}</div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow p-4 flex items-center gap-3">
                    <i data-lucide="user" class="w-6 h-6 text-green-600"></i>
                    <div>
                        <div class="text-sm text-gray-500">Siswa</div>
                        <div class="text-2xl font-bold text-green-500">{{ $totalSiswa }}</div>
                    </div>
                </div>
            </div>

            <!-- SEARCH + FILTER -->
            <div class="flex flex-col md:flex-row md:justify-between gap-4">
                <div class="relative flex-1">
                    <input type="text" x-model="search" placeholder="Search user..."
                        class="w-full px-4 py-2 rounded-xl border focus:ring-[#2e236c]" />
                    <i data-lucide="search" class="absolute right-3 top-2.5 w-5 h-5 text-gray-400"></i>
                </div>

                <div class="flex flex-wrap gap-2">

                    <!-- ALL -->
                    <button @click="role=''"
                        :class="role === ''
                            ?
                            'bg-gray-900 text-white shadow-md scale-105' :
                            'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                        class="px-3 py-1.5 text-xs sm:text-sm rounded-lg transition-all duration-200 border border-transparent">
                        All
                    </button>

                    <!-- ADMIN -->
                    <button @click="role='admin'"
                        :class="role === 'admin'
                            ?
                            'bg-red-600 text-white shadow-md scale-105' :
                            'bg-red-50 text-red-600 hover:bg-red-100 border-red-200'"
                        class="px-3 py-1.5 text-xs sm:text-sm rounded-lg transition-all duration-200 border">
                        Admin
                    </button>

                    <!-- STAFF -->
                    <button @click="role='staff'"
                        :class="role === 'staff'
                            ?
                            'bg-yellow-500 text-white shadow-md scale-105' :
                            'bg-yellow-50 text-yellow-700 hover:bg-yellow-100 border-yellow-200'"
                        class="px-3 py-1.5 text-xs sm:text-sm rounded-lg transition-all duration-200 border">
                        Staff
                    </button>

                    <!-- SISWA -->
                    <button @click="role='siswa'"
                        :class="role === 'siswa'
                            ?
                            'bg-green-600 text-white shadow-md scale-105' :
                            'bg-green-50 text-green-600 hover:bg-green-100 border-green-200'"
                        class="px-3 py-1.5 text-xs sm:text-sm rounded-lg transition-all duration-200 border">
                        Siswa
                    </button>

                </div>
            </div>

            <!-- SKELETON -->
            <div x-show="loading" class="grid grid-cols-3 gap-4">
                <template x-for="i in 6">
                    <div class="bg-white p-4 rounded-xl shadow animate-pulse space-y-2">
                        <div class="h-4 bg-gray-300 rounded"></div>
                        <div class="h-3 bg-gray-200 rounded"></div>
                    </div>
                </template>
            </div>

            <!-- USERS -->
            <div x-show="!loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($users as $user)
                    <div class="bg-white p-4 rounded-xl shadow"
                        x-show="filter('{{ strtolower($user->name) }}','{{ strtolower($user->role) }}')">

                        <h3 x-html="highlight('{{ $user->name }}')" class="font-semibold"></h3>

                        <p class="text-sm text-gray-500">{{ $user->email }}</p>

                        <span
                            class="text-xs px-2 py-1 rounded-full
                            {{ $user->role == 'admin'
                                ? 'bg-red-100 text-red-700'
                                : ($user->role == 'staff'
                                    ? 'bg-yellow-100 text-yellow-700'
                                    : 'bg-green-100 text-green-700') }}">
                            {{ $user->role }}
                        </span>

                        <div class="flex gap-2 mt-2">
                            <button @click="edit({{ $user->id }}, '{{ $user->role }}')"
                                class="bg-blue-500 text-white px-2 py-1 rounded">Edit</button>

                            <button @click="hapus({{ $user->id }}, '{{ $user->name }}')"
                                class="bg-red-500 text-white px-2 py-1 rounded">Hapus</button>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

        <!-- MODAL EDIT -->
        <div x-show="showEdit" x-transition.opacity @keydown.escape.window="showEdit=false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">

            <div @click.away="showEdit=false" x-transition
                class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6 space-y-5">

                <!-- HEADER -->
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold flex items-center gap-2">
                        <i data-lucide="edit-3" class="w-5 h-5 text-blue-500"></i>
                        Edit Role User
                    </h3>

                    <button @click="showEdit=false" class="text-gray-400 hover:text-gray-700">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- FORM -->
                <form :action="'/users/' + id" method="POST" @submit="loading=true">
                    @csrf @method('PUT')

                    <!-- SELECT ROLE -->
                    <div>
                        <label class="text-sm text-gray-600">Role</label>
                        <select name="role" x-model="roleEdit"
                            class="w-full mt-1 border rounded-xl px-3 py-2 focus:ring-2 focus:ring-blue-500">
                            <option value="admin">Admin</option>
                            <option value="staff">Staff</option>
                            <option value="siswa">Siswa</option>
                        </select>
                    </div>

                    <!-- ACTION -->
                    <div class="flex justify-end gap-2 mt-5">
                        <button type="button" @click="showEdit=false"
                            class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200">
                            Batal
                        </button>

                        <button
                            class="px-4 py-2 rounded-lg bg-blue-600 text-white flex items-center gap-2 hover:bg-blue-700"
                            :disabled="loading">

                            <svg x-show="loading" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                            </svg>

                            <span x-text="loading ? 'Saving...' : 'Save'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL DELETE -->
        <div x-show="showDelete" x-transition.opacity @keydown.escape.window="showDelete=false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">

            <div @click.away="showDelete=false" x-transition
                class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6 space-y-5">

                <!-- HEADER -->
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold flex items-center gap-2 text-red-600">
                        <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                        Hapus User
                    </h3>

                    <button @click="showDelete=false" class="text-gray-400 hover:text-gray-700">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- CONTENT -->
                <div class="text-sm text-gray-600">
                    Kamu yakin ingin menghapus user:
                    <span class="font-semibold text-gray-900" x-text="name"></span> ?
                </div>

                <div class="bg-red-50 text-red-600 p-3 rounded-lg text-sm flex items-start gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 mt-0.5"></i>
                    Tindakan ini tidak bisa dibatalkan.
                </div>

                <!-- ACTION -->
                <form :action="'/users/' + id" method="POST" @submit="loading=true">
                    @csrf @method('DELETE')

                    <div class="flex justify-end gap-2 mt-4">
                        <button type="button" @click="showDelete=false"
                            class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200">
                            Batal
                        </button>

                        <button
                            class="px-4 py-2 rounded-lg bg-red-600 text-white flex items-center gap-2 hover:bg-red-700"
                            :disabled="loading">

                            <svg x-show="loading" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" stroke="currentColor"></circle>
                            </svg>

                            <span x-text="loading ? 'Deleting...' : 'Hapus'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
        function userController() {
            return {
                search: '',
                role: '',
                loading: false,
                id: null,
                name: '',
                roleEdit: '',
                showEdit: false,
                showDelete: false,
                loading: false,

                init() {
                    this.$watch('search', () => this.fetchData());
                    this.$watch('role', () => this.fetchData());
                },

                async fetchData(url = null) {
                    this.loading = true;

                    let endpoint = url ?
                        url + `&search=${this.search}&role=${this.role}` :
                        `?search=${this.search}&role=${this.role}`;

                    let res = await fetch(endpoint);
                    let html = await res.text();

                    let doc = new DOMParser().parseFromString(html, 'text/html');

                    if (url) {
                        document.querySelector('#user-container').innerHTML +=
                            doc.querySelector('#user-container').innerHTML;
                    } else {
                        document.querySelector('#user-container').innerHTML =
                            doc.querySelector('#user-container').innerHTML;
                    }

                    lucide.createIcons();
                    this.loading = false;
                },

                highlight(text) {
                    if (!this.search) return text;
                    let regex = new RegExp(`(${this.search})`, 'gi');
                    return text.replace(regex, '<span class="bg-yellow-300">$1</span>');
                },

                filter(name, role) {
                    return name.includes(this.search.toLowerCase()) &&
                        (this.role === '' || this.role === role);
                },

                edit(id, role) {
                    this.id = id;
                    this.roleEdit = role;
                    this.showEdit = true;
                },

                hapus(id, name) {
                    this.id = id;
                    this.name = name;
                    this.showDelete = true;
                }
            }
        }

        // INFINITE SCROLL
        window.addEventListener('scroll', () => {
            let bottom = window.innerHeight + window.scrollY >= document.body.offsetHeight - 100;
            if (bottom) {
                let next = document.querySelector('.pagination a[rel=next]');
                if (next) {
                    let alpine = document.querySelector('[x-data]').__x.$data;
                    alpine.fetchData(next.href);
                }
            }
        });

        document.addEventListener('DOMContentLoaded', () => lucide.createIcons());
    </script>
</x-app-layout>
