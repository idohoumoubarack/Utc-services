<section x-data="{
    currentSlide: 0,
    slides: [
        {
            image: 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1920',
            title: 'Transformez votre avenir numérique',
            subtitle: 'UTC-SERVICES vous accompagne vers l\'excellence professionnelle'
        },
        {
            image: 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=1920',
            title: 'Formation & Innovation',
            subtitle: 'Développez vos compétences avec nos experts'
        },
        {
            image: 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=1920',
            title: 'Incubation de projets',
            subtitle: 'Donnez vie à vos idées avec UTC-SHINE'
        }
    ],
    autoplay: null,
    startAutoplay() {
        this.autoplay = setInterval(() => {
            this.currentSlide = (this.currentSlide + 1) % this.slides.length;
        }, 5000);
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
class="relative h-screen overflow-hidden">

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

            <div class="absolute inset-0 bg-cover bg-center" :style="`background-image: url(${slide.image})`"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#2D3E51]/90 via-[#2D3E51]/70 to-transparent"></div>

            <div class="relative h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
                <div class="max-w-3xl">
                    <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight"
                        x-text="slide.title"
                        x-transition:enter="transition ease-out duration-1000 delay-300"
                        x-transition:enter-start="opacity-0 translate-y-10"
                        x-transition:enter-end="opacity-100 translate-y-0"></h1>

                    <p class="text-xl md:text-2xl text-gray-200 mb-8"
                       x-text="slide.subtitle"
                       x-transition:enter="transition ease-out duration-1000 delay-500"
                       x-transition:enter-start="opacity-0 translate-y-10"
                       x-transition:enter-end="opacity-100 translate-y-0"></p>

                    <div class="flex flex-col sm:flex-row gap-4"
                         x-transition:enter="transition ease-out duration-1000 delay-700"
                         x-transition:enter-start="opacity-0 translate-y-10"
                         x-transition:enter-end="opacity-100 translate-y-0">
                        <a href="{{route('prestations') }}" class="btn-glow bg-[#FDD500] text-[#2D3E51] px-8 py-4 rounded-lg font-bold text-lg inline-flex items-center justify-center space-x-2">
                            <span>Découvrir nos services</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                        <a href="{{ route('contact') }}" class="border-2 border-white text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-white hover:text-[#2D3E51] transition-all duration-300 inline-flex items-center justify-center">
                            Nous contacter
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <!-- Carousel Indicators -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-3 z-10">
        <template x-for="(slide, index) in slides" :key="index">
            <button @click="goToSlide(index)"
                    :class="{ 'bg-[#FDD500] w-12': currentSlide === index, 'bg-white/50 w-8': currentSlide !== index }"
                    class="h-1.5 rounded-full transition-all duration-300"></button>
        </template>
    </div>

    <!-- Floating Elements -->
    <div class="absolute top-1/4 right-10 w-20 h-20 bg-[#FDD500]/20 rounded-full floating" style="animation-delay: 0s;"></div>
    <div class="absolute bottom-1/3 right-1/4 w-16 h-16 bg-white/10 rounded-full floating" style="animation-delay: 2s;"></div>
    <div class="absolute top-1/3 left-10 w-12 h-12 bg-[#FDD500]/30 rounded-full floating" style="animation-delay: 4s;"></div>
</section>
