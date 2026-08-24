@extends('emails.layout')

@section('content')
    <h1>🎉 Félicitations {{ $registration->first_name }} !</h1>

    <p>Votre candidature pour la formation <strong>{{ $registration->program->title }}</strong> a été <strong style="color: #10b981;">acceptée</strong> par notre équipe pédagogique.</p>

    <div class="info-box">
        <p style="margin: 0;">
            <strong>Votre numéro de référence :</strong><br>
            <span class="reference">{{ $registration->reference }}</span>
        </p>
    </div>

    <h2 style="font-size: 18px; margin-top: 32px;">Prochaines étapes</h2>

    <ol style="padding-left: 20px; color: #4b5563;">
        <li style="margin-bottom: 12px;">Un conseiller vous contactera sous <strong>48h</strong> pour finaliser votre inscription.</li>
        <li style="margin-bottom: 12px;">Vous recevrez les modalités de paiement et le calendrier de la formation.</li>
        <li style="margin-bottom: 12px;">Préparez votre ordinateur portable et votre motivation ! 💪</li>
    </ol>

    <p style="text-align: center; margin-top: 32px;">
        <a href="https://wa.me/2290155990498" class="btn">Contacter un conseiller</a>
    </p>

    <p style="margin-top: 32px; font-style: italic; color: #6b7280; font-size: 14px;">
        "L'excellence n'est pas un acte, mais une habitude." — Bienvenue dans la famille UTC-ACADEMY.
    </p>
@endsection
