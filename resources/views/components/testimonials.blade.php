<section class="py-24 bg-[#FAFAFA]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-[#FDD500] font-bold text-sm uppercase tracking-widest">Témoignages</span>
            <h2 class="text-4xl md:text-5xl font-extrabold text-[#2D3E51] mt-4 mb-6">
                Ce que disent nos clients
            </h2>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $testimonials = [
                    ['text' => "UTC-SERVICES a transformé notre vision en réalité. L'accompagnement était exceptionnel, de l'idée jusqu'au déploiement.", 'name' => 'Jean Kouassi', 'role' => 'CEO, TechStart Bénin', 'img' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&q=80'],
                    ['text' => "La formation à l'UTC-ACADEMY m'a permis de décrocher mon premier emploi en développement web en moins de 6 mois. Merci !", 'name' => 'Amina Dossou', 'role' => 'Développeuse Frontend', 'img' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&q=80'],
                    ['text' => "L'incubation UTC-SHINE nous a donné les outils et le réseau nécessaires pour scaler notre startup à l'international.", 'name' => 'Marc Agbangla', 'role' => 'Fondateur, AgroTech', 'img' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&q=80']
                ];
            @endphp

            @foreach($testimonials as $index => $testimonial)
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl transition-shadow duration-500"
                     data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">

                    <!-- Étoiles -->
                    <div class="flex text-[#FDD500] mb-6">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        @endfor
                    </div>

                    <p class="text-gray-600 mb-8 italic leading-relaxed">"{{ $testimonial['text'] }}"</p>

                    <div class="flex items-center border-t border-gray-100 pt-6">
                        <img src="{{ $testimonial['img'] }}" alt="{{ $testimonial['name'] }}" class="w-12 h-12 rounded-full object-cover ring-2 ring-[#FDD500]/20">
                        <div class="ml-4">
                            <div class="font-bold text-[#2D3E51]">{{ $testimonial['name'] }}</div>
                            <div class="text-sm text-gray-500">{{ $testimonial['role'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
