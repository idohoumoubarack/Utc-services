@extends('layouts.academy')

@section('academy-content')
    {{-- Hero --}}
    <section class="bg-white pt-32 pb-12 lg:pt-40 lg:pb-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
            <span class="inline-block py-1 px-3 rounded-full bg-accent/10 text-primary text-xs font-bold uppercase tracking-wider mb-4">
                Candidature
            </span>
            <h1 class="text-4xl md:text-5xl font-display font-extrabold text-primary leading-tight mb-4">
                Réservez votre place
            </h1>
            <p class="text-lg text-gray-600">
                Formations professionnelles, camps de vacances ou programmes jeunes. Remplissez ce formulaire pour postuler.
            </p>
        </div>
    </section>

    {{-- Formulaire --}}
    <section class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-card border border-gray-100 p-8 md:p-12"
                 x-data="registrationForm()"
                 x-init="init()">

                {{-- Stepper --}}
                <div class="mb-12">
                    <div class="flex items-center justify-between max-w-2xl mx-auto">
                        <template x-for="(step, index) in steps" :key="index">
                            <div class="flex items-center">
                                <div class="relative flex flex-col items-center">
                                    <div
                                        class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-all duration-500"
                                        :class="{
                                            'bg-accent text-primary scale-110': currentStep === index + 1,
                                            'bg-primary text-white': currentStep > index + 1,
                                            'bg-gray-200 text-gray-500': currentStep < index + 1
                                        }"
                                    >
                                        <template x-if="currentStep > index + 1">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </template>
                                        <template x-if="currentStep <= index + 1">
                                            <span x-text="index + 1"></span>
                                        </template>
                                    </div>
                                    <span class="absolute -bottom-8 text-xs font-semibold whitespace-nowrap"
                                          :class="{ 'text-primary': currentStep >= index + 1, 'text-gray-400': currentStep < index + 1 }"
                                          x-text="step.label">
                                    </span>
                                </div>
                                <div x-show="index < steps.length - 1" class="flex-1 h-1 mx-2 rounded-full transition-all duration-500"
                                     :class="{ 'bg-primary': currentStep > index + 1, 'bg-gray-200': currentStep <= index + 1 }">
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Message de succès --}}
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-start">
                        <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('academy.passerelle.store') }}" method="POST" id="registrationForm" @submit.prevent="submitForm()">
                    @csrf

                    @if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl">
        <div class="flex items-start">
            <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="font-bold mb-2">Erreur de validation</h4>
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

                    {{-- Champs cachés --}}
                    <template x-for="(value, key) in formData" :key="key">
                        <input type="hidden" :name="key" :value="value">
                    </template>

                    {{-- Étape 1 : Type de candidat --}}
                    <div x-show="currentStep === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-display font-bold text-primary mb-2">Qui postule ?</h3>
                            <p class="text-gray-600">Sélectionnez votre situation</p>
                        </div>

                        <div class="space-y-4">
                            <label class="relative flex items-start p-6 border-2 border-gray-200 rounded-2xl cursor-pointer hover:border-accent transition-all duration-300"
                                   :class="{ 'border-accent bg-accent/5 shadow-lg': formData.applicant_type === 'self' }">
                                <input type="radio" name="applicant_type" value="self" x-model="formData.applicant_type" class="sr-only">
                                <div class="flex-1">
                                    <h4 class="font-display font-bold text-primary text-lg mb-1">Je postule pour moi-même</h4>
                                    <p class="text-sm text-gray-600">Formations professionnelles (16 ans et plus)</p>
                                </div>
                                <div class="ml-4 mt-1">
                                    <div class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center" :class="{ 'border-accent bg-accent': formData.applicant_type === 'self' }">
                                        <svg x-show="formData.applicant_type === 'self'" class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                </div>
                            </label>

                            <label class="relative flex items-start p-6 border-2 border-gray-200 rounded-2xl cursor-pointer hover:border-accent transition-all duration-300"
                                   :class="{ 'border-accent bg-accent/5 shadow-lg': formData.applicant_type === 'parent' }">
                                <input type="radio" name="applicant_type" value="parent" x-model="formData.applicant_type" class="sr-only">
                                <div class="flex-1">
                                    <h4 class="font-display font-bold text-primary text-lg mb-1">Je postule pour mon enfant</h4>
                                    <p class="text-sm text-gray-600">Programmes jeunes (8-16 ans) et camps de vacances</p>
                                </div>
                                <div class="ml-4 mt-1">
                                    <div class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center" :class="{ 'border-accent bg-accent': formData.applicant_type === 'parent' }">
                                        <svg x-show="formData.applicant_type === 'parent'" class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Étape 2 : Informations personnelles --}}
                    <div x-show="currentStep === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" class="space-y-6">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-display font-bold text-primary mb-2" x-text="formData.applicant_type === 'parent' ? 'Informations du Parent' : 'Vos Informations'"></h3>
                            <p class="text-gray-600" x-text="formData.applicant_type === 'parent' ? 'Responsable légal' : 'Candidat'"></p>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-primary mb-2">Prénom <span class="text-red-500">*</span></label>
                                <input type="text" x-model="formData.first_name" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all" placeholder="Jean">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-primary mb-2">Nom <span class="text-red-500">*</span></label>
                                <input type="text" x-model="formData.last_name" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all" placeholder="Kouassi">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-primary mb-2">Email <span class="text-red-500">*</span></label>
                            <input type="email" x-model="formData.email" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all" placeholder="email@example.com">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-primary mb-2">Téléphone <span class="text-red-500">*</span></label>
                            <input type="tel" x-model="formData.phone" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all" placeholder="+229 01 55 99 04 98">
                        </div>

                        {{-- Champs enfant (si parent) --}}
                        <template x-if="formData.applicant_type === 'parent'">
                            <div class="space-y-6 pt-6 border-t border-gray-100">
                                <h4 class="font-display font-bold text-primary text-lg">Informations de l'Enfant</h4>

                                <div class="grid md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-bold text-primary mb-2">Prénom de l'enfant <span class="text-red-500">*</span></label>
                                        <input type="text" x-model="formData.child_first_name" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all" placeholder="Amina">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-primary mb-2">Nom de l'enfant <span class="text-red-500">*</span></label>
                                        <input type="text" x-model="formData.child_last_name" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all" placeholder="Dossou">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-primary mb-2">Date de naissance <span class="text-red-500">*</span></label>
                                    <input type="date" x-model="formData.child_birth_date" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all">
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-primary mb-2">Genre <span class="text-red-500">*</span></label>
                                    <div class="grid grid-cols-3 gap-4">
                                        <label class="relative flex items-center justify-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-accent transition-colors" :class="{ 'border-accent bg-accent/5': formData.child_gender === 'garcon' }">
                                            <input type="radio" name="child_gender" value="garcon" x-model="formData.child_gender" class="sr-only">
                                            <span class="font-semibold text-primary">Garçon</span>
                                        </label>
                                        <label class="relative flex items-center justify-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-accent transition-colors" :class="{ 'border-accent bg-accent/5': formData.child_gender === 'fille' }">
                                            <input type="radio" name="child_gender" value="fille" x-model="formData.child_gender" class="sr-only">
                                            <span class="font-semibold text-primary">Fille</span>
                                        </label>
                                        <label class="relative flex items-center justify-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-accent transition-colors" :class="{ 'border-accent bg-accent/5': formData.child_gender === 'autre' }">
                                            <input type="radio" name="child_gender" value="autre" x-model="formData.child_gender" class="sr-only">
                                            <span class="font-semibold text-primary">Autre</span>
                                        </label>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-primary mb-2">Relation avec l'enfant <span class="text-red-500">*</span></label>
                                    <select x-model="formData.parent_relationship" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all bg-white">
                                        <option value="">Sélectionnez...</option>
                                        <option value="pere">Père</option>
                                        <option value="mere">Mère</option>
                                        <option value="tuteur">Tuteur légal</option>
                                        <option value="autre">Autre</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-primary mb-2">Niveau scolaire de l'enfant</label>
                                    <select x-model="formData.child_school_level" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all bg-white">
                                        <option value="">Sélectionnez...</option>
                                        <option value="primaire">Primaire</option>
                                        <option value="college">Collège</option>
                                        <option value="lycee">Lycée</option>
                                    </select>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Étape 3 : Choix du programme --}}
                    <div x-show="currentStep === 3" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" class="space-y-6">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-display font-bold text-primary mb-2">Choix du Programme</h3>
                            <p class="text-gray-600">Sélectionnez la formation ou le camp souhaité</p>
                        </div>

                        {{-- DEBUG VISUEL TEMPORAIRE (à supprimer après validation) --}}
    <div class="mb-4 p-3 bg-blue-50 border border-blue-200 text-blue-700 text-xs rounded-lg text-center">
        Debug : {{ count($programs) }} programme(s) chargé(s) depuis la base de données.
    </div>

    <div class="space-y-3">
        @foreach($programs as $key => $program)
            <label class="relative flex items-start p-6 border-2 border-gray-200 rounded-2xl cursor-pointer hover:border-accent transition-all duration-300"
                   :class="{ 'border-accent bg-accent/5 shadow-lg': formData.program_id == '{{ $key }}' }">
                
                <input type="radio" name="program_id" value="{{ $key }}" x-model="formData.program_id" class="sr-only">

                <div class="flex-1">
                    <div class="flex items-center justify-between mb-2">
                        <h4 class="font-display font-bold text-primary text-lg">{{ $program['name'] }}</h4>
                        <span class="px-3 py-1 {{ $program['type'] === 'camp' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }} text-xs font-bold rounded-full">
                            {{ $program['age_range'] }}
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-sm text-gray-600 mb-3">
                        <div><span class="font-semibold">Durée:</span> {{ $program['duration'] }}</div>
                        <div><span class="font-semibold">Prix:</span> {{ $program['price'] }}</div>
                        <div class="col-span-2"><span class="font-semibold">Prochaine session:</span> {{ $program['next_session'] }}</div>
                    </div>
                </div>

                <div class="ml-4 mt-1">
                    <div class="w-6 h-6 rounded-full border-2 border-gray-300 flex items-center justify-center" :class="{ 'border-accent bg-accent': formData.program_id == '{{ $key }}' }">
                        <svg x-show="formData.program_id == '{{ $key }}'" class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </div>
            </label>
        @endforeach

        @if(count($programs) === 0)
            <div class="p-6 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-xl text-center">
                ⚠️ Aucun programme actif n'a été trouvé. Veuillez en créer un dans le back-office (UTC-ACADEMY > Formations).
            </div>
        @endif
    </div>

                        {{-- Niveau d'expérience --}}
                        <div class="pt-6 border-t border-gray-100">
                            <label class="block text-sm font-bold text-primary mb-4">Votre niveau d'expérience <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-3 gap-4">
                                <label class="relative flex items-center justify-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-accent transition-colors" :class="{ 'border-accent bg-accent/5': formData.experience_level === 'debutant' }">
                                    <input type="radio" name="experience_level" value="debutant" x-model="formData.experience_level" class="sr-only">
                                    <span class="font-semibold text-primary text-sm">Débutant</span>
                                </label>
                                <label class="relative flex items-center justify-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-accent transition-colors" :class="{ 'border-accent bg-accent/5': formData.experience_level === 'intermediaire' }">
                                    <input type="radio" name="experience_level" value="intermediaire" x-model="formData.experience_level" class="sr-only">
                                    <span class="font-semibold text-primary text-sm">Intermédiaire</span>
                                </label>
                                <label class="relative flex items-center justify-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-accent transition-colors" :class="{ 'border-accent bg-accent/5': formData.experience_level === 'avance' }">
                                    <input type="radio" name="experience_level" value="avance" x-model="formData.experience_level" class="sr-only">
                                    <span class="font-semibold text-primary text-sm">Avancé</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Étape 4 : Motivation & Confirmation --}}
                    <div x-show="currentStep === 4" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" class="space-y-6">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-display font-bold text-primary mb-2">Finalisation</h3>
                            <p class="text-gray-600">Dernières informations et consentement</p>
                        </div>

                        {{-- Récapitulatif --}}
                        <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                            <h4 class="font-display font-bold text-primary mb-4 text-lg">📋 Récapitulatif</h4>
                            <div class="space-y-3 text-sm">
                                <div class="grid grid-cols-2 gap-4 pb-3 border-b border-gray-200">
                                    <div>
                                        <span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Candidat</span>
                                        <span class="font-bold text-primary" x-text="formData.first_name + ' ' + formData.last_name"></span>
                                    </div>
                                    <div>
                                        <span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Contact</span>
                                        <span class="font-bold text-primary" x-text="formData.email"></span>
                                    </div>
                                </div>
                                <template x-if="formData.applicant_type === 'parent'">
                                    <div class="pb-3 border-b border-gray-200">
                                        <span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Enfant</span>
                                        <span class="font-bold text-primary" x-text="formData.child_first_name + ' ' + formData.child_last_name"></span>
                                    </div>
                                </template>
                                <div>
                                    <span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Programme choisi</span>
                                    <span class="font-bold text-accent-dark text-base" x-text="getProgramName(formData.program_id)"></span>
                                </div>
                            </div>
                        </div>

                        {{-- Motivation --}}
                        <div>
                            <label class="block text-sm font-bold text-primary mb-2">Votre motivation (optionnel)</label>
                            <textarea x-model="formData.motivation" rows="3" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all resize-none" placeholder="Pourquoi souhaitez-vous rejoindre ce programme ?"></textarea>
                        </div>

                        {{-- Comment nous avez-vous connu --}}
                        <div>
                            <label class="block text-sm font-bold text-primary mb-2">Comment avez-vous entendu parler de nous ?</label>
                            <select x-model="formData.how_did_you_hear" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all bg-white">
                                <option value="">Sélectionnez...</option>
                                <option value="facebook">Facebook</option>
                                <option value="instagram">Instagram</option>
                                <option value="whatsapp">WhatsApp</option>
                                <option value="ami">Ami/Famille</option>
                                <option value="google">Google</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>

                        {{-- Champs santé (si parent) --}}
                        <template x-if="formData.applicant_type === 'parent'">
                            <div class="space-y-4 pt-4 border-t border-gray-100">
                                <div>
                                    <label class="block text-sm font-bold text-primary mb-2">Allergies ou restrictions alimentaires</label>
                                    <textarea x-model="formData.allergies" rows="2" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all resize-none" placeholder="Ex: Allergie aux arachides..."></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-primary mb-2">Notes médicales importantes</label>
                                    <textarea x-model="formData.medical_notes" rows="2" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all resize-none" placeholder="Ex: Traitement en cours..."></textarea>
                                </div>
                            </div>
                        </template>

                        {{-- Consentements --}}
                        <div class="space-y-4 pt-4">
                            <label class="flex items-start space-x-3 cursor-pointer group">
                                <input type="checkbox" x-model="formData.accept_cgu" class="w-5 h-5 rounded border-gray-300 text-accent focus:ring-accent focus:ring-offset-0 mt-0.5">
                                <span class="text-sm text-gray-700 group-hover:text-primary transition-colors">
                                    J'accepte les <a href="{{ route('conditions') }}" class="text-accent font-bold hover:underline">conditions générales</a> et le règlement intérieur. <span class="text-red-500">*</span>
                                </span>
                            </label>

                            <label class="flex items-start space-x-3 cursor-pointer group">
                                <input type="checkbox" x-model="formData.accept_privacy" class="w-5 h-5 rounded border-gray-300 text-accent focus:ring-accent focus:ring-offset-0 mt-0.5">
                                <span class="text-sm text-gray-700 group-hover:text-primary transition-colors">
                                    J'autorise le traitement des données personnelles conformément à la <a href="{{ route('confidentialite') }}" class="text-accent font-bold hover:underline">politique de confidentialité</a>. <span class="text-red-500">*</span>
                                </span>
                            </label>

                            <template x-if="formData.applicant_type === 'parent'">
                                <label class="flex items-start space-x-3 cursor-pointer group">
                                    <input type="checkbox" x-model="formData.accept_medical" class="w-5 h-5 rounded border-gray-300 text-accent focus:ring-accent focus:ring-offset-0 mt-0.5">
                                    <span class="text-sm text-gray-700 group-hover:text-primary transition-colors">
                                        Je certifie l'exactitude des informations médicales et j'autorise le personnel à intervenir en cas d'urgence. <span class="text-red-500">*</span>
                                    </span>
                                </label>
                            </template>
                        </div>
                    </div>

                 {{-- Navigation --}}
