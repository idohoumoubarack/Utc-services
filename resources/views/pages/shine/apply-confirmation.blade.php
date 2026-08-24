@extends('layouts.shine')

@section('shine-content')
    <section class="min-h-screen bg-gradient-to-br from-gray-50 to-white py-20">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Carte principale --}}
            <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden" data-aos="zoom-in">

                {{-- Bandeau supérieur --}}
                <div class="bg-gradient-to-r from-[#2D3E51] to-[#2D3E51]/90 p-8 text-center text-white relative overflow-hidden">
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,_rgba(253,213,0,0.15),_transparent_70%)]"></div>

                    <div class="relative z-10">
                        <div class="w-20 h-20 bg-[#FDD500] rounded-full flex items-center justify-center mx-auto mb-6 shadow-2xl">
                            <svg class="w-10 h-10 text-[#2D3E51]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <h1 class="text-3xl md:text-4xl font-display font-extrabold mb-2">Candidature envoyée !</h1>
                        <p class="text-gray-300 text-lg">Merci {{ $application->founder_name }}, nous avons bien reçu votre projet.</p>
                    </div>
                </div>

                {{-- Contenu --}}
                <div class="p-8 md:p-12">

                    {{-- Référence --}}
                    <div class="bg-[#FDD500]/10 border-2 border-[#FDD500]/30 rounded-2xl p-6 mb-8 text-center">
                        <div class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Votre référence de dossier</div>
                        <div class="text-2xl md:text-3xl font-mono font-extrabold text-[#2D3E51] tracking-wider">
                            {{ $application->reference }}
                        </div>
                        <div class="text-xs text-gray-500 mt-2">Conservez précieusement cette référence</div>
                    </div>

                    {{-- Récapitulatif --}}
                    <div class="mb-8">
                        <h2 class="text-xl font-display font-bold text-[#2D3E51] mb-4">📋 Récapitulatif</h2>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Projet</div>
                                <div class="font-bold text-[#2D3E51]">{{ $application->project_name }}</div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Secteur</div>
                                <div class="font-bold text-[#2D3E51]">{{ $application->sector_label }}</div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Stade</div>
                                <div class="font-bold text-[#2D3E51]">{{ $application->stage_label }}</div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Équipe</div>
                                <div class="font-bold text-[#2D3E51]">{{ $application->team_size_label }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- Prochaines étapes --}}
                    <div class="mb-8">
                        <h2 class="text-xl font-display font-bold text-[#2D3E51] mb-4">🎯 Prochaines étapes</h2>
                        <div class="space-y-3">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-8 h-8 bg-[#FDD500] rounded-full flex items-center justify-center text-[#2D3E51] font-bold text-sm">1</div>
                                <div>
                                    <div class="font-bold text-[#2D3E51]">Étude de votre dossier</div>
                                    <div class="text-sm text-gray-600">Notre comité analyse votre projet sous 7 jours ouvrés.</div>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-8 h-8 bg-[#FDD500] rounded-full flex items-center justify-center text-[#2D3E51] font-bold text-sm">2</div>
                                <div>
                                    <div class="font-bold text-[#2D3E51]">Entretien (si présélection)</div>
                                    <div class="text-sm text-gray-600">Nous vous contacterons pour un échange de 30 minutes.</div>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-8 h-8 bg-[#FDD500] rounded-full flex items-center justify-center text-[#2D3E51] font-bold text-sm">3</div>
                                <div>
                                    <div class="font-bold text-[#2D3E51]">Décision finale</div>
                                    <div class="text-sm text-gray-600">Vous recevrez une notification par email sous 15 jours.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-gray-100">
                        <a href="{{ route('shine') }}" class="flex-1 bg-[#2D3E51] text-white px-6 py-3.5 rounded-xl font-bold text-center hover:bg-[#2D3E51]/90 transition-all">
                            Retour à UTC-SHINE
                        </a>
                        <a href="mailto:shine@utc-services.bj" class="flex-1 bg-[#FDD500] text-[#2D3E51] px-6 py-3.5 rounded-xl font-bold text-center hover:bg-[#FDD500]/90 transition-all">
                            Nous contacter
                        </a>
                    </div>
                </div>
            </div>

            {{-- Note informative --}}
            <div class="mt-8 text-center text-sm text-gray-500">
                <p>Un email de confirmation a été envoyé à <strong class="text-[#2D3E51]">{{ $application->founder_email }}</strong></p>
            </div>
        </div>
    </section>
@endsection
