<section id="alur-sistem" class="max-w-7xl mx-auto px-4 lg:px-12 py-16" x-data="{ steps: @js($alurSteps ?? []) }">

    <div class="text-center mb-12" data-aos="fade-up">
        <h2 class="text-2xl sm:text-3xl font-bold mb-3">Cara Kerja Sistem</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Ikuti alur kerja sistem inventaris sekolah secara sederhana dan efisien.
        </p>
    </div>

    <div class="grid md:grid-cols-4 gap-6">
        <template x-for="(step, i) in steps" :key="i">
            <div class="bg-white/60 backdrop-blur-lg p-6 rounded-xl shadow border border-white/40 text-center hover:scale-105 transition"
                data-aos="fade-up" :data-aos-delay="i * 100">

                <div class="text-2xl font-bold text-[#2E236C] mb-1" x-text="step.number"></div>
                <p class="text-gray-600 text-sm" x-text="step.desc"></p>
            </div>
        </template>
    </div>
</section>
