<nav
    x-data="{
        open: false,
        scrolled: false,
        dropdownOpen: false
    }"
    @scroll.window="scrolled = (window.pageYOffset > 20)"
    :class="{ 'navbar-glass': scrolled, 'bg-transparent': !scrolled }"
    class="fixed w-full top-0 z-50 transition-all duration-300"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            <!-- Logo UTC-ACADEMY -->
            <div class="flex items-center space-x-3">
                <a href="{{ route('academy.index') }}" class="flex items-center space-x-3 group">
                    <div class="w-10 h-10 bg-[#FDD500] rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <span class="text-[#2D3E51] font-bold text-xl">A</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-bold text-[#2D3E51] text-lg leading-tight">UTC-</span>
                        <span class="font-bold text-[#FDD500] text-lg leading-tight">ACADEMY</span>
                    </div>
                </a>
            </div>

            <!-- Menu Desktop -->
            <div class="hidden lg:flex items-center space-x-6">
                <a href="{{ route('academy.index') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Accueil
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>

                <a href="{{ route('academy.catalog') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Formations
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>

                <a href="{{ route('academy.method') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Méthode
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>

                <a href="{{ route('academy.mentors') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Mentors
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>

                <a href="{{ route('academy.success') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Réussites
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>

                <a href="{{ route('academy.passerelle') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                     Passerelle Numérique
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>

                <a href="{{ route('academy.gallery') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Galerie
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>

                <!-- Dropdown Nos pôles -->
                <div class="relative" @mouseenter="dropdownOpen = true" @mouseleave="dropdownOpen = false">
                    <button class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 flex items-center space-x-1 group">
                        <span>Nos pôles</span>
                        <svg class="w-4 h-4 transition-transform duration-300" :class="{ 'rotate-180': dropdownOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div x-show="dropdownOpen"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-2"
                         class="absolute top-full left-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden z-50"
                    >
                        <a href="{{ route('home') }}" class="flex items-start p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200 group">
                            <div class="w-10 h-10 rounded-lg bg-[#2D3E51]/10 flex items-center justify-center flex-shrink-0 group-hover:bg-[#2D3E51] transition-colors">
                                <svg class="w-5 h-5 text-[#2D3E51] group-hover:text-[#FDD500] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <div class="ml-3">
                                <div class="font-bold text-[#2D3E51] group-hover:text-[#FDD500] transition-colors">UTC-SERVICES</div>
                                <div class="text-xs text-gray-500 mt-0.5">Services & Prestations</div>
                            </div>
                        </a>

                        <div class="h-px bg-gray-100 my-1"></div>

                        <a href="{{ route('shine') }}" class="flex items-start p-3 rounded-lg hover:bg-gray-50 transition-colors duration-200 group">
                            <div class="w-10 h-10 rounded-lg bg-[#2D3E51]/10 flex items-center justify-center flex-shrink-0 group-hover:bg-[#2D3E51] transition-colors">
                                <svg class="w-5 h-5 text-[#2D3E51] group-hover:text-[#FDD500] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <div class="ml-3">
                                <div class="font-bold text-[#2D3E51] group-hover:text-[#FDD500] transition-colors">UTC-SHINE</div>
                                <div class="text-xs text-gray-500 mt-0.5">Incubation & Innovation</div>
                            </div>
                        </a>
                    </div>
                </div>

                <a href="{{ route('academy.passerelle.register') }}" class="bg-[#FDD500] text-[#2D3E51] px-6 py-2.5 rounded-lg font-semibold hover:bg-[#E5C200] transition-all duration-300 hover:shadow-lg hover:shadow-yellow-500/30">
                    Inscription
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button @click="open = !open" class="lg:hidden text-[#2D3E51] focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="lg:hidden bg-white border-t border-gray-100 shadow-lg">
        <div class="px-4 py-6 space-y-4">
            <a href="{{ route('academy.index') }}" class="block text-[#2D3E51] font-medium hover:text-[#FDD500] transition-colors">Accueil</a>
            <a href="" class="block text-[#2D3E51] font-medium hover:text-[#FDD500] transition-colors">Formations</a>
            <a href="" class="block text-[#2D3E51] font-medium hover:text-[#FDD500] transition-colors">Méthode</a>
            <a href="" class="block text-[#2D3E51] font-medium hover:text-[#FDD500] transition-colors">Mentors</a>
            <a href="" class="block text-[#2D3E51] font-medium hover:text-[#FDD500] transition-colors">Galerie</a>

            <div class="pt-4 border-t border-gray-100">
                <div class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-3">Nos pôles</div>
                <a href="{{ route('home') }}" class="block pl-4 text-[#2D3E51] font-medium hover:text-[#FDD500] transition-colors">UTC-SERVICES</a>
                <a href="{{ route('shine') }}" class="block pl-4 text-[#2D3E51] font-medium hover:text-[#FDD500] transition-colors">UTC-SHINE</a>
            </div>

            <a href="{{ route('contact') }}" class="block bg-[#FDD500] text-[#2D3E51] px-6 py-3 rounded-lg font-semibold text-center">Contact</a>
        </div>
    </div>
</nav>
