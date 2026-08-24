@props(['safetyPoints'])

<section class="py-24 bg-primary relative overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px]"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">Votre tranquillité d'esprit</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-white mt-4 mb-6">
                Un environnement sûr et bienveillant
            </h2>
            <p class="text-lg text-gray-300">
                Nous savons que confier votre enfant est une décision importante. Voici nos engagements.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach($safetyPoints as $index => $point)
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-8 hover:bg-white/10 transition-all duration-300" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="w-14 h-14 bg-accent/20 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $point['icon'] }}"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-display font-bold text-white mb-3">{{ $point['title'] }}</h3>
                    <p class="text-gray-400 leading-relaxed">{{ $point['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
