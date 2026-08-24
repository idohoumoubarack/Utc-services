@props(['methodology'])

<section class="py-24 bg-[#2D3E51] relative overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:60px_60px]"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="text-[#FDD500] font-bold text-sm uppercase tracking-widest">Notre Méthodologie</span>
            <h2 class="text-4xl md:text-5xl font-display font-extrabold text-white mt-4 mb-6">
                Une approche éprouvée en 5 étapes
            </h2>
            <p class="text-lg text-gray-300">
                Un processus structuré et transparent pour garantir le succès de votre projet de transformation.
            </p>
        </div>

        <div class="relative max-w-5xl mx-auto">
            <!-- Ligne de connexion -->
            <div class="hidden lg:block absolute top-12 left-0 right-0 h-0.5 bg-white/10"></div>
            
            <div class="grid md:grid-cols-5 gap-8">
                @foreach($methodology as $index => $step)
                    <div class="relative text-center" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        <div class="relative inline-flex items-center justify-center w-24 h-24 bg-[#1A2530] border-2 border-[#FDD500] rounded-full mb-6">
                            <span class="text-3xl font-display font-extrabold text-[#FDD500]">{{ $step['step'] }}</span>
                        </div>
                        <h3 class="text-lg font-display font-bold text-white mb-2">{{ $step['title'] }}</h3>
                        <p class="text-sm text-gray-400 leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>