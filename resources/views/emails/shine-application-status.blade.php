@extends('emails.shine-layout')

@section('content')
    @php
        $status = $application->status_admin;
        $isAccepted = $status === 'accepted';
        $isRejected = $status === 'rejected';
    @endphp

    {{-- =========================================
         CAS 1 : CANDIDATURE ACCEPTÉE
         ========================================= --}}
    @if($isAccepted)
        <h1>🎉 Félicitations, {{ $application->founder_name }} !</h1>

        <p>Nous avons le plaisir de vous informer que votre candidature pour le projet <strong>{{ $application->project_name }}</strong> a été <strong>acceptée</strong> au sein du programme d'incubation UTC-SHINE.</p>

        <div class="success-box">
            <strong>✅ Votre dossier est validé</strong>
            <p style="margin-top: 8px;">
                Conservez précieusement votre numéro de référence pour tous vos futurs échanges :
            </p>
            <p style="margin-top: 12px;">
                <span class="reference">{{ $application->reference }}</span>
            </p>
        </div>

        <h2>Prochaines étapes</h2>

        <div class="steps">
            <div class="step">
                <div class="step-number">1</div>
                <div class="step-content">
                    <div class="step-title">Prise de contact</div>
                    <div class="step-desc">Un conseiller vous contactera sous <strong>48h</strong> pour planifier votre rendez-vous d'onboarding.</div>
                </div>
            </div>

            <div class="step">
                <div class="step-number">2</div>
                <div class="step-content">
                    <div class="step-title">Contrat d'incubation</div>
                    <div class="step-desc">Vous recevrez le contrat d'incubation à signer pour officialiser votre intégration.</div>
                </div>
            </div>

            <div class="step">
                <div class="step-number">3</div>
                <div class="step-content">
                    <div class="step-title">Accès coworking</div>
                    <div class="step-desc">Votre accès à l'espace coworking sera activé et vous pourrez commencer à travailler avec votre mentor.</div>
                </div>
            </div>
        </div>

        <p style="text-align: center; margin: 40px 0 24px 0;">
            <a href="{{ url('/shine') }}" class="btn-primary">
                Découvrir l'espace incubateur
            </a>
        </p>

        <hr class="divider">

        <p style="text-align: center; font-style: italic; color: #6b7280; font-size: 14px; line-height: 1.6; margin-top: 24px;">
            "L'innovation distingue un leader d'un suiveur." <br>
            <strong style="color: #004A7A; font-style: normal; margin-top: 8px; display: inline-block;">Bienvenue dans la famille UTC-SHINE.</strong>
        </p>

    {{-- =========================================
         CAS 2 : CANDIDATURE REFUSÉE
         ========================================= --}}
    @elseif($isRejected)
        <h1>Bonjour {{ $application->founder_name }},</h1>

        <p>Nous tenons à vous remercier sincèrement pour l'intérêt que vous portez à UTC-SHINE et pour le temps consacré à votre candidature pour le projet <strong>{{ $application->project_name }}</strong>.</p>

        <p>Après une étude attentive de votre dossier par notre comité de sélection, nous avons le regret de vous informer que votre projet n'a pas été retenu pour cette cohorte. Le nombre de places étant limité et la qualité des candidatures très élevée, nos choix ont été particulièrement difficiles.</p>

        {{-- Retour personnalisé (si disponible) --}}
        @if(!empty($application->admin_notes))
            <div class="info-box" style="border-left-color: #6b7280; background-color: #f9fafb;">
                <strong>💡 Retour personnalisé de l'équipe :</strong>
                <p style="margin-top: 8px; color: #4b5563;">
                    {{ $application->admin_notes }}
                </p>
            </div>
        @endif

        <h2>Pistes pour la suite</h2>

        <p>Cette décision ne remet pas en cause votre potentiel ni la qualité de votre projet. Elle reflète simplement les contraintes de capacité de cette cohorte spécifique. Nous vous encourageons vivement à :</p>

        <div class="steps">
            <div class="step">
                <div class="step-number" style="background-color: #004A7A; color: #FE961C;">1</div>
                <div class="step-content">
                    <div class="step-title">Postuler à nouveau</div>
                    <div class="step-desc">N'hésitez pas à soumettre une nouvelle candidature lors de l'ouverture de la prochaine cohorte, en intégrant les éléments d'amélioration.</div>
                </div>
            </div>

            <div class="step">
                <div class="step-number" style="background-color: #004A7A; color: #FE961C;">2</div>
                <div class="step-content">
                    <div class="step-title">Participer à nos événements</div>
                    <div class="step-desc">Rejoignez nos <a href="{{ url('/shine/events') }}" style="color: #004A7A; font-weight: 600; text-decoration: underline;">workshops et événements</a> pour développer votre réseau et affiner votre projet.</div>
                </div>
            </div>

            <div class="step">
                <div class="step-number" style="background-color: #004A7A; color: #FE961C;">3</div>
                <div class="step-content">
                    <div class="step-title">Consulter nos ressources</div>
                    <div class="step-desc">Accédez à nos <a href="{{ url('/shine/resources') }}" style="color: #004A7A; font-weight: 600; text-decoration: underline;">guides et ressources gratuits</a> pour renforcer votre projet avant votre prochaine tentative.</div>
                </div>
            </div>
        </div>

        <p style="text-align: center; margin: 40px 0 24px 0;">
            <a href="{{ url('/shine/resources') }}" class="btn-secondary">
                Explorer nos ressources gratuites
            </a>
        </p>

        <hr class="divider">

        <p style="text-align: center; font-style: italic; color: #6b7280; font-size: 14px; line-height: 1.6; margin-top: 24px;">
            "Le succès n'est pas final, l'échec n'est pas fatal : c'est le courage de continuer qui compte." <br>
            <strong style="color: #004A7A; font-style: normal; margin-top: 8px; display: inline-block;">Nous vous souhaitons beaucoup de réussite dans la poursuite de votre projet.</strong>
        </p>

    {{-- =========================================
         CAS 3 : AUTRE STATUT (En cours, En attente, etc.)
         ========================================= --}}
    @else
        <h1>Bonjour {{ $application->founder_name }},</h1>

        <p>Nous vous informons que le statut de votre candidature pour le projet <strong>{{ $application->project_name }}</strong> a été mis à jour.</p>

        <div class="info-box">
            <strong>📬 Nouveau statut</strong>
            <p style="margin-top: 8px;">
                Votre candidature est maintenant : <strong style="color: #FE961C;">{{ $application->status_admin_label }}</strong>
            </p>
            <p style="margin-top: 12px;">
                Référence de votre dossier : <span class="reference">{{ $application->reference }}</span>
            </p>
        </div>

        <p>Notre équipe continue d'étudier votre projet avec attention. Vous recevrez une notification dès qu'une décision finale sera prise.</p>

        <p style="text-align: center; margin: 40px 0 24px 0;">
            <a href="{{ url('/shine') }}" class="btn-primary">
                Visiter UTC-SHINE
            </a>
        </p>

        <hr class="divider">

        <p style="text-align: center; font-style: italic; color: #6b7280; font-size: 14px; line-height: 1.6; margin-top: 24px;">
            Merci pour votre patience et votre confiance.
        </p>
    @endif

    <p style="margin-top: 32px; font-size: 13px; color: #6b7280; text-align: center;">
        L'équipe UTC-SHINE
    </p>
@endsection
