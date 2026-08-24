@props(['success' => session('success')])

<section id="audit-form" class="py-24 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-accent font-bold text-sm uppercase tracking-widest">Demande d'Audit Gratuit</span>
            <h2 class="text-3xl md:text-4xl font-display font-extrabold text-primary mt-4 mb-4">
                Discutons de votre projet
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Remplissez ce formulaire pour recevoir une première analyse gratuite de vos besoins numériques.
            </p>
        </div>

        @if($success)
            <div class="mb-8 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-start" data-aos="fade-down">
                <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span>{{ $success }}</span>
            </div>
        @endif

        {{-- ✅ CORRECTION UX : @submit permet d'activer le spinner juste avant la soumission native --}}
        <form action="{{ route('business.audit.store') }}" method="POST"
              class="space-y-8 bg-gray-50 p-8 md:p-10 rounded-3xl border border-gray-100 shadow-sm"
              data-aos="fade-up"
              x-data="{ submitting: false }"
              @submit="submitting = true">
            @csrf

            {{-- Erreurs globales --}}
            @if($errors->any())
                <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl" role="alert">
                    <p class="font-bold mb-2 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Veuillez corriger les erreurs suivantes :
                    </p>
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid md:grid-cols-2 gap-6">
                {{-- Entreprise --}}
                <div>
                    <label for="company_name" class="block text-sm font-bold text-primary mb-2">Nom de l'entreprise <span class="text-red-500">*</span></label>
                    <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}" required
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all @error('company_name') border-red-300 bg-red-50 @enderror">
                    @error('company_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Secteur --}}
                <div>
                    <label for="sector" class="block text-sm font-bold text-primary mb-2">Secteur d'activité <span class="text-red-500">*</span></label>
                    <select id="sector" name="sector" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all bg-white @error('sector') border-red-300 @enderror">
                        <option value="">Sélectionnez...</option>
                        <option value="Agro-industrie" {{ old('sector') == 'Agro-industrie' ? 'selected' : '' }}>Agro-industrie</option>
                        <option value="Finance / Banque" {{ old('sector') == 'Finance / Banque' ? 'selected' : '' }}>Finance / Banque</option>
                        <option value="Santé" {{ old('sector') == 'Santé' ? 'selected' : '' }}>Santé</option>
                        <option value="Commerce / Retail" {{ old('sector') == 'Commerce / Retail' ? 'selected' : '' }}>Commerce / Retail</option>
                        <option value="Services" {{ old('sector') == 'Services' ? 'selected' : '' }}>Services</option>
                        <option value="Autre" {{ old('sector') == 'Autre' ? 'selected' : '' }}>Autre</option>
                    </select>
                    @error('sector') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                {{-- Contact --}}
                <div>
                    <label for="contact_name" class="block text-sm font-bold text-primary mb-2">Nom du contact <span class="text-red-500">*</span></label>
                    <input type="text" id="contact_name" name="contact_name" value="{{ old('contact_name') }}" required
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all @error('contact_name') border-red-300 @enderror">
                    @error('contact_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="contact_email" class="block text-sm font-bold text-primary mb-2">Email professionnel <span class="text-red-500">*</span></label>
                    <input type="email" id="contact_email" name="contact_email" value="{{ old('contact_email') }}" required
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all @error('contact_email') border-red-300 @enderror">
                    @error('contact_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="contact_phone" class="block text-sm font-bold text-primary mb-2">Téléphone <span class="text-red-500">*</span></label>
                    <input type="tel" id="contact_phone" name="contact_phone" value="{{ old('contact_phone') }}" required
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all @error('contact_phone') border-red-300 @enderror">
                    @error('contact_phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="company_size" class="block text-sm font-bold text-primary mb-2">Taille de l'entreprise <span class="text-red-500">*</span></label>
                    <select id="company_size" name="company_size" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all bg-white @error('company_size') border-red-300 @enderror">
                        <option value="">Sélectionnez...</option>
                        <option value="1-10" {{ old('company_size') == '1-10' ? 'selected' : '' }}>1 - 10 employés</option>
                        <option value="11-50" {{ old('company_size') == '11-50' ? 'selected' : '' }}>11 - 50 employés</option>
                        <option value="51-200" {{ old('company_size') == '51-200' ? 'selected' : '' }}>51 - 200 employés</option>
                        <option value="200+" {{ old('company_size') == '200+' ? 'selected' : '' }}>200+ employés</option>
                    </select>
                    @error('company_size') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- ✅ CORRECTION ACCESSIBILITÉ : Fieldset pour les groupes de checkboxes --}}
            <fieldset>
                <legend class="block text-sm font-bold text-primary mb-3">Vos besoins principaux <span class="text-red-500">*</span></legend>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    @php $needsOptions = ['Audit Digital', 'Développement Web/Mobile', 'Formation Équipes', 'Design UI/UX', 'Cybersécurité', 'Cloud & Infrastructure']; @endphp
                    @foreach($needsOptions as $option)
                        <label class="cursor-pointer relative">
                            {{-- ✅ CORRECTION BUG : Suppression du x-model et du template caché. Le comportement natif HTML suffit et évite les doublons Laravel. --}}
                            <input type="checkbox" name="needs[]" value="{{ $option }}"
                                   class="peer sr-only"
                                   {{ in_array($option, old('needs', [])) ? 'checked' : '' }}>
                            <div class="p-3 rounded-xl border-2 border-gray-200 text-center text-sm font-bold text-gray-600 peer-checked:border-accent peer-checked:bg-accent/10 peer-checked:text-primary transition-all hover:border-gray-300 h-full flex items-center justify-center">
                                {{ $option }}
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('needs') <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p> @enderror
            </fieldset>

            {{-- Budget (Optionnel) --}}
            <div>
                <label for="budget" class="block text-sm font-bold text-primary mb-2">Budget estimé <span class="text-gray-400 font-normal">(Optionnel)</span></label>
                <select id="budget" name="budget"
                        class="w-full md:w-1/2 px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all bg-white">
                    <option value="">Précisez si possible...</option>
                    <option value="less-500k" {{ old('budget') == 'less-500k' ? 'selected' : '' }}>Moins de 500 000 FCFA</option>
                    <option value="500k-2m" {{ old('budget') == '500k-2m' ? 'selected' : '' }}>500 000 - 2 000 000 FCFA</option>
                    <option value="2m-5m" {{ old('budget') == '2m-5m' ? 'selected' : '' }}>2 000 000 - 5 000 000 FCFA</option>
                    <option value="more-5m" {{ old('budget') == 'more-5m' ? 'selected' : '' }}>Plus de 5 000 000 FCFA</option>
                </select>
            </div>

            {{-- Message --}}
            <div>
                <label for="message" class="block text-sm font-bold text-primary mb-2">Décrivez votre projet <span class="text-gray-400 font-normal">(Optionnel)</span></label>
                <textarea id="message" name="message" rows="4"
                          class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all resize-none @error('message') border-red-300 @enderror"
                          placeholder="Quels sont vos objectifs principaux ?">{{ old('message') }}</textarea>
                @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Conditions --}}
            <div class="flex items-start space-x-3">
                <input type="checkbox" id="accept_terms" name="accept_terms" value="1" required
                       class="mt-1 w-5 h-5 rounded border-gray-300 text-accent focus:ring-accent focus:ring-offset-0 @error('accept_terms') border-red-300 @enderror">
                <label for="accept_terms" class="text-sm text-gray-600 leading-relaxed">
                    J'accepte que mes données soient traitées par UTC-SERVICES dans le cadre de cette demande de devis. <span class="text-red-500">*</span>
                </label>
            </div>
            @error('accept_terms') <p class="text-red-500 text-xs -mt-2">{{ $message }}</p> @enderror

            {{-- Submit --}}
            <button type="submit"
                    :disabled="submitting"
                    :class="submitting ? 'opacity-70 cursor-not-allowed' : 'hover:bg-accent-dark hover:shadow-glow'"
                    class="w-full bg-accent text-primary px-8 py-4 rounded-xl font-bold text-lg transition-all duration-300 flex items-center justify-center mt-4">
                <span x-show="!submitting">Envoyer ma demande d'audit</span>
                <span x-show="submitting" class="flex items-center" style="display: none;">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Envoi en cours...
                </span>
            </button>
        </form>
    </div>
</section>
