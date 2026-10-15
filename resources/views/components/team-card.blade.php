@props([
    'name',
    'role',
    'image',
    'linkedin' => null,
    'twitter' => null,
    'delay' => 0
])

<div class="group relative bg-surface rounded-2xl overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-services-primary/10 transition-all duration-500 hover:-translate-y-2"
     data-aos="fade-up"
     data-aos-delay="{{ $delay }}">

    {{-- Image avec overlay au survol --}}
    <div class="relative h-64 overflow-hidden bg-background">
        <img src="{{ $image }}" 
             alt="Portrait de {{ $name }}, {{ $role }}" 
             class="w-full h-full object-cover object-top group-hover:scale-110 transition-transform duration-700"
             loading="lazy">

        {{-- Overlay des réseaux sociaux (apparaît au survol) --}}
        @if($linkedin || $twitter)
            <div class="absolute inset-0 bg-services-primary/90 backdrop-blur-sm opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-center justify-center space-x-4">
                @if($linkedin)
                    <a href="{{ $linkedin }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="w-11 h-11 bg-white/90 rounded-full flex items-center justify-center text-services-primary hover:bg-services-accent hover:text-services-primary hover:scale-110 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-services-accent focus:ring-offset-2 focus:ring-offset-services-primary" 
                       aria-label="Profil LinkedIn de {{ $name }}">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                        </svg>
                    </a>
                @endif
                @if($twitter)
                    <a href="{{ $twitter }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="w-11 h-11 bg-white/90 rounded-full flex items-center justify-center text-services-primary hover:bg-services-accent hover:text-services-primary hover:scale-110 transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-services-accent focus:ring-offset-2 focus:ring-offset-services-primary" 
                       aria-label="Profil Twitter de {{ $name }}">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                        </svg>
                    </a>
                @endif
            </div>
        @endif
    </div>

    {{-- Informations --}}
    <div class="p-6 text-center">
        <h3 class="text-lg font-display font-bold text-services-primary mb-1 group-hover:text-services-accent transition-colors duration-300">
            {{ $name }}
        </h3>
        <p class="text-sm text-text-muted font-sans font-medium">
            {{ $role }}
        </p>
    </div>
</div>