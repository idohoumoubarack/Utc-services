<section
    x-data="{
        currentSlide: 0,
        isPlaying: true,
        progress: 0,
        duration: 6000,
        slides: [
            {
                image: 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=1920&q=80',
                badge: 'Développement Web',
                title: 'Devenez développeur <br>Fullstack en 6 mois.',
                description: 'Maîtrisez Laravel, React et les bases de données. Sortez avec un portfolio de 5 projets réels.',
                ctaPrimary: { text: 'Voir le programme', href: '#programmes' },
                ctaSecondary: { text: 'Parler à un conseiller', href: 'https://wa.me/2290155990498' }
            },
            {
                image: 'https://images.unsplash.com/photo-1561070791-2526d30994b5?w=1920&q=80',
                badge: 'Design UI/UX',
                title: 'Concevez des interfaces <br>qui marquent les esprits.',
                description: 'Apprenez Figma, les principes du design et la recherche utilisateur. Créez un portfolio professionnel.',
                ctaPrimary: { text: 'Découvrir la formation', href: '#programmes' },
                ctaSecondary: { text: 'Voir les réalisations', href: '#' }
            },
            {
                image: 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=1920&q=80',
                badge: 'La Passerelle Numérique',
                title: 'Initiez vos enfants <br>au monde du digital.',
                description: 'Camps de vacances et ateliers pour les 8-16 ans. Programmation ludique et robotique.',
                ctaPrimary: { text: 'Inscrire mon enfant', href: '#passerelle' },
                ctaSecondary: { text: 'En savoir plus', href: '#' }
            }
        ],
        progressInterval: null,
        startAutoplay() {
            this.isPlaying = true;
            this.progress = 0;
            const step = 50;
            const increment = (step / this.duration) * 100;
            this.progressInterval = setInterval(() => {
                if (!this.isPlaying) return;
                this.progress += increment;
                if (this.progress >= 100) this.nextSlide();
            }, step);
        },
        stopAutoplay() {
            this.isPlaying = false;
            clearInterval(this.progressInterval);
        },
        nextSlide() {
            this.currentSlide = (this.currentSlide + 1) % this.slides.length;
            this.progress = 0;
        },
        prevSlide() {
            this.currentSlide = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
            this.progress = 0;
        },
        goToSlide(index) {
            this.currentSlide = index;
            this.progress = 0;
        }
    }"
    x-init="startAutoplay()"
    @mouseenter="stopAutoplay()"
    @mouseleave="startAutoplay()"
    class="relative min-h-[500px] md:min-h-[560px] lg:min-h-[600px] xl:min-h-[640px] overflow-hidden bg-academy-primary"
    role="region"
    aria-roledescription="carousel"
    aria-label="Présentation des formations UTC-ACADEMY"
