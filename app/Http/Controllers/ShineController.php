<?php

namespace App\Http\Controllers;

use App\Models\Advisor;
use App\Models\Article;
use App\Models\IncubationProgram;
use App\Models\ShineEvent;
use App\Models\Startup;
use Illuminate\Http\Request;

class ShineController extends Controller
{
    public function index()
{
    // Récupération dynamique des 3 programmes d'incubation actifs
    $programsQuery = \App\Models\IncubationProgram::active()
        ->orderBy('sort_order')
        ->take(3)
        ->get();

    // Mapping vers la structure attendue par le composant
    $programs = $programsQuery->map(function ($p, $index) {
        // Mapping des icônes SVG par slug/titre (les icônes ne sont pas en BDD)
        $iconMap = [
            'ideation' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z',
            'incubation' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z',
            'acceleration' => 'M13 10V3L4 14h7v7l9-11h-7z',
        ];

        // Détection du slug pour l'icône (fallback sur l'index)
        $slug = $p->slug ?? '';
        $icon = $iconMap[$slug] ?? array_values($iconMap)[$index] ?? $iconMap['ideation'];

        return [
            'title' => $p->title,
            'duration' => $p->duration,
            'desc' => \Illuminate\Support\Str::limit($p->description, 120),
            'icon' => $icon,
            'featured' => $index === 1, // Le 2ème programme (Incubation) est marqué "Populaire"
            'slug' => $p->slug,
        ];
    })->toArray();

    // Fallback élégant si la BDD est vide (Règle 7 : UX)
    if (empty($programs)) {
        $programs = [
            [
                'title' => 'Idéation',
                'duration' => '3 Mois',
                'desc' => 'Valide ton idée, construis ton Business Model Canvas et prépare ton pitch.',
                'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z',
                'featured' => false,
                'slug' => 'ideation',
            ],
            [
                'title' => 'Incubation',
                'duration' => '6 Mois',
                'desc' => 'Développe ton MVP, acquiers tes premiers clients et structure ton équipe.',
                'icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z',
                'featured' => true,
                'slug' => 'incubation',
            ],
            [
                'title' => 'Accélération',
                'duration' => '3 Mois',
                'desc' => 'Scale ton business, lève des fonds et connecte-toi aux investisseurs.',
                'icon' => 'M13 10V3L4 14h7v7l9-11h-7z',
                'featured' => false,
                'slug' => 'acceleration',
            ],
        ];
    }
    // ... (garder le code des $programs que nous avons fait précédemment) ...

    // 1. Récupération de la Startup à la une (Featured)
    $featuredModel = \App\Models\Startup::active()->featured()->first();

    // 2. Mapping des données pour la vue
    $featuredStartup = $featuredModel ? [
        'name' => $featuredModel->name,
        'founder' => $featuredModel->founder,
        'quote' => $featuredModel->description, // On utilise la description comme témoignage
        'cohort' => $featuredModel->created_at->format('Y'),
        'image' => $featuredModel->image_url,
        'metrics' => $featuredModel->metrics ?? [
            ['label' => 'Transactions/mois', 'value' => '1000+'],
            ['label' => 'Employés', 'value' => '5'],
            ['label' => 'FCFA Levés', 'value' => '2M']
        ]
    ] : null;

    return view('pages.shine', compact('programs', 'featuredStartup'));
}

