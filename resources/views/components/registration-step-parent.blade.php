@props(['errors'])

<div class="space-y-6" x-show="currentStep === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
    <div class="text-center mb-8">
        <h3 class="text-2xl font-display font-bold text-primary mb-2">Informations du Parent</h3>
        <p class="text-gray-600">Responsable légal de l'enfant</p>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <!-- Prénom Parent -->
        <div>
            <label for="parent_first_name" class="block text-sm font-bold text-primary mb-2">
                Prénom <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                id="parent_first_name"
                name="parent_first_name"
                x-model="formData.parent_first_name"
                @input="validateField('parent_first_name')"
                class="w-full px-4 py-3 rounded-xl border {{ $errors->has('parent_first_name') ? 'border-red-500' : 'border-gray-200' }} focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all"
                placeholder="Jean"
                :class="{ 'border-red-500': fieldErrors.parent_first_name }"
            >
            <p x-show="fieldErrors.parent_first_name" class="text-red-500 text-xs mt-1" x-text="fieldErrors.parent_first_name"></p>
        </div>

        <!-- Nom Parent -->
        <div>
            <label for="parent_last_name" class="block text-sm font-bold text-primary mb-2">
                Nom <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                id="parent_last_name"
                name="parent_last_name"
                x-model="formData.parent_last_name"
                @input="validateField('parent_last_name')"
                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all"
                placeholder="Kouassi"
                :class="{ 'border-red-500': fieldErrors.parent_last_name }"
            >
            <p x-show="fieldErrors.parent_last_name" class="text-red-500 text-xs mt-1" x-text="fieldErrors.parent_last_name"></p>
        </div>
    </div>

    <!-- Email -->
    <div>
        <label for="parent_email" class="block text-sm font-bold text-primary mb-2">
            Adresse Email <span class="text-red-500">*</span>
        </label>
        <input
            type="email"
            id="parent_email"
            name="parent_email"
            x-model="formData.parent_email"
            @input="validateField('parent_email')"
            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all"
            placeholder="parent@email.com"
            :class="{ 'border-red-500': fieldErrors.parent_email }"
        >
        <p x-show="fieldErrors.parent_email" class="text-red-500 text-xs mt-1" x-text="fieldErrors.parent_email"></p>
    </div>

    <!-- Téléphone -->
    <div>
        <label for="parent_phone" class="block text-sm font-bold text-primary mb-2">
            Numéro de Téléphone <span class="text-red-500">*</span>
        </label>
        <input
            type="tel"
            id="parent_phone"
            name="parent_phone"
            x-model="formData.parent_phone"
            @input="validateField('parent_phone')"
            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all"
            placeholder="+229 01 55 99 04 98"
            :class="{ 'border-red-500': fieldErrors.parent_phone }"
        >
        <p x-show="fieldErrors.parent_phone" class="text-red-500 text-xs mt-1" x-text="fieldErrors.parent_phone"></p>
    </div>

    <!-- Relation avec l'enfant -->
    <div>
        <label for="parent_relationship" class="block text-sm font-bold text-primary mb-2">
            Relation avec l'enfant <span class="text-red-500">*</span>
        </label>
        <select
            id="parent_relationship"
            name="parent_relationship"
            x-model="formData.parent_relationship"
            @change="validateField('parent_relationship')"
            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-accent focus:ring-2 focus:ring-accent/20 outline-none transition-all bg-white"
            :class="{ 'border-red-500': fieldErrors.parent_relationship }"
        >
            <option value="">Sélectionnez...</option>
            <option value="pere">Père</option>
            <option value="mere">Mère</option>
            <option value="tuteur">Tuteur légal</option>
            <option value="autre">Autre</option>
        </select>
        <p x-show="fieldErrors.parent_relationship" class="text-red-500 text-xs mt-1" x-text="fieldErrors.parent_relationship"></p>
    </div>
</div>
