@props(['comparison'])

<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">Pourquoi nous choisir</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-primary mt-4 mb-6">
                UTC-ACADEMY vs Centres classiques
            </h2>
            <p class="text-lg text-gray-600">
                La différence est claire. Nous ne formons pas des diplômés, nous formons des professionnels.
            </p>
        </div>

        <div class="max-w-4xl mx-auto" data-aos="fade-up">
            <div class="bg-white rounded-3xl shadow-card border border-gray-100 overflow-hidden">
                <!-- Header -->
                <div class="grid grid-cols-3 bg-primary text-white">
                    <div class="p-6 font-display font-bold text-lg">Critères</div>
                    <div class="p-6 font-display font-bold text-lg text-center bg-accent/20">UTC-ACADEMY</div>
                    <div class="p-6 font-display font-bold text-lg text-center text-gray-400">Autres centres</div>
                </div>

                <!-- Rows -->
                @foreach($comparison['utc'] as $criterion => $utcValue)
                    <div class="grid grid-cols-3 border-b border-gray-100 last:border-0 {{ $loop->even ? 'bg-gray-50' : '' }}">
                        <div class="p-6 font-semibold text-primary">{{ $criterion }}</div>
                        <div class="p-6 text-center bg-accent/5">
                            <span class="inline-flex items-center px-3 py-1 bg-accent/20 text-accent-dark text-sm font-bold rounded-full">
                                {{ $utcValue }}
                            </span>
                        </div>
                        <div class="p-6 text-center text-gray-500">{{ $comparison['others'][$criterion] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
