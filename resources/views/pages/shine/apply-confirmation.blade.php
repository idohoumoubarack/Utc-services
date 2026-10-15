@extends('layouts.shine')

@section('shine-content')
    <section class="min-h-screen bg-[#F8FAFC] py-20 relative overflow-hidden">
        <!-- Glow d'ambiance subtil en arrière-plan -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[800px] bg-[#FE961C]/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            {{-- Carte principale --}}
            <div class="bg-white rounded-3xl shadow-xl shadow-[#004A7A]/5 border border-[#004A7A]/10 overflow-hidden" data-aos="zoom-in">

                {{-- Bandeau supérieur --}}
                <div class="bg-[#004A7A] p-8 md:p-12 text-center text-white relative overflow-hidden">
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,_rgba(254,150,28,0.15),_transparent_70%)] pointer-events-none"></div>

                    <div class="relative z-10">
                        <div class="w-20 h-20 bg-[#FE961C] rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg shadow-[#FE961C]/30">
                            <svg class="w-10 h-10 text-[#004A7A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <h1 class="text-3xl md:text-4xl font-display font-extrabold mb-3 tracking-tight">Candidature envoyée !</h1>
                        <p class="text-white/80 text-lg font-sans">Merci {{ $application->founder_name }}, nous avons bien reçu votre projet.</p>
                    </div>
                </div>

                {{-- Contenu --}}
                <div class="p-8 md:p-12">

                    {{-- Référence --}}
                    <div class="bg-[#FE961C]/10 border-2 border-[#FE961C]/30 rounded-2xl p-6 mb-10 text-center">
                        <div class="text-xs font-bold uppercase tracking-wider text-[#004A7A]/70 mb-2">Votre référence de dossier</div>
                        <div class="text-2xl md:text-3xl font-mono font-extrabold text-[#004A7A] tracking-wider break-all">
                            {{ $application->reference }}
                        </div>
                        <div class="text-xs text-[#004A7A]/60 mt-2 font-medium">Conservez précieusement cette référence</div>
                    </div>

                    {{-- Récapitulatif --}}
                    <div class="mb-10">
                        <h2 class="text-xl font-display font-bold text-[#004A7A] mb-5 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Récapitulatif
                        </h2>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div class="bg-[#F8FAFC] rounded-xl p-4 border border-[#004A7A]/5">
                                <div class="text-xs font-bold uppercase tracking-wider text-[#004A7A]/60 mb-1">Projet</div>
                                <div class="font-display font-bold text-[#004A7A] text-lg">{{ $application->project_name }}</div>
                            </div>
                            <div class="bg-[#F8FAFC] rounded-xl p-4 border border-[#004A7A]/5">
                                <div class="text-xs font-bold uppercase tracking-wider text-[#004A7A]/60 mb-1">Secteur</div>
                                <div class="font-display font-bold text-[#004A7A] text-lg">{{ $application->sector_label }}</div>
                            </div>
                            <div class="bg-[#F8FAFC] rounded-xl p-4 border border-[#004A7A]/5">
                                <div class="text-xs font-bold uppercase tracking-wider text-[#004A7A]/60 mb-1">Stade</div>
                                <div class="font-display font-bold text-[#004A7A] text-lg">{{ $application->stage_label }}</div>
                            </div>
                            <div class="bg-[#F8FAFC] rounded-xl p-4 border border-[#004A7A]/5">
                                <div class="text-xs font-bold uppercase tracking-wider text-[#004A7A]/60 mb-1">Équipe</div>
                                <div class="font-display font-bold text-[#004A7A] text-lg">{{ $application->team_size_label }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- Prochaines étapes --}}
                    <div class="mb-10">
                        <h2 class="text-xl font-display font-bold text-[#004A7A] mb-5 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            Prochaines étapes
                        </h2>
                        <div class="space-y-4">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0 w-8 h-8 bg-[#FE961C] rounded-full flex items-center justify-center text-[#004A7A] font-extrabold text-sm shadow-md shadow-[#FE961C]/20">1</div>
                                <div class="pt-1">
                                    <div class="font-display font-bold text-[#004A7A]">Étude de votre dossier</div>
                                    <div class="text-sm text-[#004A7A]/70 font-sans">Notre comité analyse votre projet sous 7 jours ouvrés.</div>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0 w-8 h-8 bg-[#FE961C] rounded-full flex items-center justify-center text-[#004A7A] font-extrabold text-sm shadow-md shadow-[#FE961C]/20">2</div>
                                <div class="pt-1">
                                    <div class="font-display font-bold text-[#004A7A]">Entretien (si présélection)</div>
                                    <div class="text-sm text-[#004A7A]/70 font-sans">Nous vous contacterons pour un échange de 30 minutes.</div>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0 w-8 h-8 bg-[#FE961C] rounded-full flex items-center justify-center text-[#004A7A] font-extrabold text-sm shadow-md shadow-[#FE961C]/20">3</div>
                                <div class="pt-1">
                                    <div class="font-display font-bold text-[#004A7A]">Décision finale</div>
                                    <div class="text-sm text-[#004A7A]/70 font-sans">Vous recevrez une notification par email sous 15 jours.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-[#004A7A]/10">
                        <a href="{{ route('shine') }}" class="flex-1 bg-[#004A7A] text-white px-6 py-4 rounded-xl font-display font-bold text-center hover:bg-[#003A60] hover:shadow-lg hover:shadow-[#004A7A]/20 transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#004A7A] focus-visible:ring-offset-2">
                            Retour à UTC-SHINE
                        </a>
                        <a href="mailto:shine@utc-services.bj" class="flex-1 bg-[#FE961C] text-[#004A7A] px-6 py-4 rounded-xl font-display font-extrabold text-center hover:bg-[#e58515] hover:shadow-lg hover:shadow-[#FE961C]/30 transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#FE961C] focus-visible:ring-offset-2">
                            Nous contacter
                        </a>
                    </div>
                </div>
            </div>

            {{-- Note informative --}}
            <div class="mt-8 text-center">
                <p class="text-sm text-[#004A7A]/60 font-sans">
                    Un email de confirmation a été envoyé à <strong class="text-[#004A7A] font-semibold">{{ $application->founder_email }}</strong>
                </p>
            </div>
        </div>
    </section>
@endsection