@extends('emails.layout')

@section('content')
@php
    $status = $application->status_admin;
    $isAccepted = $status === 'accepted';
    $isRejected = $status === 'rejected';
@endphp

<x-mail::message>
# {{ $isAccepted ? '🎉 Félicitations !' : ($isRejected ? '📋 Retour sur votre candidature' : '📬 Mise à jour') }}

Bonjour {{ $application->founder_name }},

@if($isAccepted)
    Nous avons le plaisir de vous informer que votre candidature pour le projet **{{ $application->project_name }}** a été **acceptée** au sein du programme d'incubation UTC-SHINE.

    ## 🚀 Prochaines étapes
    1. Un conseiller vous contactera sous 48h pour planifier un rendez-vous d'onboarding.
    2. Vous recevrez le contrat d'incubation à signer.
    3. Votre accès à l'espace coworking sera activé.

    **Référence :** {{ $application->reference }}
@elseif($isRejected)
    Nous avons bien étudié votre candidature pour le projet **{{ $application->project_name }}**.

    Bien que votre projet n'ait pas été retenu pour cette cohorte, nous avons été sensibles à votre démarche et vous encourageons vivement à :
    - Retenter votre chance lors de la prochaine cohorte
    - Participer à nos événements et workshops
    - Consulter nos ressources pour affiner votre projet

    **Référence :** {{ $application->reference }}
@else
    Le statut de votre candidature pour le projet **{{ $application->project_name }}** a été mis à jour : **{{ $application->status_admin_label }}**.

    **Référence :** {{ $application->reference }}
@endif

<x-mail::button :url="url('/shine')">
    Visiter UTC-SHINE
</x-mail::button>

L'équipe UTC-SHINE

---
*Cet email a été envoyé automatiquement.*
</x-mail::message>
@endsection