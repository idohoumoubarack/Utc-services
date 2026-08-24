@props(['title', 'subtitle', 'breadcrumb'])

<section class="bg-primary relative py-24 overflow-hidden">
    <!-- Éléments décoratifs d'arrière-plan -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-accent/5 rounded-full blur-3xl -mr-20 -mt-20"></div>
    <div class="absolute bottom-0 left-0 w-72 h-72 bg-white/5 rounded-full blur-3xl -ml-20 -mb-20"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <!-- Fil d'Ariane -->
        <nav class="flex justify-center items-center space-x-2 text-sm text-gray-400 mb-6" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-accent transition-colors">Accueil</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span class="text-accent font-medium">{{ $title }}</span>
        </nav>

        <h1 class="text-4xl md:text-5xl font-display font-extrabold text-white mb-6 tracking-tight" data-aos="fade-up">
            {{ $title }}
        </h1>
        <p class="text-lg text-gray-300 max-w-2xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="100">
            {{ $subtitle }}
        </p>
    </div>
</section>