>
    <!-- Slides -->
    <template x-for="(slide, index) in slides" :key="index">
        <div
            x-show="currentSlide === index"
            x-transition:enter="transition ease-out duration-1000"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-700"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0"
            :aria-hidden="currentSlide !== index"
        >
            <!-- Image de fond avec effet Ken Burns (Optimisé GPU) -->
            <div class="absolute inset-0 overflow-hidden">
                <img
                    :src="slide.image"
                    :alt="slide.badge + ' - Formation UTC-ACADEMY'"
                    class="w-full h-full object-cover scale-110 will-change-transform"
                    :class="{ 'animate-[kenburns_8s_ease-out_forwards]': currentSlide === index }"
                    loading="eager"
                    fetchpriority="high"
                >
            </div>

            <!-- Overlay gradient pour lisibilité WCAG AAA -->
            <div class="absolute inset-0 bg-gradient-to-r from-academy-primary/95 via-academy-primary/80 to-academy-primary/40"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-academy-primary/90 via-academy-primary/40 to-transparent"></div>

            <!-- Contenu centré verticalement -->
            <div class="relative h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center py-20">
                <div class="max-w-3xl">

                    <!-- Badge (Contraste AAA : Texte foncé sur fond clair) -->
                    <div
                        x-show="currentSlide === index"
                        x-transition:enter="transition ease-out duration-700 delay-200"
                        x-transition:enter-start="opacity-0 translate-y-4"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="inline-flex items-center space-x-2 bg-academy-accent/20 backdrop-blur-md border border-academy-accent/30 rounded-full px-4 py-1.5 mb-5"
                    >
                        <span class="w-2 h-2 bg-academy-accent rounded-full animate-pulse"></span>
                        <span class="text-xs md:text-sm font-bold text-academy-primary" x-text="slide.badge"></span>
                    </div>

                    <!-- Titre -->
                    <h1
                        x-show="currentSlide === index"
                        x-transition:enter="transition ease-out duration-700 delay-300"
                        x-transition:enter-start="opacity-0 translate-y-6"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="text-3xl md:text-5xl lg:text-6xl xl:text-7xl font-display font-extrabold text-white leading-[1.1] mb-4 md:mb-5 tracking-tight drop-shadow-sm"
                        x-html="slide.title"
                    ></h1>

                    <!-- Description -->
                    <p
                        x-show="currentSlide === index"
                        x-transition:enter="transition ease-out duration-700 delay-400"
                        x-transition:enter-start="opacity-0 translate-y-6"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="text-base md:text-lg text-white/85 font-sans mb-6 md:mb-8 max-w-2xl leading-relaxed"
                        x-text="slide.description"
                    ></p>

                    <!-- CTAs -->
                    <div
                        x-show="currentSlide === index"
                        x-transition:enter="transition ease-out duration-700 delay-500"
                        x-transition:enter-start="opacity-0 translate-y-6"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="flex flex-col sm:flex-row gap-3"
                    >
                        <a
                            :href="slide.ctaPrimary.href"
                            class="bg-academy-accent text-academy-primary px-6 md:px-8 py-3 md:py-3.5 rounded-xl font-display font-bold text-base md:text-lg hover:bg-academy-accent-dark hover:shadow-[0_0_25px_rgba(252,215,11,0.3)] transition-all duration-300 flex items-center justify-center group focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-academy-primary"
                        >
                            <span x-text="slide.ctaPrimary.text"></span>
                            <svg class="w-4 h-4 md:w-5 md:h-5 ml-2 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                        <a
                            :href="slide.ctaSecondary.href"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="bg-white/10 backdrop-blur-md border border-white/20 text-white px-6 md:px-8 py-3 md:py-3.5 rounded-xl font-display font-bold text-base md:text-lg hover:bg-white/20 hover:border-white/40 transition-all duration-300 flex items-center justify-center focus:outline-none focus-visible:ring-2 focus-visible:ring-white/50"
                        >
                            <span x-text="slide.ctaSecondary.text"></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <!-- Navigation : Flèches -->
    <div class="absolute top-1/2 -translate-y-1/2 right-4 md:right-8 lg:right-12 flex flex-col space-y-3 z-20">
        <button
            @click="prevSlide()"
            class="w-10 h-10 md:w-11 md:h-11 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white flex items-center justify-center hover:bg-academy-accent hover:text-academy-primary hover:border-academy-accent transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent"
            aria-label="Slide précédente"
        >
            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
            </svg>
        </button>
        <button
            @click="nextSlide()"
            class="w-10 h-10 md:w-11 md:h-11 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white flex items-center justify-center hover:bg-academy-accent hover:text-academy-primary hover:border-academy-accent transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent"
            aria-label="Slide suivante"
        >
            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
            </svg>
        </button>
    </div>

    <!-- Navigation Bas : Indicateurs et Progression -->
    <div class="absolute bottom-0 left-0 right-0 z-20 pb-5 md:pb-6 pt-8 bg-gradient-to-t from-academy-primary/80 to-transparent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Barre de progression -->
            <div class="flex space-x-2 mb-4">
                <template x-for="(slide, index) in slides" :key="index">
                    <div class="flex-1 h-1 bg-white/20 rounded-full overflow-hidden backdrop-blur-sm">
                        <div
                            class="h-full bg-academy-accent rounded-full transition-all ease-linear"
                            :style="`width: ${currentSlide === index ? progress : (currentSlide > index ? 100 : 0)}%`"
                            :class="{ 'duration-[6000ms]': currentSlide === index && isPlaying, 'duration-0': currentSlide !== index }"
                        ></div>
                    </div>
                </template>
            </div>

            <!-- Indicateurs textuels -->
            <div class="flex items-center justify-between">
                <div class="flex space-x-4 md:space-x-6">
                    <template x-for="(slide, index) in slides" :key="index">
                        <button
                            @click="goToSlide(index)"
                            class="text-xs md:text-sm font-bold transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent rounded px-2 py-1"
                            :class="currentSlide === index ? 'text-academy-accent' : 'text-white/50 hover:text-white'"
                            :aria-label="`Aller à la slide ${index + 1}: ${slide.badge}`"
                            :aria-current="currentSlide === index ? 'true' : 'false'"
                        >
                            <span class="hidden md:inline" x-text="slide.badge"></span>
                            <span class="md:hidden" x-text="`${index + 1}/${slides.length}`"></span>
                        </button>
                    </template>
                </div>

                <!-- Compteur -->
                <div class="text-white/50 text-xs md:text-sm font-sans font-medium">
                    <span class="text-academy-accent font-display font-bold" x-text="currentSlide + 1"></span>
                    <span>/</span>
                    <span x-text="slides.length"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- CSS pour l'effet Ken Burns (Hardware Accelerated) -->
    <style>
        @keyframes kenburns {
            0% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
    </style>
</section>