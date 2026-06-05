<section id="faq" class="px-4 lg:px-12 py-16" x-data="{ faqs: @js($faq ?? []) }">
    <h2 class="text-2xl font-bold text-center mb-12" data-aos="fade-up">Pertanyaan Umum</h2>

    <div class="max-w-3xl mx-auto space-y-4">
        <template x-for="(faq, i) in faqs" :key="i">
            <div x-data="{ open: false }" class="bg-white/60 backdrop-blur-lg rounded-xl shadow border border-white/40">
                <button @click="open=!open"
                    class="w-full text-left px-6 py-4 font-semibold flex justify-between items-center">
                    <span x-text="faq.question"></span>
                    <i x-show="!open" data-lucide="chevron-down" class="w-5 h-5"></i>
                    <i x-show="open" data-lucide="chevron-up" class="w-5 h-5"></i>
                </button>
                <div x-show="open" class="px-6 pb-4 text-gray-600" x-text="faq.answer"></div>
            </div>
        </template>
    </div>
</section>
