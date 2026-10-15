@props(['testimonials'])

<section id="testimonials" class="py-20 bg-background relative overflow-hidden">
    <!-- Élément décoratif subtil pour la profondeur -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-academy-accent/5 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-4 border border-academy-accent/20">
                Témoignages
            </span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-academy-primary mt-4 tracking-tight leading-tight">
                Ce que disent nos diplômés
            </h2>
        </div>

        <div class="grid md:grid-cols-2 gap-6 max-w-5xl mx-auto">
            @foreach($testimonials as $index => $testimonial)
                @php
                    // ✅ SÉCURITÉ (Règle 17) : Fallbacks pour éviter les erreurs
                    $name = $testimonial['name'] ?? 'Étudiant';
                    $role = $testimonial['role'] ?? 'Diplômé';
                    $text = $testimonial['text'] ?? $testimonial['message'] ?? 'Formation excellente.';
                    $image = $testimonial['image'] ?? 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop';
                    $rating = $testimonial['rating'] ?? 5;
                @endphp

                <div
                    class="group relative bg-surface p-8 rounded-2xl border border-border shadow-sm hover:border-academy-accent/30 hover:shadow-xl hover:shadow-academy-primary/5 hover:-translate-y-1 transition-all duration-500"
                    data-aos="fade-up"
                    data-aos-delay="{{ min($index * 100, 300) }}"
                >
                    <!-- Guillemet décoratif en arrière-plan -->
                    <div class="absolute top-4 right-6 text-academy-accent/10 text-8xl font-display font-bold leading-none pointer-events-none select-none">
                        "
                    </div>

                    <!-- Contenu -->
                    <div class="relative z-10">
                        <!-- Étoiles de notation -->
                        <div class="flex text-academy-accent mb-4" aria-label="Note : {{ $rating }} sur 5">
                            @for($i = 0; $i < 5; $i++)
                                <svg class="w-5 h-5 {{ $i < $rating ? 'fill-current' : 'fill-border' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>

                        <!-- Citation -->
                        <p class="text-text font-sans mb-6 leading-relaxed italic text-lg">
                            "{{ $text }}"
                        </p>

                        <!-- Auteur -->
                        <div class="flex items-center space-x-4 pt-6 border-t border-border">
                            <img
                                src="{{ $image }}"
                                alt="{{ $name }} - Diplômé UTC-ACADEMY"
                                class="w-12 h-12 rounded-full object-cover border-2 border-surface shadow-md group-hover:scale-105 transition-transform duration-300"
                                loading="lazy"
                                decoding="async"
                            >
                            <div>
                                <div class="font-display font-bold text-academy-primary">
                                    {{ $name }}
                                </div>
                                <div class="text-sm text-text-muted font-sans">
                                    {{ $role }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
