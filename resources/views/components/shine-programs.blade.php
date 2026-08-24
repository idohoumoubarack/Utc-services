@props(['programs' => []])

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="text-[#FDD500] font-bold text-sm uppercase tracking-widest">Notre Accompagnement</span>
            <h2 class="text-4xl md:text-5xl font-display font-extrabold text-[#2D3E51] mt-4 mb-6">
                3 étapes pour lancer ta startup
            </h2>
            <p class="text-lg text-gray-600">
                Que tu aies juste une idée ou un prototype, nous avons le programme adapté à ton stade d'avancement.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach($programs as $index => $program)
                <div class="group relative bg-white rounded-3xl p-8 border {{ !empty($program['featured']) ? 'border-[#FDD500] shadow-xl shadow-yellow-500/10' : 'border-gray-100 shadow-sm' }} hover:-translate-y-2 transition-all duration-500" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    @if(!empty($program['featured']))
                        <div class="absolute -top-4 right-8 bg-[#FDD500] text-[#2D3E51] px-4 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Populaire</div>
                    @endif

                    <div class="w-14 h-14 {{ !empty($program['featured']) ? 'bg-[#FDD500]' : 'bg-[#2D3E51]' }} rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500">
                        <svg class="w-7 h-7 {{ !empty($program['featured']) ? 'text-[#2D3E51]' : 'text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $program['icon'] }}"></path>
                        </svg>
                    </div>

                    <h3 class="text-2xl font-display font-bold text-[#2D3E51] mb-2">{{ $program['title'] }}</h3>
                    <div class="text-sm font-bold text-[#FDD500] mb-4 uppercase tracking-wider">{{ $program['duration'] }}</div>
                    <p class="text-gray-600 mb-8 leading-relaxed">{{ $program['desc'] }}</p>

                    <a href="{{ route('shine.programs') }}#{{ $program['slug'] ?? '' }}" class="inline-flex items-center font-bold {{ !empty($program['featured']) ? 'text-[#FDD500]' : 'text-[#2D3E51]' }} group-hover:gap-2 transition-all">
                        En savoir plus
                        <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
