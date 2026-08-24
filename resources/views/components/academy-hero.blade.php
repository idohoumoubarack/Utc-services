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
    {{-- ✅ HAUTEUR OPTIMISÉE : compacte mais impactante --}}
    class="relative min-h-[500px] md:min-h-[560px] lg:min-h-[600px] xl:min-h-[640px] overflow-hidden bg-primary"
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
            <!-- Image de fond avec effet Ken Burns -->
            <div class="absolute inset-0">
                <img
                    :src="slide.image"
                    :alt="slide.badge"
                    class="w-full h-full object-cover scale-110"
                    :class="{ 'animate-[kenburns_8s_ease-out_forwards]': currentSlide === index }"
                    loading="eager"
                >
            </div>

            <!-- Overlay gradient pour lisibilité WCAG AA -->
            <div class="absolute inset-0 bg-gradient-to-r from-primary/95 via-primary/70 to-primary/30"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent"></div>

            <!-- Contenu centré verticalement -->
            <div class="relative h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center py-20">
                <div class="max-w-3xl">

                    <!-- Badge -->
                    <div
                        x-show="currentSlide === index"
                        x-transition:enter="transition ease-out duration-700 delay-200"
                        x-transition:enter-start="opacity-0 translate-y-4"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="inline-flex items-center space-x-2 bg-accent/20 backdrop-blur-sm border border-accent/30 rounded-full px-4 py-1.5 mb-5"
                    >
                        <span class="w-2 h-2 bg-accent rounded-full animate-pulse"></span>
                        <span class="text-xs md:text-sm font-bold text-accent" x-text="slide.badge"></span>
                    </div>

                    {{-- ✅ TITRE REDIMENSIONNÉ : plus compact --}}
                    <h1
                        x-show="currentSlide === index"
                        x-transition:enter="transition ease-out duration-700 delay-300"
                        x-transition:enter-start="opacity-0 translate-y-6"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="text-3xl md:text-5xl lg:text-6xl xl:text-7xl font-display font-extrabold text-white leading-[1.1] mb-4 md:mb-5 tracking-tight"
                        x-html="slide.title"
                    ></h1>

                    {{-- ✅ DESCRIPTION CONDENSÉE --}}
                    <p
                        x-show="currentSlide === index"
                        x-transition:enter="transition ease-out duration-700 delay-400"
                        x-transition:enter-start="opacity-0 translate-y-6"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="text-base md:text-lg text-gray-200 mb-6 md:mb-8 max-w-2xl leading-relaxed"
                        x-text="slide.description"
                    ></p>

                    {{-- ✅ CTAS COMPACTS --}}
                    <div
                        x-show="currentSlide === index"
                        x-transition:enter="transition ease-out duration-700 delay-500"
                        x-transition:enter-start="opacity-0 translate-y-6"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="flex flex-col sm:flex-row gap-3"
                    >
                        <a
                            :href="slide.ctaPrimary.href"
                            class="bg-accent text-primary px-6 md:px-8 py-3 md:py-3.5 rounded-xl font-bold text-base md:text-lg hover:bg-accent-dark hover:shadow-glow transition-all duration-300 flex items-center justify-center group"
                        >
                            <span x-text="slide.ctaPrimary.text"></span>
                            <svg class="w-4 h-4 md:w-5 md:h-5 ml-2 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                        <a
                            :href="slide.ctaSecondary.href"
                            target="_blank"
                            class="bg-white/10 backdrop-blur-sm border border-white/20 text-white px-6 md:px-8 py-3 md:py-3.5 rounded-xl font-bold text-base md:text-lg hover:bg-white/20 transition-all duration-300 flex items-center justify-center"
                        >
                            <span x-text="slide.ctaSecondary.text"></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </template>

    {{-- ✅ NAVIGATION : Flèches repositionnées à hauteur du contenu --}}
    <div class="absolute top-1/2 -translate-y-1/2 right-4 md:right-8 lg:right-12 flex flex-col space-y-3 z-20">
        <button
            @click="prevSlide()"
            class="w-10 h-10 md:w-11 md:h-11 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white flex items-center justify-center hover:bg-accent hover:text-primary hover:border-accent transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
            aria-label="Slide précédente"
        >
            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </button>
        <button
            @click="nextSlide()"
            class="w-10 h-10 md:w-11 md:h-11 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white flex items-center justify-center hover:bg-accent hover:text-primary hover:border-accent transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
            aria-label="Slide suivante"
        >
            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </button>
    </div>

    {{-- ✅ NAVIGATION BAS : Plus compacte --}}
    <div class="absolute bottom-0 left-0 right-0 z-20 pb-5 md:pb-6 pt-8 bg-gradient-to-t from-primary/60 to-transparent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Barre de progression -->
            <div class="flex space-x-2 mb-4">
                <template x-for="(slide, index) in slides" :key="index">
                    <div class="flex-1 h-1 bg-white/20 rounded-full overflow-hidden">
                        <div
                            class="h-full bg-accent rounded-full transition-all ease-linear"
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
                            class="text-xs md:text-sm font-bold transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent rounded px-2 py-1"
                            :class="currentSlide === index ? 'text-accent' : 'text-white/50 hover:text-white'"
                            :aria-label="`Aller à la slide ${index + 1}: ${slide.badge}`"
                            :aria-current="currentSlide === index ? 'true' : 'false'"
                        >
                            <span class="hidden md:inline" x-text="slide.badge"></span>
                            <span class="md:hidden" x-text="`${index + 1}/${slides.length}`"></span>
                        </button>
                    </template>
                </div>

                <!-- Compteur -->
                <div class="text-white/50 text-xs md:text-sm font-medium">
                    <span class="text-accent font-bold" x-text="currentSlide + 1"></span>
                    <span>/</span>
                    <span x-text="slides.length"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- CSS pour l'effet Ken Burns -->
    <style>
        @keyframes kenburns {
            0% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
    </style>
</section>
