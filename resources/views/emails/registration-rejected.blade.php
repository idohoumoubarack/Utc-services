@extends('emails.layout')

@section('content')
    <h1>Bonjour {{ $registration->first_name }},</h1>

    <p>Nous avons examiné avec attention votre candidature pour la formation <strong>{{ $registration->program->title }}</strong>.</p>

    <p>Malheureusement, nous ne pouvons pas donner une suite favorable à votre demande pour cette session. Les places étant limitées, nous avons dû faire une sélection parmi de nombreuses candidatures de qualité.</p>

    <div class="info-box">
        <strong>Ce n'est pas une fin, c'est un nouveau départ.</strong>
        <p style="margin-top: 8px;">Nous vous encourageons vivement à :</p>
        <ul style="margin-top: 8px; padding-left: 20px;">
            <li>Postuler à nouveau pour la prochaine session</li>
            <li>Explorer nos autres formations disponibles</li>
            <li>Consulter nos <a href="" style="color: #FDD500;">ressources gratuites</a> pour préparer votre prochaine candidature</li>
        </ul>
    </div>

    @if($registration->admin_notes)
        <div class="info-box" style="border-left-color: #6b7280;">
            <strong>Commentaire de l'équipe :</strong>
            <p style="margin-top: 8px;">{{ $registration->admin_notes }}</p>
        </div>
    @endif

    <p style="text-align: center; margin-top: 32px;">
        <a href="{{ route('academy.catalog') }}" class="btn">Voir les autres formations</a>
    </p>

    <p style="margin-top: 32px; font-style: italic; color: #6b7280; font-size: 14px;">
        Nous vous souhaitons beaucoup de succès dans votre parcours.
    </p>
@endsection
