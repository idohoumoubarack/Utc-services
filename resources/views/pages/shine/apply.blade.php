@extends('layouts.shine')

@section('shine-content')
    @include('components.shine-apply-hero')

    <section class="py-12 bg-[#F8FAFC] min-h-screen relative overflow-hidden">
        <!-- Glow d'ambiance subtil en arrière-plan -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#FE961C]/5 rounded-full blur-[120px] -mr-32 -mt-32 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-[#004A7A]/5 rounded-full blur-[100px] -ml-20 -mb-20 pointer-events-none"></div>

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            {{-- Alertes de succès (couleurs sémantiques harmonisées) --}}
            @if(session('success'))
                <div class="mb-6 p-5 bg-emerald-50 border-2 border-emerald-200 text-emerald-800 rounded-2xl flex items-start shadow-sm" data-aos="fade-down">
                    <div class="flex-shrink-0 w-10 h-10 bg-emerald-500 rounded-full flex items-center justify-center mr-4">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="flex-grow">
                        <p class="font-display font-bold text-lg mb-1">Succès !</p>
                        <span class="text-emerald-700">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            {{-- Alertes d'erreurs de validation --}}
            @if($errors->any())
                <div class="mb-6 p-5 bg-red-50 border-2 border-red-200 text-red-800 rounded-2xl shadow-sm" data-aos="fade-down">
                    <div class="flex items-start">
                        <div class="flex-shrink-0 w-10 h-10 bg-red-500 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div class="flex-grow">
                            <p class="font-display font-bold text-lg mb-2">Veuillez corriger les erreurs suivantes :</p>
                            <ul class="list-disc list-inside space-y-1 text-sm text-red-700">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Carte principale du formulaire --}}
            <div class="bg-white rounded-3xl shadow-xl shadow-[#004A7A]/5 border border-[#004A7A]/10 p-8 md:p-12 relative overflow-hidden"
                 x-data="{
                    step: 1,
                    isDragging: false,
                    isSubmitting: false,
                    formData: {
                        founder_name: '', founder_email: '', founder_phone: '', status: '', team_size: '',
                        project_name: '', sector: '', problem: '', solution: '',
                        stage: '', traction: '', needs: [],
                        pitch_deck: null, accept_terms: false
                    },
                    handleFileUpload(e) { this.formData.pitch_deck = e.target.files[0]; this.syncFileToRealInput(); },
                    handleFileDrop(e) { this.formData.pitch_deck = e.dataTransfer.files[0]; this.syncFileToRealInput(); },
                    removeFile() { this.formData.pitch_deck = null; this.$refs.realFileInput.value = ''; },
                    syncFileToRealInput() { 
                        if(this.formData.pitch_deck) {
                            const dt = new DataTransfer();
                            dt.items.add(this.formData.pitch_deck);
                            this.$refs.realFileInput.files = dt.files;
                        }
                    },
                    formatFileSize(bytes) {
                        if (bytes === 0) return '0 Bytes';
                        const k = 1024;
                        const sizes = ['Bytes', 'KB', 'MB'];
                        const i = Math.floor(Math.log(bytes) / Math.log(k));
                        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
                    }
                 }">
                
                {{-- Bandeau décoratif subtil en haut --}}
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-[#004A7A] via-[#FE961C] to-[#004A7A]"></div>
                
                @include('components.shine-apply-stepper')

                <form action="{{ route('shine.apply.store') }}" method="POST" enctype="multipart/form-data" class="mt-8">
                    @csrf
                    
                    @include('components.shine-apply-step-founder')
                    @include('components.shine-apply-step-project')
                    @include('components.shine-apply-step-stage')
                    @include('components.shine-apply-step-upload')
                    
                    @include('components.shine-apply-nav')
                </form>
            </div>

            {{-- Note de réassurance en bas --}}
            <div class="mt-8 text-center">
                <p class="text-sm text-[#004A7A]/60 font-sans flex items-center justify-center">
                    <svg class="w-4 h-4 mr-2 text-[#FE961C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Vos données sont sécurisées et confidentielles
                </p>
            </div>
        </div>
    </section>
@endsection