<section id="aktivitas" class="px-4 lg:px-12 py-16" x-data="{ logs: @js($aktivitas ?? []) }">
    <h2 class="text-2xl font-bold text-center mb-12" data-aos="fade-up">Aktivitas Terbaru</h2>

    <div class="space-y-4 max-w-3xl mx-auto">
        <template x-for="log in logs" :key="log.id">
            <div class="bg-white/60 backdrop-blur-lg p-4 rounded-xl shadow border border-white/40" data-aos="fade-up"
                :data-aos-delay="log.delay || 0">
                <p class="text-gray-700" x-html="log.icon + ' ' + log.text"></p>
                <span class="text-xs text-gray-500" x-text="log.time"></span>
            </div>
        </template>
    </div>
</section>
