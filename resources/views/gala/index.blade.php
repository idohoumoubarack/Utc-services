<!DOCTYPE html>
<html lang="fr" class="no-js">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>La Nuit d’Or — Gala de certification UTC-ACADEMY · 19 décembre 2026</title>
<meta name="description" content="Le 19 décembre 2026 à Parakou, UTC-ACADEMY certifie sa promotion sortante et met les alumni à l’honneur. Une grande soirée de gala sur le thème Or & Minuit. Billets Standard 5 000 F, VIP 10 000 F.">
<meta name="theme-color" content="#050A1C">
<meta property="og:title" content="La Nuit d’Or — Gala UTC-ACADEMY 2026">
<meta property="og:description" content="Gala de certification de la promotion sortante et parade des alumni. 19 décembre 2026 · Parakou.">
<meta property="og:type" content="website">
<meta property="og:image" content="{{ asset('gala/img/logo.png') }}">
<link rel="icon" href="{{ asset('gala/img/logo.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;1,400;1,500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('gala/styles.css') }}">
<link rel="stylesheet" href="{{ asset('gala/laravel.css') }}">
</head>
<body>

<a class="skip" href="#contenu">Aller au contenu</a>

<div class="grain" aria-hidden="true"></div>
<div class="cursor-dot" aria-hidden="true"></div>
<div class="cursor-ring" aria-hidden="true"></div>

<div class="preloader" id="preloader" aria-hidden="true">
  <div class="preloader__curtain preloader__curtain--l"></div>
  <div class="preloader__curtain preloader__curtain--r"></div>
  <div class="preloader__inner">
    <p class="preloader__brand">UTC ACADEMY</p>
    <span class="preloader__line"><i></i></span>
    <p class="preloader__word">présente</p>
  </div>
</div>

<header class="nav" id="nav">
  <div class="nav__wrap">
    <a class="brand" href="#top" aria-label="UTC ACADEMY, La Nuit d’Or, retour en haut">
      <span class="brand__plate"><img src="{{ asset('gala/img/logo.png') }}" alt="UTC ACADEMY" width="160" height="83"></span>
      <span class="brand__text">
        <b>La Nuit d’Or</b>
        <i>Gala 2026</i>
      </span>
    </a>

    <nav class="nav__links" aria-label="Navigation principale">
      <a href="#affiche" class="nav__link">L’affiche</a>
      <a href="#programme" class="nav__link">Programme</a>
      <a href="#alumni" class="nav__link">Alumni</a>
      <a href="#tickets" class="nav__link">Billets</a>
      <a href="#faq" class="nav__link">Infos</a>
    </nav>

    <div class="nav__actions">
      <span class="nav__date">19 · 12 · 2026</span>
      <button class="btn btn--gold btn--sm" type="button" data-open-booking>
        <span>Réserver</span>
      </button>
      <button class="nav__burger" id="burger" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="mobileMenu">
        <span></span><span></span>
      </button>
    </div>
  </div>

  <div class="nav__mobile" id="mobileMenu">
    <a href="#affiche">L’affiche</a>
    <a href="#programme">Programme</a>
    <a href="#alumni">Alumni</a>
    <a href="#tickets">Billets</a>
    <a href="#faq">Infos pratiques</a>
    <button class="btn btn--gold" type="button" data-open-booking>Réserver ma place</button>
  </div>
</header>

