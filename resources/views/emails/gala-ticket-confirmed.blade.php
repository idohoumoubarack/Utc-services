@extends('emails.layout')

@section('content')
    <h1>Votre place est réservée, {{ $ticket->first_name }} !</h1>

    <p>
        Nous avons le plaisir de vous confirmer votre réservation pour
        <strong>LA NUIT D’OR</strong>, le gala de certification de la promotion sortante
        et de la parade des alumni de <strong>UTC-ACADEMY</strong>.
    </p>

    <div class="success-box">
        <strong>🎟️ Réservation enregistrée</strong>
        <p style="margin-top: 8px;">
            Votre billet vous attend à l’accueil de l’UTC-ACADEMY. Présentez-vous avec votre
            numéro de référence pour le retirer :
        </p>
        <p style="margin-top: 12px;">
            <span class="reference">{{ $ticket->reference }}</span>
        </p>
    </div>

    <h2>Votre billet</h2>

    <table cellpadding="0" cellspacing="0" style="width:100%; border-collapse:collapse; margin: 8px 0 24px;">
        <tr>
            <td style="padding:10px 0; color:#6b7280; font-size:14px;">Titulaire</td>
            <td style="padding:10px 0; text-align:right; font-weight:600;">{{ $ticket->full_name }}</td>
        </tr>
        <tr>
            <td style="padding:10px 0; color:#6b7280; font-size:14px; border-top:1px solid #eef2f7;">Catégorie</td>
            <td style="padding:10px 0; text-align:right; font-weight:600; border-top:1px solid #eef2f7;">{{ $ticket->ticket_label }} — {{ number_format($ticket->unit_price, 0, ',', ' ') }} FCFA / place</td>
        </tr>
        <tr>
            <td style="padding:10px 0; color:#6b7280; font-size:14px; border-top:1px solid #eef2f7;">Places</td>
            <td style="padding:10px 0; text-align:right; font-weight:600; border-top:1px solid #eef2f7;">{{ $ticket->quantity }}</td>
        </tr>
        <tr>
            <td style="padding:10px 0; color:#6b7280; font-size:14px; border-top:1px solid #eef2f7;">Total</td>
            <td style="padding:10px 0; text-align:right; font-weight:700; color:#2E3E50; border-top:1px solid #eef2f7;">{{ $ticket->total_fcfa }}</td>
        </tr>
        <tr>
            <td style="padding:10px 0; color:#6b7280; font-size:14px; border-top:1px solid #eef2f7;">Date &amp; lieu</td>
            <td style="padding:10px 0; text-align:right; font-weight:600; border-top:1px solid #eef2f7;">Samedi 19 décembre 2026 · 18h30<br>Parakou, Bénin</td>
        </tr>
    </table>

    <h2>Retrait de votre billet</h2>

    <div class="steps">
        <div class="step">
            <div class="step-number">1</div>
            <div class="step-content">
                <div class="step-title">Présentez-vous à l’accueil</div>
                <div class="step-desc">UTC-ACADEMY, Parakou, quartier Madina, derrière le Collège Privé le Lauréat. Du lundi au vendredi (8h–18h) et le samedi matin (9h–13h).</div>
            </div>
        </div>
        <div class="step">
            <div class="step-number">2</div>
            <div class="step-content">
                <div class="step-title">Réglez votre place</div>
                <div class="step-desc">Mobile Money (MTN / Moov) ou espèces à l’accueil. Le montant total est de <strong>{{ $ticket->total_fcfa }}</strong>.</div>
            </div>
        </div>
        <div class="step">
            <div class="step-number">3</div>
            <div class="step-content">
                <div class="step-title">Recevez votre billet signé</div>
                <div class="step-desc">Votre billet nominatif vous est remis, signé par la Direction des Études de UTC-ACADEMY. Conservez-le : il sera contrôlé à l’entrée.</div>
            </div>
        </div>
    </div>

    <p style="text-align: center; margin: 40px 0 24px 0;">
        <a href="https://wa.me/2290155990498?text={{ rawurlencode('Bonjour UTC-ACADEMY, je souhaite retirer mon billet LA NUIT D’OR — référence ' . $ticket->reference) }}"
           class="btn-primary"
           target="_blank"
           rel="noopener noreferrer">
            Organiser le retrait sur WhatsApp
        </a>
    </p>

    <hr class="divider">

    <p style="margin: 24px 0 4px; color:#2E3E50;">Avec nos salutations distinguées,</p>
    <p style="margin: 0; font-weight:700; color:#2E3E50;">Barikis YESSOUFOU</p>
    <p style="margin: 0; color:#6b7280; font-size:14px;">Directrice des Études — UTC-ACADEMY</p>

    <p style="text-align: center; font-style: italic; color: #6b7280; font-size: 13px; line-height: 1.6; margin-top: 28px;">
        « On ne célèbre pas un diplôme. On célèbre un départ. »<br>
        <strong style="color: #2E3E50; font-style: normal;">La Nuit d’Or · Édition 2026</strong>
    </p>
@endsection
