<nav x-data="{
    open: false,
    scrolled: false,
    dropdownOpen: false,
    mobilePolesOpen: false
}"
@scroll.window="scrolled = (window.pageYOffset > 20)"
:class="{ 'navbar-glass border-b border-gray-100': scrolled, 'bg-transparent': !scrolled }"
class="fixed w-full top-0 z-50 transition-all duration-300">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            <!-- Logo & Nom -->
            <div class="flex items-center space-x-3">
                <a href="{{ route('home') }}" class="flex items-center space-x-3 group" aria-label="Retour à l'accueil UTC-SERVICES">
                    <div class="w-10 h-10 bg-[#2D3E51] rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <span class="text-[#FDD500] font-bold text-xl">U</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-bold text-[#2D3E51] text-lg leading-tight">UTC-</span>
                        <span class="font-bold text-[#2D3E51] text-lg leading-tight">SERVICES</span>
                    </div>
                </a>
            </div>

            <!-- Menu Desktop -->
            <div class="hidden lg:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Accueil
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>

                <a href="{{ route('prestations') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Nos prestations
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>

                <!-- Dropdown Pôles Desktop -->
                <div class="relative" @mouseenter="dropdownOpen = true" @mouseleave="dropdownOpen = false">
                    <button
                        class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 flex items-center space-x-1 group"
                        aria-expanded="dropdownOpen"
                        aria-haspopup="true"
                    >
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
                         class="absolute top-full left-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden py-2">
                        <a href="{{ route('academy.index') }}" class="block px-5 py-3 text-[#2D3E51] hover:bg-[#FDD500]/10 transition-colors duration-300">
                            <div class="font-bold text-[#2D3E51]">UTC-ACADEMY</div>
                            <div class="text-xs text-gray-500 mt-1">Formation professionnelle & Éducation</div>
                        </a>
                        <div class="border-t border-gray-100 my-1"></div>
                        <a href="{{ route('shine') }}" class="block px-5 py-3 text-[#2D3E51] hover:bg-[#FDD500]/10 transition-colors duration-300">
                            <div class="font-bold text-[#2D3E51]">UTC-SHINE</div>
                            <div class="text-xs text-gray-500 mt-1">Incubation & Innovation startup</div>
                        </a>
                    </div>
                </div>

                <a href="{{ route('equipe') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Notre équipe
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>

                <a href="{{ route('realisations') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Nos réalisations
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>

                <a href="{{ route('blog') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Blog
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>

                <a href="{{ route('business') }}" class="text-[#2D3E51] hover:text-[#FDD500] font-medium transition-colors duration-300 relative group">
                    Entreprises
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#FDD500] transition-all duration-300 group-hover:w-full"></span>
                </a>

                <a href="{{ route('contact') }}" class="bg-[#FDD500] text-[#2D3E51] px-6 py-2.5 rounded-lg font-bold hover:bg-[#E5C200] transition-all duration-300 hover:shadow-lg hover:shadow-[#FDD500]/30 focus:outline-none focus:ring-2 focus:ring-[#FDD500] focus:ring-offset-2">
                    Contact
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button @click="open = !open" class="lg:hidden text-[#2D3E51] focus:outline-none p-2" aria-label="Ouvrir le menu de navigation">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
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
         class="lg:hidden bg-white border-t border-gray-100 shadow-xl max-h-[80vh] overflow-y-auto"
         style="display: none;">
        <div class="px-4 py-6 space-y-4">
            <a href="{{ route('home') }}" @click="open = false" class="block text-[#2D3E51] font-bold hover:text-[#FDD500] transition-colors">Accueil</a>
            <a href="{{ route('prestations') }}" @click="open = false" class="block text-[#2D3E51] font-bold hover:text-[#FDD500] transition-colors">Nos prestations</a>

            <!-- Mobile Dropdown Pôles -->
            <div>
                <button @click="mobilePolesOpen = !mobilePolesOpen" class="flex justify-between items-center w-full text-[#2D3E51] font-bold hover:text-[#FDD500] transition-colors">
                    <span>Nos pôles</span>
                    <svg class="w-4 h-4 transition-transform duration-300" :class="{ 'rotate-180': mobilePolesOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="mobilePolesOpen" x-collapse class="pl-4 mt-2 space-y-3 border-l-2 border-gray-100 ml-1">
                    <a href="{{ route('academy.index') }}" @click="open = false" class="block text-sm text-gray-600 hover:text-[#FDD500] font-medium">UTC-ACADEMY</a>
                    <a href="{{ route('shine') }}" @click="open = false" class="block text-sm text-gray-600 hover:text-[#FDD500] font-medium">UTC-SHINE</a>
                </div>
            </div>

            <a href="{{ route('equipe') }}" @click="open = false" class="block text-[#2D3E51] font-bold hover:text-[#FDD500] transition-colors">Notre équipe</a>
            <a href="{{ route('realisations') }}" @click="open = false" class="block text-[#2D3E51] font-bold hover:text-[#FDD500] transition-colors">Nos réalisations</a>
            <a href="{{ route('blog') }}" @click="open = false" class="block text-[#2D3E51] font-bold hover:text-[#FDD500] transition-colors">Blog</a>
            <a href="{{ route('business') }}" @click="open = false" class="block text-[#2D3E51] font-bold hover:text-[#FDD500] transition-colors">Entreprises</a>

            <div class="pt-4 border-t border-gray-100">
                <a href="{{ route('contact') }}" @click="open = false" class="block bg-[#FDD500] text-[#2D3E51] px-6 py-3 rounded-lg font-bold text-center hover:bg-[#E5C200] transition-all duration-300">
                    Nous contacter
                </a>
            </div>
        </div>
    </div>
</nav>
