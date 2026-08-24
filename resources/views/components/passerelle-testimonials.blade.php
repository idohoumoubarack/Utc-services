@props(['testimonials'])

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">Ils nous font confiance</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-primary mt-4 mb-6">
                La famille UTC-ACADEMY
            </h2>
        </div>

        <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            @foreach($testimonials as $index => $t)
                <div class="relative bg-gray-50 rounded-3xl p-8 md:p-10 border border-gray-100" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <!-- Icône de type -->
                    <div class="absolute -top-4 -right-4 w-12 h-12 {{ $t['type'] === 'parent' ? 'bg-primary' : 'bg-accent' }} rounded-full flex items-center justify-center shadow-lg">
                        @if($t['type'] === 'parent')
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        @else
                            <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @endif
                    </div>

                    <svg class="w-10 h-10 text-accent/30 mb-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V11C14.017 11.5523 13.5693 12 13.017 12H12.017V5H22.017V15C22.017 18.3137 19.3307 21 16.017 21H14.017ZM5.0166 21L5.0166 18C5.0166 16.8954 5.91203 16 7.0166 16H10.0166C10.5689 16 11.0166 15.5523 11.0166 15V9C11.0166 8.44772 10.5689 8 10.0166 8H6.0166C5.46432 8 5.0166 8.44772 5.0166 9V11C5.0166 11.5523 4.56889 12 4.0166 12H3.0166V5H13.0166V15C13.0166 18.3137 10.3303 21 7.0166 21H5.0166Z"/></svg>

                    <p class="text-lg text-gray-700 italic mb-8 leading-relaxed">"{{ $t['text'] }}"</p>

                    <div class="flex items-center space-x-4">
                        <img src="{{ $t['image'] }}" alt="{{ $t['name'] }}" class="w-14 h-14 rounded-full object-cover border-2 border-white shadow-sm">
                        <div>
                            <div class="font-display font-bold text-primary">{{ $t['name'] }}</div>
                            <div class="text-sm text-gray-500">{{ $t['role'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
