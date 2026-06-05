<section id="keunggulan" class="max-w-7xl mx-auto px-4 lg:px-12 py-16" x-data="{ features: @js($keunggulan ?? []) }">

    <div class="text-center mb-12" data-aos="fade-up">
        <h2 class="text-2xl sm:text-3xl font-bold mb-3">Kenapa Pilih Sistem Ini?</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Sistem ini dirancang untuk kemudahan, keamanan, dan kecepatan penggunaan.
        </p>
    </div>

    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
        <template x-for="(f, i) in features" :key="i">
            <div class="bg-white/60 backdrop-blur-lg p-6 rounded-2xl shadow border border-white/40 text-center hover:scale-105 transition"
                data-aos="fade-up" :data-aos-delay="i * 100">

                <div class="flex justify-center mb-3">
                    <i :data-lucide="f.icon" class="w-8 h-8 text-[#2E236C]"></i>
                </div>

                <h3 class="text-lg font-semibold mb-1" x-text="f.title"></h3>
                <p class="text-gray-600 text-sm" x-text="f.desc"></p>
            </div>
        </template>
    </div>
</section>
