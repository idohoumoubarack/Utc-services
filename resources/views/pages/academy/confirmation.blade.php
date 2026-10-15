@extends('layouts.academy')

@section('academy-content')
    <section class="min-h-screen bg-academy-primary py-20 relative overflow-hidden flex items-center">
        <!-- Éléments décoratifs (Style Premium) -->
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-academy-accent/10 rounded-full blur-[150px] -mr-32 -mt-32 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-white/5 rounded-full blur-[100px] -ml-20 -mb-20 pointer-events-none"></div>
        <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">

            <!-- Succès visuel -->
            <div class="text-center mb-12" data-aos="fade-up" data-aos-duration="800">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-academy-accent rounded-full mb-8 shadow-[0_0_30px_rgba(252,215,11,0.3)]">
                    <svg class="w-12 h-12 text-academy-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <h1 class="text-4xl md:text-5xl font-display font-extrabold text-white mb-4 tracking-tight drop-shadow-sm">
                    Candidature envoyée !
                </h1>
                <p class="text-xl text-white/80 font-sans max-w-2xl mx-auto leading-relaxed">
                    Merci pour votre intérêt. Notre équipe examine votre dossier et vous contactera sous 48h.
                </p>
            </div>

            <!-- Numéro de référence -->
            <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-8 mb-8 text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="text-sm text-white/60 uppercase tracking-wider mb-2 font-sans font-medium">Votre numéro de référence</div>
                <div class="text-3xl md:text-4xl font-display font-extrabold text-academy-accent mb-4 tracking-tight">
                    {{ $reference ?? 'UTC-2024-XXXX' }}
                </div>
                <p class="text-white/70 text-sm font-sans">
                    Conservez ce numéro pour tout échange avec notre équipe
                </p>
            </div>

            <!-- Prochaines étapes -->
            <div class="bg-surface rounded-3xl shadow-xl shadow-academy-primary/20 border border-border p-8 md:p-12 mb-8" data-aos="fade-up" data-aos-delay="200">
                <h2 class="text-2xl font-display font-bold text-academy-primary mb-8 text-center tracking-tight">
                    Prochaines étapes
                </h2>

                <div class="space-y-6">
                    <div class="flex items-start space-x-4 group">
                        <div class="flex-shrink-0 w-10 h-10 bg-academy-accent/10 rounded-full flex items-center justify-center group-hover:bg-academy-accent group-hover:shadow-[0_0_15px_rgba(252,215,11,0.3)] transition-all duration-300">
                            <span class="font-display font-bold text-academy-primary">1</span>
                        </div>
                        <div class="flex-1 pt-1">
                            <h3 class="font-display font-bold text-academy-primary mb-1 group-hover:text-academy-accent transition-colors duration-300">Examen du dossier</h3>
                            <p class="text-text-muted font-sans text-sm leading-relaxed">Notre équipe pédagogique examine votre candidature sous 48h ouvrables.</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4 group">
                        <div class="flex-shrink-0 w-10 h-10 bg-academy-accent/10 rounded-full flex items-center justify-center group-hover:bg-academy-accent group-hover:shadow-[0_0_15px_rgba(252,215,11,0.3)] transition-all duration-300">
                            <span class="font-display font-bold text-academy-primary">2</span>
                        </div>
                        <div class="flex-1 pt-1">
                            <h3 class="font-display font-bold text-academy-primary mb-1 group-hover:text-academy-accent transition-colors duration-300">Contact téléphonique</h3>
                            <p class="text-text-muted font-sans text-sm leading-relaxed">Un conseiller vous appelle pour discuter de votre projet et répondre à vos questions.</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4 group">
                        <div class="flex-shrink-0 w-10 h-10 bg-academy-accent/10 rounded-full flex items-center justify-center group-hover:bg-academy-accent group-hover:shadow-[0_0_15px_rgba(252,215,11,0.3)] transition-all duration-300">
                            <span class="font-display font-bold text-academy-primary">3</span>
                        </div>
                        <div class="flex-1 pt-1">
                            <h3 class="font-display font-bold text-academy-primary mb-1 group-hover:text-academy-accent transition-colors duration-300">Finalisation de l'inscription</h3>
                            <p class="text-text-muted font-sans text-sm leading-relaxed">Validation administrative pour réserver votre place.</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4 group">
                        <div class="flex-shrink-0 w-10 h-10 bg-academy-accent rounded-full flex items-center justify-center shadow-[0_0_15px_rgba(252,215,11,0.3)]">
                            <svg class="w-5 h-5 text-academy-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div class="flex-1 pt-1">
                            <h3 class="font-display font-bold text-academy-primary mb-1">Bienvenue à l'UTC-ACADEMY !</h3>
                            <p class="text-text-muted font-sans text-sm leading-relaxed">Rejoignez la prochaine cohorte et commencez votre transformation.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA Contact rapide -->
            <div class="grid md:grid-cols-2 gap-6 mb-8" data-aos="fade-up" data-aos-delay="300">
                <a href="https://wa.me/2290155990498" 
                   target="_blank" 
                   rel="noopener noreferrer" 
                   class="bg-academy-accent text-academy-primary p-6 rounded-2xl font-display font-bold text-lg hover:bg-academy-accent-dark hover:shadow-[0_0_25px_rgba(252,215,11,0.4)] transition-all duration-300 text-center flex items-center justify-center space-x-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-academy-primary group">
                    <svg class="w-6 h-6 transition-transform duration-300 group-hover:scale-110" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                    </svg>
                    <span>Discuter sur WhatsApp</span>
                </a>

                <a href="{{ route('academy.catalog') }}" 
                   class="bg-white/10 backdrop-blur-md border border-white/20 text-white p-6 rounded-2xl font-display font-bold text-lg hover:bg-white/20 hover:border-white/40 transition-all duration-300 text-center flex items-center justify-center space-x-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/50 group">
                    <svg class="w-6 h-6 transition-transform duration-300 group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <span>Voir les formations</span>
                </a>
            </div>

            <!-- Email de confirmation -->
            <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                <p class="text-white/50 text-sm font-sans flex items-center justify-center space-x-2">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span>Dossier en cours de traitement et en attente de validation,un mail vous sera envoyé à votre adresse email pour confirmation</span>
                </p>
            </div>
        </div> 
    </section>
@endsection