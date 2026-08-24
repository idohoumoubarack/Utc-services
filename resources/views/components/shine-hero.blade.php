<section class="relative pt-32 pb-20 lg:pt-40 lg:pb-32 bg-[#2D3E51] overflow-hidden">
    <!-- Glow effects (Jaune doré au lieu d'orange) -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-[#FDD500]/10 rounded-full blur-[120px] -mr-32 -mt-32"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-white/5 rounded-full blur-[100px] -ml-20 -mb-20"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div data-aos="fade-right">
                <div class="inline-flex items-center space-x-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full px-4 py-1.5 mb-8">
                    <span class="w-2 h-2 bg-[#FDD500] rounded-full animate-pulse"></span>
                    <span class="text-sm font-bold text-white">Cohorte 2026 - Inscriptions ouvertes</span>
                </div>

                <h1 class="text-5xl md:text-6xl lg:text-7xl font-display font-extrabold text-white leading-[1.05] mb-6 tracking-tight">
                    De l'idée à <br>
                    <span class="text-[#FDD500]">l'impact.</span>
                </h1>

                <p class="text-xl text-gray-300 mb-10 leading-relaxed max-w-lg">
                    L'incubateur dédié aux étudiants, jeunes diplômés et porteurs de projets digitaux du Bénin. Nous transformons vos concepts en startups viables.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#" class="bg-[#FDD500] text-[#2D3E51] px-8 py-4 rounded-xl font-bold text-lg hover:bg-[#E5C200] hover:shadow-lg hover:shadow-yellow-500/20 transition-all duration-300 text-center">
                        Soumettre mon projet
                    </a>
                    <a href="{{ route('shine.programs') }}" class="bg-white/10 backdrop-blur-sm border border-white/20 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white/20 transition-all duration-300 text-center">
                        Découvrir les programmes
                    </a>
                </div>
            </div>

            <div class="relative hidden lg:block" data-aos="fade-left" data-aos-delay="200">
                <div class="absolute inset-0 bg-[#FDD500]/20 rounded-[2.5rem] transform rotate-3 blur-xl"></div>
                <img src="https://images.unsplash.com/photo-1556761175-b413da4baf72?w=1000&q=80" alt="Jeunes entrepreneurs en collaboration" class="relative rounded-[2.5rem] shadow-2xl w-full h-[500px] object-cover border border-white/10">

                <!-- Floating Badge -->
                <div class="absolute -bottom-6 -left-6 bg-white p-5 rounded-2xl shadow-xl flex items-center space-x-4 animate-bounce" style="animation-duration: 3s;">
                    <div class="w-12 h-12 bg-[#FDD500]/20 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#2D3E51]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                    <div>
                        <div class="font-bold text-[#2D3E51] text-lg">+40</div>
                        <div class="text-sm text-gray-500">Startups incubées</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