    public function programs()
    {
        // Récupération dynamique des programmes d'incubation actifs
        $programsQuery = IncubationProgram::active()
            ->orderBy('sort_order')
            ->get();

        // Mapping vers la structure attendue par la vue
        $programs = $programsQuery->map(function ($p) {
            return [
                'id' => $p->slug,
                'title' => $p->title,
                'subtitle' => $p->subtitle,
                'duration' => $p->duration,
                'target' => $p->target,
                'format' => $p->format,
                'description' => $p->description,
                'modules' => $p->modules ?? [],
                'benefits' => $p->benefits ?? [],
            ];
        })->toArray();

        // Fallback élégant si aucun programme n'est en BDD (Règle 7 : UX)
        if (empty($programs)) {
            $programs = [
                [
                    'id' => 'ideation',
                    'title' => 'Idéation & Conception',
                    'subtitle' => 'Transformez une idée brute en concept structuré.',
                    'duration' => '3 Mois',
                    'target' => 'Étudiants & Porteurs d\'idées',
                    'format' => 'Présentiel & Ateliers',
                    'description' => 'Ce programme est conçu pour ceux qui ont une idée mais ne savent pas par où commencer.',
                    'modules' => ['Design Thinking & Empathie', 'Étude de marché locale', 'Business Model Canvas'],
                    'benefits' => ['Accès à l\'espace coworking', 'Mentorat hebdomadaire']
                ],
                [
                    'id' => 'incubation',
                    'title' => 'Incubation & Lancement',
                    'subtitle' => 'Construisez votre MVP et acquérez vos premiers utilisateurs.',
                    'duration' => '6 Mois',
                    'target' => 'Jeunes diplômés & Projets validés',
                    'format' => 'Hybride (Coworking + Remote)',
                    'description' => 'Le cœur de notre accompagnement. Vous avez une idée validée ? Nous vous donnons les outils pour lancer.',
                    'modules' => ['Développement MVP', 'Stratégie Go-to-Market', 'Structuration juridique'],
                    'benefits' => ['Bureau dédié', 'Accès au réseau de mentors', 'Présentation au Demo Day']
                ],
                [
                    'id' => 'acceleration',
                    'title' => 'Accélération & Croissance',
                    'subtitle' => 'Passez à l\'échelle et structurez votre levée de fonds.',
                    'duration' => '3 Mois',
                    'target' => 'Startups lancées (Traction)',
                    'format' => 'Sur mesure & Intensif',
                    'description' => 'Réservé aux projets ayant déjà une traction sur le marché.',
                    'modules' => ['Growth Hacking & Scale', 'Recrutement & Management', 'Pitch Deck Investisseur'],
                    'benefits' => ['Accès VIP au réseau d\'investisseurs', 'Coaching exécutif 1:1']
                ]
            ];
        }

        return view('pages.shine.programs', compact('programs'));
    }

    public function startups()
    {
        $categories = [
            'all' => 'Tous',
            'fintech' => 'FinTech',
            'edtech' => 'EdTech',
            'agritech' => 'AgriTech',
            'ecommerce' => 'E-commerce',
            'services' => 'Services'
        ];

        // Startup featured (à la une)
        $featuredModel = Startup::active()->featured()->first();

        $featured = $featuredModel ? [
            'name' => $featuredModel->name,
            'founder' => $featuredModel->founder,
            'sector' => $featuredModel->sector_label,
            'description' => $featuredModel->description,
            'metrics' => $featuredModel->metrics ?? [
                ['label' => 'Produit', 'value' => 'Lancé'],
                ['label' => 'Équipe', 'value' => 'N/A']
            ],
            'image' => $featuredModel->image_url,
        ] : [
            'name' => 'AgriConnect Bénin',
            'founder' => 'Marc & Amina',
            'sector' => 'AgriTech',
            'description' => 'Plateforme de mise en relation directe entre les coopératives agricoles du Borgou et les restaurateurs de Parakou.',
            'metrics' => [
                ['label' => 'Producteurs', 'value' => '120+'],
                ['label' => 'Transactions/mois', 'value' => '850+'],
                ['label' => 'Équipe', 'value' => '4 personnes']
            ],
            'image' => 'https://images.unsplash.com/photo-1605000797499-95a51c5269ae?w=1200&q=80'
        ];

        // Toutes les startups actives
        $startupsQuery = Startup::active()->orderBy('name')->get();

        $startups = $startupsQuery->map(function ($s) {
            return [
                'name' => $s->name,
                'founder' => $s->founder,
                'sector' => $s->sector,
                'stage' => $s->stage,
                'description' => $s->description,
                'metric' => $s->metric ?? 'En développement',
                'image' => $s->image_url,
            ];
        })->toArray();

        // Fallback si aucune startup en BDD
        if (empty($startups)) {
            $startups = [
                [
                    'name' => 'PayFacile',
                    'founder' => 'Jean K.',
                    'sector' => 'fintech',
                    'stage' => 'Lancé',
                    'description' => 'Solution de paiement par QR code pour les petits commerces de Parakou.',
                    'metric' => '2 000+ marchands',
                    'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=600&q=80'
                ],
                [
                    'name' => 'EduQuiz',
                    'founder' => 'Sarah D.',
                    'sector' => 'edtech',
                    'stage' => 'Lancé',
                    'description' => 'Application mobile de révision par gamification pour les élèves du secondaire.',
                    'metric' => '15 000+ téléchargements',
                    'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=600&q=80'
                ]
            ];
        }

        return view('pages.shine.startups', compact('categories', 'featured', 'startups'));
    }

public function mentors()
{
    $categories = [
        'all' => 'Tous les experts',
        'tech' => 'Tech & Produit',
        'business' => 'Business & Stratégie',
        'marketing' => 'Marketing & Growth',
        'legal' => 'Juridique & Finance'
    ];

    // Advisors actifs
    $advisorsQuery = Advisor::active()
        ->orderBy('sort_order')
        ->orderBy('name')
        ->get();

    $mentors = $advisorsQuery->map(function ($a) {
        // ✅ CORRECTION : Aplatir le tableau d'objets JSON en tableau de chaînes simples
        $expertiseList = [];
        if (is_array($a->expertise)) {
            foreach ($a->expertise as $exp) {
                if (is_array($exp) && isset($exp['item'])) {
                    $expertiseList[] = $exp['item'];
                } elseif (is_string($exp)) {
                    $expertiseList[] = $exp;
                }
            }
        }

        return [
            'name' => $a->name,
            'role' => $a->role,
            'category' => $a->category,
            'expertise' => $expertiseList,
            'bio' => $a->bio,
            'image' => $a->photo_url,
            'linkedin' => $a->linkedin ?? '#',
        ];
    })->toArray();

    // ✅ NOUVEAU : Calcul des statistiques dynamiques
    $stats = [
        'mentors' => Advisor::active()->count(),
        'startups' => Startup::active()->count(),
        'years' => 150, // Fallback (ou sum de years_experience si colonne ajoutée)
        'countries' => 12, // Fallback
    ];

    // Fallback si aucun advisor en BDD
    if (empty($mentors)) {
        $mentors = [
            [
                'name' => 'Ing. Jean-Marc Dossou',
                'role' => 'CTO & Architecte Logiciel',
                'category' => 'tech',
                'expertise' => ['React', 'Node.js', 'Cloud AWS', 'Scalabilité'],
                'bio' => '10 ans d\'expérience dans la conception d\'architectures robustes.',
                'image' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=600&q=80',
                'linkedin' => '#'
            ],
            [
                'name' => 'Amina Sossou, MBA',
                'role' => 'Stratège Business & Investissement',
                'category' => 'business',
                'expertise' => ['Business Model', 'Levée de fonds', 'Pitch Deck'],
                'bio' => 'Business Angel active et consultante en stratégie.',
                'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=600&q=80',
                'linkedin' => '#'
            ]
        ];
    }

    return view('pages.shine.mentors', compact('categories', 'mentors', 'stats'));
}