<main id="contenu">

  <!-- ============ HERO ============ -->
  <section class="hero" id="top">
    <canvas class="hero__dust" id="dust" aria-hidden="true"></canvas>
    <div class="hero__spot" aria-hidden="true"></div>
    <div class="hero__rays" aria-hidden="true"></div>
    <div class="hero__haze" aria-hidden="true"></div>

    <div class="filmstrip filmstrip--l" aria-hidden="true"><i></i></div>
    <div class="filmstrip filmstrip--r" aria-hidden="true"><i></i></div>

    <div class="hero__inner">
      <p class="hero__kicker">
        <span class="hero__kicker-line"></span>
        UTC ACADEMY présente
        <span class="hero__kicker-line"></span>
      </p>

      <h1 class="hero__title">
        <span class="hero__line"><span>LA NUIT</span></span>
        <span class="hero__line hero__line--gold"><span class="gold-text">D’OR</span></span>
      </h1>

      <div class="hero__ornament" aria-hidden="true">
        <span></span>
        <svg viewBox="0 0 18 10" width="16" height="9"><path d="M9 0l4.5 5L9 10 4.5 5z" fill="currentColor"/></svg>
        <span></span>
      </div>

      <p class="hero__sub">
        Gala de certification de la promotion sortante<br>
        <em>&amp; la soirée des alumni</em>
      </p>

      <ul class="hero__meta">
        <li>Samedi 19 décembre 2026</li>
        <li>Parakou, Bénin</li>
        <li>Tenue de soirée</li>
      </ul>

      <div class="hero__cta">
        <button class="btn btn--gold" type="button" data-open-booking data-ticket="vip">
          <span>Réserver ma place</span>
        </button>
        <a class="btn btn--ghost" href="#affiche">
          <span>Voir l’affiche</span>
        </a>
      </div>

      <div class="hero__countdown" data-countdown aria-label="Compte à rebours avant le gala">
        <span class="hc"><b data-unit="days">--</b><i>jours</i></span>
        <span class="hc"><b data-unit="hours">--</b><i>heures</i></span>
        <span class="hc"><b data-unit="minutes">--</b><i>min</i></span>
        <span class="hc"><b data-unit="seconds">--</b><i>sec</i></span>
      </div>
      <p class="hero__note">Places limitées · Confirmation par email et retrait sur place</p>
    </div>

    <a class="hero__scroll" href="#affiche" aria-label="Défiler vers l’affiche">
      <span>Défiler</span>
      <i></i>
    </a>
  </section>

  <!-- ============ MARQUEE ============ -->
  <div class="marquee" aria-hidden="true">
    <div class="marquee__track">
      <span>19 décembre 2026</span><i>◆</i>
      <span>Tapis rouge</span><i>◆</i>
      <span>Promotion 2026</span><i>◆</i>
      <span>Parade des alumni</span><i>◆</i>
      <span>Or &amp; Minuit</span><i>◆</i>
      <span>Parakou</span><i>◆</i>
      <span>19 décembre 2026</span><i>◆</i>
      <span>Tapis rouge</span><i>◆</i>
      <span>Promotion 2026</span><i>◆</i>
      <span>Parade des alumni</span><i>◆</i>
      <span>Or &amp; Minuit</span><i>◆</i>
      <span>Parakou</span><i>◆</i>
    </div>
  </div>

  <!-- ============ AFFICHE ============ -->
  <section class="section section--affiche" id="affiche">
    <div class="wrap affiche">
      <div class="affiche__text">
        <p class="eyebrow"><span>01</span> L’affiche</p>
        <h2 class="h2 reveal">Une seule nuit.<br><em>Deux générations.</em><br>Un même or.</h2>
        <p class="lead reveal">
          Le 19 décembre 2026, UTC ACADEMY éteint les lumières, allume les projecteurs
          et célèbre ceux qui ont osé. La promotion sortante reçoit officiellement
          sa certification, sous les yeux des alumni des promotions passées, revenus
          transmettre le flambeau. Une grande première, façon tapis rouge.
        </p>

        <div class="acts stagger">
          <article class="act">
            <span class="act__num">I</span>
            <h3>La certification</h3>
            <p>Remise officielle des certificats à la promotion 2026. Sur scène, un à un, les visages de l’effort.</p>
          </article>
          <article class="act">
            <span class="act__num">II</span>
            <h3>La parade des alumni</h3>
            <p>Les promotions passées remontent sur scène. Parcours, réussites, souvenirs : la preuve que ça marche.</p>
          </article>
          <article class="act">
            <span class="act__num">III</span>
            <h3>La nuit</h3>
            <p>Dîner de gala, trophées d’excellence, show live et after-party. Jusqu’au dernier morceau.</p>
          </article>
        </div>

        <blockquote class="affiche__quote reveal">
          « On ne célèbre pas un diplôme.<br>On célèbre un départ. »
          <cite>UTC ACADEMY — Édition 2026</cite>
        </blockquote>
      </div>

      <div class="affiche__visual">
        <div class="poster-float">
          <div class="poster" data-tilt>
            <div class="poster__rays" aria-hidden="true"></div>
            <div class="poster__stars" aria-hidden="true"></div>
            <div class="poster__inner">
              <p class="poster__brand">UTC ACADEMY</p>
              <svg class="poster__chev" viewBox="0 0 120 62" aria-hidden="true">
                <path d="M8 54 54 10h12l46 44h-22L60 30 30 54z" fill="currentColor"/>
              </svg>
              <h3 class="poster__title">LA NUIT<em>D’OR</em></h3>
              <svg class="poster__orn" viewBox="0 0 200 20" aria-hidden="true">
                <path d="M0 10h78M122 10h78" stroke="currentColor" stroke-width="1"/>
                <path d="M100 2l8 8-8 8-8-8z" fill="currentColor"/>
                <circle cx="84" cy="10" r="1.8" fill="currentColor"/>
                <circle cx="116" cy="10" r="1.8" fill="currentColor"/>
              </svg>
              <p class="poster__sub">Gala de certification<br><span>· Promotion 2026 ·</span></p>
              <p class="poster__date">19<i>·</i>12<i>·</i>2026</p>
              <p class="poster__city">Parakou — Bénin</p>
            </div>
            <div class="poster__shine" aria-hidden="true"></div>
          </div>
        </div>

        <div class="admit" aria-hidden="true">
          <span class="admit__stub">ADMIT<br>ONE</span>
          <span class="admit__body">
            <small>LA NUIT D’OR</small>
            <b>VIP</b>
            <small>10 000 FCFA</small>
          </span>
        </div>

        <p class="poster__caption">Affiche officielle · Édition 2026</p>
      </div>
    </div>
  </section>

  <!-- ============ PROGRAMME ============ -->
  <section class="section section--programme" id="programme">
    <div class="wrap">
      <header class="sec-head">
        <p class="eyebrow"><span>02</span> Le programme</p>
        <h2 class="h2 reveal">Le déroulé de <em>la soirée</em></h2>
        <p class="sec-head__note reveal">Horaires indicatifs · Les portes ferment à 19h45</p>
      </header>

      <div class="timeline">
        <span class="timeline__rail" aria-hidden="true"><i class="timeline__fill"></i></span>
        <ol class="timeline__list">
          <li class="tl reveal">
            <span class="tl__time">18:30</span>
            <span class="tl__dot" aria-hidden="true"></span>
            <div class="tl__body">
              <h3>Arrivée des invités</h3>
              <p>Tapis rouge, photocall et cocktail de bienvenue.</p>
            </div>
            <span class="tl__tag">Tapis rouge</span>
          </li>
          <li class="tl reveal">
            <span class="tl__time">19:15</span>
            <span class="tl__dot" aria-hidden="true"></span>
            <div class="tl__body">
              <h3>Ouverture des portes</h3>
              <p>Placement des convives et dernier verre d’accueil.</p>
            </div>
            <span class="tl__tag">Salle</span>
          </li>
          <li class="tl reveal">
            <span class="tl__time">19:45</span>
            <span class="tl__dot" aria-hidden="true"></span>
            <div class="tl__body">
              <h3>Lever de rideau</h3>
              <p>Allocution de la direction d’UTC ACADEMY.</p>
            </div>
            <span class="tl__tag">Cérémonie</span>
          </li>
          <li class="tl reveal tl--major">
            <span class="tl__time">20:15</span>
            <span class="tl__dot" aria-hidden="true"></span>
            <div class="tl__body">
              <h3>Cérémonie de certification</h3>
              <p>La promotion sortante 2026 reçoit officiellement ses certificats.</p>
            </div>
            <span class="tl__tag">Le moment</span>
          </li>
          <li class="tl reveal">
            <span class="tl__time">21:00</span>
            <span class="tl__dot" aria-hidden="true"></span>
            <div class="tl__body">
              <h3>Parade des alumni</h3>
              <p>Les promotions passées se présentent et partagent leur parcours.</p>
            </div>
            <span class="tl__tag">Alumni</span>
          </li>
          <li class="tl reveal">
            <span class="tl__time">21:30</span>
            <span class="tl__dot" aria-hidden="true"></span>
            <div class="tl__body">
              <h3>Dîner de gala</h3>
              <p>Service à l’assiette et intermèdes musicaux.</p>
            </div>
            <span class="tl__tag">Dîner</span>
          </li>
          <li class="tl reveal">
            <span class="tl__time">22:30</span>
            <span class="tl__dot" aria-hidden="true"></span>
            <div class="tl__body">
              <h3>Trophées d’excellence</h3>
              <p>Remise des distinctions aux apprenants et alumni de l’année.</p>
            </div>
            <span class="tl__tag">Récompenses</span>
          </li>
          <li class="tl reveal">
            <span class="tl__time">23:15</span>
            <span class="tl__dot" aria-hidden="true"></span>
            <div class="tl__body">
              <h3>Show live &amp; DJ set</h3>
              <p>La salle se lève, les lumières baissent, la nuit commence.</p>
            </div>
            <span class="tl__tag">Live</span>
          </li>
          <li class="tl reveal">
            <span class="tl__time">00:00</span>
            <span class="tl__dot" aria-hidden="true"></span>
            <div class="tl__body">
              <h3>After-party</h3>
              <p>Jusqu’au bout de la nuit, entre deux générations.</p>
            </div>
            <span class="tl__tag">Until late</span>
          </li>
        </ol>
      </div>
    </div>
  </section>

  <!-- ============ ALUMNI ============ -->
  <section class="section section--alumni" id="alumni">
    <div class="wrap">
      <header class="sec-head sec-head--center">
        <p class="eyebrow"><span>03</span> Le casting</p>
        <h2 class="h2 reveal">Les alumni <em>à l’honneur</em></h2>
        <p class="sec-head__note reveal">
          Huit visages passés par UTC ACADEMY. Cette année, ils reviennent sur scène —
          et ils ont des choses à raconter.
        </p>
      </header>

      <div class="alumni stagger">
        @foreach($alumni as $person)
          <figure class="alumni__card{{ $person['highlight'] ? ' alumni__card--gold' : '' }}">
            <div class="alumni__photo">
              <img src="{{ asset('gala/img/' . $person['photo']) }}" alt="Portrait de {{ $person['name'] }}" loading="lazy">
              <span class="alumni__ring" aria-hidden="true"></span>
            </div>
            <figcaption>
              <p class="alumni__promo">{{ $person['promo'] }}</p>
              <h3>{{ $person['name'] }}</h3>
              <p class="alumni__role">{{ $person['role'] }}</p>
              @if($person['quote'])
                <blockquote>« {{ $person['quote'] }} »</blockquote>
              @endif
            </figcaption>
          </figure>
        @endforeach
      </div>

      <div class="alumni__banner reveal">
        <div>
          <p class="alumni__banner-kicker">Vous êtes alumni ?</p>
          <p class="alumni__banner-text">Rejoignez la parade et retrouvez votre promotion le 19 décembre.</p>
        </div>
        <button class="btn btn--gold" type="button" data-open-booking data-ticket="standard">
          <span>Réserver ma place</span>
        </button>
      </div>
    </div>
  </section>

  <!-- ============ TICKETS ============ -->
  <section class="section section--tickets" id="tickets">
    <div class="wrap">
      <header class="sec-head sec-head--center">
        <p class="eyebrow"><span>04</span> Billetterie</p>
        <h2 class="h2 reveal">Deux façons de <em>vivre la nuit</em></h2>
        <p class="sec-head__note reveal">Un seul gala, deux expériences. Choisissez la vôtre.</p>
      </header>

      <div class="tickets stagger">

        <article class="tcard" data-tilt>
          <div class="tcard__head">
            <p class="tcard__label">Standard</p>
            <p class="tcard__price"><b>5 000</b><span>FCFA</span></p>
            <p class="tcard__desc">L’expérience complète de la cérémonie.</p>
          </div>
          <ul class="tcard__list">
            <li>Accès à la cérémonie de certification</li>
            <li>Place assise numérotée</li>
            <li>Cocktail de bienvenue</li>
            <li>Badge nominatif</li>
            <li>Accès au photocall &amp; photo officielle</li>
            <li>After-party</li>
          </ul>
          <button class="btn btn--outline tcard__cta" type="button" data-open-booking data-ticket="standard">
            <span>Choisir Standard</span>
          </button>
          <p class="tcard__foot">Par personne · Placement en catégorie</p>
        </article>

        <article class="tcard tcard--vip" data-tilt>
          <span class="tcard__ribbon">Recommandé</span>
          <div class="tcard__head">
            <p class="tcard__label">VIP · Première rangée</p>
            <p class="tcard__price"><b>10 000</b><span>FCFA</span></p>
            <p class="tcard__desc">La nuit d’or, vue depuis le devant de la scène.</p>
          </div>
          <ul class="tcard__list">
            <li>Toutes les attentions Standard</li>
            <li>Table VIP à l’avant-scène</li>
            <li>Dîner de gala · 3 services</li>
            <li>Kit souvenir doré &amp; programme collector</li>
            <li>Photo privilégiée avec les lauréats</li>
            <li>Accès prioritaire à l’after-party</li>
            <li>Nom cité dans le programme officiel</li>
          </ul>
          <button class="btn btn--gold tcard__cta" type="button" data-open-booking data-ticket="vip">
            <span>Choisir VIP</span>
          </button>
          <p class="tcard__foot">Par personne · Places limitées</p>
        </article>

      </div>

      <p class="tickets__note reveal">
        Paiement Mobile Money (MTN / Moov) ou espèces lors du retrait ·
        Confirmation par email · Remboursable jusqu’au 12 décembre 2026
      </p>
    </div>
  </section>

  <!-- ============ COUNTDOWN ============ -->
  <section class="band" id="compte-a-rebours">
    <div class="band__glow" aria-hidden="true"></div>
    <div class="wrap band__inner">
      <div class="band__text reveal">
        <p class="eyebrow"><span>J-<b data-unit="days">18</b></span> Dernier appel</p>
        <h2 class="h2">Le rideau se lève <em>dans</em></h2>
        <p class="lead">Réservez avant le 12 décembre pour figurer dans le programme officiel.</p>
      </div>
      <div class="clock" data-countdown aria-label="Compte à rebours avant le gala">
        <div class="clock__cell"><b data-unit="days">--</b><span>jours</span></div>
        <div class="clock__cell"><b data-unit="hours">--</b><span>heures</span></div>
        <div class="clock__cell"><b data-unit="minutes">--</b><span>minutes</span></div>
        <div class="clock__cell"><b data-unit="seconds">--</b><span>secondes</span></div>
      </div>
    </div>
  </section>

  <!-- ============ FAQ ============ -->
  <section class="section section--faq" id="faq">
    <div class="wrap faq">
      <header class="sec-head">
        <p class="eyebrow"><span>05</span> Infos pratiques</p>
        <h2 class="h2 reveal">Avant de <em>monter sur le tapis</em></h2>
      </header>

      <div class="faq__list stagger">
        <details class="faq__item">
          <summary>Quelle est la tenue exigée ?</summary>
          <p>Tenue de soirée : smoking, costume sombre ou robe longue. Le thème de la nuit est <b>Or &amp; Minuit</b> — un détail doré est toujours bien vu.</p>
        </details>
        <details class="faq__item">
          <summary>Puis-je venir accompagné(e) ?</summary>
          <p>Oui. Chaque billet correspond à une place. Sélectionnez simplement le nombre de places souhaité lors de la réservation (6 maximum par commande).</p>
        </details>
        <details class="faq__item">
          <summary>Comment récupérer mon billet ?</summary>
          <p>Après votre réservation, vous recevez un email de confirmation. Votre billet nominatif, signé par la Directrice des Études, vous attend à l’accueil de l’UTC ACADEMY à Parakou.</p>
        </details>
        <details class="faq__item">
          <summary>Comment se passe le paiement ?</summary>
          <p>Le règlement se fait lors du retrait du billet : Mobile Money (MTN / Moov) ou espèces à l’accueil. Votre place est réservée dès la soumission du formulaire.</p>
        </details>
        <details class="faq__item">
          <summary>Le billet est-il remboursable ?</summary>
          <p>Oui, jusqu’au 12 décembre 2026. Au-delà, le billet reste transférable à une autre personne sur simple message WhatsApp.</p>
        </details>
        <details class="faq__item">
          <summary>Où se déroule exactement le gala ?</summary>
          <p>À Parakou. L’adresse précise de la salle est communiquée avec la confirmation de votre réservation.</p>
        </details>
        <details class="faq__item">
          <summary>Y a-t-il un âge minimum ?</summary>
          <p>Le gala est ouvert à partir de 18 ans. Une pièce d’identité peut être demandée à l’entrée.</p>
        </details>
      </div>
    </div>
  </section>

  <!-- ============ FINALE ============ -->
  <section class="finale" id="reserver">
    <div class="finale__sunburst" aria-hidden="true"></div>
    <div class="finale__glow" aria-hidden="true"></div>
    <div class="wrap finale__inner">
      <p class="eyebrow eyebrow--center reveal"><span>06</span> Dernier appel</p>
      <h2 class="finale__title reveal">Soyez <em>de la première</em>.</h2>
      <p class="finale__lead reveal">
        Une promotion certifiée, des alumni réunis, une salle sous les projecteurs.
        Il ne manque plus que vous.
      </p>
      <div class="finale__cta reveal">
        <button class="btn btn--gold btn--lg" type="button" data-open-booking data-ticket="standard">
          <span>Standard — 5 000 F</span>
        </button>
        <button class="btn btn--outline btn--lg" type="button" data-open-booking data-ticket="vip">
          <span>VIP — 10 000 F</span>
        </button>
      </div>
      <p class="finale__meta reveal">Samedi 19 décembre 2026 · 18h30 · Parakou, Bénin</p>
    </div>
  </section>

