@extends('layouts.academy')

@section('academy-content')
    <section class="bg-white pt-32 pb-12 lg:pt-40 lg:pb-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
            <span class="inline-block py-1 px-3 rounded-full bg-accent/10 text-primary text-xs font-bold uppercase tracking-wider mb-4">
                FAQ
            </span>
            <h1 class="text-4xl md:text-5xl font-display font-extrabold text-primary leading-tight mb-4">
                Questions fréquentes
            </h1>
            <p class="text-lg text-gray-600">
                Tout ce que vous devez savoir sur l'UTC-ACADEMY
            </p>
        </div>
    </section>

    <section class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            @foreach($categories as $key => $category)
                <div class="mb-12" data-aos="fade-up">
                    <h2 class="text-2xl font-display font-bold text-primary mb-6 flex items-center">
                        <span class="w-1 h-8 bg-accent mr-4 rounded-full"></span>
                        {{ $category['title'] }}
                    </h2>

                    <div class="space-y-4">
                        @foreach($category['questions'] as $index => $item)
                            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm" x-data="{ open: false }">
                                <button
                                    @click="open = !open"
                                    class="w-full flex items-center justify-between p-6 text-left hover:bg-gray-50 transition-colors"
                                >
                                    <span class="font-bold text-primary pr-8">{{ $item['q'] }}</span>
                                    <svg class="w-5 h-5 text-gray-400 transition-transform flex-shrink-0" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                                <div x-show="open" x-collapse class="border-t border-gray-100">
                                    <div class="p-6 text-gray-600 leading-relaxed">
                                        {{ $item['a'] }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <!-- Contact si pas de réponse -->
            <div class="bg-primary rounded-3xl p-8 md:p-12 text-center text-white" data-aos="fade-up">
                <h3 class="text-2xl font-display font-bold mb-4">Vous ne trouvez pas votre réponse ?</h3>
                <p class="text-gray-300 mb-8">Notre équipe est là pour vous aider</p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="https://wa.me/2290155990498" target="_blank" class="bg-accent text-primary px-8 py-4 rounded-xl font-bold hover:bg-accent-dark transition-all duration-300">
                        Discuter sur WhatsApp
                    </a>
                    <a href="{{ route('contact') }}" class="bg-white/10 backdrop-blur-sm border border-white/20 text-white px-8 py-4 rounded-xl font-bold hover:bg-white/20 transition-all duration-300">
                        Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