    public function events()
    {
        $categories = [
            'all' => 'Tous les événements',
            'pitch' => 'Pitch Nights',
            'workshop' => 'Workshops',
            'hackathon' => 'Hackathons',
            'demo' => 'Demo Days'
        ];

        // Événements à venir
        $upcomingQuery = ShineEvent::active()
            ->upcoming()
            ->orderBy('event_date')
            ->get();

        $upcomingEvents = $upcomingQuery->map(function ($e) {
            return [
                'title' => $e->title,
                'date' => $e->event_date->format('d'),
                'month' => $e->event_date->format('M'),
                'time' => $e->time,
                'location' => $e->location,
                'type' => $e->type,
                'description' => $e->description,
                'spots' => $e->spots,
            ];
        })->toArray();

        // Événements passés
        $pastQuery = ShineEvent::active()
            ->past()
            ->orderBy('event_date', 'desc')
            ->get();

        $pastEvents = $pastQuery->map(function ($e) {
            return [
                'title' => $e->title,
                'image' => $e->image_url,
                'metric' => $e->spots . ' participants',
                'type' => $e->type,
            ];
        })->toArray();

        // Fallbacks si aucun événement en BDD
        if (empty($upcomingEvents)) {
            $upcomingEvents = [
                [
                    'title' => 'Pitch Night #4 : Fintech & Mobile Money',
                    'date' => '15',
                    'month' => 'SEP',
                    'time' => '18h00 - 21h00',
                    'location' => 'UTC-SERVICES HQ, Parakou',
                    'type' => 'pitch',
                    'description' => 'Venez découvrir 5 startups innovantes dans le secteur financier.',
                    'spots' => 45
                ],
                [
                    'title' => 'Workshop : Valider son idée en 48h',
                    'date' => '22',
                    'month' => 'SEP',
                    'time' => '09h00 - 13h00',
                    'location' => 'En présentiel & En ligne',
                    'type' => 'workshop',
                    'description' => 'Apprenez les techniques de Customer Discovery.',
                    'spots' => 20
                ]
            ];
        }

        if (empty($pastEvents)) {
            $pastEvents = [
                [
                    'title' => 'Hackathon EdTech 2025',
                    'image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=800&q=80',
                    'metric' => '12 équipes, 48h',
                    'type' => 'hackathon'
                ],
                [
                    'title' => 'Pitch Night #3 : E-commerce',
                    'image' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?w=800&q=80',
                    'metric' => '80 participants',
                    'type' => 'pitch'
                ]
            ];
        }

        return view('pages.shine.events', compact('categories', 'upcomingEvents', 'pastEvents'));
    }

    public function resources()
    {
        $categories = [
            'all' => 'Tous les sujets',
            'ideation' => 'Idéation',
            'tech' => 'Tech & Produit',
            'finance' => 'Finance & Légal',
            'growth' => 'Marketing & Vente',
            'stories' => 'Success Stories'
        ];

        // Article featured (à la une)
        $featuredModel = Article::active()->featured()->first();

        $featured = $featuredModel ? [
            'category' => $featuredModel->category_label,
            'title' => $featuredModel->title,
            'slug' => $featuredModel->slug, // ✅ AJOUTÉ pour la cohérence
            'excerpt' => $featuredModel->excerpt,
            'author' => $featuredModel->author,
            'role' => $featuredModel->role ?? 'Contributeur',
            'date' => $featuredModel->published_at->format('d M Y'),
            'readTime' => $featuredModel->read_time ?? '5 min',
            'image' => $featuredModel->image_url,
        ] : null;

        // Tous les articles actifs
        $articlesQuery = Article::active()
            ->orderBy('published_at', 'desc')
            ->get();

        $articles = $articlesQuery->map(function ($a) {
            return [
                'title' => $a->title,
                'slug' => $a->slug, // ✅ CRUCIAL : C'est cette ligne qui manquait ou était incomplète
                'category' => $a->category,
                'excerpt' => $a->excerpt,
                'author' => $a->author,
                'date' => $a->published_at->format('d M Y'),
                'readTime' => $a->read_time ?? '5 min',
                'image' => $a->image_url,
            ];
        })->toArray();

        // Fallback si aucun article en BDD
        if (empty($articles)) {
            $articles = [
                [
                    'title' => 'Comment intégrer le Mobile Money (MTN/Moov) dans ton MVP.',
                    'slug' => 'integrer-mobile-money-mvp', // ✅ Fallback avec slug
                    'category' => 'tech',
                    'excerpt' => 'Tutoriel technique pour connecter les APIs de paiement locales.',
                    'author' => 'Ing. Paul H.',
                    'date' => '05 Sept 2026',
                    'readTime' => '8 min',
                    'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=600&q=80'
                ]
            ];
        }

        return view('pages.shine.resources', compact('categories', 'featured', 'articles'));
    }



public function articleShow($slug)
{
    // 1. Récupération de l'article ou 404
    $article = Article::active()
        ->where('slug', $slug)
        ->firstOrFail();

    // 2. Articles liés (même catégorie)
    $relatedArticles = Article::related($article, 3)->get()->map(function ($a) {
        return [
            'title' => $a->title,
            'slug' => $a->slug,
            'category' => $a->category_label,
            'categoryColor' => $a->category_color,
            'image' => $a->image_url,
            'date' => $a->formatted_date,
            'readTime' => $a->reading_time,
        ];
    })->toArray();

    // 3. Articles récents (sidebar)
    $recentArticles = Article::active()
        ->where('id', '!=', $article->id)
        ->orderBy('published_at', 'desc')
        ->take(4)
        ->get()
        ->map(fn($a) => [
            'title' => $a->title,
            'slug' => $a->slug,
            'date' => $a->formatted_date,
            'readTime' => $a->reading_time,
        ])
        ->toArray();

    // 4. Navigation précédent/suivant
    $previousArticle = Article::active()
        ->where('published_at', '<', $article->published_at)
        ->orderBy('published_at', 'desc')
        ->first();

    $nextArticle = Article::active()
        ->where('published_at', '>', $article->published_at)
        ->orderBy('published_at', 'asc')
        ->first();

    return view('pages.shine.article', compact(
        'article',
        'relatedArticles',
        'recentArticles',
        'previousArticle',
        'nextArticle'
    ));
}
}
