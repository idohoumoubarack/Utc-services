@extends('layouts.app')

@section('content')
    <x-page-header title="Conditions d'Utilisation" subtitle="En utilisant nos services, vous acceptez les termes définis ci-dessous." />

    <x-legal-layout title="Conditions Générales d'Utilisation (CGU)" lastUpdated="30 Juillet 2026">

        <x-slot name="slot">
            <a href="#acceptation" class="block text-sm text-gray-600 hover:text-accent transition-colors py-1">1. Acceptation</a>
            <a href="#services" class="block text-sm text-gray-600 hover:text-accent transition-colors py-1">2. Description des services</a>
            <a href="#propriete" class="block text-sm text-gray-600 hover:text-accent transition-colors py-1">3. Propriété intellectuelle</a>
            <a href="#responsabilite" class="block text-sm text-gray-600 hover:text-accent transition-colors py-1">4. Limitation de responsabilité</a>
            <a href="#litiges" class="block text-sm text-gray-600 hover:text-accent transition-colors py-1">5. Droit applicable</a>
        </x-slot>

        <x-slot name="content">
            <section id="acceptation" class="scroll-mt-28">
                <h2 class="text-2xl font-display font-bold text-primary mb-4">1. Acceptation des conditions</h2>
                <p class="text-gray-600 leading-relaxed">L'accès et l'utilisation du site web de UTC-SERVICES (utc-services.bj) impliquent l'acceptation sans réserve des présentes Conditions Générales d'Utilisation. Si vous n'acceptez pas ces conditions, nous vous prions de ne pas utiliser nos services.</p>
            </section>

            <section id="services" class="scroll-mt-28">
                <h2 class="text-2xl font-display font-bold text-primary mb-4">2. Nature des services</h2>
                <p class="text-gray-600 leading-relaxed mb-4">UTC-SERVICES propose trois pôles d'activités :</p>
                <ul class="list-disc pl-6 text-gray-600 space-y-2">
                    <li><strong>UTC-SERVICES :</strong> Prestations de développement web, design et conseil.</li>
                    <li><strong>UTC-ACADEMY :</strong> Formations professionnelles et camps numériques.</li>
                    <li><strong>UTC-SHINE :</strong> Incubation et accompagnement de startups.</li>
                </ul>
            </section>

            <section id="propriete" class="scroll-mt-28">
                <h2 class="text-2xl font-display font-bold text-primary mb-4">3. Propriété intellectuelle</h2>
                <p class="text-gray-600 leading-relaxed">L'ensemble du contenu de ce site (textes, images, logos, code source) est la propriété exclusive de UTC-SERVICES ou de ses partenaires. Toute reproduction, représentation ou exploitation non autorisée est strictement interdite et constituerait une contrefaçon sanctionnée par le code de la propriété intellectuelle du Bénin.</p>
            </section>

            <section id="responsabilite" class="scroll-mt-28">
                <h2 class="text-2xl font-display font-bold text-primary mb-4">4. Limitation de responsabilité</h2>
                <p class="text-gray-600 leading-relaxed">UTC-SERVICES s'efforce d'assurer l'exactitude et la mise à jour des informations diffusées sur son site. Toutefois, nous ne pouvons garantir l'exactitude, la précision ou l'exhaustivité des informations mises à disposition. En conséquence, UTC-SERVICES décline toute responsabilité pour toute imprécision, inexactitude ou omission portant sur des informations disponibles sur le site.</p>
            </section>

            <section id="litiges" class="scroll-mt-28">
                <h2 class="text-2xl font-display font-bold text-primary mb-4">5. Droit applicable et juridiction</h2>
                <p class="text-gray-600 leading-relaxed">Les présentes CGU sont soumises au droit béninois. En cas de litige, une solution amiable sera recherchée en priorité. À défaut, les tribunaux compétents de Parakou seront seuls habilités à connaître du différend.</p>
            </section>
        </x-slot>
    </x-legal-layout>
@endsection
