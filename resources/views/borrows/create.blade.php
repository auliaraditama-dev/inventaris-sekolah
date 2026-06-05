<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 flex items-center gap-2">
            <i data-lucide="shopping-cart" class="w-6 h-6 text-indigo-600"></i>
            Pinjam Barang
        </h2>
    </x-slot>

    <div x-data="borrowApp({{ $items->toJson() }})" x-init="init()" @keydown.window.prevent.slash="focusSearch()"
        @keydown.window.prevent.c="toggleCart()" class="max-w-7xl mx-auto px-4 py-6 space-y-6">

        <div class="flex gap-2">
            <div class="relative w-full">
                <i data-lucide="search" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                <input x-ref="searchInput" x-model="search" @input="searchItems()" type="text"
                    placeholder="Cari barang..." class="w-full border rounded-lg pl-9 pr-3 py-2">
            </div>
            <button @click="clearSearch()" class="border px-3 rounded-lg flex items-center gap-1">
                <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4" x-intersect.infinite="loadMoreItems()">
            <template x-if="items.length === 0 && !loading && !skeleton">
                <div class="col-span-full text-center text-gray-500 py-10 flex flex-col items-center gap-2">
                    <i data-lucide="alert-circle" class="w-8 h-8 text-gray-400"></i>
                    <span class="text-sm">Barang tidak ditemukan</span>
                </div>
            </template>

            <template x-for="item in items" :key="item.id">
                <div class="border rounded-xl p-4 space-y-3 hover:shadow-md transition relative">
                    <div>
                        <h3 class="font-semibold text-gray-800" x-text="item.name"></h3>
                        <span class="text-xs px-2 py-1 rounded" :class="stockColor(item.stock)"
                            x-text="item.stock + ' stok'"></span>
                        <span x-show="item.stock===0" class="absolute top-2 right-2 text-xs text-red-500">Habis</span>
                    </div>
                    <div class="flex gap-2">
                        <select x-model="conditionMap[item.id]" class="border rounded px-2 py-1 text-sm w-full">
                            <option value="baik">Baik</option>
                            <option value="rusak">Rusak</option>
                        </select>
                        <input type="number" min="1" x-model.number="amountMap[item.id] ??= 1"
                            class="w-16 border rounded text-center text-sm">
                    </div>
                    <button @click="flyToCart($event,item)" :disabled="item.stock == 0"
                        class="w-full py-2 rounded-lg text-white text-sm flex items-center justify-center gap-1"
                        :class="item.stock == 0 ? 'bg-gray-300 cursor-not-allowed' : 'bg-indigo-600 hover:bg-indigo-700'">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span x-text="item.stock > 0 ? 'Tambah' : 'Habis'"></span>
                    </button>
                </div>
            </template>

            <template x-if="skeleton">
                <div class="col-span-full grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    <template x-for="n in 8">
                        <div class="border rounded-xl p-4 space-y-3 animate-pulse">
                            <div class="h-5 bg-gray-200 rounded w-3/4"></div>
                            <div class="h-3 bg-gray-200 rounded w-1/3"></div>
                            <div class="flex gap-2">
                                <div class="h-8 bg-gray-200 rounded w-full"></div>
                                <div class="h-8 bg-gray-200 rounded w-16"></div>
                            </div>
                            <div class="h-10 bg-gray-300 rounded"></div>
                        </div>
                    </template>
                </div>
            </template>

            <template x-if="loading && !skeleton">
                <div class="col-span-full text-center py-4 text-gray-500">Memuat...</div>
            </template>
        </div>

        <div x-show="showCart" x-transition :style="'top:' + cartY + 'px; left:' + cartX + 'px;'"
            class="hidden md:block fixed w-80 bg-white border rounded-xl shadow-xl z-50 max-h-[70vh]">
            <div class="flex justify-between items-center px-3 py-2 border-b bg-gray-50 cursor-default">
                <div @mousedown="startDrag($event)"
                    class="flex items-center gap-1 select-none cursor-grab active:cursor-grabbing">
                    <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                    <span class="font-semibold">Keranjang</span>
                </div>
                <div class="flex gap-2">
                    <button @mousedown.stop.prevent @click="minimizeCart()">—</button>
                    <button @mousedown.stop.prevent @click="toggleCart()">✕</button>
                </div>
            </div>
            <div x-show="!minimized" class="p-3 max-h-60 overflow-y-auto">
                <template x-for="(item,index) in cart" :key="index">
                    <div class="flex justify-between items-center border-b py-2">
                        <div>
                            <p class="font-medium" x-text="item.name"></p>
                            <p class="text-xs text-gray-500" x-text="item.condition + ' • ' + item.amount"></p>
                        </div>
                        <div class="flex gap-2 items-center">
                            <button @click="removeFromCart(index)" class="text-red-500">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </template>
                <div x-show="cart.length===0" class="text-center text-gray-400 text-sm">Kosong</div>
            </div>
            <div x-show="!minimized" class="flex justify-between items-center px-3 py-2 border-t">
                <span class="text-sm flex items-center gap-1">
                    <i data-lucide="calculator" class="w-4 h-4"></i>
                    Total: <b x-text="total"></b>
                </span>
                <button @click="submitForm" class="bg-green-500 text-white px-3 py-1 rounded flex items-center gap-1">
                    <i data-lucide="check" class="w-4 h-4"></i> Pinjam
                </button>
            </div>
        </div>

        <div x-show="cart.length>0" x-transition
            class="md:hidden fixed inset-x-0 bottom-0 z-50 bg-white border-t rounded-t-xl shadow-xl">
            <div class="px-4 py-2 flex justify-between items-center border-b">
                <span class="font-semibold">Keranjang</span>
                <button @click="toggleCart()" class="text-gray-500 text-lg">✕</button>
            </div>
            <div class="max-h-64 overflow-y-auto px-4 py-2 space-y-2">
                <template x-for="(item,index) in cart" :key="index">
                    <div class="flex justify-between items-center border rounded-lg px-2 py-1">
                        <div class="flex-1 truncate">
                            <p class="text-sm font-medium truncate" x-text="item.name"></p>
                            <p class="text-xs text-gray-500" x-text="item.condition + ' • ' + item.amount"></p>
                        </div>
                        <button @click="removeFromCart(index)" class="ml-2 text-red-500">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </div>
                </template>
                <div x-show="cart.length===0" class="text-center text-gray-400 text-sm py-4">Kosong</div>
            </div>
            <div class="sticky bottom-0 bg-white border-t px-4 py-2 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <i data-lucide="calculator" class="w-4 h-4 text-gray-600"></i>
                    <span class="text-sm font-medium">Total: <b x-text="total"></b></span>
                </div>
                <button @click="submitForm()"
                    class="bg-green-500 text-white px-3 py-1 rounded-lg flex items-center gap-1">
                    <i data-lucide="check" class="w-4 h-4"></i> Pinjam
                </button>
            </div>
        </div>

        <div x-show="!showCart && cart.length > 0 && window.innerWidth>=768" @click="toggleCart()"
            class="fixed bottom-6 right-6 bg-indigo-600 text-white px-3 py-2 rounded-full shadow-lg cursor-pointer flex items-center gap-2 hover:bg-indigo-700 transition">
            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
            <span x-text="cart.length"></span>
        </div>

        <div x-show="toast.show" x-transition:enter="transition transform ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition transform ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4"
            class="fixed top-4 left-1/2 transform -translate-x-1/2 bg-black text-white px-4 py-2 rounded-lg flex items-center gap-2 z-50">
            <i data-lucide="check-circle" class="w-4 h-4"></i>
            <span x-text="toast.message"></span>
        </div>

        <div x-show="modal.show" class="fixed inset-0 flex items-center justify-center">
            <div class="bg-white p-6 rounded-xl text-center w-80 space-y-3">
                <i data-lucide="alert-circle" class="w-8 h-8 mx-auto text-red-500"></i>
                <h3 class="font-semibold" x-text="modal.title"></h3>
                <p class="text-sm text-gray-500" x-text="modal.message"></p>
                <button @click="modal.show=false"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg w-full flex items-center justify-center gap-1">
                    <i data-lucide="check"></i> OK
                </button>
            </div>
        </div>

    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        document.addEventListener("alpine:init", () => {
            Alpine.data('borrowApp', (initialItems) => ({
                items: initialItems,
                search: '',
                page: 1,
                loading: false,
                skeleton: true,
                cart: [],
                amountMap: {},
                conditionMap: {},
                showCart: true,
                minimized: false,
                cartX: window.innerWidth - 350,
                cartY: 120,
                isDragging: false,
                toast: {
                    show: false,
                    message: ''
                },
                modal: {
                    show: false,
                    title: '',
                    message: ''
                },
                nextPageData: [],
                init() {
                    this.loadCartServer();
                    this.fetchItems();
                    this.refreshIcons();
                },
                fetchItems() {
                    this.loading = this.skeleton = true;
                    this.page = 1;
                    fetch(`/api/items?search=${encodeURIComponent(this.search)}&page=1`).then(r => r
                            .json())
                        .then(d => {
                            this.items = d;
                            this.page = 2;
                            return fetch(
                                `/api/items?search=${encodeURIComponent(this.search)}&page=2`)
                        })
                        .then(r => r.json()).then(d => this.nextPageData = d)
                        .finally(() => {
                            this.loading = this.skeleton = false;
                            this.refreshIcons();
                        });
                },
                searchItems() {
                    this.items = [];
                    this.page = 1;
                    this.nextPageData = [];
                    this.loadMoreItems();
                },
                loadMoreItems() {
                    if (this.loading) return;
                    this.loading = true;
                    if (this.nextPageData.length) {
                        this.items.push(...this.nextPageData);
                        this.page++;
                        fetch(`/api/items?search=${encodeURIComponent(this.search)}&page=${this.page}`)
                            .then(r => r.json()).then(d => this.nextPageData = d)
                            .finally(() => {
                                this.loading = false;
                                this.refreshIcons();
                            });
                        return;
                    }
                    fetch(`/api/items?search=${encodeURIComponent(this.search)}&page=${this.page}`)
                        .then(r => r.json())
                        .then(d => {
                            if (d.length) {
                                this.items.push(...d);
                                this.page++;
                            }
                        })
                        .finally(() => {
                            this.loading = false;
                            this.refreshIcons();
                        });
                },
                loadCartServer() {
                    fetch('/api/cart').then(r => r.json()).then(d => {
                        if (d.length) this.cart = d
                    }).catch(() => this.loadCartLocalBackup());
                },
                loadCartLocalBackup() {
                    this.cart = JSON.parse(localStorage.getItem('borrowCart') || '[]');
                },
                saveCart() {
                    localStorage.setItem('borrowCart', JSON.stringify(this.cart));
                },
                saveCartServer() {
                    fetch('/api/cart/save', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(this.cart)
                    }).catch(() => {});
                },
                flyToCart(e, item) {
                    this.addToCart(item);
                    this.showToast('Ditambahkan ke keranjang');
                },
                addToCart(item) {
                    if (item.stock <= 0) return this.showModal('Stok habis', 'Barang tidak tersedia');
                    const amount = this.amountMap[item.id] || 1;
                    const condition = this.conditionMap[item.id] || 'baik';
                    const exist = this.cart.find(i => i.id === item.id && i.condition === condition);
                    exist ? exist.amount += amount : this.cart.push({
                        id: item.id,
                        name: item.name,
                        amount,
                        condition
                    });
                    this.saveCart();
                    this.saveCartServer();
                    this.refreshIcons();
                },
                removeFromCart(i) {
                    this.cart.splice(i, 1);
                    this.saveCart();
                    this.saveCartServer();
                    this.showToast('Item dihapus.');
                },
                submitForm() {
                    if (!this.cart.length) return this.showModal('Keranjang kosong',
                        'Tambahkan barang terlebih dahulu');
                    const f = document.createElement('form');
                    f.method = 'POST';
                    f.action = '{{ route('borrows.store') }}';
                    const c = document.createElement('input');
                    c.name = '_token';
                    c.value = '{{ csrf_token() }}';
                    f.appendChild(c);
                    this.cart.forEach((item, index) => ['item_id', 'amount', 'condition'].forEach(k => {
                        const inp = document.createElement('input');
                        inp.name = `items[${index}][${k}]`;
                        inp.value = k === 'item_id' ? item.id : item[k];
                        f.appendChild(inp);
                    }));
                    document.body.appendChild(f);
                    f.submit();
                },
                get total() {
                    return this.cart.reduce((a, b) => a + b.amount, 0);
                },
                focusSearch() {
                    this.$refs.searchInput.focus();
                },
                clearSearch() {
                    this.search = '';
                    this.items = [];
                    this.page = 1;
                    this.nextPageData = [];
                    this.loadMoreItems();
                },
                stockColor(s) {
                    return s <= 2 ? 'bg-red-100 text-red-600' : s <= 5 ?
                        'bg-yellow-100 text-yellow-600' : 'bg-green-100 text-green-600';
                },
                refreshIcons() {
                    this.$nextTick(() => window.lucide?.createIcons());
                },
                toggleCart() {
                    this.showCart = !this.showCart;
                },
                minimizeCart() {
                    this.minimized = !this.minimized;
                },
                startDrag(e) {
                    this.isDragging = true;
                    const w = 320,
                        h = 400;
                    const move = ev => {
                        if (!this.isDragging) return;
                        this.cartX = Math.min(Math.max(0, ev.clientX - 150), window.innerWidth - w);
                        this.cartY = Math.min(Math.max(0, ev.clientY - 20), window.innerHeight - h);
                    };
                    const stop = () => {
                        this.isDragging = false;
                        this.savePosition();
                        window.removeEventListener('mousemove', move);
                        window.removeEventListener('mouseup', stop);
                    };
                    window.addEventListener('mousemove', move);
                    window.addEventListener('mouseup', stop);
                },
                showToast(msg) {
                    this.toast = {
                        show: true,
                        message: msg
                    };
                    setTimeout(() => this.toast.show = false, 2000);
                },
                showModal(t, msg) {
                    this.modal = {
                        show: true,
                        title: t,
                        message: msg
                    };
                },
                savePosition() {
                    localStorage.setItem('cartPos', JSON.stringify({
                        x: this.cartX,
                        y: this.cartY
                    }));
                }
            }));
        });
        document.addEventListener("alpine:updated", () => window.lucide?.createIcons());
    </script>
</x-app-layout>
