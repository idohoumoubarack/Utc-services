@extends('layouts.academy')

@section('academy-content')
    {{-- Hero --}}
    <section class="bg-background pt-32 pb-12 lg:pt-40 lg:pb-16 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-academy-accent/5 rounded-full blur-[120px] -mr-32 -mt-32 pointer-events-none"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10" data-aos="fade-up">
            <span class="inline-block py-1.5 px-4 rounded-full bg-academy-accent/10 text-academy-primary text-xs font-bold uppercase tracking-wider mb-4 border border-academy-accent/20">
                Candidature
            </span>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-display font-extrabold text-academy-primary leading-[1.1] mb-4 tracking-tight">
                Réservez votre place
            </h1>
            <p class="text-lg text-text-muted font-sans max-w-2xl mx-auto leading-relaxed">
                Formations professionnelles, camps de vacances ou programmes jeunes. Remplissez ce formulaire pour postuler en quelques étapes simples.
            </p>
        </div>
    </section>

    {{-- Formulaire Multi-étapes --}}
    <section class="py-12 bg-surface min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-background rounded-3xl shadow-xl shadow-academy-primary/5 border border-border p-8 md:p-12"
                 x-data="registrationForm()"
                 x-init="init()">

                {{-- Stepper --}}
                <div class="mb-12">
                    <div class="flex items-center justify-between max-w-2xl mx-auto">
                        <template x-for="(step, index) in steps" :key="index">
                            <div class="flex items-center flex-1">
                                <div class="relative flex flex-col items-center flex-1">
                                    <div
                                        class="w-10 h-10 rounded-full flex items-center justify-center font-display font-bold text-sm transition-all duration-500 border-2"
                                        :class="{
                                            'bg-academy-accent border-academy-accent text-academy-primary scale-110 shadow-[0_0_15px_rgba(252,215,11,0.3)]': currentStep === index + 1,
                                            'bg-academy-primary border-academy-primary text-white': currentStep > index + 1,
                                            'bg-surface border-border text-text-muted': currentStep < index + 1
                                        }"
                                    >
                                        <template x-if="currentStep > index + 1">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </template>
                                        <template x-if="currentStep <= index + 1">
                                            <span x-text="index + 1"></span>
                                        </template>
                                    </div>
                                    <span class="absolute -bottom-8 text-xs font-semibold whitespace-nowrap transition-colors duration-300"
                                          :class="{ 'text-academy-primary': currentStep >= index + 1, 'text-text-muted': currentStep < index + 1 }"
                                          x-text="step.label">
                                    </span>
                                </div>
                                <div x-show="index < steps.length - 1" 
                                     class="flex-1 h-0.5 mx-2 rounded-full transition-all duration-500"
                                     :class="{ 'bg-academy-primary': currentStep > index + 1, 'bg-border': currentStep <= index + 1 }">
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Message de succès --}}
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl flex items-start shadow-sm" role="alert">
                        <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('academy.passerelle.store') }}" method="POST" id="registrationForm" @submit.prevent="submitForm()">
                    @csrf

                    {{-- ✅ CHAMPS CACHÉS POUR LA SOUMISSION (Garantit que tout le formData est envoyé à Laravel) --}}
                    <template x-for="(value, key) in formData" :key="key">
                        <input type="hidden" :name="key" :value="value">
                    </template>

                    {{-- Erreurs de validation --}}
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl" role="alert">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    <h4 class="font-bold mb-2 text-red-700">Veuillez corriger les erreurs suivantes :</h4>
                                    <ul class="list-disc list-inside text-sm space-y-1 text-red-700">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Étape 1 : Type de candidat --}}
                    <div x-show="currentStep === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-display font-bold text-academy-primary mb-2 tracking-tight">Qui postule ?</h3>
                            <p class="text-text-muted font-sans">Sélectionnez votre situation</p>
                        </div>

                        <div class="space-y-4">
                            <label for="type_self" class="relative flex items-start p-6 bg-surface border-2 border-border rounded-2xl cursor-pointer hover:border-academy-accent/50 hover:shadow-md transition-all duration-300 group"
                                   :class="{ 'border-academy-accent bg-academy-accent/5 shadow-md': formData.applicant_type === 'self' }">
                                <input type="radio" id="type_self" name="applicant_type" value="self" x-model="formData.applicant_type" class="sr-only">
                                <div class="flex-1">
                                    <h4 class="font-display font-bold text-academy-primary text-lg mb-1 group-hover:text-academy-accent transition-colors">Je postule pour moi-même</h4>
                                    <p class="text-sm text-text-muted font-sans">Formations professionnelles (16 ans et plus)</p>
                                </div>
                                <div class="ml-4 mt-1">
                                    <div class="w-6 h-6 rounded-full border-2 border-border flex items-center justify-center transition-colors" :class="{ 'border-academy-accent bg-academy-accent': formData.applicant_type === 'self' }">
                                        <svg x-show="formData.applicant_type === 'self'" class="w-4 h-4 text-academy-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                </div>
                            </label>

                            <label for="type_parent" class="relative flex items-start p-6 bg-surface border-2 border-border rounded-2xl cursor-pointer hover:border-academy-accent/50 hover:shadow-md transition-all duration-300 group"
                                   :class="{ 'border-academy-accent bg-academy-accent/5 shadow-md': formData.applicant_type === 'parent' }">
                                <input type="radio" id="type_parent" name="applicant_type" value="parent" x-model="formData.applicant_type" class="sr-only">
                                <div class="flex-1">
                                    <h4 class="font-display font-bold text-academy-primary text-lg mb-1 group-hover:text-academy-accent transition-colors">Je postule pour mon enfant</h4>
                                    <p class="text-sm text-text-muted font-sans">Programmes jeunes (8-16 ans) et camps de vacances</p>
                                </div>
                                <div class="ml-4 mt-1">
                                    <div class="w-6 h-6 rounded-full border-2 border-border flex items-center justify-center transition-colors" :class="{ 'border-academy-accent bg-academy-accent': formData.applicant_type === 'parent' }">
                                        <svg x-show="formData.applicant_type === 'parent'" class="w-4 h-4 text-academy-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                            <h3 class="text-2xl font-display font-bold text-academy-primary mb-2 tracking-tight" x-text="formData.applicant_type === 'parent' ? 'Informations du Parent' : 'Vos Informations'"></h3>
                            <p class="text-text-muted font-sans" x-text="formData.applicant_type === 'parent' ? 'Responsable légal' : 'Candidat'"></p>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-academy-primary mb-2">Prénom <span class="text-red-500">*</span></label>
                                <input type="text" name="first_name" x-model="formData.first_name" required class="w-full px-4 py-3 rounded-xl bg-surface border border-border focus:border-academy-accent focus:ring-2 focus:ring-academy-accent/20 outline-none transition-all text-text placeholder-text-muted/60" placeholder="Jean">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-academy-primary mb-2">Nom <span class="text-red-500">*</span></label>
                                <input type="text" name="last_name" x-model="formData.last_name" required class="w-full px-4 py-3 rounded-xl bg-surface border border-border focus:border-academy-accent focus:ring-2 focus:ring-academy-accent/20 outline-none transition-all text-text placeholder-text-muted/60" placeholder="Kouassi">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-academy-primary mb-2">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" x-model="formData.email" required class="w-full px-4 py-3 rounded-xl bg-surface border border-border focus:border-academy-accent focus:ring-2 focus:ring-academy-accent/20 outline-none transition-all text-text placeholder-text-muted/60" placeholder="email@example.com">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-academy-primary mb-2">Téléphone <span class="text-red-500">*</span></label>
                            <input type="tel" name="phone" x-model="formData.phone" required class="w-full px-4 py-3 rounded-xl bg-surface border border-border focus:border-academy-accent focus:ring-2 focus:ring-academy-accent/20 outline-none transition-all text-text placeholder-text-muted/60" placeholder="+229 01 55 99 04 98">
                        </div>

                        {{-- Champs enfant (si parent) --}}
                        <template x-if="formData.applicant_type === 'parent'">
                            <div class="space-y-6 pt-6 border-t border-border">
                                <h4 class="font-display font-bold text-academy-primary text-lg tracking-tight">Informations de l'Enfant</h4>

                                <div class="grid md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-bold text-academy-primary mb-2">Prénom de l'enfant <span class="text-red-500">*</span></label>
                                        <input type="text" name="child_first_name" x-model="formData.child_first_name" required class="w-full px-4 py-3 rounded-xl bg-surface border border-border focus:border-academy-accent focus:ring-2 focus:ring-academy-accent/20 outline-none transition-all text-text placeholder-text-muted/60" placeholder="Amina">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-academy-primary mb-2">Nom de l'enfant <span class="text-red-500">*</span></label>
                                        <input type="text" name="child_last_name" x-model="formData.child_last_name" required class="w-full px-4 py-3 rounded-xl bg-surface border border-border focus:border-academy-accent focus:ring-2 focus:ring-academy-accent/20 outline-none transition-all text-text placeholder-text-muted/60" placeholder="Dossou">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-academy-primary mb-2">Date de naissance <span class="text-red-500">*</span></label>
                                    <input type="date" name="child_birth_date" x-model="formData.child_birth_date" required class="w-full px-4 py-3 rounded-xl bg-surface border border-border focus:border-academy-accent focus:ring-2 focus:ring-academy-accent/20 outline-none transition-all text-text">
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-academy-primary mb-2">Genre <span class="text-red-500">*</span></label>
                                    <div class="grid grid-cols-3 gap-4">
                                        <label for="gender_garcon" class="relative flex flex-col items-center justify-center p-4 bg-surface border-2 border-border rounded-xl cursor-pointer hover:border-academy-accent/50 transition-all duration-200 group" 
                                               :class="{ 'border-academy-accent bg-academy-accent/10 ring-1 ring-academy-accent/20': formData.child_gender === 'garcon' }">
                                            <input type="radio" id="gender_garcon" name="child_gender" value="garcon" x-model="formData.child_gender" required class="sr-only">
                                            <span class="w-5 h-5 rounded-full border-2 border-border mb-2 group-hover:border-academy-accent transition-colors duration-200"
                                                  :class="{ 'border-academy-accent bg-academy-accent': formData.child_gender === 'garcon' }">
                                                <span class="block w-2.5 h-2.5 rounded-full bg-white m-0.5" x-show="formData.child_gender === 'garcon'" x-transition.scale></span>
                                            </span>
                                            <span class="font-semibold text-academy-primary text-sm">Garçon</span>
                                        </label>

                                        <label for="gender_fille" class="relative flex flex-col items-center justify-center p-4 bg-surface border-2 border-border rounded-xl cursor-pointer hover:border-academy-accent/50 transition-all duration-200 group" 
                                               :class="{ 'border-academy-accent bg-academy-accent/10 ring-1 ring-academy-accent/20': formData.child_gender === 'fille' }">
                                            <input type="radio" id="gender_fille" name="child_gender" value="fille" x-model="formData.child_gender" required class="sr-only">
                                            <span class="w-5 h-5 rounded-full border-2 border-border mb-2 group-hover:border-academy-accent transition-colors duration-200"
                                                  :class="{ 'border-academy-accent bg-academy-accent': formData.child_gender === 'fille' }">
                                                <span class="block w-2.5 h-2.5 rounded-full bg-white m-0.5" x-show="formData.child_gender === 'fille'" x-transition.scale></span>
                                            </span>
                                            <span class="font-semibold text-academy-primary text-sm">Fille</span>
                                        </label>

                                        <label for="gender_autre" class="relative flex flex-col items-center justify-center p-4 bg-surface border-2 border-border rounded-xl cursor-pointer hover:border-academy-accent/50 transition-all duration-200 group" 
                                               :class="{ 'border-academy-accent bg-academy-accent/10 ring-1 ring-academy-accent/20': formData.child_gender === 'autre' }">
                                            <input type="radio" id="gender_autre" name="child_gender" value="autre" x-model="formData.child_gender" required class="sr-only">
                                            <span class="w-5 h-5 rounded-full border-2 border-border mb-2 group-hover:border-academy-accent transition-colors duration-200"
                                                  :class="{ 'border-academy-accent bg-academy-accent': formData.child_gender === 'autre' }">
                                                <span class="block w-2.5 h-2.5 rounded-full bg-white m-0.5" x-show="formData.child_gender === 'autre'" x-transition.scale></span>
                                            </span>
                                            <span class="font-semibold text-academy-primary text-sm">Autre</span>
                                        </label>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-academy-primary mb-2">Relation avec l'enfant <span class="text-red-500">*</span></label>
                                    <select name="parent_relationship" x-model="formData.parent_relationship" required class="w-full px-4 py-3 rounded-xl bg-surface border border-border focus:border-academy-accent focus:ring-2 focus:ring-academy-accent/20 outline-none transition-all text-text">
                                        <option value="">Sélectionnez...</option>
                                        <option value="pere">Père</option>
                                        <option value="mere">Mère</option>
                                        <option value="tuteur">Tuteur légal</option>
                                        <option value="autre">Autre</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-academy-primary mb-2">Niveau scolaire de l'enfant</label>
                                    <select name="child_school_level" x-model="formData.child_school_level" class="w-full px-4 py-3 rounded-xl bg-surface border border-border focus:border-academy-accent focus:ring-2 focus:ring-academy-accent/20 outline-none transition-all text-text">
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
                            <h3 class="text-2xl font-display font-bold text-academy-primary mb-2 tracking-tight">Choix du Programme</h3>
                            <p class="text-text-muted font-sans">Sélectionnez la formation ou le camp souhaité</p>
                        </div>

                        <div class="space-y-3">
                            @foreach($programs as $key => $program)
                                <label for="prog_{{ $key }}" class="relative flex items-start p-6 bg-surface border-2 border-border rounded-2xl cursor-pointer hover:border-academy-accent/50 hover:shadow-md transition-all duration-300 group"
                                       :class="{ 'border-academy-accent bg-academy-accent/5 shadow-md': formData.program_id == '{{ $key }}' }">
                                    
                                    <input type="radio" id="prog_{{ $key }}" name="program_id" value="{{ $key }}" x-model="formData.program_id" required class="sr-only">

                                    <div class="flex-1">
                                        <div class="flex items-center justify-between mb-2">
                                            <h4 class="font-display font-bold text-academy-primary text-lg group-hover:text-academy-accent transition-colors">{{ $program['name'] }}</h4>
                                            <span class="px-3 py-1 {{ $program['type'] === 'camp' ? 'bg-green-100 text-green-800' : 'bg-academy-accent/10 text-academy-primary' }} text-xs font-bold rounded-full border {{ $program['type'] === 'camp' ? 'border-green-200' : 'border-academy-accent/20' }}">
                                                {{ $program['age_range'] }}
                                            </span>
                                        </div>
                                        <div class="grid grid-cols-2 gap-y-2 gap-x-4 text-sm text-text-muted font-sans mb-3">
                                            <div><span class="font-semibold text-academy-primary">Durée:</span> {{ $program['duration'] }}</div>
                                            <div><span class="font-semibold text-academy-primary">Prix:</span> {{ $program['price'] }}</div>
                                            <div class="col-span-2"><span class="font-semibold text-academy-primary">Prochaine session:</span> {{ $program['next_session'] }}</div>
                                        </div>
                                    </div>

                                    <div class="ml-4 mt-1">
                                        <div class="w-6 h-6 rounded-full border-2 border-border flex items-center justify-center transition-colors" :class="{ 'border-academy-accent bg-academy-accent': formData.program_id == '{{ $key }}' }">
                                            <svg x-show="formData.program_id == '{{ $key }}'" class="w-4 h-4 text-academy-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </div>
                                    </div>
                                </label>
                            @endforeach

                            @if(count($programs) === 0)
                                <div class="p-6 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-xl text-center">
                                    ⚠️ Aucun programme actif n'a été trouvé. Veuillez en créer un dans le back-office.
                                </div>
                            @endif
                        </div>

                        {{-- Niveau d'expérience --}}
                        <div class="pt-6 border-t border-border">
                            <label class="block text-sm font-bold text-academy-primary mb-4">Votre niveau d'expérience <span class="text-red-500">*</span></label>
                            <div class="grid grid-cols-3 gap-4">
                                <label for="exp_debutant" class="relative flex flex-col items-center justify-center p-4 bg-surface border-2 border-border rounded-xl cursor-pointer hover:border-academy-accent/50 transition-all duration-200 group" 
                                       :class="{ 'border-academy-accent bg-academy-accent/10 ring-1 ring-academy-accent/20': formData.experience_level === 'debutant' }">
                                    <input type="radio" id="exp_debutant" name="experience_level" value="debutant" x-model="formData.experience_level" required class="sr-only">
                                    <span class="w-5 h-5 rounded-full border-2 border-border mb-2 group-hover:border-academy-accent transition-colors duration-200"
                                          :class="{ 'border-academy-accent bg-academy-accent': formData.experience_level === 'debutant' }">
                                        <span class="block w-2.5 h-2.5 rounded-full bg-white m-0.5" x-show="formData.experience_level === 'debutant'" x-transition.scale></span>
                                    </span>
                                    <span class="font-semibold text-academy-primary text-sm">Débutant</span>
                                </label>

                                <label for="exp_intermediaire" class="relative flex flex-col items-center justify-center p-4 bg-surface border-2 border-border rounded-xl cursor-pointer hover:border-academy-accent/50 transition-all duration-200 group" 
                                       :class="{ 'border-academy-accent bg-academy-accent/10 ring-1 ring-academy-accent/20': formData.experience_level === 'intermediaire' }">
                                    <input type="radio" id="exp_intermediaire" name="experience_level" value="intermediaire" x-model="formData.experience_level" required class="sr-only">
                                    <span class="w-5 h-5 rounded-full border-2 border-border mb-2 group-hover:border-academy-accent transition-colors duration-200"
                                          :class="{ 'border-academy-accent bg-academy-accent': formData.experience_level === 'intermediaire' }">
                                        <span class="block w-2.5 h-2.5 rounded-full bg-white m-0.5" x-show="formData.experience_level === 'intermediaire'" x-transition.scale></span>
                                    </span>
                                    <span class="font-semibold text-academy-primary text-sm">Intermédiaire</span>
                                </label>

                                <label for="exp_avance" class="relative flex flex-col items-center justify-center p-4 bg-surface border-2 border-border rounded-xl cursor-pointer hover:border-academy-accent/50 transition-all duration-200 group" 
                                       :class="{ 'border-academy-accent bg-academy-accent/10 ring-1 ring-academy-accent/20': formData.experience_level === 'avance' }">
                                    <input type="radio" id="exp_avance" name="experience_level" value="avance" x-model="formData.experience_level" required class="sr-only">
                                    <span class="w-5 h-5 rounded-full border-2 border-border mb-2 group-hover:border-academy-accent transition-colors duration-200"
                                          :class="{ 'border-academy-accent bg-academy-accent': formData.experience_level === 'avance' }">
                                        <span class="block w-2.5 h-2.5 rounded-full bg-white m-0.5" x-show="formData.experience_level === 'avance'" x-transition.scale></span>
                                    </span>
                                    <span class="font-semibold text-academy-primary text-sm">Avancé</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Étape 4 : Motivation & Confirmation --}}
                    <div x-show="currentStep === 4" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" class="space-y-6">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-display font-bold text-academy-primary mb-2 tracking-tight">Finalisation</h3>
                            <p class="text-text-muted font-sans">Dernières informations et consentement</p>
                        </div>

                        {{-- Récapitulatif --}}
                        <div class="bg-surface rounded-2xl p-6 border border-border">
                            <h4 class="font-display font-bold text-academy-primary mb-4 text-lg flex items-center">
                                <svg class="w-5 h-5 mr-2 text-academy-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                Récapitulatif
                            </h4>
                            <div class="space-y-4 text-sm">
                                <div class="grid grid-cols-2 gap-4 pb-4 border-b border-border">
                                    <div>
                                        <span class="text-text-muted block text-xs uppercase tracking-wider mb-1 font-semibold">Candidat</span>
                                        <span class="font-bold text-academy-primary text-base" x-text="formData.first_name + ' ' + formData.last_name"></span>
                                    </div>
                                    <div>
                                        <span class="text-text-muted block text-xs uppercase tracking-wider mb-1 font-semibold">Contact</span>
                                        <span class="font-bold text-academy-primary text-base" x-text="formData.email"></span>
                                    </div>
                                </div>
                                <template x-if="formData.applicant_type === 'parent'">
                                    <div class="pb-4 border-b border-border">
                                        <span class="text-text-muted block text-xs uppercase tracking-wider mb-1 font-semibold">Enfant</span>
                                        <span class="font-bold text-academy-primary text-base" x-text="formData.child_first_name + ' ' + formData.child_last_name"></span>
                                    </div>
                                </template>
                                <div>
                                    <span class="text-text-muted block text-xs uppercase tracking-wider mb-1 font-semibold">Programme choisi</span>
                                    <span class="font-bold text-academy-accent text-base" x-text="getProgramName(formData.program_id)"></span>
                                </div>
                            </div>
                        </div>

                        {{-- Motivation --}}
                        <div>
                            <label class="block text-sm font-bold text-academy-primary mb-2">Votre motivation (optionnel)</label>
                            <textarea name="motivation" x-model="formData.motivation" rows="3" class="w-full px-4 py-3 rounded-xl bg-surface border border-border focus:border-academy-accent focus:ring-2 focus:ring-academy-accent/20 outline-none transition-all resize-none text-text placeholder-text-muted/60" placeholder="Pourquoi souhaitez-vous rejoindre ce programme ?"></textarea>
                        </div>

                        {{-- Comment nous avez-vous connu --}}
                        <div>
                            <label class="block text-sm font-bold text-academy-primary mb-2">Comment avez-vous entendu parler de nous ?</label>
                            <select name="how_did_you_hear" x-model="formData.how_did_you_hear" class="w-full px-4 py-3 rounded-xl bg-surface border border-border focus:border-academy-accent focus:ring-2 focus:ring-academy-accent/20 outline-none transition-all text-text">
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
                            <div class="space-y-4 pt-4 border-t border-border">
                                <div>
                                    <label class="block text-sm font-bold text-academy-primary mb-2">Allergies ou restrictions alimentaires</label>
                                    <textarea name="allergies" x-model="formData.allergies" rows="2" class="w-full px-4 py-3 rounded-xl bg-surface border border-border focus:border-academy-accent focus:ring-2 focus:ring-academy-accent/20 outline-none transition-all resize-none text-text placeholder-text-muted/60" placeholder="Ex: Allergie aux arachides..."></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-academy-primary mb-2">Notes médicales importantes</label>
                                    <textarea name="medical_notes" x-model="formData.medical_notes" rows="2" class="w-full px-4 py-3 rounded-xl bg-surface border border-border focus:border-academy-accent focus:ring-2 focus:ring-academy-accent/20 outline-none transition-all resize-none text-text placeholder-text-muted/60" placeholder="Ex: Traitement en cours..."></textarea>
                                </div>
                            </div>
                        </template>

                        {{-- Consentements --}}
                        <div class="space-y-4 pt-4">
                            <label class="flex items-start space-x-3 cursor-pointer group">
                                <input type="checkbox" name="accept_cgu" x-model="formData.accept_cgu" required class="w-5 h-5 rounded border-border text-academy-accent focus:ring-academy-accent focus:ring-offset-0 mt-0.5 transition-colors">
                                <span class="text-sm text-text-muted group-hover:text-academy-primary transition-colors leading-relaxed">
                                    J'accepte les <a href="{{ route('conditions') }}" class="text-academy-accent font-bold hover:underline">conditions générales</a> et le règlement intérieur. <span class="text-red-500">*</span>
                                </span>
                            </label>

                            <label class="flex items-start space-x-3 cursor-pointer group">
                                <input type="checkbox" name="accept_privacy" x-model="formData.accept_privacy" required class="w-5 h-5 rounded border-border text-academy-accent focus:ring-academy-accent focus:ring-offset-0 mt-0.5 transition-colors">
                                <span class="text-sm text-text-muted group-hover:text-academy-primary transition-colors leading-relaxed">
                                    J'autorise le traitement des données personnelles conformément à la <a href="{{ route('confidentialite') }}" class="text-academy-accent font-bold hover:underline">politique de confidentialité</a>. <span class="text-red-500">*</span>
                                </span>
                            </label>

                            <template x-if="formData.applicant_type === 'parent'">
                                <label class="flex items-start space-x-3 cursor-pointer group">
                                    <input type="checkbox" name="accept_medical" x-model="formData.accept_medical" required class="w-5 h-5 rounded border-border text-academy-accent focus:ring-academy-accent focus:ring-offset-0 mt-0.5 transition-colors">
                                    <span class="text-sm text-text-muted group-hover:text-academy-primary transition-colors leading-relaxed">
                                        Je certifie l'exactitude des informations médicales et j'autorise le personnel à intervenir en cas d'urgence. <span class="text-red-500">*</span>
                                    </span>
                                </label>
                            </template>
                        </div>
                    </div>

                    {{-- Navigation --}}
                    <div class="flex items-center justify-between pt-8 border-t border-border mt-8">
                        <button type="button" x-show="currentStep > 1" @click="previousStep()" class="flex items-center space-x-2 px-6 py-3 rounded-xl font-display font-bold text-text-muted hover:bg-surface hover:text-academy-primary border border-transparent hover:border-border transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            <span>Précédent</span>
                        </button>
                        <div x-show="currentStep === 1"></div>

                        <button type="button" x-show="currentStep < 4" @click="nextStep()" class="bg-academy-primary text-white px-8 py-3 rounded-xl font-display font-bold hover:bg-academy-primary-dark hover:shadow-lg hover:shadow-academy-primary/20 transition-all duration-300 flex items-center space-x-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-background">
                            <span>Suivant</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>

                        <button type="submit" x-show="currentStep === 4" :disabled="!canSubmit" class="bg-academy-accent text-academy-primary px-8 py-3 rounded-xl font-display font-bold hover:bg-academy-accent-dark hover:shadow-[0_0_20px_rgba(252,215,11,0.4)] transition-all duration-300 flex items-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed focus:outline-none focus-visible:ring-2 focus-visible:ring-academy-accent focus-visible:ring-offset-2 focus-visible:ring-offset-background">
                            <span>Soumettre la candidature</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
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