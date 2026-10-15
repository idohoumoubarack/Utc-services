@extends('emails.layout')

@section('content')
    <h1>Bonjour {{ $registration->first_name }},</h1>

    <p>Nous tenons à vous remercier sincèrement pour l'intérêt que vous portez à UTC-ACADEMY et pour le temps consacré à votre candidature pour la formation <strong>{{ $registration->program->title }}</strong>.</p>

    <p>Après une étude attentive de votre dossier par notre équipe pédagogique, nous avons le regret de vous informer que nous ne pouvons pas retenir votre candidature pour cette session. Le nombre de places étant limité et la qualité des candidatures très élevée, nos choix ont été particulièrement difficiles.</p>

    {{-- Retour personnalisé (si disponible) --}}
    @if(!empty($registration->admin_notes))
        <div class="info-box" style="border-left-color: #6b7280; background-color: #f9fafb;">
            <strong>💡 Retour personnalisé de l'équipe :</strong>
            <p style="margin-top: 8px; color: #4b5563;">
                {{ $registration->admin_notes }}
            </p>
        </div>
    @endif

    <h2>Pistes pour la suite</h2>

    <p>Cette décision ne remet pas en cause votre potentiel. Elle reflète simplement les contraintes de capacité de cette session spécifique. Nous vous encourageons vivement à :</p>

    <div class="steps">
        <div class="step">
            <div class="step-number" style="background-color: #2E3E50; color: #FCD70B;">1</div>
            <div class="step-content">
                <div class="step-title">Postuler à nouveau</div>
                <div class="step-desc">N'hésitez pas à soumettre une nouvelle candidature lors de l'ouverture de la prochaine session, en intégrant les éléments d'amélioration.</div>
            </div>
        </div>

        <div class="step">
            <div class="step-number" style="background-color: #2E3E50; color: #FCD70B;">2</div>
            <div class="step-content">
                <div class="step-title">Explorer d'autres parcours</div>
                <div class="step-desc">Consultez notre <a href="{{ route('academy.catalog') }}" style="color: #2E3E50; font-weight: 600; text-decoration: underline;">catalogue de formations</a> pour découvrir d'autres programmes qui pourraient mieux correspondre à votre profil actuel.</div>
            </div>
        </div>

        <div class="step">
            <div class="step-number" style="background-color: #2E3E50; color: #FCD70B;">3</div>
            <div class="step-content">
                <div class="step-title">Vous préparer gratuitement</div>
                <div class="step-desc">Accédez à nos <a href="{{ route('academy.resources') ?? '#' }}" style="color: #2E3E50; font-weight: 600; text-decoration: underline;">ressources et guides gratuits</a> pour renforcer vos compétences avant votre prochaine tentative.</div>
            </div>
        </div>
    </div>

    {{-- Call to Action Secondaire (Bleu ardoise pour un ton plus sobre et encourageant) --}}
    <p style="text-align: center; margin: 40px 0 24px 0;">
        <a href="{{ route('academy.catalog') }}" class="btn-secondary">
            Voir les autres formations disponibles
        </a>
    </p>

    <hr class="divider">

    <p style="text-align: center; font-style: italic; color: #6b7280; font-size: 14px; line-height: 1.6; margin-top: 24px;">
        "Le succès n'est pas final, l'échec n'est pas fatal : c'est le courage de continuer qui compte." <br>
        <strong style="color: #2E3E50; font-style: normal; margin-top: 8px; display: inline-block;">Nous vous souhaitons beaucoup de réussite dans la poursuite de votre parcours.</strong>
    </p>
@endsection
