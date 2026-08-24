<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center bg-gray-50 rounded-3xl overflow-hidden border border-gray-100" data-aos="fade-up">

            <div class="relative aspect-[4/3] lg:aspect-auto lg:h-[500px] overflow-hidden">
                <img src="{{ $image }}" alt="{{ $title }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
            </div>

            <div class="p-8 md:p-12 lg:p-16">
                <div class="flex items-center space-x-3 mb-6">
                    <span class="px-3 py-1 bg-accent text-primary text-xs font-bold uppercase tracking-wider rounded-full">
                        {{ $category }}
                    </span>
                    <span class="text-sm text-gray-500">{{ $date }} • {{ $readTime }} de lecture</span>
                </div>

                <h2 class="text-3xl md:text-4xl font-display font-extrabold text-primary mb-6 leading-tight">
                    {{ $title }}
                </h2>

                <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                    {{ $excerpt }}
                </p>

                <a href="#" class="inline-flex items-center bg-primary text-white px-6 py-3 rounded-xl font-bold hover:bg-primary-dark transition-colors">
                    Lire l'article complet
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
        </div>
    </div>
</section>
