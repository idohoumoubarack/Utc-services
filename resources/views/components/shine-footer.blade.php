<footer class="bg-[#004A7A] text-white relative overflow-hidden">
    <!-- Éléments décoratifs -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#FE961C]/5 rounded-full blur-[120px] -mr-32 -mt-32 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-white/5 rounded-full blur-[100px] -ml-20 -mb-20 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Section Principale -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 py-16">
            
            <!-- Colonne 1 : Marque -->
            <div class="lg:col-span-1">
                <a href="{{ route('shine') }}" class="inline-block mb-6 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] rounded-lg p-1 -ml-1">
                    
                    {{-- ✅ OPTION 1 : LOGO IMAGE (Active par défaut) --}}
                    <img 
                        src="{{ asset('images/shine-logo.jpeg') }}" 
                        alt="UTC-SHINE Logo" 
                        class="h-12 w-auto hover:scale-105 transition-transform duration-300"
                    >
                    
                    {{-- ⚪ OPTION 2 : TEXTE + ICÔNE (Décommentez pour utiliser)
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-[#FE961C] rounded-lg flex items-center justify-center hover:scale-110 transition-transform duration-300 shadow-sm">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-bold text-lg leading-tight text-white">UTC-</span>
                            <span class="font-bold text-lg leading-tight text-[#FE961C]">SHINE</span>
                        </div>
                    </div>
                    --}}
                    
                </a>
                <p class="text-white/70 text-sm leading-relaxed mb-6 font-sans">
                    Révélez votre potentiel et brillez dans le monde professionnel. Nous accompagnons les innovateurs et les futurs leaders de demain.
                </p>
                
                <!-- Réseaux Sociaux -->
                <div class="flex space-x-3">
                    <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#FE961C] transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C]" aria-label="Facebook">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#FE961C] transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C]" aria-label="LinkedIn">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    <a href="https://wa.me/2290155990498" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#FE961C] transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C]" aria-label="WhatsApp">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Colonne 2 : Navigation -->
            <div>
                <h3 class="font-display font-bold text-white text-lg mb-6 tracking-tight">Navigation</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('shine') }}" class="text-white/70 hover:text-[#FE961C] text-sm font-medium transition-colors duration-300 flex items-center group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] rounded">
                        <span class="w-1.5 h-1.5 bg-[#FE961C] rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                        Accueil
                    </a></li>
                    <li><a href="{{ route('shine.programs') }}" class="text-white/70 hover:text-[#FE961C] text-sm font-medium transition-colors duration-300 flex items-center group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] rounded">
                        <span class="w-1.5 h-1.5 bg-[#FE961C] rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                        Programmes
                    </a></li>
                    <li><a href="{{ route('shine.startups') }}" class="text-white/70 hover:text-[#FE961C] text-sm font-medium transition-colors duration-300 flex items-center group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] rounded">
                        <span class="w-1.5 h-1.5 bg-[#FE961C] rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                        Startups
                    </a></li>
                    <li><a href="{{ route('shine.mentors') }}" class="text-white/70 hover:text-[#FE961C] text-sm font-medium transition-colors duration-300 flex items-center group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] rounded">
                        <span class="w-1.5 h-1.5 bg-[#FE961C] rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                        Mentors
                    </a></li>
                    <li><a href="{{ route('shine.events') }}" class="text-white/70 hover:text-[#FE961C] text-sm font-medium transition-colors duration-300 flex items-center group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] rounded">
                        <span class="w-1.5 h-1.5 bg-[#FE961C] rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                        Événements
                    </a></li>
                    <li><a href="{{ route('shine.resources') }}" class="text-white/70 hover:text-[#FE961C] text-sm font-medium transition-colors duration-300 flex items-center group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] rounded">
                        <span class="w-1.5 h-1.5 bg-[#FE961C] rounded-full mr-2 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                        Ressources
                    </a></li>
                </ul>
            </div>

            <!-- Colonne 3 : Écosystème UTC -->
            <div>
                <h3 class="font-display font-bold text-white text-lg mb-6 tracking-tight">L'Écosystème UTC</h3>
                <ul class="space-y-4">
                    <!-- UTC-ACADEMY (couleurs cohérentes avec Shine) -->
                    <li>
                        <a href="{{ route('academy.index') }}" class="flex items-start p-3 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-[#FE961C]/30 transition-all duration-300 group/pole focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C]">
                            <div class="w-10 h-10 rounded-lg bg-[#FE961C]/20 flex items-center justify-center flex-shrink-0 group-hover/pole:bg-[#FE961C]/30 transition-colors">
                                <svg class="w-5 h-5 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                </svg>
                            </div>
                            <div class="ml-3 flex-1">
                                <div class="font-bold text-white text-sm group-hover/pole:text-[#FE961C] transition-colors">UTC-ACADEMY</div>
                                <div class="text-xs text-white/50">Formation & Éducation</div>
                            </div>
                            <svg class="w-4 h-4 text-white/30 group-hover/pole:text-[#FE961C] group-hover/pole:translate-x-0.5 transition-all mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </li>
                    <!-- UTC-SERVICES (couleurs cohérentes avec Shine) -->
                    <li>
                        <a href="{{ route('home') }}" class="flex items-start p-3 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-[#FE961C]/30 transition-all duration-300 group/pole focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C]">
                            <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0 group-hover/pole:scale-110 transition-transform">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="ml-3 flex-1">
                                <div class="font-bold text-white text-sm group-hover/pole:text-[#FE961C] transition-colors">UTC-SERVICES</div>
                                <div class="text-xs text-white/50">Services & Prestations</div>
                            </div>
                            <svg class="w-4 h-4 text-white/30 group-hover/pole:text-[#FE961C] group-hover/pole:translate-x-0.5 transition-all mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Colonne 4 : Contact -->
            <div>
                <h3 class="font-display font-bold text-white text-lg mb-6 tracking-tight">Contactez-nous</h3>
                <ul class="space-y-4 mb-6">
                    <li class="flex items-start space-x-3 text-white/70 text-sm">
                        <svg class="w-5 h-5 text-[#FE961C] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>Parakou, Bénin</span>
                    </li>
                    <li class="flex items-start space-x-3 text-white/70 text-sm">
                        <svg class="w-5 h-5 text-[#FE961C] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <a href="mailto:contact@utc-shine.bj" class="hover:text-[#FE961C] transition-colors">contact@utc-shine.bj</a>
                    </li>
                </ul>
                <a href="{{ route('shine.apply') }}" class="inline-flex items-center justify-center w-full bg-[#FE961C] text-white px-6 py-3 rounded-xl font-display font-bold text-sm hover:bg-[#e58515] hover:shadow-[0_0_20px_rgba(254,150,28,0.3)] transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2 focus-visible:ring-offset-[#004A7A] group">
                    Rejoindre l'aventure
                    <svg class="w-4 h-4 ml-2 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Copyright -->
        <div class="border-t border-white/10 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                <p class="text-white/50 text-sm font-sans text-center md:text-left">
                    &copy; {{ date('Y') }} UTC-SHINE. Tous droits réservés.
                </p>
                <div class="flex flex-wrap justify-center gap-6 text-sm">
                    <a href="{{ route('conditions') }}" class="text-white/50 hover:text-[#FE961C] transition-colors duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] rounded">
                        Conditions d'utilisation
                    </a>
                    <span class="text-white/20 hidden sm:block">|</span>
                    <a href="{{ route('confidentialite') }}" class="text-white/50 hover:text-[#FE961C] transition-colors duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] rounded">
                        Politique de confidentialité
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>