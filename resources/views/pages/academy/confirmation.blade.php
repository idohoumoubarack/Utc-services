@extends('layouts.academy')

@section('academy-content')
    <section class="min-h-screen bg-gradient-to-br from-primary via-primary-dark to-primary py-20 relative overflow-hidden">
        <!-- Éléments décoratifs -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-accent/10 rounded-full blur-3xl -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-white/5 rounded-full blur-3xl -ml-20 -mb-20"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            <!-- Succès visuel -->
            <div class="text-center mb-12" data-aos="fade-up">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-accent rounded-full mb-8 shadow-2xl animate-bounce" style="animation-duration: 2s;">
                    <svg class="w-12 h-12 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <h1 class="text-4xl md:text-5xl font-display font-extrabold text-white mb-4">
                    Candidature envoyée !
                </h1>
                <p class="text-xl text-gray-300 max-w-2xl mx-auto">
                    Merci pour votre intérêt. Notre équipe examine votre dossier et vous contactera sous 48h.
                </p>
            </div>

            <!-- Numéro de référence -->
            <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-8 mb-8 text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="text-sm text-gray-400 uppercase tracking-wider mb-2">Votre numéro de référence</div>
                <div class="text-3xl md:text-4xl font-display font-extrabold text-accent mb-4">
                    {{ $reference }}
                </div>
                <p class="text-gray-300 text-sm">
                    Conservez ce numéro pour tout échange avec notre équipe
                </p>
            </div>

            <!-- Prochaines étapes -->
            <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12 mb-8" data-aos="fade-up" data-aos-delay="200">
                <h2 class="text-2xl font-display font-bold text-primary mb-8 text-center">
                    Prochaines étapes
                </h2>

                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 w-10 h-10 bg-accent/20 rounded-full flex items-center justify-center">
                            <span class="font-bold text-accent-dark">1</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-primary mb-1">Examen du dossier</h3>
                            <p class="text-gray-600 text-sm">Notre équipe pédagogique examine votre candidature sous 48h ouvrables.</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 w-10 h-10 bg-accent/20 rounded-full flex items-center justify-center">
                            <span class="font-bold text-accent-dark">2</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-primary mb-1">Contact téléphonique</h3>
                            <p class="text-gray-600 text-sm">Un conseiller vous appelle pour discuter de votre projet et répondre à vos questions.</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 w-10 h-10 bg-accent/20 rounded-full flex items-center justify-center">
                            <span class="font-bold text-accent-dark">3</span>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-primary mb-1">Finalisation de l'inscription</h3>
                            <p class="text-gray-600 text-sm">Validation administrative et paiement de l'acompte pour réserver votre place.</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 w-10 h-10 bg-accent rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-primary mb-1">Bienvenue à l'UTC-ACADEMY !</h3>
                            <p class="text-gray-600 text-sm">Rejoignez la prochaine cohorte et commencez votre transformation.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA Contact rapide -->
            <div class="grid md:grid-cols-2 gap-6 mb-8" data-aos="fade-up" data-aos-delay="300">
                <a href="https://wa.me/2290155990498" target="_blank" class="bg-accent text-primary p-6 rounded-2xl font-bold text-lg hover:bg-accent-dark hover:shadow-glow transition-all duration-300 text-center flex items-center justify-center space-x-3">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    <span>Discuter sur WhatsApp</span>
                </a>

                <a href="{{ route('academy.catalog') }}" class="bg-white/10 backdrop-blur-sm border border-white/20 text-white p-6 rounded-2xl font-bold text-lg hover:bg-white/20 transition-all duration-300 text-center flex items-center justify-center space-x-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <span>Voir les formations</span>
                </a>
            </div>

            <!-- Email de confirmation -->
            <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                <p class="text-gray-400 text-sm">
                    Un email de confirmation a été envoyé à votre adresse
                </p>
            </div>
        </div>
    </section>
@endsection
