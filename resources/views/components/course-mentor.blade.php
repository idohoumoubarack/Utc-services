@props(['mentor'])

<section id="mentor" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">Votre formateur</span>
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-primary mt-4 mb-6">
                Apprenez avec un expert
            </h2>
        </div>

        <div class="max-w-4xl mx-auto" data-aos="fade-up">
            <div class="bg-gray-50 rounded-3xl p-8 md:p-12 border border-gray-100">
                <div class="grid md:grid-cols-3 gap-8 items-center">
                    <div class="md:col-span-1">
                        <img src="{{ $mentor['image'] }}" alt="{{ $mentor['name'] }}" class="w-full aspect-square object-cover rounded-2xl shadow-lg">
                    </div>
                    <div class="md:col-span-2">
                        <h3 class="text-2xl font-display font-bold text-primary mb-2">{{ $mentor['name'] }}</h3>
                        <p class="text-accent font-semibold mb-4">{{ $mentor['role'] }}</p>
                        <p class="text-gray-600 mb-6 leading-relaxed">{{ $mentor['bio'] }}</p>

                        <div class="grid grid-cols-3 gap-4 pt-6 border-t border-gray-200">
                            <div>
                                <div class="text-2xl font-display font-extrabold text-primary">{{ $mentor['experience'] }}</div>
                                <div class="text-xs text-gray-500 uppercase tracking-wider">Expérience</div>
                            </div>
                            <div>
                                <div class="text-2xl font-display font-extrabold text-primary">{{ $mentor['projects'] }}</div>
                                <div class="text-xs text-gray-500 uppercase tracking-wider">Projets</div>
                            </div>
                            <div>
                                <div class="text-2xl font-display font-extrabold text-primary">{{ $mentor['students'] }}</div>
                                <div class="text-xs text-gray-500 uppercase tracking-wider">Étudiants</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
