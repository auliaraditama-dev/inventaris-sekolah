@props(['fiturs' => []])

<section id="fitur" x-data="fiturComponent(@js($fiturs ?? []))" x-init="init()" class="max-w-7xl mx-auto px-4 lg:px-12 py-16">

    {{-- HEADER --}}
    <div class="text-center mb-12" data-aos="fade-up">
        <h2 class="text-2xl sm:text-3xl font-bold mb-3">
            Fitur Unggulan
        </h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Semua fitur penting untuk sistem inventaris modern.
        </p>
    </div>

    {{-- GRID --}}
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

        <template x-for="(fitur, index) in items" :key="index">
            <div class="group bg-white rounded-2xl p-6 shadow hover:shadow-xl transition duration-300"
                data-aos="fade-up" :data-aos-delay="index * 100">

                {{-- ICON --}}
                <div class="w-12 h-12 flex items-center justify-center rounded-xl mb-4" :class="fitur.color">
                    <i :data-lucide="fitur.icon"></i>
                </div>

                {{-- TITLE --}}
                <h3 class="font-semibold text-lg mb-2 group-hover:text-[#2E236C]" x-text="fitur.title">
                </h3>

                {{-- DESC --}}
                <p class="text-sm text-gray-600 mb-4" x-text="fitur.desc">
                </p>

                {{-- FOOTER --}}
                <div class="flex items-center justify-between text-sm">

                    <span class="flex items-center gap-1 text-green-500">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                        Aktif
                    </span>

                    <button @click="detail(fitur)" class="flex items-center gap-1 text-[#2E236C] hover:underline">
                        Detail
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>

                </div>

            </div>
        </template>

    </div>

    {{-- MODAL --}}
    <div x-show="selected" x-transition class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">

        <div class="bg-white rounded-2xl max-w-md w-full p-6 relative">

            {{-- CLOSE --}}
            <button @click="selected = null" class="absolute top-3 right-3 text-gray-500">
                <i data-lucide="x"></i>
            </button>

            {{-- TITLE --}}
            <h3 class="text-xl font-bold mb-3" x-text="selected?.title">
            </h3>

            {{-- DESC --}}
            <p class="text-gray-600 text-sm mb-4" x-text="selected?.desc">
            </p>

            {{-- LIST --}}
            <ul class="text-sm text-gray-500 space-y-2">
                <template x-for="(item, i) in selected?.points" :key="i">
                    <li class="flex items-center gap-2">
                        <i data-lucide="check" class="w-4 h-4 text-green-500"></i>
                        <span x-text="item"></span>
                    </li>
                </template>
            </ul>

        </div>
    </div>

</section>

<script>
    function fiturComponent(dataFromBackend) {
        return {
            items: dataFromBackend,
            selected: null,

            init() {
                this.$nextTick(() => {
                    if (window.lucide) lucide.createIcons()
                })
            },

            detail(fitur) {
                this.selected = fitur
                this.$nextTick(() => {
                    if (window.lucide) lucide.createIcons()
                })
            }
        }
    }
</script>
