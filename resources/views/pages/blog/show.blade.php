@extends('layouts.app')

@section('content')
    {{-- SEO Meta --}}
    @if($article->meta_title)
        @push('meta')
            <title>{{ $article->meta_title }} | UTC-SERVICES</title>
            <meta name="description" content="{{ $article->meta_description }}">
            <meta property="og:title" content="{{ $article->meta_title }}">
            <meta property="og:description" content="{{ $article->meta_description }}">
            <meta property="og:image" content="{{ $article->image_url }}">
            <meta property="og:type" content="article">
        @endpush
    @endif

    {{-- 1. Hero de l'article --}}
    <section class="pt-32 pb-12 bg-background border-b border-border">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <nav class="flex items-center space-x-2 text-sm font-sans text-text-muted mb-8" data-aos="fade-down" aria-label="Fil d'Ariane">
                <a href="{{ route('home') }}" class="hover:text-services-accent transition-colors duration-300">Accueil</a>
                <svg class="w-4 h-4 text-text-muted/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="{{ route('blog') }}" class="hover:text-services-accent transition-colors duration-300">Blog</a>
                <svg class="w-4 h-4 text-text-muted/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-services-primary font-semibold truncate max-w-xs">{{ $article->title }}</span>
            </nav>

            {{-- Catégorie --}}
            <div class="mb-6" data-aos="fade-up">
                <span class="inline-flex items-center bg-services-accent text-services-primary px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider shadow-sm">
                    {{ $article->category_label }}
                </span>
            </div>

            {{-- Titre --}}
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-services-primary leading-tight mb-6 tracking-tight" data-aos="fade-up" data-aos-delay="100">
                {{ $article->title }}
            </h1>

            {{-- Extrait --}}
            <p class="text-xl text-text-muted font-sans leading-relaxed mb-8 max-w-3xl" data-aos="fade-up" data-aos-delay="200">
                {{ $article->excerpt }}
            </p>

            {{-- Méta : Date, Temps de lecture --}}
            <div class="flex flex-wrap items-center gap-6 pb-8 border-b border-border" data-aos="fade-up" data-aos-delay="300">
                <div class="flex items-center space-x-4 text-sm font-sans text-text-muted">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        {{ $article->formatted_date }}
                    </span>
                    <span class="w-1 h-1 bg-text-muted rounded-full"></span>
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $article->read_time ?? '5' }} min de lecture
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Image de couverture --}}
    <section class="bg-background">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-4 mb-12" data-aos="zoom-in">
            <img src="{{ $article->image_url }}" 
                 alt="Illustration de l'article : {{ $article->title }}" 
                 class="w-full h-[400px] md:h-[500px] object-cover rounded-3xl shadow-2xl shadow-services-primary/10" 
                 loading="lazy">
        </div>
    </section>

    {{-- 3. Contenu de l'article --}}
    <section class="pb-20 bg-surface">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Article body avec typographie soignée (Tailwind Typography) --}}
            <article class="prose prose-lg max-w-none
                prose-headings:font-display prose-headings:font-extrabold prose-headings:text-services-primary prose-headings:tracking-tight
                prose-h2:text-3xl prose-h2:mt-12 prose-h2:mb-6
                prose-h3:text-2xl prose-h3:mt-8 prose-h3:mb-4
                prose-p:text-text prose-p:leading-relaxed prose-p:mb-6 prose-p:font-sans
                prose-a:text-services-secondary prose-a:font-semibold prose-a:border-b-2 prose-a:border-services-accent prose-a:no-underline hover:prose-a:text-services-accent hover:prose-a:border-services-accent transition-colors
                prose-strong:text-services-primary prose-strong:font-bold
                prose-blockquote:border-l-4 prose-blockquote:border-services-accent prose-blockquote:bg-services-accent/5 prose-blockquote:py-4 prose-blockquote:px-6 prose-blockquote:italic prose-blockquote:text-services-primary prose-blockquote:rounded-r-xl prose-blockquote:font-sans
                prose-ul:space-y-2 prose-ol:space-y-2 prose-li:text-text prose-li:font-sans
                prose-img:rounded-2xl prose-img:shadow-lg prose-img:my-8
                prose-code:bg-background prose-code:px-2 prose-code:py-1 prose-code:rounded prose-code:text-services-primary prose-code:text-sm prose-code:border prose-code:border-border
                prose-pre:bg-services-primary prose-pre:text-white prose-pre:rounded-2xl prose-pre:shadow-lg"
                data-aos="fade-up">

                {!! $article->content !!}
            </article>

            {{-- Tags --}}
            @if(!empty($article->tags))
                <div class="mt-12 pt-8 border-t border-border" data-aos="fade-up">
                    <div class="flex flex-wrap gap-2">
                        @foreach($article->tags as $tag)
                            @php $tagText = is_array($tag) ? ($tag['item'] ?? '') : $tag; @endphp
                            @if($tagText)
                                <span class="px-3 py-1.5 bg-background text-text-muted text-sm font-medium rounded-full border border-border hover:bg-services-accent hover:text-services-primary hover:border-services-accent transition-all duration-300 cursor-default">
                                    #{{ $tagText }}
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Partage social --}}
            <div class="mt-8 flex flex-col sm:flex-row items-center justify-between p-6 bg-background rounded-2xl border border-border" data-aos="fade-up">
                <span class="text-sm font-display font-bold text-services-primary mb-4 sm:mb-0">Partager cet article</span>
                <div class="flex items-center space-x-3">
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-surface rounded-full flex items-center justify-center text-services-primary hover:bg-services-accent hover:text-services-primary transition-all duration-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-services-accent focus:ring-offset-2" aria-label="Partager sur Twitter">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-surface rounded-full flex items-center justify-center text-services-primary hover:bg-services-accent hover:text-services-primary transition-all duration-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-services-accent focus:ring-offset-2" aria-label="Partager sur LinkedIn">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    <button onclick="navigator.clipboard.writeText(window.location.href); alert('Lien copié dans le presse-papiers !')" class="w-10 h-10 bg-surface rounded-full flex items-center justify-center text-services-primary hover:bg-services-accent hover:text-services-primary transition-all duration-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-services-accent focus:ring-offset-2" aria-label="Copier le lien de l'article">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Articles liés --}}
    @if(count($relatedArticles) > 0)
        <section class="py-20 bg-background border-t border-border">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row items-end justify-between mb-12" data-aos="fade-up">
                    <div>
                        <span class="inline-block py-1.5 px-4 rounded-full bg-services-accent/10 text-services-accent text-xs font-bold uppercase tracking-wider mb-4 border border-services-accent/20">
                            À lire aussi
                        </span>
                        <h2 class="text-3xl md:text-4xl font-display font-extrabold text-services-primary tracking-tight">
                            Articles similaires
                        </h2>
                    </div>
                    <a href="{{ route('blog') }}" class="hidden md:inline-flex items-center text-services-primary font-display font-bold hover:text-services-accent transition-colors duration-300 mt-4 md:mt-0 group">
                        Voir tout le blog
                        <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    @foreach($relatedArticles as $index => $related)
                        <a href="{{ route('blog.show', $related['slug']) }}" class="group block bg-surface rounded-2xl overflow-hidden border border-border hover:border-services-accent/50 hover:shadow-xl hover:-translate-y-1 transition-all duration-500" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                            <div class="relative h-48 overflow-hidden bg-background">
                                <img src="{{ $related['image'] }}" alt="{{ $related['title'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out" loading="lazy">
                                <div class="absolute top-4 left-4">
                                    <span class="bg-surface/95 backdrop-blur-sm text-services-primary px-2.5 py-1 rounded-md text-xs font-bold uppercase tracking-wider shadow-sm border border-border">
                                        {{ $related['category'] }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-display font-bold text-services-primary mb-3 group-hover:text-services-accent transition-colors duration-300 leading-tight line-clamp-2">
                                    {{ $related['title'] }}
                                </h3>
                                <div class="flex items-center justify-between text-xs text-text-muted font-sans pt-4 border-t border-border">
                                    <span>{{ $related['date'] }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
                
                <div class="mt-8 text-center md:hidden">
                    <a href="{{ route('blog') }}" class="inline-flex items-center text-services-primary font-display font-bold hover:text-services-accent transition-colors duration-300">
                        Voir tout le blog
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- 5. Newsletter CTA --}}
    @include('components.newsletter-cta')
@endsection