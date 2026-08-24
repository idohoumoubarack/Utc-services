@extends('layouts.app')

@section('content')
    <x-page-header title="Politique de Confidentialité" subtitle="La protection de vos données personnelles est au cœur de notre éthique professionnelle." />

    <x-legal-layout title="Politique de Confidentialité" lastUpdated="30 Juillet 2026">

        <!-- Liens de la Table des Matières -->
        <x-slot name="slot">
            <a href="#collecte" class="block text-sm text-gray-600 hover:text-accent transition-colors py-1">1. Collecte des données</a>
            <a href="#utilisation" class="block text-sm text-gray-600 hover:text-accent transition-colors py-1">2. Utilisation des données</a>
            <a href="#cookies" class="block text-sm text-gray-600 hover:text-accent transition-colors py-1">3. Cookies et traceurs</a>
            <a href="#droits" class="block text-sm text-gray-600 hover:text-accent transition-colors py-1">4. Vos droits (APDP)</a>
            <a href="#contact-dpo" class="block text-sm text-gray-600 hover:text-accent transition-colors py-1">5. Contact DPO</a>
        </x-slot>

        <!-- Contenu -->
        <x-slot name="content">
            <section id="collecte" class="scroll-mt-28">
                <h2 class="text-2xl font-display font-bold text-primary mb-4">1. Collecte des données personnelles</h2>
                <p class="text-gray-600 leading-relaxed mb-4">Dans le cadre de nos activités de formation (UTC-ACADEMY), d'incubation (UTC-SHINE) et de services numériques, nous sommes amenés à collecter certaines informations vous concernant.</p>
                <p class="text-gray-600 leading-relaxed">Les données collectées incluent : nom, prénom, adresse email, numéro de téléphone, adresse physique (pour la facturation), et données de navigation sur notre site web.</p>
            </section>

            <section id="utilisation" class="scroll-mt-28">
                <h2 class="text-2xl font-display font-bold text-primary mb-4">2. Finalités du traitement</h2>
                <p class="text-gray-600 leading-relaxed mb-4">Vos données sont utilisées exclusivement pour :</p>
                <ul class="list-disc pl-6 text-gray-600 space-y-2">
                    <li>Gérer votre inscription à nos formations et événements.</li>
                    <li>Traiter vos demandes de devis et assurer le suivi de nos prestations.</li>
                    <li>Vous envoyer notre newsletter (uniquement si vous y avez consenti).</li>
                    <li>Améliorer l'expérience utilisateur sur notre plateforme.</li>
                </ul>
            </section>

            <section id="cookies" class="scroll-mt-28">
                <h2 class="text-2xl font-display font-bold text-primary mb-4">3. Politique des Cookies</h2>
                <p class="text-gray-600 leading-relaxed">Notre site utilise des cookies strictement nécessaires à son fonctionnement (session, sécurité) et des cookies analytiques (Google Analytics) pour mesurer l'audience. Vous pouvez configurer votre navigateur pour refuser les cookies, bien que cela puisse affecter certaines fonctionnalités du site.</p>
            </section>

            <section id="droits" class="scroll-mt-28">
                <h2 class="text-2xl font-display font-bold text-primary mb-4">4. Vos droits et l'APDP</h2>
                <p class="text-gray-600 leading-relaxed mb-4">Conformément à la loi n°2017-20 du 20 avril 2018 portant code du numérique au Bénin, vous disposez d'un droit d'accès, de rectification et de suppression de vos données. Vous pouvez exercer ces droits auprès de l'<strong>Autorité de Protection des Données Personnelles (APDP)</strong>.</p>
            </section>

            <section id="contact-dpo" class="scroll-mt-28">
                <h2 class="text-2xl font-display font-bold text-primary mb-4">5. Contact</h2>
                <p class="text-gray-600 leading-relaxed">Pour toute question relative à cette politique, contactez notre délégué à la protection des données à : <a href="mailto:privacy@utc-services.bj" class="text-accent font-bold hover:underline">privacy@utc-services.bj</a>.</p>
            </section>
        </x-slot>
    </x-legal-layout>
@endsection
