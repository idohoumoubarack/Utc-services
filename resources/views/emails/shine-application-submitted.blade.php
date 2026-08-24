@extends('emails.layout')

@section('content')
<x-mail::message>
# 🚀 Votre candidature a bien été reçue !

Bonjour {{ $application->founder_name }},

Nous avons bien reçu votre candidature pour le programme d'incubation **UTC-SHINE**.

## 📋 Récapitulatif de votre candidature

**Référence :** {{ $application->reference }}

**Projet :** {{ $application->project_name }}

**Secteur :** {{ $application->sector_label }}

**Stade actuel :** {{ $application->stage_label }}

## 🎯 Prochaines étapes

1. **Étude de votre dossier** : Notre comité d'évaluation va analyser votre projet sous 7 jours ouvrés.
2. **Entretien (si présélection)** : Nous vous contacterons pour un échange de 30 minutes.
3. **Décision finale** : Vous recevrez une notification par email sous 15 jours.

## 📞 Besoin d'aide ?

Si vous avez la moindre question, n'hésitez pas à nous contacter :
- **Email :** shine@utc-services.bj
- **WhatsApp :** +229 01 55 99 04 98

<x-mail::button :url="url('/shine')">
    Découvrir UTC-SHINE
</x-mail::button>

Merci pour votre confiance,<br>
**L'équipe UTC-SHINE**

---
*Cet email a été envoyé automatiquement. Merci de ne pas y répondre directement.*
</x-mail::message>
@endsection