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
    :class="scrolled ? 'bg-white/95 backdrop-blur-md shadow-sm border-b border-gray-100' : 'bg-transparent border-b border-transparent'"
    class="fixed w-full top-0 z-50 transition-all duration-300"
    role="navigation"
    aria-label="Navigation principale UTC-SHINE"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            
            <!-- Logo UTC-SHINE -->
            <div class="flex items-center">
                <a href="{{ route('shine') }}" class="flex items-center group" aria-label="UTC-SHINE - Accueil">
                    {{-- ✅ OPTION 1 : LOGO IMAGE (Active par défaut) --}}
                    {{-- 💡 ASTUCE : Si votre logo est sombre, ajoutez :class="scrolled ? '' : 'brightness-0 invert'" pour le rendre blanc avant le scroll --}}
                    <img 
                        src="{{ asset('images/shine-logo.jpeg') }}" 
                        alt="UTC-SHINE Logo" 
                        class="h-12 w-auto group-hover:scale-105 transition-transform duration-300"
                    >
                    
                    {{-- ⚪ OPTION 2 : TEXTE + ICÔNE (Décommentez pour utiliser)
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-[#FE961C] rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300 shadow-sm">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-bold text-lg leading-tight transition-colors duration-300" :class="scrolled ? 'text-[#004A7A]' : 'text-white'">UTC-</span>
                            <span class="font-bold text-[#FE961C] text-lg leading-tight">SHINE</span>
                        </div>
                    </div>
                    --}}
                </a>
            </div>
            
            <!-- Menu Desktop -->
            <div class="hidden lg:flex items-center space-x-8">
                
                {{-- Accueil --}}
                <a href="{{ route('shine') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('shine') }} ? 'text-[#004A7A] font-semibold' : 'text-[#004A7A]/70 hover:text-[#004A7A]') : ({{ $isActive('shine') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-white')"
                   :aria-current="{{ $isActive('shine') }} ? 'page' : false">
                    Accueil
                    <span class="absolute bottom-0 left-0 h-0.5 bg-[#FE961C] transition-all duration-300" 
                          :class="{{ $isActive('shine') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                {{-- Programmes --}}
                <a href="{{ route('shine.programs') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('shine.programs*') }} ? 'text-[#004A7A] font-semibold' : 'text-[#004A7A]/70 hover:text-[#004A7A]') : ({{ $isActive('shine.programs*') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-white')"
                   :aria-current="{{ $isActive('shine.programs*') }} ? 'page' : false">
                    Programmes
                    <span class="absolute bottom-0 left-0 h-0.5 bg-[#FE961C] transition-all duration-300" 
                          :class="{{ $isActive('shine.programs*') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                {{-- Startups --}}
                <a href="{{ route('shine.startups') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('shine.startups*') }} ? 'text-[#004A7A] font-semibold' : 'text-[#004A7A]/70 hover:text-[#004A7A]') : ({{ $isActive('shine.startups*') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-white')"
                   :aria-current="{{ $isActive('shine.startups*') }} ? 'page' : false">
                    Startups
                    <span class="absolute bottom-0 left-0 h-0.5 bg-[#FE961C] transition-all duration-300" 
                          :class="{{ $isActive('shine.startups*') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                {{-- Mentors --}}
                <a href="{{ route('shine.mentors') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('shine.mentors*') }} ? 'text-[#004A7A] font-semibold' : 'text-[#004A7A]/70 hover:text-[#004A7A]') : ({{ $isActive('shine.mentors*') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-white')"
                   :aria-current="{{ $isActive('shine.mentors*') }} ? 'page' : false">
                    Mentors
                    <span class="absolute bottom-0 left-0 h-0.5 bg-[#FE961C] transition-all duration-300" 
                          :class="{{ $isActive('shine.mentors*') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                {{-- Événements --}}
                <a href="{{ route('shine.events') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('shine.events*') }} ? 'text-[#004A7A] font-semibold' : 'text-[#004A7A]/70 hover:text-[#004A7A]') : ({{ $isActive('shine.events*') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-white')"
                   :aria-current="{{ $isActive('shine.events*') }} ? 'page' : false">
                    Événements
                    <span class="absolute bottom-0 left-0 h-0.5 bg-[#FE961C] transition-all duration-300" 
                          :class="{{ $isActive('shine.events*') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>

                {{-- Ressources --}}
                <a href="{{ route('shine.resources') }}" 
                   class="font-medium transition-colors duration-300 relative group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 rounded"
                   :class="scrolled ? ({{ $isActive('shine.resources*') }} ? 'text-[#004A7A] font-semibold' : 'text-[#004A7A]/70 hover:text-[#004A7A]') : ({{ $isActive('shine.resources*') }} ? 'text-white font-semibold' : 'text-white/80 hover:text-white')"
                   :aria-current="{{ $isActive('shine.resources*') }} ? 'page' : false">
                    Ressources
                    <span class="absolute bottom-0 left-0 h-0.5 bg-[#FE961C] transition-all duration-300" 
                          :class="{{ $isActive('shine.resources*') }} ? 'w-full' : 'w-0 group-hover:w-full'"></span>
                </a>
                
                <!-- Dropdown "Nos pôles" -->
                <div class="relative" @mouseenter="dropdownOpen = true" @mouseleave="dropdownOpen = false">
                    <button 
                        class="font-medium transition-colors duration-300 flex items-center space-x-1 group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 rounded px-2 py-1"
                        :class="scrolled ? 'text-[#004A7A]/70 hover:text-[#004A7A]' : 'text-white/80 hover:text-white'"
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
                        <div class="px-5 py-3 bg-gradient-to-r from-[#004A7A] to-[#004A7A]/90 text-white">
                            <div class="text-xs font-bold uppercase tracking-wider text-[#FE961C]">Écosystème UTC</div>
                            <div class="text-sm text-white/80 mt-0.5">Découvrez nos différents pôles d'expertise</div>
                        </div>

                        <div class="p-3 space-y-1">
                            <!-- UTC-SHINE (Pôle actif) -->
                            <div class="flex items-start p-3 rounded-xl bg-[#FE961C]/10 border border-[#FE961C]/30 relative">
                                <div class="absolute top-2 right-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#FE961C] text-white uppercase tracking-wider">
                                        Actif
                                    </span>
                                </div>
                                <div class="w-11 h-11 rounded-lg bg-[#FE961C] flex items-center justify-center flex-shrink-0 shadow-sm">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <div class="font-bold text-[#004A7A]">UTC-SHINE</div>
                                    <div class="text-xs text-[#004A7A]/70">Innovation & Startups</div>
                                </div>
                            </div>

                            <!-- UTC-ACADEMY -->
                            <a href="{{ route('academy.index') }}" class="flex items-start p-3 rounded-xl hover:bg-gray-50 transition-colors group/pole focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C]">
                                <div class="w-11 h-11 rounded-lg bg-[#2E3E50]/10 flex items-center justify-center flex-shrink-0 group-hover/pole:bg-[#2E3E50]/20 transition-colors">
                                    <svg class="w-6 h-6 text-[#2E3E50]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                    </svg>
                                </div>
                                <div class="ml-3 flex-1">
                                    <div class="font-bold text-[#004A7A] group-hover/pole:text-[#2E3E50] transition-colors">UTC-ACADEMY</div>
                                    <div class="text-xs text-gray-500">Formation & Éducation</div>
                                </div>
                                <svg class="w-4 h-4 text-gray-400 group-hover/pole:text-[#2E3E50] group-hover/pole:translate-x-0.5 transition-all mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>

                            <!-- UTC-SERVICES -->
                            <a href="{{ route('home') }}" class="flex items-start p-3 rounded-xl hover:bg-gray-50 transition-colors group/pole focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C]">
                                <div class="w-11 h-11 rounded-lg bg-[#004A7A]/10 flex items-center justify-center flex-shrink-0 group-hover/pole:bg-[#004A7A]/20 transition-colors">
                                    <svg class="w-6 h-6 text-[#004A7A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div class="ml-3 flex-1">
                                    <div class="font-bold text-[#004A7A] group-hover/pole:text-[#004A7A] transition-colors">UTC-SERVICES</div>
                                    <div class="text-xs text-gray-500">Services & Prestations</div>
                                </div>
                                <svg class="w-4 h-4 text-gray-400 group-hover/pole:text-[#004A7A] group-hover/pole:translate-x-0.5 transition-all mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- CTA Postuler -->
                <a href="{{ route('shine.apply') }}" 
                   class="bg-[#FE961C] text-white px-6 py-2.5 rounded-lg font-bold hover:bg-[#e58515] hover:shadow-lg hover:shadow-orange-500/30 transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 group">
                    Postuler
                    <svg class="w-4 h-4 inline-block ml-1.5 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
            
            <!-- Mobile Menu Button -->
            <button 
                @click="open = !open" 
                class="lg:hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] rounded p-2 transition-colors duration-300"
                :class="scrolled ? 'text-[#004A7A]' : 'text-white'"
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
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        x-cloak
        class="lg:hidden bg-white border-t border-gray-100 shadow-xl"
    >
        <div class="px-4 py-6 space-y-1">
            <a href="{{ route('shine') }}" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('shine') ? 'bg-[#FE961C]/10 text-[#004A7A] font-bold' : 'text-[#004A7A]/70 hover:bg-gray-50 hover:text-[#004A7A]' }}">Accueil</a>
            <a href="{{ route('shine.programs') }}" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('shine.programs*') ? 'bg-[#FE961C]/10 text-[#004A7A] font-bold' : 'text-[#004A7A]/70 hover:bg-gray-50 hover:text-[#004A7A]' }}">Programmes</a>
            <a href="{{ route('shine.startups') }}" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('shine.startups*') ? 'bg-[#FE961C]/10 text-[#004A7A] font-bold' : 'text-[#004A7A]/70 hover:bg-gray-50 hover:text-[#004A7A]' }}">Startups</a>
            <a href="{{ route('shine.mentors') }}" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('shine.mentors*') ? 'bg-[#FE961C]/10 text-[#004A7A] font-bold' : 'text-[#004A7A]/70 hover:bg-gray-50 hover:text-[#004A7A]' }}">Mentors</a>
            <a href="{{ route('shine.events') }}" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('shine.events*') ? 'bg-[#FE961C]/10 text-[#004A7A] font-bold' : 'text-[#004A7A]/70 hover:bg-gray-50 hover:text-[#004A7A]' }}">Événements</a>
            <a href="{{ route('shine.resources') }}" class="block px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('shine.resources*') ? 'bg-[#FE961C]/10 text-[#004A7A] font-bold' : 'text-[#004A7A]/70 hover:bg-gray-50 hover:text-[#004A7A]' }}">Ressources</a>
            
            <div class="pt-4 mt-4 border-t border-gray-100">
                <div class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Nos pôles</div>
                <div class="px-4 py-2 rounded-lg bg-[#FE961C]/10 border border-[#FE961C]/30 flex items-center space-x-2 mb-2">
                    <span class="w-2 h-2 bg-[#FE961C] rounded-full"></span>
                    <span class="text-sm font-bold text-[#004A7A]">UTC-SHINE (actif)</span>
                </div>
                <a href="{{ route('academy.index') }}" class="block px-4 py-3 rounded-lg text-[#004A7A]/70 hover:bg-gray-50 hover:text-[#004A7A] font-medium transition-colors">UTC-ACADEMY</a>
                <a href="{{ route('home') }}" class="block px-4 py-3 rounded-lg text-[#004A7A]/70 hover:bg-gray-50 hover:text-[#004A7A] font-medium transition-colors">UTC-SERVICES</a>
            </div>
            
            <div class="pt-4">
                <a href="{{ route('shine.apply') }}" class="block bg-[#FE961C] text-white px-6 py-3 rounded-lg font-bold text-center hover:bg-[#e58515] transition-colors shadow-sm">
                    Postuler maintenant
                </a>
            </div>
        </div>
    </div>
</nav>

<style>
    [x-cloak] { display: none !important; }
</style>