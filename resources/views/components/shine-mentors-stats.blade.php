@props(['stats' => []])

@php
    // Fallback élégant si les données ne sont pas passées
    $data = array_merge([
        'mentors' => 25,
        'years' => 150,
        'startups' => 40,
        'countries' => 12,
    ], $stats);
@endphp

<section class="py-12 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-x divide-gray-100">

            <div data-aos="fade-up" data-aos-delay="0">
                <div class="text-3xl md:text-4xl font-display font-extrabold text-[#2D3E51] mb-1">
                    {{ $data['mentors'] }}+
                </div>
                <div class="text-sm text-gray-500 font-medium">Mentors Experts</div>
            </div>

            <div data-aos="fade-up" data-aos-delay="100">
                <div class="text-3xl md:text-4xl font-display font-extrabold text-[#2D3E51] mb-1">
                    {{ $data['years'] }}+
                </div>
                <div class="text-sm text-gray-500 font-medium">Années d'expérience cumulée</div>
            </div>

            <div data-aos="fade-up" data-aos-delay="200">
                <div class="text-3xl md:text-4xl font-display font-extrabold text-[#2D3E51] mb-1">
                    {{ $data['startups'] }}+
                </div>
                <div class="text-sm text-gray-500 font-medium">Startups accompagnées</div>
            </div>

            <div data-aos="fade-up" data-aos-delay="300">
                <div class="text-3xl md:text-4xl font-display font-extrabold text-[#2D3E51] mb-1">
                    {{ $data['countries'] }}
                </div>
                <div class="text-sm text-gray-500 font-medium">Pays couverts par le réseau</div>
            </div>

        </div>
    </div>
</section>