<div class="flex items-center justify-between pt-8 border-t border-gray-100 mt-8">
    {{-- Bouton Précédent --}}
    <button
        type="button"
        x-show="currentStep > 1"
        @click="previousStep()"
        class="flex items-center space-x-2 px-6 py-3 rounded-xl font-bold text-gray-600 hover:bg-gray-100 transition-all duration-300"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        <span>Précédent</span>
    </button>
    <div x-show="currentStep === 1"></div>

    {{-- Bouton Suivant --}}
    <button
        type="button"
        x-show="currentStep < 4"
        @click="nextStep()"
        class="bg-primary text-white px-8 py-3 rounded-xl font-bold hover:bg-primary-dark hover:shadow-lg transition-all duration-300 flex items-center space-x-2"
    >
        <span>Suivant</span>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
    </button>

    {{-- Bouton Soumettre (seul bouton qui doit soumettre) --}}
    <button
        type="submit"
        x-show="currentStep === 4"
        :disabled="!canSubmit"
        class="bg-accent text-primary px-8 py-3 rounded-xl font-bold hover:bg-accent-dark hover:shadow-glow transition-all duration-300 flex items-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed"
    >
        <span>Soumettre la candidature</span>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
    </button>
</div>
                </form>
            </div>
        </div>
    </section>

    <script>
        function registrationForm() {
            return {
                currentStep: 1,
                steps: [
                    { label: 'Candidat' },
                    { label: 'Informations' },
                    { label: 'Programme' },
                    { label: 'Confirmation' }
                ],
                formData: {
                    applicant_type: '',
                    first_name: '',
                    last_name: '',
                    email: '',
                    phone: '',
                    child_first_name: '',
                    child_last_name: '',
                    child_birth_date: '',
                    child_gender: '',
                    child_school_level: '',
                    parent_relationship: '',
                    program_id: '',
                    preferred_schedule: '',
                    experience_level: '',
                    motivation: '',
                    how_did_you_hear: '',
                    allergies: '',
                    medical_notes: '',
                    accept_cgu: false,
                    accept_privacy: false,
                    accept_medical: false,
                },

                get canSubmit() {
                    return this.formData.accept_cgu && this.formData.accept_privacy &&
                           (this.formData.applicant_type !== 'parent' || this.formData.accept_medical);
                },

                init() {
                    const saved = localStorage.getItem('registrationForm');
                    if (saved) {
                        this.formData = { ...this.formData, ...JSON.parse(saved) };
                    }

                    this.$watch('formData', (value) => {
                        localStorage.setItem('registrationForm', JSON.stringify(value));
                    }, { deep: true });
                },

                nextStep() {
                    if (this.currentStep < 4) {
                        this.currentStep++;
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                },

                previousStep() {
                    if (this.currentStep > 1) {
                        this.currentStep--;
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                },

                submitForm() {
                    if (this.canSubmit) {
                        document.getElementById('registrationForm').submit();
                    }
                },

                getProgramName(id) {
                    const programs = @json($programs);
                    return programs[id]?.name || 'Non sélectionné';
                }
            }
        }
    </script>
@endsection
