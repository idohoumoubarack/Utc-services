@extends('layouts.app')

@section('title', $program->title . ' | UTC-ACADEMY')
@section('meta_description', Str::limit($program->description, 160))

@section('content')

{{-- =========================================
     HERO SECTION
     ========================================= --}}
<section class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 bg-academy-primary overflow-hidden">
    <!-- Grille décorative subtile (Style Premium) -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>
    <!-- Glow d'ambiance -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-academy-accent/10 rounded-full blur-[150px] -mr-32 -mt-32 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-3 gap-12 lg:gap-16">

            {{-- Contenu principal --}}
            <div class="lg:col-span-2" data-aos="fade-up" data-aos-duration="800">
                <div class="inline-flex items-center space-x-2 bg-academy-accent/10 border border-academy-accent/20 rounded-full px-4 py-1.5 mb-6">
                    <span class="text-sm font-bold text-academy-primary">{{ $program->category_label }}</span>
                </div>

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-white leading-[1.1] mb-6 tracking-tight">
                    {{ $program->title }}
                </h1>

                @if($program->subtitle)
                    <p class="text-xl text-white/80 font-sans mb-8 leading-relaxed max-w-2xl">
                        {{ $program->subtitle }}
                    </p>
                @endif

                <div class="flex flex-wrap gap-3 mb-8">
                    <div class="flex items-center space-x-2 bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl px-4 py-2.5">
                        <svg class="w-5 h-5 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-white font-medium font-sans">{{ $program->duration }}</span>
                    </div>
                    <div class="flex items-center space-x-2 bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl px-4 py-2.5">
                        <svg class="w-5 h-5 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span class="text-white font-medium font-sans">{{ $program->level_label }}</span>
                    </div>
                    <div class="flex items-center space-x-2 bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl px-4 py-2.5">
                        <svg class="w-5 h-5 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span class="text-white font-medium font-sans">{{ $program->format_label }}</span>
                    </div>
                </div>
            </div>

            {{-- Sidebar CTA (Sticky & Conversion Optimisée) --}}
            <div class="lg:col-span-1" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
                <div class="bg-surface rounded-2xl p-6 lg:p-8 shadow-2xl shadow-academy-primary/20 border border-border sticky top-24">
                    <div class="text-center mb-6">
                        <span class="text-sm text-text-muted uppercase tracking-wider font-semibold font-sans">Investissement</span>
                        <div class="text-4xl font-display font-extrabold text-academy-primary mt-2 tracking-tight">{{ $program->formatted_price }}</div>
                        @if($program->next_session)
                            <div class="text-sm font-bold text-academy-primary mt-3 bg-academy-accent/10 inline-block px-3 py-1.5 rounded-full border border-academy-accent/20">
                                Prochaine session : {{ $program->next_session }}
                            </div>
                        @endif
                    </div>

                    <a href="{{ route('academy.passerelle.register', ['program' => $program->id]) }}" class="block w-full bg-academy-accent text-academy-primary text-center px-6 py-4 rounded-xl font-display font-bold text-lg hover:bg-academy-accent-dark hover:shadow-[0_0_25px_rgba(252,215,11,0.4)] transition-all duration-300 mb-4 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-surface group">
                        Postuler maintenant
                        <svg class="w-5 h-5 inline-block ml-1.5 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>

                    <div class="text-center">
                        <p class="text-sm text-text-muted mb-3 font-sans">{{ $program->registrations_count ?? 0 }} personnes déjà inscrites</p>
                        <div class="flex justify-center -space-x-2">
                            @for($i = 0; $i < min(3, $program->registrations_count ?? 0); $i++)
                                <div class="w-8 h-8 rounded-full bg-academy-primary border-2 border-surface flex items-center justify-center text-xs font-bold text-academy-accent">
                                    {{ chr(65 + $i) }}
                                </div>
                            @endfor
                            @if(($program->registrations_count ?? 0) > 3)
                                <div class="w-8 h-8 rounded-full bg-border border-2 border-surface flex items-center justify-center text-xs font-bold text-text-muted">
                                    +{{ ($program->registrations_count ?? 0) - 3 }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================
     CONTENU PÉDAGOGIQUE
     ========================================= --}}
