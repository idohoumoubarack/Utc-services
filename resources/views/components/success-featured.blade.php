@props(['story'])

<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">Parcours à la une</span>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-display font-extrabold text-primary mt-4 mb-6">
                Une transformation concrète
            </h2>
        </div>

        <div class="max-w-5xl mx-auto" data-aos="fade-up">
            <div class="bg-white rounded-3xl shadow-card border border-gray-100 overflow-hidden">
                <div class="grid lg:grid-cols-5">
                    <!-- Photo et Citation -->
                    <div class="lg:col-span-2 bg-primary p-8 md:p-12 text-white flex flex-col justify-between relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-accent/10 rounded-full blur-3xl -mr-16 -mt-16"></div>

                        <div class="relative z-10">
                            <svg class="w-10 h-10 text-accent mb-6" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V11C14.017 11.5523 13.5693 12 13.017 12H12.017V5H22.017V15C22.017 18.3137 19.3307 21 16.017 21H14.017ZM5.0166 21L5.0166 18C5.0166 16.8954 5.91203 16 7.0166 16H10.0166C10.5689 16 11.0166 15.5523 11.0166 15V9C11.0166 8.44772 10.5689 8 10.0166 8H6.0166C5.46432 8 5.0166 8.44772 5.0166 9V11C5.0166 11.5523 4.56889 12 4.0166 12H3.0166V5H13.0166V15C13.0166 18.3137 10.3303 21 7.0166 21H5.0166Z"/></svg>
                            <blockquote class="text-lg md:text-xl font-medium leading-relaxed mb-8">
                                "{{ $story['quote'] }}"
                            </blockquote>
                        </div>

                        <div class="relative z-10 flex items-center space-x-4 pt-8 border-t border-white/10">
                            <img src="{{ $story['image'] }}" alt="{{ $story['name'] }}" class="w-16 h-16 rounded-full object-cover border-2 border-accent">
                            <div>
                                <div class="font-display font-bold text-lg">{{ $story['name'] }}</div>
                                <div class="text-accent text-sm font-medium">{{ $story['role'] }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Timeline du parcours -->
                    <div class="lg:col-span-3 p-8 md:p-12">
                        <h3 class="text-2xl font-display font-bold text-primary mb-8">Son parcours en 3 étapes</h3>
                        <div class="space-y-8">
                            @foreach($story['journey'] as $index => $step)
                                <div class="flex">
                                    <div class="flex-shrink-0 mr-6 flex flex-col items-center">
                                        <div class="w-10 h-10 rounded-full {{ $index === 2 ? 'bg-accent text-primary' : 'bg-gray-100 text-gray-500' }} flex items-center justify-center font-bold text-sm border-2 {{ $index === 2 ? 'border-accent' : 'border-gray-200' }}">
                                            {{ $index + 1 }}
                                        </div>
                                        @if(!$loop->last)
                                            <div class="w-0.5 flex-grow bg-gray-200 mt-2"></div>
                                        @endif
                                    </div>
                                    <div class="pt-1">
                                        <div class="text-xs font-bold uppercase tracking-wider {{ $index === 2 ? 'text-accent-dark' : 'text-gray-400' }} mb-1">{{ $step['step'] }}</div>
                                        <p class="text-gray-700 leading-relaxed">{{ $step['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
