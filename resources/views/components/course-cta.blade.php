@props(['course'])

<section id="pricing" class="py-20 bg-primary relative overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-accent/20 via-transparent to-transparent"></div>

    <div class="max-w-4xl mx-auto px-4 text-center relative z-10" data-aos="zoom-in">
        <h2 class="text-3xl md:text-5xl font-display font-extrabold text-white mb-6">
            Prêt à devenir développeur ?
        </h2>
        <p class="text-xl text-gray-300 mb-10">
            Rejoignez la prochaine cohorte et transformez votre carrière en 6 mois.
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-4 mb-8">
            <a href="#" class="bg-accent text-primary px-8 py-4 rounded-xl font-bold text-lg hover:bg-accent-dark hover:shadow-glow transition-all duration-300">
                S'inscrire maintenant - {{ $course['price'] }} {{ $course['currency'] }}
            </a>
            <a href="https://wa.me/2290155990498" target="_blank" class="bg-white/10 backdrop-blur-sm border border-white/20 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-white/20 transition-all duration-300">
                Discuter sur WhatsApp
            </a>
        </div>

        <p class="text-sm text-gray-400">
            Places limitées • Prochaine session : {{ $course['nextSession'] }}
        </p>
    </div>
</section>
