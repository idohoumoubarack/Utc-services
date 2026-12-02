@php
    // Helper pour vérifier la route active de manière propre et sûre
    $isActive = fn($pattern) => request()->routeIs($pattern) ? 'true' : 'false';
@endphp

<nav
    x-data="{
        open: false,
        scrolled: false,
        dropdownOpen: false
    }"
    @scroll.window="scrolled = (window.pageYOffset > 20)"
    :class="{ 'navbar-glass border-b border-border': scrolled, 'bg-transparent border-b border-transparent': !scrolled }"
    class="fixed w-full top-0 z-50 transition-all duration-300"
    role="navigation"
    aria-label="Navigation principale UTC-ACADEMY"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            <!-- Logo UTC-ACADEMY -->
            <div class="flex items-center space-x-3">
                <a href="{{ route('academy.index') }}" class="flex items-center space-x-3 group" aria-label="UTC-ACADEMY - Accueil">
                    <img src="{{ asset('images/logo-academy.png') }}" 
                         alt="UTC-ACADEMY Logo" 
                         class="h-10 w-auto"
                    >
                </a>
            </div>

            <!-- Menu Desktop -->
            <div class="hidden lg:flex items-center space-x-6">
                
                {{-- Accueil --}}
                <a href="{{ route('academy.index') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('academy.index') }} ? 'text-academy-primary font-semibold' : 'text-academy-primary/70 hover:text-academy-accent') : ({{ $isActive('academy.index') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-academy-accent')"
                   :aria-current="{{ $isActive('academy.index') }} ? 'page' : false">
                    Accueil
                    <span class="absolute bottom-0 left-0 h-0.5 bg-academy-accent transition-all duration-300" 
                          :class="{{ $isActive('academy.index') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                {{-- Formations --}}
                <a href="{{ route('academy.catalog') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('academy.catalog*') }} ? 'text-academy-primary font-semibold' : 'text-academy-primary/70 hover:text-academy-accent') : ({{ $isActive('academy.catalog*') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-academy-accent')"
                   :aria-current="{{ $isActive('academy.catalog*') }} ? 'page' : false">
                    Formations
                    <span class="absolute bottom-0 left-0 h-0.5 bg-academy-accent transition-all duration-300" 
                          :class="{{ $isActive('academy.catalog*') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                {{-- Méthode --}}
                <a href="{{ route('academy.method') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('academy.method*') }} ? 'text-academy-primary font-semibold' : 'text-academy-primary/70 hover:text-academy-accent') : ({{ $isActive('academy.method*') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-academy-accent')"
                   :aria-current="{{ $isActive('academy.method*') }} ? 'page' : false">
                    Méthode
                    <span class="absolute bottom-0 left-0 h-0.5 bg-academy-accent transition-all duration-300" 
                          :class="{{ $isActive('academy.method*') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                {{-- Mentors --}}
                <a href="{{ route('academy.mentors') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('academy.mentors*') }} ? 'text-academy-primary font-semibold' : 'text-academy-primary/70 hover:text-academy-accent') : ({{ $isActive('academy.mentors*') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-academy-accent')"
                   :aria-current="{{ $isActive('academy.mentors*') }} ? 'page' : false">
                    Mentors
                    <span class="absolute bottom-0 left-0 h-0.5 bg-academy-accent transition-all duration-300" 
                          :class="{{ $isActive('academy.mentors*') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                {{-- Réussites --}}
                <a href="{{ route('academy.success') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('academy.success*') }} ? 'text-academy-primary font-semibold' : 'text-academy-primary/70 hover:text-academy-accent') : ({{ $isActive('academy.success*') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-academy-accent')"
                   :aria-current="{{ $isActive('academy.success*') }} ? 'page' : false">
                    Réussites
                    <span class="absolute bottom-0 left-0 h-0.5 bg-academy-accent transition-all duration-300" 
                          :class="{{ $isActive('academy.success*') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                {{-- Passerelle Numérique --}}
                <a href="{{ route('academy.passerelle') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('academy.passerelle*') }} ? 'text-academy-primary font-semibold' : 'text-academy-primary/70 hover:text-academy-accent') : ({{ $isActive('academy.passerelle*') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-academy-accent')"
                   :aria-current="{{ $isActive('academy.passerelle*') }} ? 'page' : false">
                    Passerelle Numérique
                    <span class="absolute bottom-0 left-0 h-0.5 bg-academy-accent transition-all duration-300" 
                          :class="{{ $isActive('academy.passerelle*') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                {{-- Galerie --}}
                <a href="{{ route('academy.gallery') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('academy.gallery*') }} ? 'text-academy-primary font-semibold' : 'text-academy-primary/70 hover:text-academy-accent') : ({{ $isActive('academy.gallery*') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-academy-accent')"
                   :aria-current="{{ $isActive('academy.gallery*') }} ? 'page' : false">
                    Galerie
                    <span class="absolute bottom-0 left-0 h-0.5 bg-academy-accent transition-all duration-300" 
                          :class="{{ $isActive('academy.gallery*') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                {{-- Gala La Nuit d'Or --}}
                <a href="{{ route('academy.gala') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('academy.gala*') }} ? 'text-academy-primary font-semibold' : 'text-academy-primary/70 hover:text-academy-accent') : ({{ $isActive('academy.gala*') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-academy-accent')"
                   :aria-current="{{ $isActive('academy.gala*') }} ? 'page' : false">
                    Gala <span class="text-academy-accent" aria-hidden="true">✦</span>
                    <span class="absolute bottom-0 left-0 h-0.5 bg-academy-accent transition-all duration-300" 
                          :class="{{ $isActive('academy.gala*') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                <!-- Dropdown "Nos pôles" (Premium avec distinction claire) -->
                <div class="relative" @mouseenter="dropdownOpen = true" @mouseleave="dropdownOpen = false">
                    <button 
                        class="font-medium transition-colors duration-300 flex items-center space-x-1 group focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 rounded px-2 py-1"
                        :class="scrolled ? 'text-academy-primary/70 hover:text-academy-accent' : 'text-white/80 hover:text-academy-accent'"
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
                        <div class="px-5 py-3 bg-gradient-to-r from-academy-primary to-academy-primary/90 text-white">
                            <div class="text-xs font-bold uppercase tracking-wider text-academy-accent">Écosystème UTC</div>
                            <div class="text-sm text-white/80 mt-0.5">Découvrez nos différents pôles d'expertise</div>
                        </div>

                        <div class="p-3 space-y-1">
                            <!-- UTC-ACADEMY (Pôle actif - mis en évidence) -->
                            <div class="flex items-start p-3 rounded-xl bg-academy-accent/10 border border-academy-accent/30 relative">
                                <div class="absolute top-2 right-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-academy-accent text-academy-primary uppercase tracking-wider">
                                        Actif
                                    </span>
                                </div>
                                <div class="w-11 h-11 rounded-lg bg-academy-accent flex items-center justify-center flex-shrink-0 shadow-sm">
                                    <svg class="w-6 h-6 text-academy-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <div class="font-bold text-academy-primary">UTC-ACADEMY</div>
                                    <div class="text-xs text-academy-primary/70">Formation & Éducation</div>
                                </div>
                            </div>

                            <!-- UTC-SHINE (Pôle externe) -->
                            <a href="{{ route('shine') }}" class="flex items-start p-3 rounded-xl hover:bg-gray-50 transition-colors group/pole focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent">
                                <div class="w-11 h-11 rounded-lg bg-[#004A7A]/10 flex items-center justify-center flex-shrink-0 group-hover/pole:bg-[#004A7A]/20 transition-colors">
                                    <svg class="w-6 h-6 text-[#004A7A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                                <div class="ml-3 flex-1">
                                    <div class="font-bold text-academy-primary group-hover/pole:text-[#004A7A] transition-colors">UTC-SHINE</div>
                                    <div class="text-xs text-gray-500">Innovation & Startups</div>
                                </div>
                                <svg class="w-4 h-4 text-gray-400 group-hover/pole:text-[#004A7A] group-hover/pole:translate-x-0.5 transition-all mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>

                            <!-- UTC-SERVICES (Pôle externe) -->
                            <a href="{{ route('home') }}" class="flex items-start p-3 rounded-xl hover:bg-gray-50 transition-colors group/pole focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent">
                                <div class="w-11 h-11 rounded-lg bg-academy-primary/10 flex items-center justify-center flex-shrink-0 group-hover/pole:bg-academy-primary/20 transition-colors">
                                    <svg class="w-6 h-6 text-academy-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div class="ml-3 flex-1">
                                    <div class="font-bold text-academy-primary group-hover/pole:text-academy-primary transition-colors">UTC-SERVICES</div>
                                    <div class="text-xs text-gray-500">Services & Prestations</div>
                                </div>
                                <svg class="w-4 h-4 text-gray-400 group-hover/pole:text-academy-primary group-hover/pole:translate-x-0.5 transition-all mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- CTA Inscription -->
                <a href="{{ route('academy.passerelle.register') }}" class="bg-academy-accent text-academy-primary px-6 py-2.5 rounded-lg font-display font-semibold hover:bg-academy-accent-dark hover:shadow-[0_0_20px_rgba(252,215,11,0.4)] transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 group">
                    Inscription
                    <svg class="w-4 h-4 inline-block ml-1.5 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button 
                @click="open = !open" 
                class="lg:hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent rounded p-2 transition-colors duration-300"
                :class="scrolled ? 'text-academy-primary' : 'text-white'"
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

    <!-- Mobile Menu -->
    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        x-cloak
        class="lg:hidden bg-surface border-t border-border shadow-xl"
    >
        <div class="px-4 py-6 space-y-1">
            <a href="{{ route('academy.index') }}" @click="open = false" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('academy.index') ? 'bg-academy-accent/10 text-academy-primary font-bold' : 'text-academy-primary/70 hover:bg-gray-50 hover:text-academy-primary' }}">Accueil</a>
            <a href="{{ route('academy.catalog') }}" @click="open = false" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('academy.catalog*') ? 'bg-academy-accent/10 text-academy-primary font-bold' : 'text-academy-primary/70 hover:bg-gray-50 hover:text-academy-primary' }}">Formations</a>
            <a href="{{ route('academy.method') }}" @click="open = false" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('academy.method*') ? 'bg-academy-accent/10 text-academy-primary font-bold' : 'text-academy-primary/70 hover:bg-gray-50 hover:text-academy-primary' }}">Méthode</a>
            <a href="{{ route('academy.mentors') }}" @click="open = false" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('academy.mentors*') ? 'bg-academy-accent/10 text-academy-primary font-bold' : 'text-academy-primary/70 hover:bg-gray-50 hover:text-academy-primary' }}">Mentors</a>
            <a href="{{ route('academy.success') }}" @click="open = false" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('academy.success*') ? 'bg-academy-accent/10 text-academy-primary font-bold' : 'text-academy-primary/70 hover:bg-gray-50 hover:text-academy-primary' }}">Réussites</a>
            <a href="{{ route('academy.passerelle') }}" @click="open = false" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('academy.passerelle*') ? 'bg-academy-accent/10 text-academy-primary font-bold' : 'text-academy-primary/70 hover:bg-gray-50 hover:text-academy-primary' }}">Passerelle Numérique</a>
            <a href="{{ route('academy.gallery') }}" @click="open = false" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('academy.gallery*') ? 'bg-academy-accent/10 text-academy-primary font-bold' : 'text-academy-primary/70 hover:bg-gray-50 hover:text-academy-primary' }}">Galerie</a>
            <a href="{{ route('academy.gala') }}" @click="open = false" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('academy.gala*') ? 'bg-academy-accent/10 text-academy-primary font-bold' : 'text-academy-primary/70 hover:bg-gray-50 hover:text-academy-primary' }}">Gala La Nuit d’Or <span class="text-academy-accent">✦</span></a>

            <div class="pt-4 mt-4 border-t border-border">
                <div class="px-4 text-xs font-bold text-text-muted uppercase tracking-wider mb-2">Nos pôles</div>
                <div class="px-4 py-2 rounded-lg bg-academy-accent/10 border border-academy-accent/30 flex items-center space-x-2 mb-2">
                    <span class="w-2 h-2 bg-academy-accent rounded-full"></span>
                    <span class="text-sm font-bold text-academy-primary">UTC-ACADEMY (actif)</span>
                </div>
                <a href="{{ route('shine') }}" @click="open = false" class="block px-4 py-3 rounded-lg text-academy-primary/70 hover:bg-gray-50 hover:text-academy-primary font-medium transition-colors">UTC-SHINE</a>
                <a href="{{ route('home') }}" @click="open = false" class="block px-4 py-3 rounded-lg text-academy-primary/70 hover:bg-gray-50 hover:text-academy-primary font-medium transition-colors">UTC-SERVICES</a>
            </div>

            <div class="pt-4">
                <a href="{{ route('academy.passerelle.register') }}" @click="open = false" class="block bg-academy-accent text-academy-primary px-6 py-3 rounded-lg font-display font-semibold text-center hover:bg-academy-accent-dark transition-all duration-300 shadow-sm">
                    Inscription maintenant
                </a>
            </div>
        </div>
    </div>
</nav>

<style>
    [x-cloak] { display: none !important; }
</style>