</main>

<footer class="footer">
  <div class="wrap footer__grid">
    <div class="footer__brand">
      <span class="brand__plate brand__plate--footer"><img src="{{ asset('gala/img/logo.png') }}" alt="UTC ACADEMY" width="180" height="94" loading="lazy"></span>
      <p>Le pôle éducatif de UTC-SERVICES. Nous formons les talents de demain aux métiers du numérique, à Parakou et au-delà.</p>
    </div>

    <div class="footer__col">
      <h3>Le gala</h3>
      <a href="#affiche">L’affiche</a>
      <a href="#programme">Programme</a>
      <a href="#alumni">Alumni</a>
      <a href="#tickets">Billetterie</a>
    </div>

    <div class="footer__col">
      <h3>L’écosystème</h3>
      <a href="{{ route('academy.index') }}">UTC ACADEMY</a>
      <a href="https://utc.bj" target="_blank" rel="noopener">UTC SERVICES</a>
      <a href="https://utc.bj/shine" target="_blank" rel="noopener">UTC SHINE</a>
      <a href="{{ route('academy.catalog') }}">Nos formations</a>
    </div>

    <div class="footer__col">
      <h3>Contact</h3>
      <p>Parakou, Bénin<br>Quartier Madina, derrière le Collège Privé le Lauréat</p>
      <a href="tel:+2290155990498">+229 01 55 99 04 98</a>
      <a href="mailto:academy@utc-services.bj">academy@utc-services.bj</a>
      <a href="https://wa.me/2290155990498" target="_blank" rel="noopener">WhatsApp</a>
    </div>
  </div>

  <div class="wrap footer__bottom">
    <p>© 2026 UTC ACADEMY. Une initiative de UTC-SERVICES.</p>
    <p>La Nuit d’Or · Gala de certification · Édition 2026</p>
  </div>
