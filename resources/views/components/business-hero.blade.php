<section class="relative pt-32 pb-24 lg:pt-40 lg:pb-32 bg-services-primary overflow-hidden">
    <!-- Éléments décoratifs subtils (Nouvelle palette) -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-services-accent/10 rounded-full blur-[150px] -mr-32 -mt-32 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-services-secondary/10 rounded-full blur-[100px] -ml-20 -mb-20 pointer-events-none"></div>
    
    <!-- Grille subtile premium (Style Vercel/Linear) -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            
            <!-- Contenu Texte -->
            <div data-aos="fade-right" data-aos-duration="800">
                <div class="inline-flex items-center space-x-2 bg-white/5 backdrop-blur-md border border-white/10 rounded-full px-4 py-1.5 mb-8">
                    <span class="w-2 h-2 bg-services-accent rounded-full animate-pulse"></span>
                    <span class="text-sm font-bold text-white/90 tracking-wide">Solutions Entreprises</span>
                </div>
                
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-white leading-[1.05] mb-6 tracking-tight">
                    Accélérez la <br>
                    <span class="text-services-accent">transformation digitale</span> <br>
                    de votre entreprise.
                </h1>
                
                <p class="text-xl text-white/80 font-sans mb-10 leading-relaxed max-w-lg">
                    Formation continue, audit stratégique et accompagnement sur mesure. Nous aidons les entreprises du Bénin à bâtir leur avantage compétitif numérique.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    {{-- Bouton Principal : Contraste AAA (Turquoise + Texte Bleu Foncé) --}}
                    <a href="#audit-form" class="bg-services-accent text-services-primary px-8 py-4 rounded-xl font-display font-bold text-lg hover:bg-services-accent-light hover:shadow-[0_0_25px_rgba(31,200,200,0.4)] transition-all duration-300 text-center focus:outline-none focus:ring-2 focus:ring-services-accent focus:ring-offset-2 focus:ring-offset-services-primary">
                        Demander un audit gratuit
                    </a>
                    
                    {{-- Bouton Secondaire : Glassmorphism --}}
                    <a href="#solutions" class="bg-white/5 backdrop-blur-sm border border-white/20 text-white px-8 py-4 rounded-xl font-display font-bold text-lg hover:bg-white/10 hover:border-white/40 transition-all duration-300 text-center focus:outline-none focus:ring-2 focus:ring-white/50">
                        Découvrir nos solutions
                    </a>
                </div>
            </div>
            
            <!-- Visuel -->
            <div class="relative hidden lg:block" data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                <!-- Glow derrière l'image -->
                <div class="absolute inset-0 bg-services-accent/10 rounded-3xl transform rotate-3 blur-2xl"></div>
                
                <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=1000&q=80" 
                     alt="Équipe d'entreprise en formation UTC-SERVICES" 
                     class="relative rounded-3xl shadow-2xl shadow-black/20 w-full h-[500px] object-cover border border-white/10">
                
                <!-- Badge flottant (Nouvelle palette) -->
                <div class="absolute -bottom-6 -left-6 bg-surface p-5 rounded-2xl shadow-xl border border-border">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-services-accent rounded-full flex items-center justify-center shadow-[0_0_15px_rgba(31,200,200,0.3)]">
                            <svg class="w-6 h-6 text-services-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="font-display font-extrabold text-services-primary text-lg">95%</div>
                            <div class="text-sm text-text-muted font-sans">Satisfaction client</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>