@props(['partners' => []])

@if(!empty($partners))
<section class="py-16 bg-gray-50 border-t border-gray-100 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
        <p class="text-center text-sm font-bold text-gray-400 uppercase tracking-widest">Ils nous font confiance</p>
    </div>
    
    <div class="relative">
        <div class="flex space-x-12 partners-scroll w-max hover:[animation-play-state:paused]">
            {{-- On double les partenaires pour créer l'effet de boucle infinie fluide --}}
            @foreach(array_merge($partners, $partners) as $partner)
                <div class="flex-shrink-0 flex items-center justify-center w-48 h-24 bg-white rounded-xl border border-gray-100 shadow-sm p-4 grayscale hover:grayscale-0 transition-all duration-300">
                    @if($partner['url'] && $partner['url'] !== '#')
                        <a href="{{ $partner['url'] }}" target="_blank" rel="noopener noreferrer" class="w-full h-full flex items-center justify-center">
                            <img src="{{ $partner['logo'] }}" alt="{{ $partner['name'] }}" class="max-h-12 max-w-full object-contain" loading="lazy">
                        </a>
                    @else
                        <img src="{{ $partner['logo'] }}" alt="{{ $partner['name'] }}" class="max-h-12 max-w-full object-contain" loading="lazy">
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif