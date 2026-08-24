<nav 
    x-data="{ open: false, scrolled: false, dropdownOpen: false }" 
    @scroll.window="scrolled = (window.pageYOffset > 20)"
    :class="{ 'bg-white/95 backdrop-blur-md shadow-sm border-b border-gray-100': scrolled, 'bg-transparent': !scrolled }"
    class="fixed w-full top-0 z-50 transition-all duration-300"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            
            <!-- Logo UTC-SHINE -->
            <div class="flex items-center space-x-3">
                <a href="{{ route('shine') }}" class="flex items-center space-x-3 group">
                    <div class="w-10 h-10 bg-[#FDD500] rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-6 h-6 text-[#2D3E51]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-bold text-[#2D3E51] text-lg leading-tight">UTC-</span>
                        <span class="font-bold text-[#FDD500] text-lg leading-tight">SHINE</span>
                    </div>
                </a>
            </div>
            
            <!-- Menu Desktop -->
            <div class="hidden lg:flex items-center space-x-8">
                <a href="{{ route('shine') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Accueil
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="{{ route('shine.programs') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Programmes
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="{{ route('shine.startups') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Startups
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="{{ route('shine.mentors') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Mentors
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="{{ route('shine.events') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Événements
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>
                {{-- ✅ NOUVEAU : Lien Ressources ajouté --}}
                <a href="{{ route('shine.resources') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Ressources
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
                    <div 
                        x-show="dropdownOpen" 
                        x-transition 
                        class="absolute top-full left-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden z-50 p-2"
                        style="display: none;"
                    >
                        <a href="{{ route('home') }}" class="flex items-start p-3 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="w-10 h-10 rounded-lg bg-[#2D3E51]/10 flex items-center justify-center flex-shrink-0">
                                <span class="text-[#2D3E51] font-bold">S</span>
                            </div>
                            <div class="ml-3">
                                <div class="font-bold text-[#2D3E51]">UTC-SERVICES</div>
                                <div class="text-xs text-gray-500">Services & Prestations</div>
                            </div>
                        </a>
                        <a href="{{ route('academy.index') }}" class="flex items-start p-3 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="w-10 h-10 rounded-lg bg-[#FDD500]/20 flex items-center justify-center flex-shrink-0">
                                <span class="text-[#2D3E51] font-bold">A</span>
                            </div>
                            <div class="ml-3">
                                <div class="font-bold text-[#2D3E51]">UTC-ACADEMY</div>
                                <div class="text-xs text-gray-500">Formation & Éducation</div>
                            </div>
                        </a>
                    </div>
                </div>

                <a href="{{ route('shine.apply') }}" class="bg-[#FDD500] text-[#2D3E51] px-6 py-2.5 rounded-lg font-bold hover:bg-[#E5C200] transition-all duration-300 hover:shadow-lg hover:shadow-yellow-500/20">
                    Postuler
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
    <div 
        x-show="open" 
        x-transition 
        class="lg:hidden bg-white border-t border-gray-100 shadow-lg"
        style="display: none;"
    >
        <div class="px-4 py-6 space-y-4">
            <a href="{{ route('shine') }}" class="block text-[#2D3E51] font-medium hover:text-[#FDD500]">Accueil</a>
            <a href="{{ route('shine.programs') }}" class="block text-[#2D3E51] font-medium hover:text-[#FDD500]">Programmes</a>
            <a href="{{ route('shine.startups') }}" class="block text-[#2D3E51] font-medium hover:text-[#FDD500]">Startups</a>
            <a href="{{ route('shine.mentors') }}" class="block text-[#2D3E51] font-medium hover:text-[#FDD500]">Mentors</a>
            <a href="{{ route('shine.events') }}" class="block text-[#2D3E51] font-medium hover:text-[#FDD500]">Événements</a>
            {{-- ✅ NOUVEAU : Lien Ressources ajouté dans le menu mobile --}}
            <a href="{{ route('shine.resources') }}" class="block text-[#2D3E51] font-medium hover:text-[#FDD500]">Ressources</a>
            
            <div class="pt-4 border-t border-gray-100">
                <div class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-3">Nos pôles</div>
                <a href="{{ route('home') }}" class="block pl-4 text-[#2D3E51] font-medium">UTC-SERVICES</a>
                <a href="{{ route('academy.index') }}" class="block pl-4 text-[#2D3E51] font-medium">UTC-ACADEMY</a>
            </div>
            <a href="#" class="block bg-[#FDD500] text-[#2D3E51] px-6 py-3 rounded-lg font-bold text-center">Postuler</a>
        </div>
    </div>
</nav>