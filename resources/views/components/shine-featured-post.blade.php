@props(['featured'])

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-[#FDD500] font-bold text-sm uppercase tracking-widest">À la une</span>
        </div>

        <article class="group grid lg:grid-cols-2 gap-12 items-center bg-gray-50 rounded-3xl overflow-hidden border border-gray-100 hover:border-[#FDD500]/50 transition-all duration-500" data-aos="fade-up">
            <div class="relative h-80 lg:h-[500px] overflow-hidden">
                <img src="{{ $featured['image'] }}" alt="{{ $featured['title'] }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="lazy">
            </div>

            <div class="p-8 lg:p-12 flex flex-col justify-center">
                <span class="inline-block self-start px-3 py-1 bg-[#FDD500] text-[#2D3E51] text-xs font-bold uppercase tracking-wider rounded-full mb-6">
                    {{ $featured['category'] }}
                </span>

                <h2 class="text-3xl md:text-4xl font-display font-extrabold text-[#2D3E51] mb-6 leading-tight group-hover:text-[#1A2530] transition-colors">
                    {{ $featured['title'] }}
                </h2>

                <p class="text-lg text-gray-600 leading-relaxed mb-8">
                    {{ $featured['excerpt'] }}
                </p>

                <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-[#2D3E51] rounded-full flex items-center justify-center text-[#FDD500] font-bold text-sm">
                            {{ substr($featured['author'], 0, 1) }}
                        </div>
                        <div>
                            <div class="text-sm font-bold text-[#2D3E51]">{{ $featured['author'] }}</div>
                            <div class="text-xs text-gray-500">{{ $featured['date'] }} • {{ $featured['readTime'] }} de lecture</div>
                        </div>
                    </div>
                    <a href="{{ route('shine.article.show', $featured['slug'] ?? 'article-non-trouve') }}" class="inline-flex items-center text-sm font-bold text-[#2D3E51] group-hover:text-[#FDD500] transition-colors">
                        Lire le guide
                        <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </div>
        </article>
    </div>
</section>
