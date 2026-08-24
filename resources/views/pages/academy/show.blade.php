@extends('layouts.app')

@section('title', $program->title . ' | UTC-ACADEMY')
@section('meta_description', Str::limit($program->description, 160))

@section('content')

{{-- =========================================
     HERO SECTION
     ========================================= --}}
<section class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 bg-[#2D3E51] overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(rgba(253,213,0,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(253,213,0,0.03)_1px,transparent_1px)] bg-[size:60px_60px]"></div>
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-[#FDD500]/10 rounded-full blur-[150px] -mr-32 -mt-32"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-3 gap-12">

            {{-- Contenu principal --}}
            <div class="lg:col-span-2" data-aos="fade-up">
                <div class="inline-flex items-center space-x-2 bg-[#FDD500]/10 border border-[#FDD500]/30 rounded-full px-4 py-1.5 mb-6">
                    <span class="text-sm font-bold text-[#FDD500]">{{ $program->category_label }}</span>
                </div>

                <h1 class="text-4xl md:text-5xl font-display font-extrabold text-white leading-tight mb-6">
                    {{ $program->title }}
                </h1>

                @if($program->subtitle)
                    <p class="text-xl text-gray-300 mb-8 leading-relaxed">
                        {{ $program->subtitle }}
                    </p>
                @endif

                <div class="flex flex-wrap gap-4 mb-8">
                    <div class="flex items-center space-x-2 bg-white/5 backdrop-blur-sm border border-white/10 rounded-lg px-4 py-2">
                        <svg class="w-5 h-5 text-[#FDD500]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-white font-medium">{{ $program->duration }}</span>
                    </div>
                    <div class="flex items-center space-x-2 bg-white/5 backdrop-blur-sm border border-white/10 rounded-lg px-4 py-2">
                        <svg class="w-5 h-5 text-[#FDD500]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span class="text-white font-medium">{{ $program->level_label }}</span>
                    </div>
                    <div class="flex items-center space-x-2 bg-white/5 backdrop-blur-sm border border-white/10 rounded-lg px-4 py-2">
                        <svg class="w-5 h-5 text-[#FDD500]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span class="text-white font-medium">{{ $program->format_label }}</span>
                    </div>
                </div>
            </div>

            {{-- Sidebar CTA --}}
            <div class="lg:col-span-1" data-aos="fade-up" data-aos-delay="100">
                <div class="bg-white rounded-2xl p-6 shadow-2xl shadow-black/20 sticky top-24">
                    <div class="text-center mb-6">
                        <span class="text-sm text-gray-500 uppercase tracking-wider font-semibold">Investissement</span>
                        <div class="text-4xl font-display font-extrabold text-[#2D3E51] mt-2">{{ $program->formatted_price }}</div>
                        @if($program->next_session)
                            <div class="text-sm text-[#FDD500] font-bold mt-2 bg-[#FDD500]/10 inline-block px-3 py-1 rounded-full">
                                Prochaine session : {{ $program->next_session }}
                            </div>
                        @endif
                    </div>

                    <a href="{{ route('academy.apply', ['program' => $program->id]) }}" class="block w-full bg-[#FDD500] text-[#2D3E51] text-center px-6 py-4 rounded-xl font-bold text-lg hover:bg-[#E5C200] hover:shadow-lg hover:shadow-yellow-500/20 transition-all duration-300 mb-4">
                        Postuler maintenant
                    </a>

                    <div class="text-center">
                        <p class="text-sm text-gray-500 mb-2">{{ $program->registrations_count }} personnes déjà inscrites</p>
                        <div class="flex justify-center -space-x-2">
                            @for($i = 0; $i < 3; $i++)
                                <div class="w-8 h-8 rounded-full bg-gray-200 border-2 border-white flex items-center justify-center text-xs font-bold text-gray-600">
                                    {{ chr(65 + $i) }}
                                </div>
                            @endfor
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
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-12">

            {{-- Colonne gauche : Détails --}}
            <div class="lg:col-span-2 space-y-16">

                {{-- Description --}}
                <div data-aos="fade-up">
                    <h2 class="text-2xl font-display font-bold text-[#2D3E51] mb-6 flex items-center">
                        <span class="w-8 h-8 bg-[#FDD500]/20 rounded-lg flex items-center justify-center mr-3 text-[#2D3E51]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        À propos de cette formation
                    </h2>
                    <div class="prose prose-lg prose-slate max-w-none text-gray-600">
                        {!! nl2br(e($program->description)) !!}
                    </div>
                </div>

                {{-- Modules --}}
                @if($program->modules)
                <div data-aos="fade-up">
                    <h2 class="text-2xl font-display font-bold text-[#2D3E51] mb-6 flex items-center">
                        <span class="w-8 h-8 bg-[#FDD500]/20 rounded-lg flex items-center justify-center mr-3 text-[#2D3E51]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </span>
                        Programme détaillé
                    </h2>
                    <div class="space-y-4">
                        @foreach($program->modules as $index => $module)
                            <div class="flex items-start space-x-4 p-4 bg-gray-50 rounded-xl border border-gray-100 hover:border-[#FDD500]/50 transition-colors">
                                <span class="flex-shrink-0 w-8 h-8 bg-[#2D3E51] text-[#FDD500] rounded-full flex items-center justify-center font-bold text-sm">
                                    {{ $index + 1 }}
                                </span>
                                <p class="text-gray-700 font-medium pt-1">{{ is_array($module) ? ($module['item'] ?? $module) : $module }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Compétences acquises --}}
                @if($program->outcomes)
                <div data-aos="fade-up">
                    <h2 class="text-2xl font-display font-bold text-[#2D3E51] mb-6 flex items-center">
                        <span class="w-8 h-8 bg-[#FDD500]/20 rounded-lg flex items-center justify-center mr-3 text-[#2D3E51]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        Compétences acquises
                    </h2>
                    <div class="grid sm:grid-cols-2 gap-4">
                        @foreach($program->outcomes as $outcome)
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-[#FDD500] flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                <span class="text-gray-700">{{ is_array($outcome) ? ($outcome['item'] ?? $outcome) : $outcome }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Colonne droite : Mentors & Témoignages --}}
            <div class="lg:col-span-1 space-y-12">
                @if($mentors->isNotEmpty())
                <div data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-lg font-display font-bold text-[#2D3E51] mb-4">Vos formateurs</h3>
                    <div class="space-y-4">
                        @foreach($mentors as $mentor)
                            <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-xl">
                                @if($mentor->photo)
                                    <img src="{{ asset('storage/' . $mentor->photo) }}" alt="{{ $mentor->full_name }}" class="w-12 h-12 rounded-full object-cover border-2 border-white">
                                @else
                                    <div class="w-12 h-12 rounded-full bg-[#2D3E51] flex items-center justify-center text-[#FDD500] font-bold text-sm">
                                        {{ substr($mentor->first_name, 0, 1) }}{{ substr($mentor->last_name, 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="font-bold text-[#2D3E51] text-sm">{{ $mentor->full_name }}</div>
                                    <div class="text-xs text-gray-500">{{ $mentor->role }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($testimonials->isNotEmpty())
                <div data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-lg font-display font-bold text-[#2D3E51] mb-4">Ils ont adoré</h3>
                    <div class="space-y-4">
                        @foreach($testimonials as $testimonial)
                            <div class="bg-[#2D3E51] rounded-xl p-4 text-white">
                                <div class="flex text-[#FDD500] mb-2 text-sm">
                                    {!! str_repeat('★', $testimonial->rating) !!}
                                </div>
                                <p class="text-sm text-gray-300 italic mb-3">"{{ Str::limit($testimonial->message, 100) }}"</p>
                                <div class="text-xs font-bold text-white">{{ $testimonial->author_name }}</div>
                                <div class="text-xs text-gray-400">{{ $testimonial->author_role }}</div>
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
@if($relatedPrograms->isNotEmpty())
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-display font-bold text-[#2D3E51] mb-8 text-center">Vous pourriez aussi aimer</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($relatedPrograms as $related)
                @include('components.academy.program-card', ['program' => $related])
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
