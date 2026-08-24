@props(['faqs'])

<section class="py-24 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">FAQ</span>
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-primary mt-4 mb-6">
                Questions des parents
            </h2>
        </div>

        <div class="space-y-4" x-data="{ openFaq: -1 }">
            @foreach($faqs as $index => $item)
                <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <button
                        @click="openFaq = openFaq === {{ $index }} ? -1 : {{ $index }}"
                        class="w-full flex items-center justify-between p-6 text-left hover:bg-gray-50 transition-colors"
                    >
                        <span class="font-bold text-primary pr-8">{{ $item['q'] }}</span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform flex-shrink-0" :class="{ 'rotate-180': openFaq === {{ $index }} }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="openFaq === {{ $index }}" x-collapse class="border-t border-gray-100">
                        <div class="p-6 text-gray-600 leading-relaxed">
                            {{ $item['a'] }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
