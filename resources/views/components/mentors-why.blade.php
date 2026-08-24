<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">Notre différence</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-primary mt-4 mb-6">
                Pourquoi nos mentors sont uniques
            </h2>
            <p class="text-lg text-gray-600">
                Nous ne recrutons pas des professeurs. Nous recrutons des praticiens passionnés.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            @php
                $reasons = [
                    [
                        'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
                        'title' => 'Expérience terrain',
                        'desc' => 'Chaque mentor travaille activement dans son domaine. Ils vous enseignent ce qui se fait aujourd\'hui, pas ce qui se faisait il y a 10 ans.',
                    ],
                    [
                        'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z',
                        'title' => 'Pédagogie éprouvée',
                        'desc' => 'Nos mentors sont formés aux méthodes pédagogiques modernes. Ils savent transmettre, pas seulement faire.',
                    ],
                    [
                        'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
                        'title' => 'Disponibilité',
                        'desc' => 'Accès direct à votre mentor via WhatsApp/Slack. Questions bloquantes ? Réponse en moins de 24h.',
                    ],
                    [
                        'icon' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                        'title' => 'Réseau professionnel',
                        'desc' => 'Nos mentors vous connectent à leur réseau. 85% de nos diplômés trouvent un emploi grâce à ces recommandations.',
                    ],
                ];
            @endphp

            @foreach($reasons as $index => $reason)
                <div class="group bg-gray-50 rounded-2xl p-8 border border-gray-100 hover:border-accent/30 hover:shadow-card hover:-translate-y-2 transition-all duration-500" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="w-14 h-14 bg-accent/20 rounded-xl flex items-center justify-center mb-6 group-hover:bg-accent transition-colors duration-500">
                        <svg class="w-7 h-7 text-accent-dark group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $reason['icon'] }}"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-display font-bold text-primary mb-3 group-hover:text-accent transition-colors">
                        {{ $reason['title'] }}
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $reason['desc'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>
