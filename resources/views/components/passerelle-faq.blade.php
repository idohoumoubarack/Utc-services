@props(['faqs'])

<section class="py-24 bg-background relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-academy-accent/5 rounded-full blur-[120px] -ml-32 -mt-32 pointer-events-none"></div>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-4 border border-academy-accent/20">
                FAQ
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-primary mt-4 tracking-tight leading-tight">
                Questions des parents
            </h2>
        </div>

        <div class="space-y-4" x-data="{ openFaq: 0 }">
            @foreach($faqs as $index => $item)
                @php
                    // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs
                    $question = $item['q'] ?? 'Question indisponible';
                    $answer = $item['a'] ?? 'Réponse indisponible.';
                    $isActive = "openFaq === {$index}";
                @endphp

                <div 
                    class="bg-surface rounded-2xl border border-border overflow-hidden shadow-sm transition-all duration-300"
                    :class="{ 'shadow-md border-academy-accent/30': {{ $isActive }} }"
                    data-aos="fade-up" 
                    data-aos-delay="{{ min($index * 100, 400) }}"
                >
                    <button
                        @click="openFaq = openFaq === {{ $index }} ? -1 : {{ $index }}"
                        :aria-expanded="{{ $isActive }} ? 'true' : 'false'"
                        aria-controls="faq-content-{{ $index }}"
                        class="w-full flex items-center justify-between p-6 text-left transition-colors duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-inset rounded-2xl group"
                    >
                        <div class="flex items-start space-x-4 pr-4">
                            <!-- Icône question décorative -->
                            <div 
                                class="flex-shrink-0 w-8 h-8 rounded-lg flex items-center justify-center transition-all duration-300"
                                :class="{{ $isActive }} ? 'bg-academy-accent text-academy-primary' : 'bg-academy-primary/5 text-academy-primary group-hover:bg-academy-accent/10'"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            
                            <span class="font-display font-bold text-academy-primary text-base leading-relaxed transition-colors duration-300" :class="{{ $isActive }} ? 'text-academy-accent' : ''">
                                {{ $question }}
                            </span>
                        </div>
                        
                        <!-- Flèche d'accordéon -->
                        <svg 
                            class="w-5 h-5 text-text-muted/60 transition-all duration-300 flex-shrink-0" 
                            :class="{ 'rotate-180 text-academy-accent': {{ $isActive }} }" 
                            fill="none" 
                            stroke="currentColor" 
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Contenu de la réponse -->
                    <div 
                        id="faq-content-{{ $index }}"
                        x-show="openFaq === {{ $index }}" 
                        x-collapse 
                        x-cloak
                        class="border-t border-border"
                    >
                        <div class="p-6 pl-[4.5rem] bg-academy-primary/[0.02]">
                            <p class="text-text font-sans leading-relaxed">
                                {{ $answer }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- CTA additionnel si pas de réponse -->
        <div class="mt-12 text-center bg-surface rounded-2xl p-8 border border-border" data-aos="fade-up" data-aos-delay="400">
            <div class="w-12 h-12 bg-academy-accent/10 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
            </div>
            <h3 class="text-lg font-display font-bold text-academy-primary mb-2">Vous avez d'autres questions ?</h3>
            <p class="text-text-muted font-sans mb-5 max-w-md mx-auto">Notre équipe est à votre disposition pour répondre à toutes vos interrogations sur nos ateliers pour enfants.</p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="https://wa.me/2290155990498" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center bg-academy-accent text-academy-primary px-6 py-3 rounded-xl font-display font-bold text-sm hover:bg-academy-accent-dark hover:shadow-[0_0_20px_rgba(252,215,11,0.4)] transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/>
                    </svg>
                    WhatsApp
                </a>
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center bg-background text-text border border-border px-6 py-3 rounded-xl font-display font-bold text-sm hover:bg-academy-primary hover:text-white hover:border-academy-primary transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                    Nous contacter
                </a>
            </div>
        </div>
    </div>
</section>

<style>
    [x-cloak] { display: none !important; }
</style>