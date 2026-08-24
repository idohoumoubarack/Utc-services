@props(['program', 'index'])

<section id="{{ $program['id'] }}" class="py-24 {{ $index % 2 === 0 ? 'bg-white' : 'bg-gray-50' }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-20">

            <!-- Colonne Gauche : Infos Clés (Sticky) -->
            <div class="lg:col-span-4" data-aos="fade-right">
                <div class="lg:sticky lg:top-32 space-y-8">
                    <div>
                        <span class="text-[#FDD500] font-bold text-sm uppercase tracking-widest">Programme 0{{ $index + 1 }}</span>
                        <h2 class="text-3xl md:text-4xl font-display font-extrabold text-[#2D3E51] mt-2 mb-4 leading-tight">
                            {{ $program['title'] }}
                        </h2>
                        <p class="text-lg text-gray-600 leading-relaxed">
                            {{ $program['subtitle'] }}
                        </p>
                    </div>

                    <div class="space-y-4 pt-6 border-t border-gray-200">
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-[#FDD500] mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <div>
                                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Durée</div>
                                <div class="font-bold text-[#2D3E51]">{{ $program['duration'] }}</div>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-[#FDD500] mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            <div>
                                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Public Cible</div>
                                <div class="font-bold text-[#2D3E51]">{{ $program['target'] }}</div>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-[#FDD500] mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                            <div>
                                <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Format</div>
                                <div class="font-bold text-[#2D3E51]">{{ $program['format'] }}</div>
                            </div>
                        </div>
                    </div>

                    <a href="#" class="block w-full bg-[#FDD500] text-[#2D3E51] px-6 py-4 rounded-xl font-bold text-center hover:bg-[#E5C200] hover:shadow-lg hover:shadow-yellow-500/20 transition-all duration-300">
                        Postuler à ce programme
                    </a>
                </div>
            </div>

            <!-- Colonne Droite : Contenu Détaillé -->
            <div class="lg:col-span-8 space-y-12" data-aos="fade-left">
                <div>
                    <h3 class="text-xl font-display font-bold text-[#2D3E51] mb-4">Description du programme</h3>
                    <p class="text-gray-600 leading-relaxed text-lg">{{ $program['description'] }}</p>
                </div>

                <div>
                    <h3 class="text-xl font-display font-bold text-[#2D3E51] mb-6">Modules & Compétences clés</h3>
                    <div class="grid sm:grid-cols-2 gap-4">
                        @foreach($program['modules'] as $module)
                            <div class="flex items-start space-x-3 p-4 bg-white rounded-xl border border-gray-100 shadow-sm">
                                <div class="w-6 h-6 rounded-full bg-[#FDD500]/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <svg class="w-4 h-4 text-[#2D3E51]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <span class="text-gray-700 font-medium">{{ $module }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h3 class="text-xl font-display font-bold text-[#2D3E51] mb-6">Vos avantages exclusifs</h3>
                    <ul class="space-y-3">
                        @foreach($program['benefits'] as $benefit)
                            <li class="flex items-center space-x-3 text-gray-600">
                                <svg class="w-5 h-5 text-[#FDD500]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                <span>{{ $benefit }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
