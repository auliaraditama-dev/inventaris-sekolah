<section id="about" class="max-w-7xl mx-auto px-4 lg:px-12 py-16" x-data='{features: {!! json_encode($aboutFeatures) !!}}'>

    <div class="text-center mb-12" data-aos="fade-up">
        <h2 class="text-3xl sm:text-4xl font-bold mb-3">Tentang Sistem</h2>
        <p class="text-gray-600 max-w-3xl mx-auto">
            Sistem ini membantu sekolah mengelola inventaris secara digital, modern, dan efisien. Semua fitur kami
            dirancang agar mudah digunakan, aman, dan realtime.
        </p>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <template x-for="(f, i) in features" :key="i">
            <div class="bg-white/40 backdrop-blur-lg p-6 rounded-3xl shadow-lg border border-white/30 hover:scale-105 transition transform duration-300"
                data-aos="zoom-in" :data-aos-delay="i * 120" @mouseenter="$el.classList.add('shadow-2xl')"
                @mouseleave="$el.classList.remove('shadow-2xl')">

                <div class="w-16 h-16 mb-4 flex items-center justify-center rounded-xl text-2xl transition-all duration-300"
                    :class="{
                        'bg-indigo-100 text-indigo-600': f.icon === 'monitor',
                        'bg-green-100 text-green-600': f.icon === 'refresh-cw',
                        'bg-red-100 text-red-600': f.icon === 'shield',
                        'bg-yellow-100 text-yellow-600': f.icon === 'smartphone'
                    }">
                    <i :data-lucide="f.icon" class="animate-pulse"></i>
                </div>

                <h3 class="text-lg font-semibold mb-2" x-text="f.title"></h3>
                <p class="text-gray-700 text-sm mb-2" x-text="f.desc"></p>

                <div class="flex flex-wrap gap-1 mb-2">
                    <template x-for="(tag, j) in f.tags ?? ['Modern', 'Cepat', 'Aman']" :key="j">
                        <span class="text-xs px-2 py-1 bg-indigo-200/50 rounded-full text-indigo-700 font-medium"
                            x-text="tag"></span>
                    </template>
                </div>

                <div class="mt-4 flex justify-end" x-data="{ show: false }">
                    <button @mouseenter="show=true" @mouseleave="show=false" class="text-gray-400 hover:text-gray-600">
                        <i data-lucide="info"></i>
                    </button>
                    <div x-show="show" class="absolute bg-gray-700 text-white text-xs px-2 py-1 rounded mt-6 right-0">
                        Info lebih lanjut
                    </div>
                </div>

                <ul class="mt-4 text-sm text-gray-600 list-disc list-inside">
                    <template x-for="point in f.points ?? []" :key="point">
                        <li x-text="point"></li>
                    </template>
                </ul>

            </div>
        </template>
    </div>

</section>