<section class="py-20 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-12 lg:gap-16">

            {{-- Colonne gauche : Détails --}}
            <div class="lg:col-span-2 space-y-16">

                {{-- Description --}}
                <div data-aos="fade-up">
                    <h2 class="text-2xl font-display font-bold text-academy-primary mb-6 flex items-center tracking-tight">
                        <span class="w-10 h-10 bg-academy-accent/10 rounded-xl flex items-center justify-center mr-4 text-academy-accent">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        À propos de cette formation
                    </h2>
                    <div class="prose prose-lg max-w-none prose-headings:font-display prose-headings:font-bold prose-headings:text-academy-primary prose-p:text-text-muted prose-a:text-academy-primary prose-a:font-semibold prose-a:no-underline prose-a:border-b-2 prose-a:border-academy-accent hover:prose-a:text-academy-accent hover:prose-a:border-academy-accent prose-strong:text-academy-primary prose-ul:text-text-muted prose-li:text-text-muted">
                        {!! nl2br(e($program->description)) !!}
                    </div>
                </div>

                {{-- Modules --}}
                @if(!empty($program->modules))
                <div data-aos="fade-up">
                    <h2 class="text-2xl font-display font-bold text-academy-primary mb-6 flex items-center tracking-tight">
                        <span class="w-10 h-10 bg-academy-accent/10 rounded-xl flex items-center justify-center mr-4 text-academy-accent">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </span>
                        Programme détaillé
                    </h2>
                    <div class="space-y-3">
                        @foreach($program->modules as $index => $module)
                            <div class="flex items-start space-x-4 p-4 bg-surface rounded-xl border border-border hover:border-academy-accent/50 hover:shadow-md transition-all duration-300 group">
                                <span class="flex-shrink-0 w-8 h-8 bg-academy-accent text-academy-primary rounded-full flex items-center justify-center font-display font-bold text-sm shadow-sm group-hover:scale-110 transition-transform duration-300">
                                    {{ $index + 1 }}
                                </span>
                                <p class="text-text font-sans font-medium pt-1 group-hover:text-academy-primary transition-colors">{{ is_array($module) ? ($module['item'] ?? $module) : $module }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Compétences acquises --}}
                @if(!empty($program->outcomes))
                <div data-aos="fade-up">
                    <h2 class="text-2xl font-display font-bold text-academy-primary mb-6 flex items-center tracking-tight">
                        <span class="w-10 h-10 bg-academy-accent/10 rounded-xl flex items-center justify-center mr-4 text-academy-accent">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        Compétences acquises
                    </h2>
                    <div class="grid sm:grid-cols-2 gap-4">
                        @foreach($program->outcomes as $outcome)
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-academy-accent flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                <span class="text-text font-sans leading-relaxed">{{ is_array($outcome) ? ($outcome['item'] ?? $outcome) : $outcome }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Colonne droite : Mentors & Témoignages --}}
            <div class="lg:col-span-1 space-y-12">
                @if(isset($mentors) && $mentors->isNotEmpty())
                <div data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-lg font-display font-bold text-academy-primary mb-4 tracking-tight">Vos formateurs</h3>
                    <div class="space-y-3">
                        @foreach($mentors as $mentor)
                            <div class="flex items-center space-x-3 p-3 bg-surface rounded-xl border border-border hover:border-academy-accent/30 transition-colors duration-300">
                                @if($mentor->photo)
                                    <img src="{{ asset('storage/' . $mentor->photo) }}" alt="{{ $mentor->full_name }}" class="w-12 h-12 rounded-full object-cover border-2 border-surface shadow-sm">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-academy-primary flex items-center justify-center text-academy-accent font-display font-bold text-sm border-2 border-surface shadow-sm">
                                        {{ substr($mentor->first_name ?? 'A', 0, 1) }}{{ substr($mentor->last_name ?? 'A', 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="font-bold text-academy-primary text-sm font-display">{{ $mentor->full_name }}</div>
                                    <div class="text-xs text-text-muted font-sans">{{ $mentor->role }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @if(isset($testimonials) && $testimonials->isNotEmpty())
                <div data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-lg font-display font-bold text-academy-primary mb-4 tracking-tight">Ils ont adoré</h3>
                    <div class="space-y-4">
                        @foreach($testimonials as $testimonial)
                            <div class="bg-academy-primary rounded-xl p-5 text-white border border-white/5 shadow-lg">
                                <div class="flex text-academy-accent mb-3 text-sm">
                                    {!! str_repeat('★', $testimonial->rating ?? 5) !!}
                                </div>
                                <p class="text-sm text-white/80 italic mb-4 leading-relaxed font-sans">"{{ Str::limit($testimonial->message, 120) }}"</p>
                                <div class="flex items-center space-x-2">
                                    <div class="w-6 h-6 rounded-full bg-academy-accent/20 flex items-center justify-center text-academy-accent text-xs font-bold">
                                        {{ substr($testimonial->author_name ?? 'A', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="text-xs font-bold text-white font-display">{{ $testimonial->author_name }}</div>
                                        <div class="text-[10px] text-white/60 font-sans uppercase tracking-wider">{{ $testimonial->author_role }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- =========================================
     FORMATIONS SIMILAIRES
     ========================================= --}}
@if(isset($relatedPrograms) && $relatedPrograms->isNotEmpty())
<section class="py-20 bg-surface border-t border-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-display font-bold text-academy-primary mb-8 text-center tracking-tight">Vous pourriez aussi aimer</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($relatedPrograms as $related)
                @include('components.academy.program-card', ['program' => $related])
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection