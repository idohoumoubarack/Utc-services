@props(['categories', 'stories'])

<section class="py-24 bg-white" x-data="{ activeFilter: 'all' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">Témoignages</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-primary mt-4 mb-6">
                D'autres histoires inspirantes
            </h2>
        </div>

        <!-- Filtres -->
        <div class="flex flex-wrap justify-center gap-3 mb-12" data-aos="fade-up" data-aos-delay="100">
            @foreach($categories as $key => $label)
                <button
                    @click="activeFilter = '{{ $key }}'"
                    :class="{ 'bg-primary text-white shadow-lg shadow-primary/20': activeFilter === '{{ $key }}', 'bg-gray-50 text-gray-600 hover:bg-gray-100': activeFilter !== '{{ $key }}' }"
                    class="px-6 py-3 rounded-xl text-sm font-bold transition-all duration-300"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <!-- Grille -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($stories as $index => $story)
                <article
                    x-show="activeFilter === 'all' || activeFilter === '{{ $story['category'] }}'"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    class="group bg-gray-50 rounded-2xl p-8 border border-gray-100 hover:border-accent/40 hover:shadow-card hover:-translate-y-2 transition-all duration-500"
                    data-aos="fade-up"
                    data-aos-delay="{{ $index * 100 }}"
                >
                    <!-- En-tête carte -->
                    <div class="flex items-center justify-between mb-6">
                        <span class="px-3 py-1 bg-accent/10 text-accent-dark text-xs font-bold uppercase tracking-wider rounded-full">
                            {{ $story['outcome'] }}
                        </span>
                        <svg class="w-8 h-8 text-gray-200 group-hover:text-accent/50 transition-colors" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V11C14.017 11.5523 13.5693 12 13.017 12H12.017V5H22.017V15C22.017 18.3137 19.3307 21 16.017 21H14.017ZM5.0166 21L5.0166 18C5.0166 16.8954 5.91203 16 7.0166 16H10.0166C10.5689 16 11.0166 15.5523 11.0166 15V9C11.0166 8.44772 10.5689 8 10.0166 8H6.0166C5.46432 8 5.0166 8.44772 5.0166 9V11C5.0166 11.5523 4.56889 12 4.0166 12H3.0166V5H13.0166V15C13.0166 18.3137 10.3303 21 7.0166 21H5.0166Z"/></svg>
                    </div>

                    <!-- Citation -->
                    <p class="text-gray-700 mb-8 leading-relaxed italic min-h-[80px]">
                        "{{ $story['quote'] }}"
                    </p>

                    <!-- Footer carte -->
                    <div class="flex items-center space-x-4 pt-6 border-t border-gray-200">
                        <img src="{{ $story['image'] }}" alt="{{ $story['name'] }}" class="w-12 h-12 rounded-full object-cover">
                        <div>
                            <div class="font-display font-bold text-primary group-hover:text-accent transition-colors">{{ $story['name'] }}</div>
                            <div class="text-sm text-gray-500">{{ $story['role'] }}</div>
                            <div class="text-xs text-accent-dark font-semibold mt-0.5">{{ $story['company'] }}</div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
