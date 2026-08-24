@props(['promotion'])

<section class="py-24 bg-gray-50" x-show="activeYear === '{{ $promotion['year'] }}'" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">Major Suprême</span>
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-primary mt-4">
                Le fleuron de la promotion {{ $promotion['year'] }}
            </h2>
        </div>

        @php $major = $promotion['data']['major_supreme']; @endphp

        <div class="max-w-5xl mx-auto" data-aos="zoom-in">
            <div class="relative bg-white rounded-3xl shadow-2xl border border-accent/20 overflow-hidden">
                <!-- Bandeau décoratif doré -->
                <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-transparent via-accent to-transparent"></div>

                <div class="grid lg:grid-cols-2">
                    <!-- Photo et Trophée -->
                    <div class="relative bg-primary p-8 md:p-12 flex flex-col justify-center items-center text-center">
                        <div class="absolute top-6 left-6">
                            <div class="flex items-center space-x-2 bg-accent text-primary px-3 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wider shadow-lg">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.599-.8a1 1 0 01.894 1.79l-1.233.616 1.738 5.42a1 1 0 01-.285 1.05A3.989 3.989 0 0115 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.715-5.349L11 6.477V16h2a1 1 0 110 2H7a1 1 0 110-2h2V6.477L6.237 7.582l1.715 5.349a1 1 0 01-.285 1.05A3.989 3.989 0 015 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.738-5.42-1.233-.617a1 1 0 01.894-1.788l1.599.799L9 4.323V3a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                                <span>Major {{ $promotion['year'] }}</span>
                            </div>
                        </div>

                        <div class="relative w-48 h-48 md:w-64 md:h-64 mb-8">
                            <div class="absolute inset-0 bg-accent/20 rounded-full blur-2xl animate-pulse"></div>
                            <img src="{{ $major['image'] }}" alt="{{ $major['name'] }}" class="relative w-full h-full object-cover rounded-full border-4 border-accent shadow-2xl">
                        </div>

                        <h3 class="text-3xl md:text-4xl font-display font-extrabold text-white mb-2">{{ $major['name'] }}</h3>
                        <p class="text-accent font-bold text-lg mb-6">{{ $major['specialty'] }}</p>

                        <div class="inline-flex items-center justify-center w-20 h-20 bg-accent/10 border-2 border-accent rounded-2xl mb-4">
                            <div class="text-center">
                                <div class="text-2xl font-display font-extrabold text-accent leading-none">{{ explode('/', $major['grade'])[0] }}</div>
                                <div class="text-[10px] text-accent/80 font-bold uppercase">/20</div>
                            </div>
                        </div>
                    </div>

                    <!-- Citation et Projet -->
                    <div class="p-8 md:p-12 lg:p-16 flex flex-col justify-center">
                        <svg class="w-10 h-10 text-accent/30 mb-6" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V11C14.017 11.5523 13.5693 12 13.017 12H12.017V5H22.017V15C22.017 18.3137 19.3307 21 16.017 21H14.017ZM5.0166 21L5.0166 18C5.0166 16.8954 5.91203 16 7.0166 16H10.0166C10.5689 16 11.0166 15.5523 11.0166 15V9C11.0166 8.44772 10.5689 8 10.0166 8H6.0166C5.46432 8 5.0166 8.44772 5.0166 9V11C5.0166 11.5523 4.56889 12 4.0166 12H3.0166V5H13.0166V15C13.0166 18.3137 10.3303 21 7.0166 21H5.0166Z"/></svg>

                        <blockquote class="text-xl md:text-2xl font-medium text-primary leading-relaxed mb-8 italic">
                            "{{ $major['quote'] }}"
                        </blockquote>

                        <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                            <div class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-2">Projet de Fin d'Études</div>
                            <h4 class="text-xl font-display font-bold text-primary mb-2">{{ $major['project']['name'] }}</h4>
                            <p class="text-gray-600 text-sm leading-relaxed">{{ $major['project']['desc'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
