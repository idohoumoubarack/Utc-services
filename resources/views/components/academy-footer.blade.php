<footer class="bg-academy-primary text-white pt-16 pb-8 relative overflow-hidden">
    <!-- Éléments décoratifs d'arrière-plan subtils (Palette Academy) -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-academy-accent/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-72 h-72 bg-white/5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2 pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">

            <!-- 1. Logo & Description -->
            <div>
                <div class="mb-6">
                    <a href="{{ route('academy.index') }}" class="inline-block group" aria-label="Retour à l'accueil UTC-ACADEMY">
                        <img src="{{ asset('images/logo-academy.jpeg') }}" alt="UTC-ACADEMY Logo" class="h-12 w-auto ">
                    </a>
                </div>
                <p class="text-white/70 font-sans mb-6 leading-relaxed">
                    Le pôle éducatif de UTC. Nous formons les talents de demain aux métiers du numérique avec excellence, pratique et innovation à Parakou.
                </p>
                <div class="flex space-x-3">
                    <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-academy-accent hover:text-academy-primary transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-academy-accent focus:ring-offset-2 focus:ring-offset-academy-primary" aria-label="Facebook UTC-ACADEMY">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-academy-accent hover:text-academy-primary transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-academy-accent focus:ring-offset-2 focus:ring-offset-academy-primary" aria-label="LinkedIn UTC-ACADEMY">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-academy-accent hover:text-academy-primary transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-academy-accent focus:ring-offset-2 focus:ring-offset-academy-primary" aria-label="Instagram UTC-ACADEMY">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                </div>
            </div>

            <!-- 2. Navigation Academy (Routes exactes extraites de la navbar) -->
            <div>
                <h3 class="text-lg font-display font-bold mb-6 text-white">Navigation</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('academy.index') }}" class="text-white/70 hover:text-academy-accent font-sans transition-colors duration-300 inline-flex items-center group">
                        <svg class="w-3 h-3 mr-2 opacity-0 group-hover:opacity-100 transition-opacity text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        Accueil
                    </a></li>
                    <li><a href="{{ route('academy.catalog') }}" class="text-white/70 hover:text-academy-accent font-sans transition-colors duration-300 inline-flex items-center group">
                        <svg class="w-3 h-3 mr-2 opacity-0 group-hover:opacity-100 transition-opacity text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        Nos Formations
                    </a></li>
                    <li><a href="{{ route('academy.method') }}" class="text-white/70 hover:text-academy-accent font-sans transition-colors duration-300 inline-flex items-center group">
                        <svg class="w-3 h-3 mr-2 opacity-0 group-hover:opacity-100 transition-opacity text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        Notre Méthode
                    </a></li>
                    <li><a href="{{ route('academy.mentors') }}" class="text-white/70 hover:text-academy-accent font-sans transition-colors duration-300 inline-flex items-center group">
                        <svg class="w-3 h-3 mr-2 opacity-0 group-hover:opacity-100 transition-opacity text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        Nos Mentors
                    </a></li>
                    <li><a href="{{ route('academy.success') }}" class="text-white/70 hover:text-academy-accent font-sans transition-colors duration-300 inline-flex items-center group">
                        <svg class="w-3 h-3 mr-2 opacity-0 group-hover:opacity-100 transition-opacity text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        Réussites
                    </a></li>
                    <li><a href="{{ route('academy.gallery') }}" class="text-white/70 hover:text-academy-accent font-sans transition-colors duration-300 inline-flex items-center group">
                        <svg class="w-3 h-3 mr-2 opacity-0 group-hover:opacity-100 transition-opacity text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        Galerie
                    </a></li>
                </ul>
            </div>

            <!-- 3. Liens Spéciaux & Écosystème UTC -->
            <div>
                <h3 class="text-lg font-display font-bold mb-6 text-white">Liens Importants</h3>
                <ul class="space-y-3 mb-8">
                    <li><a href="{{ route('academy.passerelle') }}" class="text-white/70 hover:text-academy-accent font-sans transition-colors duration-300 inline-flex items-center group">
                        <svg class="w-3 h-3 mr-2 opacity-0 group-hover:opacity-100 transition-opacity text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        Passerelle Numérique
                    </a></li>
                    <li><a href="{{ route('academy.passerelle.register') }}" class="text-white/70 hover:text-academy-accent font-sans transition-colors duration-300 inline-flex items-center group">
                        <svg class="w-3 h-3 mr-2 opacity-0 group-hover:opacity-100 transition-opacity text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        S'inscrire maintenant
                    </a></li>
                </ul>

                <h3 class="text-lg font-display font-bold mb-6 text-white">L'Écosystème UTC</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('home') }}" class="text-white/70 hover:text-academy-accent font-sans transition-colors duration-300 inline-flex items-center group">
                        <svg class="w-3 h-3 mr-2 opacity-0 group-hover:opacity-100 transition-opacity text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        UTC-SERVICES
                    </a></li>
                    <li><a href="{{ route('shine') }}" class="text-white/70 hover:text-academy-accent font-sans transition-colors duration-300 inline-flex items-center group">
                        <svg class="w-3 h-3 mr-2 opacity-0 group-hover:opacity-100 transition-opacity text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        UTC-SHINE
                    </a></li>
                </ul>
            </div>

            <!-- 4. Contact & Disponibilité -->
            <div>
                <h3 class="text-lg font-display font-bold mb-6 text-white">Contact</h3>
                <ul class="space-y-4 text-white/70 font-sans">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-academy-accent mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>Parakou, Bénin<br>Quartier Madina, Derrière Collège Privé le Lauréat</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-5 h-5 text-academy-accent mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        <a href="tel:+2290155990498" class="hover:text-academy-accent transition-colors">+229 01 55 99 04 98</a>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-5 h-5 text-academy-accent mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <a href="mailto:academy@utc-services.bj" class="hover:text-academy-accent transition-colors">academy@utc-services.bj</a>
                    </li>
                </ul>

                <div class="mt-6 p-4 bg-white/5 rounded-xl border border-white/10">
                    <div class="text-sm font-display font-bold text-white mb-2 flex items-center">
                        <svg class="w-4 h-4 text-academy-accent mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Secrétariat
                    </div>
                    <div class="text-sm text-white/70 font-sans">Lun - Ven: 8h00 - 18h00</div>
                    <div class="text-sm text-white/70 font-sans">Sam: 9h00 - 13h00</div>
                </div>
            </div>
        </div>

        <!-- Pages Annexes -->
        <div class="border-t border-white/10 pt-8 mb-8">
            <div class="flex flex-wrap justify-center gap-6 text-sm text-white/60 font-sans">
                <a href="{{ route('faq') }}" class="hover:text-academy-accent transition-colors">FAQ</a>
                <a href="#" class="hover:text-academy-accent transition-colors">Politique de confidentialité</a>
                <a href="#" class="hover:text-academy-accent transition-colors">Conditions d'utilisation</a>
                <a href="#" class="hover:text-academy-accent transition-colors">Mentions légales</a>
            </div>
        </div>

        <!-- Copyright -->
        <div class="text-center text-white/50 text-sm font-sans">
            <p>&copy; {{ date('Y') }} UTC-ACADEMY. Tous droits réservés. Une initiative de UTC-SERVICES.</p>
        </div>
    </div>
</footer>