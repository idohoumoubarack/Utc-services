@extends('layouts.shine')

@section('shine-content')
    @include('components.shine-apply-hero')

    <section class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-start" data-aos="fade-down">
                    <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- ✅ AFFICHAGE DES ERREURS DE VALIDATION --}}
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl" data-aos="fade-down">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <div class="flex-grow">
                            <p class="font-bold mb-2">Veuillez corriger les erreurs suivantes :</p>
                            <ul class="list-disc list-inside space-y-1 text-sm">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8 md:p-12"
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
                
                @include('components.shine-apply-stepper')

                {{-- ✅ CORRECTION : Suppression du @submit.prevent défectueux --}}
                <form action="{{ route('shine.apply.store') }}" method="POST" enctype="multipart/form-data" class="mt-8">
                    @csrf
                    
                    @include('components.shine-apply-step-founder')
                    @include('components.shine-apply-step-project')
                    @include('components.shine-apply-step-stage')
                    @include('components.shine-apply-step-upload')
                    
                    @include('components.shine-apply-nav')
                </form>
            </div>
        </div>
    </section>
@endsection