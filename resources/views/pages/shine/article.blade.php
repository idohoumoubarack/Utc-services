    @extends('layouts.shine')

@section('shine-content')

    {{-- ✅ SEO Meta (si définis) --}}
    @if($article->meta_title)
        @push('meta')
            <title>{{ $article->meta_title }}</title>
            <meta name="description" content="{{ $article->meta_description }}">
            <meta property="og:title" content="{{ $article->meta_title }}">
            <meta property="og:description" content="{{ $article->meta_description }}">
            <meta property="og:image" content="{{ $article->image_url }}">
            <meta property="og:type" content="article">
        @endpush
    @endif

    {{-- Hero de l'article --}}
    <section class="pt-32 pb-12 bg-white border-b border-gray-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <nav class="flex items-center space-x-2 text-sm text-gray-500 mb-8" data-aos="fade-down">
                <a href="{{ route('shine') }}" class="hover:text-[#2D3E51] transition-colors">UTC-SHINE</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="{{ route('shine.resources') }}" class="hover:text-[#2D3E51] transition-colors">Ressources</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-[#2D3E51] font-semibold truncate max-w-xs">{{ $article->title }}</span>
            </nav>

            {{-- Catégorie --}}
            <div class="mb-6" data-aos="fade-up">
                <span class="inline-flex items-center {{ $article->category_color }} text-white px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                    {{ $article->category_label }}
                </span>
            </div>

            {{-- Titre --}}
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-[#2D3E51] leading-tight mb-6 tracking-tight" data-aos="fade-up" data-aos-delay="100">
                {{ $article->title }}
            </h1>

            {{-- Extrait --}}
            <p class="text-xl text-gray-600 leading-relaxed mb-8 max-w-3xl" data-aos="fade-up" data-aos-delay="200">
                {{ $article->excerpt }}
            </p>

            {{-- Méta : Auteur, Date, Temps de lecture --}}
            <div class="flex flex-wrap items-center gap-6 pb-8 border-b border-gray-100" data-aos="fade-up" data-aos-delay="300">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-[#2D3E51] rounded-full flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr($article->author, 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-bold text-[#2D3E51]">{{ $article->author }}</div>
                        <div class="text-sm text-gray-500">{{ $article->role ?? 'Contributeur UTC-SHINE' }}</div>
                    </div>
                </div>

                <div class="flex items-center space-x-4 text-sm text-gray-500">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        {{ $article->formatted_date }}
                    </span>
                    <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $article->reading_time }} de lecture
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- Image de couverture --}}
    @if($article->image)
        <section class="bg-white">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-4 mb-12" data-aos="zoom-in">
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-[400px] md:h-[500px] object-cover rounded-3xl shadow-2xl">
            </div>
        </section>
    @endif

    {{-- Contenu de l'article --}}
    <section class="pb-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Article body avec typographie soignée --}}
            <article class="prose prose-lg prose-[#2D3E51] max-w-none
                prose-headings:font-display prose-headings:font-extrabold prose-headings:text-[#2D3E51]
                prose-h2:text-3xl prose-h2:mt-12 prose-h2:mb-6
                prose-h3:text-2xl prose-h3:mt-8 prose-h3:mb-4
                prose-p:text-gray-700 prose-p:leading-relaxed prose-p:mb-6
                prose-a:text-[#2D3E51] prose-a:font-semibold prose-a:border-b-2 prose-a:border-[#FDD500] prose-a:no-underline hover:prose-a:text-[#FDD500]
                prose-strong:text-[#2D3E51] prose-strong:font-bold
                prose-blockquote:border-l-4 prose-blockquote:border-[#FDD500] prose-blockquote:bg-[#FDD500]/5 prose-blockquote:py-2 prose-blockquote:px-6 prose-blockquote:italic prose-blockquote:text-[#2D3E51] prose-blockquote:rounded-r-xl
                prose-ul:space-y-2 prose-ol:space-y-2
                prose-li:text-gray-700
                prose-img:rounded-2xl prose-img:shadow-lg prose-img:my-8
                prose-code:bg-gray-100 prose-code:px-2 prose-code:py-1 prose-code:rounded prose-code:text-[#2D3E51] prose-code:text-sm
                prose-pre:bg-[#2D3E51] prose-pre:text-white prose-pre:rounded-2xl"
                data-aos="fade-up">

                {!! $article->content !!}
            </article>

            {{-- Tags --}}
            @if(!empty($article->tags))
                <div class="mt-12 pt-8 border-t border-gray-100" data-aos="fade-up">
                    <div class="flex flex-wrap gap-2">
                        @foreach($article->tags as $tag)
                            <span class="px-3 py-1 bg-gray-100 text-[#2D3E51] text-sm font-medium rounded-full hover:bg-[#FDD500] hover:text-[#2D3E51] transition-colors cursor-pointer">
                                #{{ $tag }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Partage social --}}
            <div class="mt-8 flex items-center justify-between p-6 bg-gray-50 rounded-2xl" data-aos="fade-up">
                <span class="text-sm font-bold text-[#2D3E51]">Partager cet article</span>
                <div class="flex items-center space-x-3">
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}" target="_blank" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-[#2D3E51] hover:bg-[#2D3E51] hover:text-white transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-[#2D3E51] hover:bg-[#2D3E51] hover:text-white transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    <button onclick="navigator.clipboard.writeText(window.location.href); this.innerHTML='<svg class=\'w-4 h-4\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M5 13l4 4L19 7\'/></svg>'" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-[#2D3E51] hover:bg-[#2D3E51] hover:text-white transition-all shadow-sm" aria-label="Copier le lien">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    </button>
                </div>
            </div>

            {{-- Navigation précédent/suivant --}}
            <div class="mt-12 grid md:grid-cols-2 gap-4" data-aos="fade-up">
                @if($previousArticle)
                    <a href="{{ route('shine.article.show', $previousArticle->slug) }}" class="group p-6 bg-gray-50 rounded-2xl hover:bg-[#FDD500]/10 transition-all border border-transparent hover:border-[#FDD500]/30">
                        <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">← Article précédent</div>
                        <div class="font-bold text-[#2D3E51] group-hover:text-[#2D3E51] line-clamp-2">{{ $previousArticle->title }}</div>
                    </a>
                @else
                    <div></div>
                @endif

                @if($nextArticle)
                    <a href="{{ route('shine.article.show', $nextArticle->slug) }}" class="group p-6 bg-gray-50 rounded-2xl hover:bg-[#FDD500]/10 transition-all border border-transparent hover:border-[#FDD500]/30 text-right">
                        <div class="text-xs text-gray-500 uppercase tracking-wider mb-2">Article suivant →</div>
                        <div class="font-bold text-[#2D3E51] group-hover:text-[#2D3E51] line-clamp-2">{{ $nextArticle->title }}</div>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Articles liés --}}
    @if(count($relatedArticles) > 0)
        <section class="py-20 bg-gray-50 border-t border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between mb-12" data-aos="fade-up">
                    <div>
                        <span class="text-[#FDD500] font-bold text-sm uppercase tracking-widest">À lire aussi</span>
                        <h2 class="text-3xl md:text-4xl font-display font-extrabold text-[#2D3E51] mt-2">Articles similaires</h2>
                    </div>
                    <a href="{{ route('shine.resources') }}" class="hidden md:inline-flex items-center text-[#2D3E51] font-bold hover:text-[#FDD500] transition-colors">
                        Voir tout
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    @foreach($relatedArticles as $index => $related)
                        <a href="{{ route('shine.article.show', $related['slug']) }}" class="group bg-white rounded-2xl overflow-hidden border border-gray-100 hover:border-[#FDD500] hover:shadow-xl hover:-translate-y-1 transition-all duration-500" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                            <div class="relative h-48 overflow-hidden bg-gray-100">
                                <img src="{{ $related['image'] }}" alt="{{ $related['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="lazy">
                                <div class="absolute top-4 left-4">
                                    <span class="{{ $related['categoryColor'] }} text-white px-2.5 py-1 rounded-md text-xs font-bold uppercase tracking-wider">
                                        {{ $related['category'] }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-display font-bold text-[#2D3E51] mb-3 group-hover:text-[#FDD500] transition-colors leading-tight line-clamp-2">
                                    {{ $related['title'] }}
                                </h3>
                                <div class="flex items-center justify-between text-xs text-gray-500 pt-4 border-t border-gray-100">
                                    <span>{{ $related['date'] }}</span>
                                    <span>{{ $related['readTime'] }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- CTA Newsletter --}}
    <section class="py-20 bg-[#2D3E51] relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-[#FDD500]/20 via-transparent to-transparent"></div>
        <div class="max-w-3xl mx-auto px-4 text-center relative z-10" data-aos="zoom-in">
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-white mb-4">
                Ne manquez aucun article
            </h2>
            <p class="text-xl text-gray-300 mb-8">
                Recevez nos meilleurs contenus directement dans votre boîte mail chaque semaine.
            </p>
            <form class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                <input type="email" placeholder="votre@email.com" class="flex-grow px-5 py-3.5 rounded-xl bg-white/10 backdrop-blur-sm border border-white/20 text-white placeholder-gray-400 focus:outline-none focus:border-[#FDD500] focus:ring-2 focus:ring-[#FDD500]/20 transition-all">
                <button type="submit" class="bg-[#FDD500] text-[#2D3E51] px-6 py-3.5 rounded-xl font-bold hover:bg-[#FDD500]/90 transition-all whitespace-nowrap">
                    S'abonner
                </button>
            </form>
        </div>
    </section>

@endsection
