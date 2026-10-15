@extends('emails.layout')

@section('content')
    <h1>🎉 Félicitations, {{ $registration->first_name }} !</h1>

    <p>Nous avons le plaisir de vous informer que votre candidature pour la formation <strong>{{ $registration->program->title }}</strong> a été <strong>acceptée</strong> par notre équipe pédagogique.</p>

    <!-- Utilisation du composant Success Box pour un impact visuel fort et rassurant -->
    <div class="success-box">
        <strong>✅ Votre dossier est validé</strong>
        <p style="margin-top: 8px;">
            Conservez précieusement votre numéro de référence pour tous vos futurs échanges avec notre équipe :
        </p>
        <p style="margin-top: 12px;">
            <span class="reference">{{ $registration->reference }}</span>
        </p>
    </div>

    <h2>Prochaines étapes</h2>

    <!-- Remplacement de la liste <ol> basique par le composant .steps premium -->
    <div class="steps">
        <div class="step">
            <div class="step-number">1</div>
            <div class="step-content">
                <div class="step-title">Prise de contact</div>
                <div class="step-desc">Un conseiller vous contactera sous <strong>48h</strong> pour finaliser votre inscription et répondre à vos questions.</div>
            </div>
        </div>
        
        <div class="step">
            <div class="step-number">2</div>
            <div class="step-content">
                <div class="step-title">Modalités et calendrier</div>
                <div class="step-desc">Vous recevrez par email les détails du paiement ainsi que le planning complet de la formation.</div>
            </div>
        </div>
        
        <div class="step">
            <div class="step-number">3</div>
            <div class="step-content">
                <div class="step-title">Préparation</div>
                <div class="step-desc">Préparez votre ordinateur portable et votre motivation pour cette nouvelle aventure ! 💪</div>
            </div>
        </div>
    </div>

    <!-- Call to Action avec le bouton primaire officiel (Jaune d'or) -->
    <p style="text-align: center; margin: 40px 0 24px 0;">
        <a href="https://wa.me/2290155990498" 
           class="btn-primary" 
           target="_blank" 
           rel="noopener noreferrer">
            Contacter un conseiller
        </a>
    </p>

    <!-- Séparateur élégant avant la conclusion -->
    <hr class="divider">

    <!-- Citation et message de bienvenue stylisés -->
    <p style="text-align: center; font-style: italic; color: #6b7280; font-size: 14px; line-height: 1.6; margin-top: 24px;">
        "L'excellence n'est pas un acte, mais une habitude." <br>
        <strong style="color: #2E3E50; font-style: normal; margin-top: 8px; display: inline-block;">Bienvenue dans la famille UTC-ACADEMY.</strong>
    </p>
@endsection