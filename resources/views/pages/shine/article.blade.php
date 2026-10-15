@extends('layouts.shine')

@section('shine-content')

    {{-- ✅ SEO Meta --}}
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

    {{-- =========================================
         HERO DE L'ARTICLE (Fond Bleu Profond)
         ========================================= --}}
    <section class="pt-32 pb-12 bg-[#004A7A] border-b border-white/10 relative overflow-hidden">
        <!-- Grille décorative subtile (Style Premium) -->
        <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>
        
        <!-- Glow d'ambiance subtil -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#FE961C]/10 rounded-full blur-[120px] -mr-32 -mt-32 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-white/5 rounded-full blur-[100px] -ml-20 -mb-20 pointer-events-none"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            {{-- Breadcrumb --}}
            <nav class="flex items-center space-x-2 text-sm text-white/60 mb-8" data-aos="fade-down" aria-label="Fil d'Ariane">
                <a href="{{ route('shine') }}" class="hover:text-[#FE961C] transition-colors duration-300 font-medium">UTC-SHINE</a>
                <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="{{ route('shine.resources') }}" class="hover:text-[#FE961C] transition-colors duration-300 font-medium">Ressources</a>
                <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-[#FE961C] font-semibold truncate max-w-xs" aria-current="page">{{ $article->title }}</span>
            </nav>

            {{-- Catégorie --}}
            <div class="mb-6" data-aos="fade-up">
                <span class="inline-flex items-center bg-[#FE961C]/10 text-[#FE961C] border border-[#FE961C]/30 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider backdrop-blur-sm">
                    {{ $article->category_label }}
                </span>
            </div>

            {{-- Titre --}}
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-white leading-[1.1] mb-6 tracking-tight drop-shadow-sm" data-aos="fade-up" data-aos-delay="100">
                {{ $article->title }}
            </h1>

            {{-- Extrait --}}
            <p class="text-xl text-white/80 font-sans leading-relaxed mb-8 max-w-3xl" data-aos="fade-up" data-aos-delay="200">
                {{ $article->excerpt }}
            </p>

            {{-- Méta : Auteur, Date, Temps de lecture --}}
            <div class="flex flex-wrap items-center gap-6 pb-8 border-b border-white/10" data-aos="fade-up" data-aos-delay="300">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-white text-[#004A7A] rounded-full flex items-center justify-center font-display font-bold text-lg shadow-md">
                        {{ strtoupper(substr($article->author, 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-display font-bold text-white">{{ $article->author }}</div>
                        <div class="text-sm text-white/60 font-sans">{{ $article->role ?? 'Contributeur UTC-SHINE' }}</div>
                    </div>
                </div>

                <div class="flex items-center space-x-4 text-sm text-white/60 font-sans">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1.5 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        {{ $article->formatted_date }}
                    </span>
                    <span class="w-1 h-1 bg-white/30 rounded-full"></span>
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1.5 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $article->reading_time }} de lecture
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================
         CONTENU DE L'ARTICLE (Fond Clair)
         ========================================= --}}

    {{-- Image de couverture --}}
    @if($article->image_url)
        <section class="bg-white">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-4 mb-12" data-aos="zoom-in">
                <img 
                    src="{{ $article->image_url }}" 
                    alt="Illustration de l'article : {{ $article->title }}" 
                    class="w-full h-[400px] md:h-[500px] object-cover rounded-3xl shadow-2xl shadow-[#004A7A]/10 border border-white/20"
                    loading="lazy"
                    decoding="async"
                >
            </div>
        </section>
    @endif

    {{-- Contenu de l'article --}}
    <section class="pb-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Article body avec typographie soignée (Palette Shine) --}}
            <article class="prose prose-lg prose-[#004A7A] max-w-none
                prose-headings:font-display prose-headings:font-extrabold prose-headings:text-[#004A7A]
                prose-h2:text-3xl prose-h2:mt-12 prose-h2:mb-6 prose-h2:tracking-tight
                prose-h3:text-2xl prose-h3:mt-8 prose-h3:mb-4 prose-h3:tracking-tight
                prose-p:text-[#004A7A]/80 prose-p:leading-relaxed prose-p:mb-6 prose-p:font-sans
                prose-a:text-[#FE961C] prose-a:font-semibold prose-a:border-b-2 prose-a:border-[#FE961C]/30 prose-a:no-underline hover:prose-a:border-[#FE961C] transition-colors
                prose-strong:text-[#004A7A] prose-strong:font-bold
                prose-blockquote:border-l-4 prose-blockquote:border-[#FE961C] prose-blockquote:bg-[#FE961C]/5 prose-blockquote:py-4 prose-blockquote:px-6 prose-blockquote:italic prose-blockquote:text-[#004A7A] prose-blockquote:rounded-r-xl prose-blockquote:font-sans
                prose-ul:space-y-2 prose-ol:space-y-2
                prose-li:text-[#004A7A]/80 prose-li:font-sans
                prose-img:rounded-2xl prose-img:shadow-lg prose-img:my-8
                prose-code:bg-[#004A7A]/5 prose-code:px-2 prose-code:py-1 prose-code:rounded prose-code:text-[#004A7A] prose-code:text-sm prose-code:font-mono
                prose-pre:bg-[#004A7A] prose-pre:text-white prose-pre:rounded-2xl prose-pre:shadow-lg"
                data-aos="fade-up">

                {!! $article->content !!}
            </article>

            {{-- Tags --}}
            @if(!empty($article->tags))
                <div class="mt-12 pt-8 border-t border-[#004A7A]/10" data-aos="fade-up">
                    <div class="flex flex-wrap gap-2">
                        @foreach($article->tags as $tag)
                            <span class="px-3 py-1.5 bg-[#004A7A]/5 text-[#004A7A] text-sm font-medium rounded-full border border-[#004A7A]/10 hover:bg-[#FE961C] hover:text-white hover:border-[#FE961C] transition-all duration-300 cursor-pointer">
                                #{{ $tag }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Partage social --}}
            <div class="mt-8 flex flex-col sm:flex-row items-center justify-between p-6 bg-[#F8FAFC] rounded-2xl border border-[#004A7A]/5" data-aos="fade-up">
                <span class="text-sm font-display font-bold text-[#004A7A] mb-4 sm:mb-0">Partager cet article</span>
                <div class="flex items-center space-x-3">
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-[#004A7A] hover:bg-[#004A7A] hover:text-white transition-all duration-300 shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C]" aria-label="Partager sur Twitter">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-[#004A7A] hover:bg-[#004A7A] hover:text-white transition-all duration-300 shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C]" aria-label="Partager sur LinkedIn">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    <button 
                        onclick="navigator.clipboard.writeText(window.location.href); this.innerHTML='<svg class=\'w-4 h-4\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2.5\' d=\'M5 13l4 4L19 7\'/></svg>'; setTimeout(() => { this.innerHTML='<svg class=\'w-4 h-4\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1\'/></svg>' }, 2000);" 
                        class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-[#004A7A] hover:bg-[#FE961C] hover:text-white transition-all duration-300 shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C]" 
                        aria-label="Copier le lien de l'article">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    </button>
                </div>
            </div>

            {{-- Navigation précédent/suivant --}}
            <div class="mt-12 grid md:grid-cols-2 gap-4" data-aos="fade-up">
                @if($previousArticle)
                    <a href="{{ route('shine.article.show', $previousArticle->slug) }}" class="group p-6 bg-[#F8FAFC] rounded-2xl hover:bg-[#FE961C]/5 transition-all duration-300 border border-transparent hover:border-[#FE961C]/30">
                        <div class="text-xs font-bold text-[#004A7A]/50 uppercase tracking-wider mb-2 flex items-center">
                            <svg class="w-3 h-3 mr-1 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            Article précédent
                        </div>
                        <div class="font-display font-bold text-[#004A7A] group-hover:text-[#FE961C] transition-colors line-clamp-2">{{ $previousArticle->title }}</div>
                    </a>
                @else
                    <div></div>
                @endif

                @if($nextArticle)
                    <a href="{{ route('shine.article.show', $nextArticle->slug) }}" class="group p-6 bg-[#F8FAFC] rounded-2xl hover:bg-[#FE961C]/5 transition-all duration-300 border border-transparent hover:border-[#FE961C]/30 text-right">
                        <div class="text-xs font-bold text-[#004A7A]/50 uppercase tracking-wider mb-2 flex items-center justify-end">
                            Article suivant
                            <svg class="w-3 h-3 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                        <div class="font-display font-bold text-[#004A7A] group-hover:text-[#FE961C] transition-colors line-clamp-2">{{ $nextArticle->title }}</div>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Articles liés --}}
    @if(count($relatedArticles) > 0)
        <section class="py-20 bg-[#F8FAFC] border-t border-[#004A7A]/5">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row items-start md:items-end justify-between mb-12 gap-4" data-aos="fade-up">
                    <div>
                        <span class="text-[#FE961C] font-bold text-sm uppercase tracking-widest">À lire aussi</span>
                        <h2 class="text-3xl md:text-4xl font-display font-extrabold text-[#004A7A] mt-2 tracking-tight">Articles similaires</h2>
                    </div>
                    <a href="{{ route('shine.resources') }}" class="inline-flex items-center text-[#004A7A] font-display font-bold hover:text-[#FE961C] transition-colors duration-300 group">
                        Voir toutes les ressources
                        <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    @foreach($relatedArticles as $index => $related)
                        <a href="{{ route('shine.article.show', $related['slug']) }}" class="group bg-white rounded-2xl overflow-hidden border border-[#004A7A]/5 hover:border-[#FE961C]/30 hover:shadow-xl hover:shadow-[#FE961C]/5 hover:-translate-y-1 transition-all duration-500" data-aos="fade-up" data-aos-delay="{{ min($index * 100, 300) }}">
                            <div class="relative h-48 overflow-hidden bg-[#F8FAFC]">
                                <img src="{{ $related['image'] }}" alt="{{ $related['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" loading="lazy" decoding="async">
                                <div class="absolute top-4 left-4">
                                    <span class="bg-[#FE961C]/90 text-white px-2.5 py-1 rounded-md text-xs font-bold uppercase tracking-wider backdrop-blur-sm">
                                        {{ $related['category'] }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-display font-bold text-[#004A7A] mb-3 group-hover:text-[#FE961C] transition-colors duration-300 leading-tight line-clamp-2">
                                    {{ $related['title'] }}
                                </h3>
                                <div class="flex items-center justify-between text-xs text-[#004A7A]/50 pt-4 border-t border-[#004A7A]/5 font-sans">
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
    <section class="py-20 bg-[#004A7A] relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-[#FE961C]/15 via-transparent to-transparent pointer-events-none"></div>
        <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>
        
        <div class="max-w-3xl mx-auto px-4 text-center relative z-10" data-aos="zoom-in">
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-white mb-4 tracking-tight">
                Ne manquez aucune <span class="text-[#FE961C]">ressource</span>
            </h2>
            <p class="text-xl text-white/80 font-sans mb-8 max-w-xl mx-auto leading-relaxed">
                Recevez nos meilleurs contenus sur l'entrepreneuriat et l'innovation directement dans votre boîte mail.
            </p>
            <form class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                <input 
                    type="email" 
                    placeholder="votre@email.com" 
                    class="flex-grow px-5 py-4 rounded-xl bg-white/10 backdrop-blur-md border border-white/20 text-white placeholder-white/50 focus:outline-none focus:border-[#FE961C] focus:ring-2 focus:ring-[#FE961C]/30 transition-all duration-300 font-sans"
                    required
                >
                <button 
                    type="submit" 
                    class="bg-[#FE961C] text-[#004A7A] px-8 py-4 rounded-xl font-display font-extrabold hover:bg-[#e58515] hover:shadow-[0_0_25px_rgba(254,150,28,0.4)] transition-all duration-300 whitespace-nowrap focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 focus-visible:ring-offset-[#004A7A]"
                >
                    S'abonner
                </button>
            </form>
        </div>
    </section>

@endsection