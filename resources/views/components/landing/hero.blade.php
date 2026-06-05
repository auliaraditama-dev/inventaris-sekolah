<section x-data="heroComponent()" x-init="init()" class="max-w-7xl mx-auto px-4 lg:px-12 py-12 lg:py-16">

    <div class="flex flex-col lg:flex-row items-center gap-10">

        <!-- TEXT -->
        <div class="flex-1 text-center lg:text-left">

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold mb-4 leading-tight">
                Sistem Inventaris Sekolah
            </h1>

            <p class="text-base sm:text-lg text-gray-600 mb-6">
                Kelola barang, peminjaman, dan stok dengan cepat, aman, dan modern dalam satu sistem.
            </p>

            <!-- CTA -->
            <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                <a href="/login"
                    class="flex items-center justify-center gap-2 px-6 py-3 bg-[#2E236C] text-white rounded-xl shadow hover:scale-105 transition">
                    <i data-lucide="rocket"></i>
                    Mulai Sekarang
                </a>
                <button @click="scrollToFitur()"
                    class="flex items-center justify-center gap-2 px-6 py-3 border border-[#2E236C] text-[#2E236C] rounded-xl hover:bg-[#2E236C] hover:text-white transition">
                    <i data-lucide="eye"></i>
                    Lihat Fitur
                </button>
            </div>

            <!-- BADGE -->
            <div class="mt-6 flex flex-wrap gap-4 justify-center lg:justify-start text-sm text-gray-500">
                <span class="flex items-center gap-2"><i data-lucide="check-circle" class="text-green-500"></i> Tanpa
                    Ribet</span>
                <span class="flex items-center gap-2"><i data-lucide="zap" class="text-yellow-500"></i> Real-time</span>
                <span class="flex items-center gap-2"><i data-lucide="shield-check" class="text-blue-500"></i>
                    Aman</span>
            </div>

        </div>

        <!-- SLIDER -->
        <div class="flex-1 relative w-full overflow-hidden" @mouseenter="pause()" @mouseleave="play()">

            <div class="flex transition-transform duration-500" :style="`transform: translateX(-${current * 100}%)`">
                <template x-for="(img, index) in slides" :key="index">
                    <img :src="img"
                        class="w-full flex-shrink-0 h-[240px] sm:h-[320px] lg:h-[380px] object-cover rounded-xl">
                </template>
            </div>

            <!-- LEFT -->
            <button @click="prev()"
                class="absolute left-3 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white p-2 rounded-full shadow">
                <i data-lucide="chevron-left"></i>
            </button>

            <!-- RIGHT -->
            <button @click="next()"
                class="absolute right-3 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white p-2 rounded-full shadow">
                <i data-lucide="chevron-right"></i>
            </button>

            <!-- DOT -->
            <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-2">
                <template x-for="(img, i) in slides" :key="i">
                    <button @click="goTo(i)" :class="current === i ? 'bg-[#2E236C] w-4' : 'bg-gray-300 w-2'"
                        class="h-2 rounded-full transition-all duration-300"></button>
                </template>
            </div>

        </div>

    </div>

</section>

<script>
    function heroComponent() {
        return {
            current: 0,
            interval: null,
            duration: 4000,
            slides: [
                'https://images.unsplash.com/photo-1581092795360-fd1ca04f0952?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1593642634367-d91a135587b5?auto=format&fit=crop&w=800&q=80',
                'https://images.pexels.com/photos/5720561/pexels-photo-5720561.jpeg?auto=compress&cs=tinysrgb&w=1200',
            ],
            init() {
                this.play()
                this.$nextTick(() => lucide.createIcons())
                document.addEventListener('visibilitychange', () => {
                    document.hidden ? this.pause() : this.play()
                })
            },

            play() {
                this.pause()
                this.interval = setInterval(() => this.next(), this.duration)
            },

            pause() {
                if (this.interval) clearInterval(this.interval)
            },

            next() {
                this.current = (this.current + 1) % this.slides.length
            },

            prev() {
                this.current = (this.current - 1 + this.slides.length) % this.slides.length
            },

            goTo(i) {
                this.current = i
            },

            scrollToFitur() {
                document.querySelector('#fitur')?.scrollIntoView({
                    behavior: 'smooth'
                })
            }
        }
    }
</script>
