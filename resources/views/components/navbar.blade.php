@php
    // Helper pour vérifier la route active de manière propre et sûre
    $isActive = fn($pattern) => request()->routeIs($pattern) ? 'true' : 'false';
@endphp

<nav 
    x-data="{
        open: false,
        scrolled: false,
        dropdownOpen: false,
        mobilePolesOpen: false
    }"
    @scroll.window="scrolled = (window.pageYOffset > 20)"
    :class="{ 'navbar-glass border-b border-border': scrolled, 'bg-transparent border-b border-transparent': !scrolled }"
    class="fixed w-full top-0 z-50 transition-all duration-300"
    role="navigation"
    aria-label="Navigation principale UTC SERVICES"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            <!-- 1. Logo UTC-SERVICES -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center group" aria-label="UTC SERVICES - Accueil">
                    <img 
                        src="{{ asset('images/logo-services.png') }}" 
                        alt="UTC SERVICES Logo" 
                        class="h-10 w-auto object-contain group-hover:scale-105 transition-transform duration-300"
                    >
                </a>
            </div>

            <!-- 2. Menu Desktop -->
            <div class="hidden lg:flex items-center space-x-8">
                
                {{-- Accueil --}}
                <a href="{{ route('home') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-services-accent focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('home') }} ? 'text-services-primary font-semibold' : 'text-services-primary/70 hover:text-services-accent') : ({{ $isActive('home') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-services-accent')"
                   :aria-current="{{ $isActive('home') }} ? 'page' : false">
                    Accueil
                    <span class="absolute bottom-0 left-0 h-0.5 bg-services-accent transition-all duration-300" 
                          :class="{{ $isActive('home') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                {{-- Nos prestations --}}
                <a href="{{ route('prestations') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-services-accent focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('prestations*') }} ? 'text-services-primary font-semibold' : 'text-services-primary/70 hover:text-services-accent') : ({{ $isActive('prestations*') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-services-accent')"
                   :aria-current="{{ $isActive('prestations*') }} ? 'page' : false">
                    Nos prestations
                    <span class="absolute bottom-0 left-0 h-0.5 bg-services-accent transition-all duration-300" 
                          :class="{{ $isActive('prestations*') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                <!-- Dropdown "Nos pôles" -->
                <div class="relative" @mouseenter="dropdownOpen = true" @mouseleave="dropdownOpen = false">
                    <button 
                        class="font-medium transition-colors duration-300 flex items-center space-x-1 group focus:outline-none focus-visible:ring-2 focus-visible:ring-services-accent focus-visible:ring-offset-2 rounded px-2 py-1"
                        :class="scrolled ? 'text-services-primary/70 hover:text-services-accent' : 'text-white/80 hover:text-services-accent'"
                        :aria-expanded="dropdownOpen"
                        aria-haspopup="true"
                    >
                        <span>Nos pôles</span>
                        <svg class="w-4 h-4 transition-transform duration-300" :class="{ 'rotate-180': dropdownOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div 
                        x-show="dropdownOpen"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        x-cloak
                        class="absolute top-full right-0 mt-2 w-80 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden z-50"
                        role="menu"
                    >
                        <!-- En-tête du dropdown -->
                        <div class="px-5 py-3 bg-gradient-to-r from-services-primary to-services-primary/90 text-white">
                            <div class="text-xs font-bold uppercase tracking-wider text-services-accent">Écosystème UTC</div>
                            <div class="text-sm text-white/80 mt-0.5">Découvrez nos différents pôles d'expertise</div>
                        </div>

                        <div class="p-3 space-y-1">
                            <!-- UTC-SERVICES (Pôle actif) -->
                            <div class="flex items-start p-3 rounded-xl bg-services-accent/10 border border-services-accent/30 relative">
                                <div class="absolute top-2 right-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-services-accent text-services-primary uppercase tracking-wider">
                                        Actif
                                    </span>
                                </div>
                                <div class="w-11 h-11 rounded-lg bg-services-accent flex items-center justify-center flex-shrink-0 shadow-sm">
                                    <svg class="w-6 h-6 text-services-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <div class="font-bold text-services-primary">UTC SERVICES</div>
                                    <div class="text-xs text-services-primary/70">Services & Prestations</div>
                                </div>
                            </div>

                            <!-- UTC-ACADEMY -->
                            <a href="{{ route('academy.index') }}" class="flex items-start p-3 rounded-xl hover:bg-gray-50 transition-colors group/pole focus:outline-none focus-visible:ring-2 focus-visible:ring-services-accent">
                                <div class="w-11 h-11 rounded-lg bg-[#2E3E50]/10 flex items-center justify-center flex-shrink-0 group-hover/pole:bg-[#2E3E50]/20 transition-colors">
                                    <svg class="w-6 h-6 text-[#2E3E50]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                    </svg>
                                </div>
                                <div class="ml-3 flex-1">
                                    <div class="font-bold text-services-primary group-hover/pole:text-[#2E3E50] transition-colors">UTC-ACADEMY</div>
                                    <div class="text-xs text-gray-500">Formation & Éducation</div>
                                </div>
                                <svg class="w-4 h-4 text-gray-400 group-hover/pole:text-[#2E3E50] group-hover/pole:translate-x-0.5 transition-all mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>

                            <!-- UTC-SHINE -->
                            <a href="{{ route('shine') }}" class="flex items-start p-3 rounded-xl hover:bg-gray-50 transition-colors group/pole focus:outline-none focus-visible:ring-2 focus-visible:ring-services-accent">
                                <div class="w-11 h-11 rounded-lg bg-[#004A7A]/10 flex items-center justify-center flex-shrink-0 group-hover/pole:bg-[#004A7A]/20 transition-colors">
                                    <svg class="w-6 h-6 text-[#004A7A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                                <div class="ml-3 flex-1">
                                    <div class="font-bold text-services-primary group-hover/pole:text-[#004A7A] transition-colors">UTC-SHINE</div>
                                    <div class="text-xs text-gray-500">Innovation & Startups</div>
                                </div>
                                <svg class="w-4 h-4 text-gray-400 group-hover/pole:text-[#004A7A] group-hover/pole:translate-x-0.5 transition-all mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Notre équipe --}}
                <a href="{{ route('equipe') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-services-accent focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('equipe*') }} ? 'text-services-primary font-semibold' : 'text-services-primary/70 hover:text-services-accent') : ({{ $isActive('equipe*') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-services-accent')"
                   :aria-current="{{ $isActive('equipe*') }} ? 'page' : false">
                    Notre équipe
                    <span class="absolute bottom-0 left-0 h-0.5 bg-services-accent transition-all duration-300" 
                          :class="{{ $isActive('equipe*') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                {{-- Nos réalisations --}}
                <a href="{{ route('realisations') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-services-accent focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('realisations*') }} ? 'text-services-primary font-semibold' : 'text-services-primary/70 hover:text-services-accent') : ({{ $isActive('realisations*') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-services-accent')"
                   :aria-current="{{ $isActive('realisations*') }} ? 'page' : false">
                    Nos réalisations
                    <span class="absolute bottom-0 left-0 h-0.5 bg-services-accent transition-all duration-300" 
                          :class="{{ $isActive('realisations*') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                {{-- Blog --}}
                <a href="{{ route('blog') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-services-accent focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('blog*') }} ? 'text-services-primary font-semibold' : 'text-services-primary/70 hover:text-services-accent') : ({{ $isActive('blog*') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-services-accent')"
                   :aria-current="{{ $isActive('blog*') }} ? 'page' : false">
                    Blog
                    <span class="absolute bottom-0 left-0 h-0.5 bg-services-accent transition-all duration-300" 
                          :class="{{ $isActive('blog*') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                {{-- Entreprises --}}
              <!--   <a href="{{ route('business') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-services-accent focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('business*') }} ? 'text-services-primary font-semibold' : 'text-services-primary/70 hover:text-services-accent') : ({{ $isActive('business*') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-services-accent')"
                   :aria-current="{{ $isActive('business*') }} ? 'page' : false">
                    Entreprises
                    <span class="absolute bottom-0 left-0 h-0.5 bg-services-accent transition-all duration-300" 
                          :class="{{ $isActive('business*') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a> -->

                <!-- CTA Contact -->
                <a href="{{ route('contact') }}" 
                   class="bg-services-accent text-services-primary px-6 py-2.5 rounded-lg font-display font-bold hover:bg-services-accent-light hover:shadow-[0_0_20px_rgba(31,200,200,0.4)] transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-services-accent focus-visible:ring-offset-2 group">
                    Contact
                    <svg class="w-4 h-4 inline-block ml-1.5 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            <!-- 3. Mobile Menu Button -->
            <button 
                @click="open = !open" 
                class="lg:hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-services-accent rounded p-2 transition-colors duration-300"
                :class="scrolled ? 'text-services-primary' : 'text-white'"
                aria-label="Ouvrir le menu"
                :aria-expanded="open"
            >
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- 4. Mobile Menu -->
    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        x-cloak
        class="lg:hidden bg-surface border-t border-border shadow-xl max-h-[80vh] overflow-y-auto"
    >
        <div class="px-4 py-6 space-y-1">
            <a href="{{ route('home') }}" @click="open = false" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('home') ? 'bg-services-accent/10 text-services-primary font-bold' : 'text-services-primary/70 hover:bg-gray-50 hover:text-services-primary' }}">Accueil</a>
            <a href="{{ route('prestations') }}" @click="open = false" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('prestations*') ? 'bg-services-accent/10 text-services-primary font-bold' : 'text-services-primary/70 hover:bg-gray-50 hover:text-services-primary' }}">Nos prestations</a>

            <!-- Mobile Dropdown Pôles -->
            <div class="pt-2">
                <button @click="mobilePolesOpen = !mobilePolesOpen" class="flex justify-between items-center w-full px-4 py-3 text-services-primary font-bold hover:text-services-accent transition-colors rounded-lg hover:bg-gray-50">
                    <span>Nos pôles</span>
                    <svg class="w-4 h-4 transition-transform duration-300" :class="{ 'rotate-180': mobilePolesOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="mobilePolesOpen" x-collapse class="mt-2 space-y-1">
                    <div class="px-4 py-2 rounded-lg bg-services-accent/10 border border-services-accent/30 flex items-center space-x-2 mb-2">
                        <span class="w-2 h-2 bg-services-accent rounded-full"></span>
                        <span class="text-sm font-bold text-services-primary">UTC SERVICES (actif)</span>
                    </div>
                    <a href="{{ route('academy.index') }}" @click="open = false" class="block px-4 py-3 rounded-lg text-services-primary/70 hover:bg-gray-50 hover:text-services-primary font-medium transition-colors">UTC-ACADEMY</a>
                    <a href="{{ route('shine') }}" @click="open = false" class="block px-4 py-3 rounded-lg text-services-primary/70 hover:bg-gray-50 hover:text-services-primary font-medium transition-colors">UTC-SHINE</a>
                </div>
            </div>

            <a href="{{ route('equipe') }}" @click="open = false" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('equipe*') ? 'bg-services-accent/10 text-services-primary font-bold' : 'text-services-primary/70 hover:bg-gray-50 hover:text-services-primary' }}">Notre équipe</a>
            <a href="{{ route('realisations') }}" @click="open = false" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('realisations*') ? 'bg-services-accent/10 text-services-primary font-bold' : 'text-services-primary/70 hover:bg-gray-50 hover:text-services-primary' }}">Nos réalisations</a>
            <a href="{{ route('blog') }}" @click="open = false" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('blog*') ? 'bg-services-accent/10 text-services-primary font-bold' : 'text-services-primary/70 hover:bg-gray-50 hover:text-services-primary' }}">Blog</a>
            <a href="{{ route('business') }}" @click="open = false" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('business*') ? 'bg-services-accent/10 text-services-primary font-bold' : 'text-services-primary/70 hover:bg-gray-50 hover:text-services-primary' }}">Entreprises</a>

            <div class="pt-4 mt-4 border-t border-border">
                <a href="{{ route('contact') }}" @click="open = false" class="block bg-services-accent text-services-primary px-6 py-3 rounded-lg font-display font-bold text-center hover:bg-services-accent-light transition-all duration-300 shadow-sm">
                    Nous contacter
                </a>
            </div>
        </div>
    </div>
</nav>

<style>
    [x-cloak] { display: none !important; }
</style>