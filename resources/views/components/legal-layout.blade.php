@props(['title', 'lastUpdated'])

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-12">

            <!-- Table des matières (Sticky Desktop) -->
            <aside class="hidden lg:block lg:col-span-3">
                <div class="sticky top-28 space-y-2">
                    <h3 class="text-sm font-bold text-primary uppercase tracking-wider mb-4">Sur cette page</h3>
                    {{ $slot }}
                </div>
            </aside>

            <!-- Contenu Principal -->
            <main class="lg:col-span-9 max-w-3xl">
                <span class="text-accent font-bold text-sm uppercase tracking-widest">Document légal</span>
                <h1 class="text-4xl md:text-5xl font-display font-extrabold text-primary mt-4 mb-4">{{ $title }}</h1>
                <p class="text-gray-500 mb-12 text-sm">Dernière mise à jour : {{ $lastUpdated }}</p>

                <div class="prose-custom space-y-12">
                    {{ $content }}
                </div>
            </main>
        </div>
    </div>
</section>
