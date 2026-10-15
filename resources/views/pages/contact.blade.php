@extends('layouts.app')

@section('content')
    {{-- 1. En-tête de page (Déjà mis à jour avec la nouvelle charte) --}}
    <x-page-header
        title="Contactez-nous"
        subtitle="Une question, un projet, ou envie de rejoindre l'UTC-ACADEMY ? Notre équipe à Parakou est à votre écoute. Choisissez le canal qui vous convient le mieux."
    />

    {{-- 2. Cartes d'informations --}}
    <section class="py-20 bg-background relative -mt-16 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-8">

                <x-contact-info-card
                    title="Notre Adresse"
                    content="Quartier Madina, Derrière Collège Privé le Lauréat.<br>Parakou, Département du Borgou, Bénin."
                    icon="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"
                    :link="['url' => 'https://maps.app.goo.gl/...', 'text' => 'Voir sur Google Maps', 'external' => true]"
                />

                <x-contact-info-card
                    title="Téléphone & WhatsApp"
                    content="+229 01 55 99 04 98<br>+229 51 68 17 52"
                    icon="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                    :link="['url' => 'https://wa.me/2290155990498', 'text' => 'Discuter sur WhatsApp', 'external' => true]"
                />

                <x-contact-info-card
                    title="Email & Horaires"
                    content="contact@utc-services.bj<br>Lun - Ven: 8h00 - 18h00 | Sam: 9h00 - 13h00"
                    icon="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                    :link="['url' => 'mailto:contact@utc-services.bj', 'text' => 'Envoyer un email', 'external' => false]"
                />

            </div>
        </div>
    </section>

    {{-- 3. Section Formulaire et Carte --}}
    <section class="py-24 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-5 gap-12">

                {{-- Formulaire (3/5) --}}
                <div class="lg:col-span-3" data-aos="fade-right">
                    <div class="bg-background p-8 md:p-12 rounded-3xl shadow-xl shadow-services-primary/5 border border-border">
                        <h2 class="text-3xl font-display font-extrabold text-services-primary mb-4 tracking-tight">Envoyez-nous un message</h2>
                        <p class="text-text-muted font-sans mb-8">Remplissez le formulaire ci-dessous et nous vous répondrons dans les plus brefs délais.</p>

                        {{-- Message de succès --}}
                        @if(session('success'))
                            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl flex items-start shadow-sm" role="alert">
                                <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span class="font-medium">{{ session('success') }}</span>
                            </div>
                        @endif

                        <form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
                            @csrf

                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label for="name" class="block text-sm font-bold text-services-primary mb-2">Nom complet <span class="text-red-500">*</span></label>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                           class="w-full px-4 py-3 rounded-xl border border-border bg-surface focus:border-services-accent focus:ring-2 focus:ring-services-accent/20 outline-none transition-all duration-300 text-text placeholder-text-muted @error('name') border-red-300 bg-red-50 @enderror"
                                           placeholder="Votre nom">
                                    @error('name') <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-bold text-services-primary mb-2">Adresse email <span class="text-red-500">*</span></label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                           class="w-full px-4 py-3 rounded-xl border border-border bg-surface focus:border-services-accent focus:ring-2 focus:ring-services-accent/20 outline-none transition-all duration-300 text-text placeholder-text-muted @error('email') border-red-300 bg-red-50 @enderror"
                                           placeholder="votre@email.com">
                                    @error('email') <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div>
                                <label for="subject" class="block text-sm font-bold text-services-primary mb-2">Sujet <span class="text-red-500">*</span></label>
                                <select id="subject" name="subject" required
                                        class="w-full px-4 py-3 rounded-xl border border-border bg-surface focus:border-services-accent focus:ring-2 focus:ring-services-accent/20 outline-none transition-all duration-300 text-text @error('subject') border-red-300 bg-red-50 @enderror">
                                    <option value="">Sélectionnez un sujet</option>
                                    <option value="services" {{ old('subject') == 'services' ? 'selected' : '' }}>Demande de prestation (UTC-SERVICES)</option>
                                    <option value="academy" {{ old('subject') == 'academy' ? 'selected' : '' }}>Inscription formation (UTC-ACADEMY)</option>
                                    <option value="shine" {{ old('subject') == 'shine' ? 'selected' : '' }}>Incubation de projet (UTC-SHINE)</option>
                                    <option value="partnership" {{ old('subject') == 'partnership' ? 'selected' : '' }}>Partenariat</option>
                                    <option value="other" {{ old('subject') == 'other' ? 'selected' : '' }}>Autre</option>
                                </select>
                                @error('subject') <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="message" class="block text-sm font-bold text-services-primary mb-2">Votre message <span class="text-red-500">*</span></label>
                                <textarea id="message" name="message" rows="5" required
                                          class="w-full px-4 py-3 rounded-xl border border-border bg-surface focus:border-services-accent focus:ring-2 focus:ring-services-accent/20 outline-none transition-all duration-300 resize-none text-text placeholder-text-muted @error('message') border-red-300 bg-red-50 @enderror"
                                          placeholder="Décrivez votre projet ou votre demande...">{{ old('message') }}</textarea>
                                @error('message') <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p> @enderror
                            </div>

                            <button type="submit" class="w-full bg-services-accent text-services-primary px-8 py-4 rounded-xl font-display font-bold text-lg hover:bg-services-accent-light hover:shadow-[0_0_25px_rgba(31,200,200,0.4)] transition-all duration-300 flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-services-accent focus:ring-offset-2 focus:ring-offset-background group">
                                Envoyer le message
                                <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Carte Google Maps (2/5) --}}
                <div class="lg:col-span-2" data-aos="fade-left">
                    <div class="bg-background p-4 rounded-3xl shadow-xl shadow-services-primary/5 border border-border h-full min-h-[500px] flex flex-col">
                        <h3 class="text-xl font-display font-bold text-services-primary mb-4 px-2">Nous trouver à Parakou</h3>
                        <div class="flex-grow rounded-2xl overflow-hidden bg-surface border border-border">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3900.5!2d2.6333!3d9.3333!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zOcKwMjAnMDAuMCJOIDLCsDM4JzAwLjAiRQ!5e0!3m2!1sfr!2sbj!4v1600000000000!5m2!1sfr!2sbj"
                                width="100%"
                                height="100%"
                                style="border:0; min-height: 400px;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Localisation UTC-SERVICES Parakou">
                            </iframe>
                        </div>
                        <p class="text-sm text-text-muted mt-4 px-2 text-center font-sans">
                            📍 Quartier Madina, Derrière Collège Privé le Lauréat
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 4. Section FAQ Teaser --}}
    <section class="py-24 bg-background">
        <div class="max-w-4xl mx-auto px-4 text-center" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-services-accent/10 text-services-accent text-xs font-bold uppercase tracking-wider mb-6 border border-services-accent/20">
                Besoin d'aide ?
            </span>
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-services-primary mb-6 tracking-tight">Vous avez des questions fréquentes ?</h2>
            <p class="text-lg text-text-muted font-sans mb-8 max-w-2xl mx-auto">Consultez notre page FAQ pour trouver rapidement les réponses aux questions les plus posées sur nos formations et services.</p>
            <a href="{{ route('faq') }}" class="inline-flex items-center bg-services-accent text-services-primary px-8 py-4 rounded-xl font-display font-bold text-lg hover:bg-services-accent-light hover:shadow-[0_0_20px_rgba(31,200,200,0.4)] transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-services-accent focus:ring-offset-2 focus:ring-offset-background group">
                Consulter la FAQ
                <svg class="w-5 h-5 ml-2 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </a>
        </div>
    </section>
@endsection