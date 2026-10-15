@extends('emails.shine-layout')

@section('content')
    <h1>🚀 Votre candidature a bien été reçue !</h1>

    <p>Bonjour <strong>{{ $application->founder_name }}</strong>,</p>

    <p>Nous vous confirmons la bonne réception de votre candidature pour le programme d'incubation <strong>UTC-SHINE</strong>. Merci pour votre confiance et pour l'intérêt que vous portez à notre écosystème.</p>

    {{-- Success Box pour une confirmation visuelle forte et rassurante --}}
    <div class="success-box">
        <strong>✅ Dossier enregistré avec succès</strong>
        <p style="margin-top: 8px;">
            Votre candidature est maintenant entre les mains de notre comité d'évaluation. Conservez précieusement votre numéro de référence :
        </p>
        <p style="margin-top: 12px;">
            <span class="reference">{{ $application->reference }}</span>
        </p>
    </div>

    {{-- Tableau récapitulatif élégant --}}
    <h2>📋 Récapitulatif de votre candidature</h2>

    <table style="width: 100%; border-collapse: collapse; margin: 24px 0; background-color: #f9fafb; border-radius: 8px; overflow: hidden;">
        <tr style="border-bottom: 1px solid #e5e7eb;">
            <td style="padding: 14px 20px; font-weight: 600; color: #004A7A; width: 40%; font-size: 14px;">Projet</td>
            <td style="padding: 14px 20px; color: #4b5563; font-size: 14px;">{{ $application->project_name }}</td>
        </tr>
        <tr style="border-bottom: 1px solid #e5e7eb;">
            <td style="padding: 14px 20px; font-weight: 600; color: #004A7A; font-size: 14px;">Secteur</td>
            <td style="padding: 14px 20px; color: #4b5563; font-size: 14px;">{{ $application->sector_label }}</td>
        </tr>
        <tr>
            <td style="padding: 14px 20px; font-weight: 600; color: #004A7A; font-size: 14px;">Stade actuel</td>
            <td style="padding: 14px 20px; color: #4b5563; font-size: 14px;">{{ $application->stage_label }}</td>
        </tr>
    </table>

    {{-- Prochaines étapes avec le composant .steps premium --}}
    <h2>🎯 Prochaines étapes</h2>

    <div class="steps">
        <div class="step">
            <div class="step-number">1</div>
            <div class="step-content">
                <div class="step-title">Étude de votre dossier</div>
                <div class="step-desc">Notre comité d'évaluation va analyser votre projet avec attention sous <strong>7 jours ouvrés</strong>.</div>
            </div>
        </div>
        
        <div class="step">
            <div class="step-number">2</div>
            <div class="step-content">
                <div class="step-title">Entretien (si présélection)</div>
                <div class="step-desc">Si votre projet retient notre attention, nous vous contacterons pour un échange de 30 minutes afin d'en discuter plus en détail.</div>
            </div>
        </div>
        
        <div class="step">
            <div class="step-number">3</div>
            <div class="step-content">
                <div class="step-title">Décision finale</div>
                <div class="step-desc">Vous recevrez une notification par email sous <strong>15 jours</strong> maximum, vous informant de la décision du comité.</div>
            </div>
        </div>
    </div>

    {{-- Info Box pour les contacts --}}
    <div class="info-box">
        <strong>📞 Besoin d'aide ?</strong>
        <p style="margin-top: 8px;">
            Si vous avez la moindre question ou souhaitez apporter une information complémentaire à votre dossier, n'hésitez pas à nous contacter :
        </p>
        <p style="margin-top: 12px; margin-bottom: 0;">
            <strong>Email :</strong> <a href="mailto:shine@utc-services.bj" style="color: #FE961C; font-weight: 600; text-decoration: none;">shine@utc-services.bj</a><br>
            <strong>WhatsApp :</strong> <a href="https://wa.me/2290155990498" style="color: #FE961C; font-weight: 600; text-decoration: none;" target="_blank" rel="noopener noreferrer">+229 01 55 99 04 98</a>
        </p>
    </div>

    {{-- Call to Action principal --}}
    <p style="text-align: center; margin: 40px 0 24px 0;">
        <a href="{{ url('/shine') }}" class="btn-primary">
            Découvrir UTC-SHINE
        </a>
    </p>

    <hr class="divider">

    {{-- Signature et citation inspirante --}}
    <p style="margin-top: 24px; color: #4b5563; font-size: 15px;">
        Merci pour votre confiance,<br>
        <strong style="color: #004A7A;">L'équipe UTC-SHINE</strong>
    </p>

    <p style="text-align: center; font-style: italic; color: #6b7280; font-size: 13px; line-height: 1.6; margin-top: 32px;">
        "L'avenir appartient à ceux qui croient en la beauté de leurs rêves." <br>
        <span style="font-style: normal; display: inline-block; margin-top: 8px;">— Eleanor Roosevelt</span>
    </p>

    <p style="margin-top: 32px; font-size: 11px; color: #9ca3af; text-align: center; line-height: 1.5;">
        Cet email a été envoyé automatiquement. Merci de ne pas y répondre directement.<br>
        Pour toute question, contactez-nous à <a href="mailto:shine@utc-services.bj" style="color: #9ca3af;">shine@utc-services.bj</a>
    </p>
@endsection
