@props(['mentor'])

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">Portrait</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-primary mt-4 mb-6">
                Mentor à la une
            </h2>
        </div>

        <div class="max-w-5xl mx-auto" data-aos="fade-up">
            <div class="bg-gradient-to-br from-primary to-primary-dark rounded-3xl p-8 md:p-12 lg:p-16 text-white relative overflow-hidden">
                <!-- Éléments décoratifs -->
                <div class="absolute top-0 right-0 w-96 h-96 bg-accent/10 rounded-full blur-3xl -mr-32 -mt-32"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -ml-20 -mb-20"></div>

                <div class="grid lg:grid-cols-5 gap-12 items-center relative z-10">
                    <!-- Photo -->
                    <div class="lg:col-span-2">
                        <img
                            src="{{ $mentor['image'] }}"
                            alt="{{ $mentor['name'] }}"
                            class="w-full aspect-square object-cover rounded-2xl shadow-2xl"
                        >
                    </div>

                    <!-- Contenu -->
                    <div class="lg:col-span-3">
                        <div class="inline-block px-3 py-1 bg-accent/20 text-accent text-xs font-bold uppercase tracking-wider rounded-full mb-4">
                            {{ $mentor['specialtyLabel'] }}
                        </div>
                        <h3 class="text-3xl md:text-4xl font-display font-extrabold mb-2">
                            {{ $mentor['name'] }}
                        </h3>
                        <p class="text-xl text-gray-300 mb-6">{{ $mentor['role'] }}</p>

                        <!-- Citation -->
                        <blockquote class="border-l-4 border-accent pl-6 mb-8">
                            <p class="text-lg italic text-gray-200 leading-relaxed">
                                "{{ $mentor['quote'] }}"
                            </p>
                        </blockquote>

                        <p class="text-gray-300 mb-8 leading-relaxed">
                            {{ $mentor['bio'] }}
                        </p>

                        <!-- Parcours entreprises -->
                        <div class="mb-8">
                            <div class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-3">Parcours professionnel</div>
                            <div class="flex flex-wrap gap-2">
                                @foreach($mentor['companies'] as $company)
                                    <span class="px-3 py-1.5 bg-white/10 backdrop-blur-sm text-white text-sm rounded-lg border border-white/20">
                                        {{ $company }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <!-- Stats -->
                        <div class="grid grid-cols-3 gap-6 pt-8 border-t border-white/10">
                            <div>
                                <div class="text-3xl font-display font-extrabold text-accent mb-1">{{ $mentor['experience'] }}</div>
                                <div class="text-xs text-gray-400 uppercase tracking-wider">Expérience</div>
                            </div>
                            <div>
                                <div class="text-3xl font-display font-extrabold text-accent mb-1">{{ $mentor['projects'] }}</div>
                                <div class="text-xs text-gray-400 uppercase tracking-wider">Projets</div>
                            </div>
                            <div>
                                <div class="text-3xl font-display font-extrabold text-accent mb-1">{{ $mentor['students'] }}</div>
                                <div class="text-xs text-gray-400 uppercase tracking-wider">Étudiants</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
