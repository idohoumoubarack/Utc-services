@extends('layouts.app')

@section('content')
    {{-- 1. Hero Section --}}
    <section class="pt-32 pb-16 bg-primary relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9InJnYmEoMjU1LDI1NSwyNTUsMC4wNSkiLz48L3N2Zz4=')] opacity-20"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-4xl" data-aos="fade-up">
                {{-- Breadcrumb --}}
                <nav class="flex items-center space-x-2 text-sm text-gray-400 mb-8">
                    <a href="{{ route('home') }}" class="hover:text-accent transition-colors">Accueil</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <a href="{{ route('prestations') }}" class="hover:text-accent transition-colors">Prestations</a>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    <span class="text-white font-semibold">{{ $service['title'] }}</span>
                </nav>

                {{-- Badge Catégorie --}}
                <div class="mb-6">
                    <span class="inline-flex items-center {{ $service['category_color'] }} text-white px-4 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider shadow-lg">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $service['icon'] }}"/>
                        </svg>
                        {{ $service['category_label'] }}
                    </span>
                </div>

                <h1 class="text-4xl md:text-6xl font-display font-extrabold text-white leading-tight mb-6 tracking-tight">
                    {{ $service['title'] }}
                </h1>

                @if($service['subtitle'])
                    <p class="text-xl text-accent font-bold mb-6">{{ $service['subtitle'] }}</p>
                @endif

                <p class="text-xl text-gray-300 leading-relaxed mb-10 max-w-3xl">
                    {{ $service['description'] }}
                </p>

                <div class="flex flex-wrap items-center gap-4 pb-8 border-b border-white/10">
                    <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-lg">
                        <span class="text-xs text-gray-400 uppercase tracking-wider block">Tarif</span>
                        <span class="text-lg font-bold text-white">{{ $service['price'] }}</span>
                    </div>
                    <a href="{{ $service['cta_url'] }}" class="bg-accent text-primary px-8 py-3 rounded-xl font-bold hover:bg-accent-dark hover:shadow-glow transition-all duration-300">
                        {{ $service['cta_label'] }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Image de couverture (si présente) --}}
    @if($service['image'] && !str_contains($service['image'], 'placehold.co'))
        <section class="bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 mb-16 relative z-20" data-aos="zoom-in">
                <img src="{{ $service['image'] }}" alt="{{ $service['title'] }}" class="w-full h-[400px] md:h-[500px] object-cover rounded-3xl shadow-2xl">
            </div>
        </section>
    @endif

    {{-- 3. Contenu Principal --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-12">

                {{-- Colonne principale --}}
                <div class="lg:col-span-2 space-y-16">

                    @if($service['long_description'])
                        <div class="prose prose-lg prose-primary max-w-none" data-aos="fade-up">
                            {!! $service['long_description'] !!}
                        </div>
                    @endif

                    @if(!empty($service['features']))
                        <div data-aos="fade-up">
                            <h2 class="text-2xl font-display font-bold text-primary mb-6">Ce que nous livrons</h2>
                            <div class="grid md:grid-cols-2 gap-4">
                                @foreach($service['features'] as $feature)
                                    <div class="flex items-start space-x-3 p-4 bg-gray-50 rounded-xl">
                                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span class="text-primary font-medium">{{ $feature }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(!empty($service['process_steps']))
                        <div data-aos="fade-up">
                            <h2 class="text-2xl font-display font-bold text-primary mb-6">Notre processus</h2>
                            <div class="space-y-4">
                                @foreach($service['process_steps'] as $index => $step)
                                    @php
                                        $stepTitle = is_array($step) ? ($step['title'] ?? '') : $step;
                                        $stepDesc = is_array($step) ? ($step['description'] ?? '') : '';
                                    @endphp
                                    <div class="flex items-start space-x-4 p-6 bg-white border border-gray-100 rounded-2xl hover:border-accent/50 hover:shadow-lg transition-all">
                                        <div class="flex-shrink-0 w-10 h-10 bg-primary text-accent rounded-xl flex items-center justify-center font-display font-extrabold">
                                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-bold text-primary mb-1">{{ $stepTitle }}</h3>
                                            @if($stepDesc)
                                                <p class="text-gray-600 leading-relaxed">{{ $stepDesc }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="lg:col-span-1">
                    @if(!empty($service['benefits']))
                        <div class="bg-primary rounded-3xl p-8 mb-8 text-white sticky top-24" data-aos="fade-left">
                            <h3 class="text-xl font-display font-bold mb-6 text-accent">Pourquoi nous choisir ?</h3>
                            <ul class="space-y-4">
                                @foreach($service['benefits'] as $benefit)
                                    <li class="flex items-start space-x-3">
                                        <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="text-gray-200 leading-relaxed text-sm">{{ $benefit }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif


                </div>
                <div class="lg:col-span-1">
                    @if(!empty($service['technologies']))
                        <div class="bg-gray-50 rounded-3xl p-8" data-aos="fade-left" data-aos-delay="100">
                            <h3 class="text-lg font-display font-bold text-primary mb-4">Technologies</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($service['technologies'] as $tech)
                                    <span class="px-3 py-1.5 bg-white border border-gray-200 text-primary text-sm font-bold rounded-lg">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif


                </div>

            </div>
        </div>
    </section>

    {{-- 4. Services liés --}}
    @if(count($relatedServices) > 0)
        <section class="py-20 bg-gray-50 border-t border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-display font-extrabold text-primary mb-10 text-center" data-aos="fade-up">
                    Vous pourriez aussi être intéressé par
                </h2>
                <div class="grid md:grid-cols-3 gap-8">
                    @foreach($relatedServices as $related)
                        <a href="{{ route('services.show', $related['slug']) }}" class="group block bg-white rounded-2xl p-6 border border-gray-100 hover:border-accent/50 hover:shadow-xl hover:-translate-y-1 transition-all duration-300" data-aos="fade-up">
                            <div class="w-12 h-12 bg-primary/5 rounded-xl flex items-center justify-center mb-4 group-hover:bg-accent/10 transition-colors">
                                <svg class="w-6 h-6 text-primary group-hover:text-accent-dark transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $related['icon'] }}"></path>
                                </svg>
                            </div>
                            <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">{{ $related['category_label'] }}</span>
                            <h3 class="text-lg font-display font-bold text-primary mt-2 mb-2 group-hover:text-accent-dark transition-colors">
                                {{ $related['title'] }}
                            </h3>
                            <p class="text-sm text-gray-600 line-clamp-2">{{ $related['description'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 5. CTA Final --}}
    <section class="py-24 bg-primary relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9InJnYmEoMjU1LDI1NSwyNTUsMC4wNSkiLz48L3N2Zz4=')] opacity-20"></div>
        <div class="max-w-4xl mx-auto px-4 text-center relative z-10" data-aos="zoom-in">
            <h2 class="text-3xl md:text-5xl font-display font-extrabold text-white mb-6">
                Prêt à démarrer ce projet ?
            </h2>
            <p class="text-xl text-gray-300 mb-10">
                Discutons de vos objectifs. Notre équipe est prête à vous accompagner dès aujourd'hui.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('contact') }}" class="bg-accent text-primary px-8 py-4 rounded-xl font-bold text-lg hover:bg-accent-dark hover:shadow-glow transition-all duration-300">
                    Prendre rendez-vous
                </a>
                <a href="https://wa.me/2290155990498" target="_blank" rel="noopener noreferrer" class="bg-white/10 backdrop-blur-sm border border-white/20 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white/20 transition-all duration-300 flex items-center justify-center">
                    Nous écrire sur WhatsApp
                </a>
            </div>
        </div>
    </section>
@endsection