</footer>

<!-- ============ MODAL RÉSERVATION ============ -->
<div class="modal" id="booking" role="dialog" aria-modal="true" aria-labelledby="bookingTitle" hidden>
  <div class="modal__backdrop" data-close></div>
  <div class="modal__panel" role="document">
    <button class="modal__close" type="button" data-close aria-label="Fermer la réservation">
      <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="1.4" fill="none" stroke-linecap="round"/></svg>
    </button>

    <div class="booking">
      <aside class="booking__aside">
        <p class="booking__kicker">Réservation</p>
        <h2 class="booking__title" id="bookingTitle">La Nuit<br><em>d’Or</em></h2>
        <p class="booking__when">Samedi 19 décembre 2026<br>18h30 · Parakou, Bénin</p>

        <ol class="steps" aria-label="Étapes de réservation">
          <li data-step-ind="1"><span>1</span><b>Votre billet</b></li>
          <li data-step-ind="2"><span>2</span><b>Vos coordonnées</b></li>
        </ol>

        <div class="booking__total">
          <span>Total au retrait</span>
          <b data-total>5 000 FCFA</b>
        </div>
      </aside>

      <div class="booking__main">
        <form id="bookingForm" action="{{ route('academy.gala.store') }}" method="POST"
              data-open="{{ isset($errors) && $errors->any() ? '1' : '0' }}">
          @csrf
          <input type="hidden" name="ticket_type" value="{{ old('ticket_type', 'standard') }}">
          <input type="hidden" name="quantity" value="{{ old('quantity', 1) }}">

          <section class="step" data-step="1">
            <h3 class="step__title">Choisissez votre expérience</h3>
            <div class="picker">
              <label class="pick">
                <input type="radio" name="ticket" value="standard" @checked(old('ticket_type', 'standard') === 'standard')>
                <span class="pick__body">
                  <span class="pick__top">
                    <span class="pick__name">Standard</span>
                    <span class="pick__price">5 000 F</span>
                  </span>
                  <span class="pick__note">Cérémonie · cocktail · photocall</span>
                </span>
              </label>
              <label class="pick pick--vip">
                <input type="radio" name="ticket" value="vip" @checked(old('ticket_type') === 'vip')>
                <span class="pick__body">
                  <span class="pick__badge">Recommandé</span>
                  <span class="pick__top">
                    <span class="pick__name">VIP</span>
                    <span class="pick__price">10 000 F</span>
                  </span>
                  <span class="pick__note">Table avant-scène · dîner 3 services · kit doré</span>
                </span>
              </label>
            </div>

            <div class="qty">
              <div>
                <span class="qty__label">Nombre de places</span>
                <span class="qty__hint">6 places maximum par commande</span>
              </div>
              <div class="stepper">
                <button type="button" data-qty="-1" aria-label="Retirer une place">−</button>
                <output id="qtyOut" aria-live="polite">{{ old('quantity', 1) }}</output>
                <button type="button" data-qty="1" aria-label="Ajouter une place">+</button>
              </div>
            </div>

            <div class="step__actions">
              <button class="btn btn--gold" type="button" data-next="2"><span>Continuer</span></button>
            </div>
          </section>

          <section class="step" data-step="2" hidden>
            <h3 class="step__title">Vos coordonnées</h3>

            @if(isset($errors) && $errors->any())
              <div class="form-alert" role="alert">
                <ul>
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <div class="fields">
              <label class="field">
                <span>Prénom <i>*</i></span>
                <input type="text" name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" placeholder="Ex. Amina" required>
              </label>
              <label class="field">
                <span>Nom <i>*</i></span>
                <input type="text" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" placeholder="Ex. Dossou" required>
              </label>
              <label class="field">
                <span>WhatsApp <i>*</i></span>
                <input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="+229 01 00 00 00 00" inputmode="tel" required>
              </label>
              <label class="field">
                <span>Email <i>*</i></span>
                <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="vous@exemple.com" required>
              </label>
              <label class="field">
                <span>Vous êtes</span>
                <select name="profile">
                  <option value="Invitée">Invité(e)</option>
                  <option value="Parent / proche d’un lauréat" @selected(old('profile') === 'Parent / proche d’un lauréat')>Parent / proche d’un lauréat</option>
                  <option value="Alumni UTC-ACADEMY" @selected(old('profile') === 'Alumni UTC-ACADEMY')>Alumni UTC-ACADEMY</option>
                  <option value="Apprenant promotion 2026" @selected(old('profile') === 'Apprenant promotion 2026')>Apprenant(e) promotion 2026</option>
                  <option value="Partenaire / entreprise" @selected(old('profile') === 'Partenaire / entreprise')>Partenaire / entreprise</option>
                </select>
              </label>
              <label class="field">
                <span>Promotion <small>(si alumni)</small></span>
                <input type="text" name="promo" value="{{ old('promo') }}" placeholder="Ex. Promotion 1">
              </label>
              <label class="field field--full">
                <span>Message <small>(facultatif)</small></span>
                <input type="text" name="message" value="{{ old('message') }}" placeholder="Une attention particulière, un nom à citer…">
              </label>
            </div>

            <label class="consent">
              <input type="checkbox" name="consent" value="1" @checked(old('consent')) required>
              <span>J’accepte que mes informations soient utilisées pour la réservation et le retrait de mon billet. Confirmation envoyée par email.</span>
            </label>

            <p class="form-error" id="formError" role="alert" hidden></p>

            <div class="step__actions">
              <button class="btn btn--ghost" type="button" data-back="1"><span>Retour</span></button>
              <button class="btn btn--gold" type="submit"><span>Réserver — <b data-total>5 000 FCFA</b></span></button>
            </div>
          </section>

        </form>
      </div>
    </div>
  </div>
</div>

<canvas class="confetti" id="confetti" aria-hidden="true"></canvas>

<script src="{{ asset('gala/script.js') }}"></script>
</body>
</html>
