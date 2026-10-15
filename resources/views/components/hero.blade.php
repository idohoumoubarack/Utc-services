<section x-data="{
    currentSlide: 0,
    slides: [
        {
            image: 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1920&q=80',
            title: 'Transformez votre avenir numérique',
            subtitle: 'UTC-SERVICES vous accompagne vers l\'excellence professionnelle'
        },
        {
            image: 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=1920&q=80',
            title: 'Formation & Innovation',
            subtitle: 'Développez vos compétences avec nos experts'
        },
        {
            image: 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=1920&q=80',
            title: 'Incubation de projets',
            subtitle: 'Donnez vie à vos idées avec UTC-SHINE'
        }
    ],
    autoplay: null,
    startAutoplay() {
        this.autoplay = setInterval(() => {
            this.currentSlide = (this.currentSlide + 1) % this.slides.length;
        }, 6000);
    },
    stopAutoplay() {
        clearInterval(this.autoplay);
    },
    goToSlide(index) {
        this.currentSlide = index;
        this.stopAutoplay();
        this.startAutoplay();
    }
}"
x-init="startAutoplay()"
class="relative h-screen overflow-hidden bg-services-primary">

    <!-- Slides -->
    <template x-for="(slide, index) in slides" :key="index">
        <div x-show="currentSlide === index"
             x-transition:enter="transition ease-out duration-1000"
             x-transition:enter-start="opacity-0 scale-105"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-500"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="absolute inset-0">

            <!-- Image de fond avec overlay gradient premium -->
            <div class="absolute inset-0 bg-cover bg-center" :style="`background-image: url(${slide.image})`"></div>
            
            {{-- ✅ NOUVEAU GRADIENT : Bleu foncé UTC-SERVICES avec touche turquoise --}}
            <div class="absolute inset-0 bg-gradient-to-r from-services-primary/95 via-services-primary/80 to-services-primary/40"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-services-primary/60 via-transparent to-transparent"></div>

            <!-- Contenu -->
            <div class="relative h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
                <div class="max-w-3xl">
                    <h1 class="text-5xl md:text-7xl lg:text-8xl font-display font-extrabold text-white mb-6 leading-tight tracking-tight"
                        x-text="slide.title"
                        x-transition:enter="transition ease-out duration-1000 delay-300"
                        x-transition:enter-start="opacity-0 translate-y-10"
                        x-transition:enter-end="opacity-100 translate-y-0"></h1>

                    <p class="text-xl md:text-2xl lg:text-3xl text-gray-200 mb-10 font-light"
                       x-text="slide.subtitle"
                       x-transition:enter="transition ease-out duration-1000 delay-500"
                       x-transition:enter-start="opacity-0 translate-y-10"
                       x-transition:enter-end="opacity-100 translate-y-0"></p>

                    <!-- Boutons CTA -->
                    <div class="flex flex-col sm:flex-row gap-4"
                         x-transition:enter="transition ease-out duration-1000 delay-700"
                         x-transition:enter-start="opacity-0 translate-y-10"
                         x-transition:enter-end="opacity-100 translate-y-0">
                        
                        {{-- Bouton Principal : Turquoise avec texte Bleu Foncé (Contraste AAA) --}}
                        <a href="{{ route('prestations') }}" 
                           class="btn-services-primary inline-flex items-center justify-center space-x-2 group">
                            <span>Découvrir nos services</span>
                            <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                        
                        {{-- Bouton Secondaire : Outline avec hover Turquoise --}}
                        <a href="{{ route('contact') }}" 
                           class="border-2 border-white text-white px-8 py-3.5 rounded-xl font-display font-bold text-lg hover:bg-services-accent hover:border-services-accent hover:text-services-primary hover:shadow-[0_0_20px_rgba(31,200,200,0.4)] transition-all duration-300 inline-flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-services-accent focus:ring-offset-2">
                            Nous contacter
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <!-- Carousel Indicators (Accessibilité améliorée) -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-3 z-10" role="tablist" aria-label="Navigation du carrousel">
        <template x-for="(slide, index) in slides" :key="index">
            <button @click="goToSlide(index)"
                    :class="{ 'bg-services-accent w-12': currentSlide === index, 'bg-white/40 w-8 hover:bg-white/60': currentSlide !== index }"
                    class="h-1.5 rounded-full transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-services-accent focus:ring-offset-2"
                    :aria-label="`Aller au slide ${index + 1}`"
                    :aria-selected="currentSlide === index"
                    role="tab"></button>
        </template>
    </div>

    <!-- Floating Elements (Nouvelle palette UTC-SERVICES) -->
    <div class="absolute top-1/4 right-10 w-20 h-20 bg-services-accent/20 rounded-full floating" style="animation-delay: 0s;"></div>
    <div class="absolute bottom-1/3 right-1/4 w-16 h-16 bg-services-secondary/20 rounded-full floating" style="animation-delay: 2s;"></div>
    <div class="absolute top-1/3 left-10 w-12 h-12 bg-services-accent/30 rounded-full floating" style="animation-delay: 4s;"></div>
</section>