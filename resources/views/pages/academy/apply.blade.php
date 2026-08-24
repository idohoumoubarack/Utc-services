@extends('layouts.app')

@section('title', 'Postuler à une formation | UTC-ACADEMY')
@section('meta_description', 'Rejoignez l\'UTC-ACADEMY. Remplissez le formulaire de candidature pour intégrer nos formations d\'excellence au Bénin.')

@section('content')

<section class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 bg-[#2D3E51] overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(rgba(253,213,0,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(253,213,0,0.03)_1px,transparent_1px)] bg-[size:60px_60px]"></div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="fade-up">
        <h1 class="text-4xl md:text-5xl font-display font-extrabold text-white mb-6">
            Commencez votre <span class="text-[#FDD500]">transformation</span>
        </h1>
        <p class="text-xl text-gray-300 max-w-2xl mx-auto">
            Remplissez ce formulaire pour soumettre votre candidature. Notre équipe pédagogique l'examinera sous 48h.
        </p>
    </div>
</section>

<section class="py-16 bg-gray-50 -mt-10 relative z-20">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-xl shadow-black/5 p-8 md:p-10" data-aos="fade-up">

            {{-- Note: Ce formulaire pointe vers une route de traitement (à créer si ce n'est pas fait) --}}
            <form action="{{ route('academy.apply.store') ?? '#' }}" method="POST" class="space-y-8">
                @csrf

                {{-- 1. Type de candidat --}}
                <div>
                    <h3 class="text-lg font-display font-bold text-[#2D3E51] mb-4 flex items-center">
                        <span class="w-8 h-8 bg-[#FDD500] text-[#2D3E51] rounded-full flex items-center justify-center font-bold text-sm mr-3">1</span>
                        Qui s'inscrit ?
                    </h3>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <label class="cursor-pointer relative">
                            <input type="radio" name="applicant_type" value="self" class="peer sr-only" checked>
                            <div class="p-4 rounded-xl border-2 border-gray-200 peer-checked:border-[#FDD500] peer-checked:bg-[#FDD500]/5 transition-all hover:border-gray-300">
                                <div class="font-bold text-[#2D3E51]">Pour moi-même</div>
                                <div class="text-sm text-gray-500">Je suis le candidat</div>
                            </div>
                        </label>
                        <label class="cursor-pointer relative">
                            <input type="radio" name="applicant_type" value="parent" class="peer sr-only">
                            <div class="p-4 rounded-xl border-2 border-gray-200 peer-checked:border-[#FDD500] peer-checked:bg-[#FDD500]/5 transition-all hover:border-gray-300">
                                <div class="font-bold text-[#2D3E51]">Pour mon enfant</div>
                                <div class="text-sm text-gray-500">Je suis parent ou tuteur</div>
                            </div>
                        </label>
                    </div>
                </div>

                <hr class="border-gray-100">

                {{-- 2. Choix de la formation --}}
                <div>
                    <h3 class="text-lg font-display font-bold text-[#2D3E51] mb-4 flex items-center">
                        <span class="w-8 h-8 bg-[#FDD500] text-[#2D3E51] rounded-full flex items-center justify-center font-bold text-sm mr-3">2</span>
                        Formation souhaitée
                    </h3>
                    <select name="program_id" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#FDD500] focus:ring-2 focus:ring-[#FDD500]/20 outline-none transition-all bg-white">
                        <option value="">Sélectionnez une formation...</option>
                        @foreach($programs as $prog)
                            <option value="{{ $prog->id }}" {{ (isset($selectedProgram) && $selectedProgram->id == $prog->id) ? 'selected' : '' }}>
                                {{ $prog->title }} ({{ $prog->formatted_price }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <hr class="border-gray-100">

                {{-- 3. Informations personnelles --}}
                <div>
                    <h3 class="text-lg font-display font-bold text-[#2D3E51] mb-4 flex items-center">
                        <span class="w-8 h-8 bg-[#FDD500] text-[#2D3E51] rounded-full flex items-center justify-center font-bold text-sm mr-3">3</span>
                        Vos coordonnées
                    </h3>
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Prénom *</label>
                            <input type="text" name="first_name" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#FDD500] focus:ring-2 focus:ring-[#FDD500]/20 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
                            <input type="text" name="last_name" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#FDD500] focus:ring-2 focus:ring-[#FDD500]/20 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                            <input type="email" name="email" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#FDD500] focus:ring-2 focus:ring-[#FDD500]/20 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone *</label>
                            <input type="tel" name="phone" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#FDD500] focus:ring-2 focus:ring-[#FDD500]/20 outline-none transition-all">
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100">

                {{-- 4. Motivation --}}
                <div>
                    <h3 class="text-lg font-display font-bold text-[#2D3E51] mb-4 flex items-center">
                        <span class="w-8 h-8 bg-[#FDD500] text-[#2D3E51] rounded-full flex items-center justify-center font-bold text-sm mr-3">4</span>
                        Votre motivation
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pourquoi souhaitez-vous rejoindre cette formation ? *</label>
                            <textarea name="motivation" rows="4" required class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#FDD500] focus:ring-2 focus:ring-[#FDD500]/20 outline-none transition-all" placeholder="Décrivez vos objectifs et votre motivation..."></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Comment avez-vous connu l'UTC-ACADEMY ?</label>
                            <select name="how_did_you_hear" class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-[#FDD500] focus:ring-2 focus:ring-[#FDD500]/20 outline-none transition-all bg-white">
                                <option value="">Sélectionnez...</option>
                                <option value="facebook">Facebook</option>
                                <option value="ami">Un ami / Un ancien étudiant</option>
                                <option value="google">Recherche Google</option>
                                <option value="evenement">Lors d'un événement</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Submit --}}
                <div class="pt-4">
                    <button type="submit" class="w-full bg-[#FDD500] text-[#2D3E51] px-8 py-4 rounded-xl font-bold text-lg hover:bg-[#E5C200] hover:shadow-lg hover:shadow-yellow-500/20 transition-all duration-300 flex items-center justify-center space-x-2">
                        <span>Soumettre ma candidature</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                    <p class="text-center text-sm text-gray-500 mt-4">
                        En soumettant ce formulaire, vous acceptez notre politique de confidentialité.
                    </p>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection
