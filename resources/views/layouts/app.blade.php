{{-- <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="UTC-SERVICES - Centre de formation professionnelle et services numériques à Parakou, Bénin">
    <title>UTC-SERVICES | Excellence Numérique à Parakou</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --primary: #2D3E51;
            --primary-dark: #1A2530;
            --primary-light: #3D5168;
            --accent: #FDD500;
            --accent-dark: #E5C200;
        }

        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 5px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }

        /* Glassmorphism Navbar */
        .navbar-glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        /* Hero Carousel Animation */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .slide-active {
            animation: slideIn 0.8s ease-out;
        }

        /* Button Glow Effect */
        .btn-glow {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .btn-glow::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(253, 213, 0, 0.5);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-glow:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-glow:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(253, 213, 0, 0.4);
        }

        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        /* Partners Carousel */
        @keyframes scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .partners-scroll {
            animation: scroll 30s linear infinite;
        }

        /* Card Hover Effect */
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(45, 62, 81, 0.15);
        }
    </style>
</head>
<body class="bg-white text-gray-900">
    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    <!-- AOS Script -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 100
        });
    </script>
</body>
</html>
 --}}
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="UTC-SERVICES - Solutions numériques, formation professionnelle et innovation à Parakou, Bénin">
    <meta name="theme-color" content="#0B1640">

    <title>@yield('title', 'UTC-SERVICES | Excellence Numérique à Parakou')</title>

    <!-- 1. Fonts (Nouvelle charte : Montserrat + Open Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- 2. Tailwind CSS (Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- 3. AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- 4. Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- 5. Styles globaux minimaux (Complément à app.css) -->
    <style>
        /* Variables CSS de secours pour compatibilité (Nouvelle palette UTC-SERVICES) */
        :root {
            --primary: #0B1640;
            --primary-dark: #060D26;
            --primary-light: #152259;
            --secondary: #1E5CE6;
            --accent: #1FC8C8;
            --accent-dark: #169E9E;
        }

        /* Scrollbar personnalisée aux couleurs du pôle */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #F8FAFC; /* bg-background */
        }
        ::-webkit-scrollbar-thumb {
            background: #0B1640; /* var(--primary) */
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #1E5CE6; /* var(--secondary) */
        }

        /* Composants utilitaires spécifiques */
        .navbar-glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.6);
        }

        .partners-scroll:hover {
            animation-play-state: paused;
        }
    </style>
</head>

{{-- Utilisation des classes sémantiques définies dans app.css --}}
<body class="bg-surface text-text antialiased overflow-x-hidden">

        {{-- =========================================
         GESTION INTELLIGENTE DES NAVBAR & FOOTER
         ========================================= --}}
    
    {{-- Navbar : affiche la navbar spécifique au pôle, ou la navbar par défaut --}}
    @if(request()->routeIs('academy*'))
        {{-- La navbar Academy est déjà gérée dans layouts/academy.blade.php --}}
    @elseif(request()->routeIs('shine*'))
        @include('components.shine-navbar')
    @else
        @include('components.navbar') {{-- Navbar par défaut du site principal --}}
    @endif

    <main class="min-h-screen">
        @yield('content')
        @yield('shine-content') {{-- Sécurité pour les layouts spécifiques --}}
    </main>

    {{-- Footer : même logique d'isolation pour éviter la confusion des liens --}}
    @if(request()->routeIs('academy*'))
        {{-- Le footer Academy est déjà géré dans layouts/academy.blade.php --}}
    @elseif(request()->routeIs('shine*'))
        @include('components.shine-footer')
    @else
        @include('components.footer') {{-- Footer par défaut du site principal --}}
    @endif

    <!-- AOS Initialization -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            AOS.init({
                duration: 800,
                easing: 'ease-out-cubic',
                once: true,
                offset: 80,
                disable: 'mobile' // Optionnel : désactiver sur mobile pour la performance (Règle 12)
            });
        });
    </script>
</body>
</html>
