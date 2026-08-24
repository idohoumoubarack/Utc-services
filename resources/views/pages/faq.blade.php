@extends('layouts.app')

@section('content')
    <x-page-header
        title="Foire Aux Questions"
        subtitle="Tout ce que vous devez savoir sur UTC-SERVICES, nos formations et nos services. Vous ne trouvez pas votre réponse ? Contactez-nous."
    />

    <section class="py-24 bg-white" x-data="{ activeTab: 'general' }">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Onglets de catégories -->
            <div class="flex flex-wrap justify-center gap-3 mb-16" data-aos="fade-up">
                @php
                    $tabs = [
                        'general' => 'Général',
                        'services' => 'UTC-SERVICES',
                        'academy' => 'UTC-ACADEMY',
                        'shine' => 'UTC-SHINE'
                    ];
                @endphp
                @foreach($tabs as $key => $label)
                    <button
                        @click="activeTab = '{{ $key }}'"
                        :class="{ 'bg-primary text-white shadow-lg shadow-primary/20': activeTab === '{{ $key }}', 'bg-gray-50 text-gray-600 hover:bg-gray-100': activeTab !== '{{ $key }}' }"
                        class="px-6 py-3 rounded-xl font-bold text-sm transition-all duration-300"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <!-- Contenu des FAQ -->
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-8 md:p-12" data-aos="fade-up" data-aos-delay="100">

                <!-- Général -->
                <div x-show="activeTab === 'general'" x-transition>
                    <x-faq-item question="Où se trouve UTC-SERVICES ?" answer="<p>Nous sommes situés à Parakou, dans le quartier Madina, précisément derrière le Collège Privé le Lauréat.</p>" />
                    <x-faq-item question="Quels sont vos horaires d'ouverture ?" answer="<p>Nos bureaux sont ouverts du Lundi au Vendredi de 8h00 à 18h00, et le Samedi de 9h00 à 13h00.</p>" />
                    <x-faq-item question="Comment puis-je vous contacter rapidement ?" answer="<p>Le moyen le plus rapide est de nous écrire sur WhatsApp au <strong>+229 01 55 99 04 98</strong>.</p>" />
                </div>

                <!-- Services -->
                <div x-show="activeTab === 'services'" x-transition style="display: none;">
                    <x-faq-item question="Combien de temps prend le développement d'un site web ?" answer="<p>Cela dépend de la complexité. Un site vitrine prend environ 2 à 4 semaines, tandis qu'une application web sur mesure peut prendre 2 à 4 mois.</p>" />
                    <x-faq-item question="Proposez-vous de la maintenance après la livraison ?" answer="<p>Oui, nous proposons des contrats de maintenance mensuels pour assurer la sécurité, les mises à jour et l'évolution de votre projet.</p>" />
                </div>

                <!-- Academy -->
                <div x-show="activeTab === 'academy'" x-transition style="display: none;">
                    <x-faq-item question="Faut-il des prérequis pour s'inscrire à l'UTC-ACADEMY ?" answer="<p>Pour les formations débutantes, aucun prérequis technique n'est nécessaire, seulement une motivation et un ordinateur. Pour les niveaux avancés, des bases en logique sont demandées.</p>" />
                    <x-faq-item question="Les formations sont-elles certifiantes ?" answer="<p>Oui, à la fin de chaque parcours, vous recevez une attestation de réussite UTC-ACADEMY reconnue par nos partenaires professionnels.</p>" />
                </div>

                <!-- Shine -->
                <div x-show="activeTab === 'shine'" x-transition style="display: none;">
                    <x-faq-item question="Comment soumettre un projet à l'UTC-SHINE ?" answer="<p>Vous pouvez remplir le formulaire de contact en sélectionnant 'Incubation' ou nous envoyer un pitch deck de 5 slides maximum par email.</p>" />
                    <x-faq-item question="L'incubation est-elle payante ?" answer="<p>Nous fonctionnons sur un modèle de prise de participation minoritaire ou via des frais d'accompagnement symboliques, selon le stade de maturité du projet.</p>" />
                </div>

            </div>
        </div>
    </section>
@endsection
