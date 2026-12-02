<!DOCTYPE html>
<html lang="fr" class="no-js">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Réservation confirmée — La Nuit d’Or · UTC-ACADEMY</title>
<meta name="robots" content="noindex">
<meta name="theme-color" content="#050A1C">
<meta property="og:title" content="La Nuit d’Or — Gala UTC-ACADEMY 2026">
<meta property="og:image" content="{{ asset('gala/img/logo.png') }}">
<link rel="icon" href="{{ asset('gala/img/logo.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600&family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,400;1,500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('gala/styles.css') }}">
<link rel="stylesheet" href="{{ asset('gala/laravel.css') }}">
</head>
<body>

<div class="grain" aria-hidden="true"></div>

<main class="confirm">
  <div class="confirm__wrap">

    <div class="confirm__brand">
      <img src="{{ asset('gala/img/logo.png') }}" alt="UTC ACADEMY">
    </div>

    <div class="confirm__card">
      <div class="confirm__check" aria-hidden="true">
        <svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="24" fill="none" stroke="currentColor" stroke-width="1.5" opacity=".45"/><path d="M15 27l8 8 15-17" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </div>

      <h1 class="confirm__title">Votre place est <em>réservée</em></h1>
      <p class="confirm__lead">
        Merci {{ $ticket->first_name }} ! Votre réservation pour <strong>LA NUIT D’OR</strong>
        est enregistrée. Un email de confirmation vient de partir vers
        <b>{{ $ticket->email }}</b>. Votre billet vous attend à l’accueil de l’UTC ACADEMY.
      </p>

      <div class="eticket" id="ticketSheet" data-ref="{{ $ticket->reference }}">
        <div class="eticket__main">
          <p class="eticket__brand">UTC ACADEMY</p>
          <p class="eticket__event">LA NUIT D’OR</p>
          <p class="eticket__sub">Gala de certification · Promotion 2026</p>
          <dl class="eticket__grid">
            <div><dt>Titulaire</dt><dd>{{ $ticket->full_name }}</dd></div>
            <div><dt>Catégorie</dt><dd>{{ $ticket->ticket_label }}</dd></div>
            <div><dt>Places</dt><dd>{{ $ticket->quantity }}</dd></div>
            <div><dt>Total</dt><dd>{{ $ticket->total_fcfa }}</dd></div>
            <div><dt>Date</dt><dd>19 décembre 2026 · 18h30</dd></div>
            <div><dt>Lieu</dt><dd>Parakou, Bénin</dd></div>
          </dl>
          <p class="eticket__ref">RÉF. <b>{{ $ticket->reference }}</b></p>
        </div>
        <div class="eticket__stub">
          <div class="eticket__qr" id="ticketQr" aria-hidden="true"></div>
          <p>À présenter<br>au retrait</p>
        </div>
      </div>

      <div class="confirm__steps">
        <div class="confirm__step">
          <b>1</b>
          <p><strong>Présentez-vous à l’accueil</strong> — UTC-ACADEMY, Parakou, quartier Madina, derrière le Collège Privé le Lauréat. Du lundi au vendredi (8h–18h), samedi matin (9h–13h).</p>
        </div>
        <div class="confirm__step">
          <b>2</b>
          <p><strong>Réglez votre place</strong> — Mobile Money (MTN / Moov) ou espèces. Montant total : <strong>{{ $ticket->total_fcfa }}</strong> pour {{ $ticket->quantity }} place{{ $ticket->quantity > 1 ? 's' : '' }} {{ $ticket->ticket_label }}.</p>
        </div>
        <div class="confirm__step">
          <b>3</b>
          <p><strong>Recevez votre billet signé</strong> — votre billet nominatif vous est remis, signé par la Directrice des Études. Conservez-le : il sera contrôlé à l’entrée.</p>
        </div>
      </div>

      <div class="confirm__sign">
        <p class="confirm__sign-script">Barikis Yessoufou</p>
        <p class="confirm__sign-name">Barikis YESSOUFOU</p>
        <p class="confirm__sign-role">Directrice des Études · UTC-ACADEMY</p>
      </div>

      <div class="confirm__actions">
        <button class="btn btn--gold" type="button" id="printBtn"><span>Imprimer la confirmation</span></button>
        <a class="btn btn--ghost"
           href="https://wa.me/2290155990498?text={{ rawurlencode('Bonjour UTC-ACADEMY, je souhaite retirer mon billet LA NUIT D’OR — référence ' . $ticket->reference) }}"
           target="_blank" rel="noopener">
          <span>Organiser le retrait</span>
        </a>
      </div>

      <a class="confirm__back" href="{{ route('academy.gala') }}">← Retour à l’affiche du gala</a>
    </div>

    <p class="confirm__footer">
      La Nuit d’Or · Samedi 19 décembre 2026 · Parakou, Bénin —
      <a href="{{ route('academy.index') }}">UTC ACADEMY</a>
    </p>
  </div>
</main>

<canvas class="confetti" id="confetti" aria-hidden="true"></canvas>

<script src="{{ asset('gala/script.js') }}"></script>
</body>
</html>
