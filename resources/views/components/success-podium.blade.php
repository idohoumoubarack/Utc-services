@props(['promotion'])

<section class="py-24 bg-white" x-show="activeYear === '{{ $promotion['year'] }}'" x-transition:enter="transition ease-out duration-500 delay-200" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">Le Podium</span>
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-primary mt-4">
                Le Top 3 de la promotion {{ $promotion['year'] }}
            </h2>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            @foreach($promotion['data']['majors'] as $index => $major)
                @php
                    // Ordre visuel pour le podium : 2ème, 1er, 3ème sur desktop
                    $order = $index === 0 ? 'md:order-2' : ($index === 1 ? 'md:order-1' : 'md:order-3');
                    $height = $index === 0 ? 'md:-mt-8' : '';
                    $borderColor = $index === 0 ? 'border-accent' : 'border-gray-100';
                    $badgeBg = $index === 0 ? 'bg-accent text-primary' : 'bg-gray-100 text-gray-600';
                @endphp

                <div class="group bg-white rounded-2xl p-8 border-2 {{ $borderColor }} shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 {{ $order }} {{ $height }}" data-aos="fade-up" data-aos-delay="{{ $index * 150 }}">
                    <div class="flex justify-center mb-6">
                        <div class="relative">
                            <img src="{{ $major['image'] }}" alt="{{ $major['name'] }}" class="w-32 h-32 rounded-full object-cover border-4 {{ $borderColor }} shadow-md">
                            <div class="absolute -bottom-3 left-1/2 -translate-x-1/2 {{ $badgeBg }} px-4 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider shadow-sm whitespace-nowrap">
                                {{ $major['rank'] }}
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        <h3 class="text-xl font-display font-bold text-primary mb-1">{{ $major['name'] }}</h3>
                        <p class="text-sm text-gray-500 mb-4">{{ $major['specialty'] }}</p>

                        <div class="bg-gray-50 rounded-xl p-4 mb-4">
                            <div class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-1">Projet</div>
                            <div class="font-bold text-primary text-sm">{{ $major['project']['name'] }}</div>
                        </div>

                        <div class="inline-flex items-center justify-center w-16 h-16 bg-primary/5 rounded-2xl">
                            <div class="text-center">
                                <div class="text-xl font-display font-extrabold text-primary leading-none">{{ explode('/', $major['grade'])[0] }}</div>
                                <div class="text-[9px] text-gray-400 font-bold uppercase">/20</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
