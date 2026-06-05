<section id="statistik" class="max-w-7xl mx-auto px-4 lg:px-12 py-16" x-data="statistikComponent(@js($stats ?? []))" x-init="init()">

    <!-- TITLE -->
    <div class="text-center mb-12" data-aos="fade-up">
        <h2 class="text-2xl sm:text-3xl font-bold mb-3">Statistik Sistem</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Lihat performa dan data inventaris secara real-time.
        </p>
    </div>

    <!-- STAT GRID -->
    <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6">
        <template x-for="(stat, i) in stats" :key="i">
            <div class="relative bg-white/60 backdrop-blur-lg p-6 rounded-2xl shadow border border-white/40 text-center"
                data-aos="zoom-in" :data-aos-delay="i * 100">

                <!-- ICON -->
                <div class="flex justify-center mb-2">
                    <i :data-lucide="stat.icon" class="w-6 h-6 text-[#2E236C]"></i>
                </div>

                <!-- COUNTER -->
                <div class="text-3xl font-bold text-[#2E236C] mb-1" x-text="stat.counter"></div>

                <!-- TITLE -->
                <p class="text-gray-600 text-sm" x-text="stat.title"></p>
            </div>
        </template>
    </div>
</section>

<script>
    function statistikComponent(statsFromBackend = []) {
        return {
            stats: statsFromBackend.map(s => ({
                ...s,
                counter: 0
            })),
            init() {
                this.animateCounters();
                this.$nextTick(() => lucide.createIcons());
            },
            animateCounters() {
                this.stats.forEach((s) => {
                    let current = 0;
                    const target = s.value ?? 0;
                    const step = Math.ceil(target / 100);
                    const interval = setInterval(() => {
                        current += step;
                        if (current >= target) {
                            current = target;
                            clearInterval(interval);
                        }
                        s.counter = current;
                    }, 20);
                });
            }
        }
    }
</script>
