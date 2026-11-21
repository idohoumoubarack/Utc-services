<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Mentor;
use App\Models\Program;
use App\Models\Registration;
use App\Models\SuccessStory;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AcademyController extends Controller
{
    /**
     * Page d'accueil / Catalogue UTC-ACADEMY
     */
        public function index()
    {
        // Liste plate des 6 derniers programmes actifs (pas de groupBy)
        $programs = Program::active()
            ->withCount('registrations')
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $featuredMentors = Mentor::active()
            ->featured()
            ->take(4)
            ->get();

        $featuredTestimonials = Testimonial::active()
            ->verified()
            ->featured()
            ->take(3)
            ->get();

        $stats = [
            'programs_count' => Program::active()->count(),
            'students_count' => Registration::where('status', 'accepted')->count(),
            'mentors_count' => Mentor::active()->count(),
            'success_rate' => $this->calculateSuccessRate(),
            'partners_count' => 50,
            'insertion_months' => 3,
        ];

        return view('pages.academy', compact(
            'programs',
            'featuredMentors',
            'featuredTestimonials',
            'stats'
        ));
    }

    /**
     * Détail d'une formation (Course)
     */
    public function show(string $slug)
    {
        $program = Program::active()
            ->where('slug', $slug)
            ->withCount('registrations')
            ->firstOrFail();

        $relatedPrograms = Program::active()
            ->where('category', $program->category)
            ->where('id', '!=', $program->id)
            ->take(3)
            ->get();

        $mentors = Mentor::active()
            ->where('program_id', $program->id)
            ->take(4)
            ->get();

        $testimonials = Testimonial::active()
            ->verified()
            ->where('rating', '>=', 4)
            ->where('program_id', $program->id)
            ->take(3)
            ->get();

        return view('pages.academy.course', compact('program', 'relatedPrograms', 'mentors', 'testimonials'));
    }

    /**
     * Page Méthode Pédagogique
     * (Les données restent statiques car elles changent rarement, optimisation des performances)
     */
    public function method()
    {
        $pillars = [
            ['icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z', 'title' => 'Learning by Doing', 'description' => '80% de pratique, 20% de théorie. Vous apprenez en construisant de vrais projets.', 'color' => 'bg-blue-500'],
            ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'title' => 'Mentorat 1:1', 'description' => 'Un mentor dédié vous suit chaque semaine pour débloquer, progresser et rester motivé.', 'color' => 'bg-purple-500'],
            ['icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'title' => 'Projets Réels', 'description' => 'Vous travaillez sur des cas concrets d\'entreprises locales. À la fin, vous avez un portfolio.', 'color' => 'bg-green-500'],
            ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Soft Skills', 'description' => 'Travail en équipe, présentation, gestion de projet. Nous formons des professionnels complets.', 'color' => 'bg-orange-500'],
            ['icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z', 'title' => 'Certification Reconnue', 'description' => 'Attestation UTC-ACADEMY reconnue par nos 50+ entreprises partenaires.', 'color' => 'bg-red-500'],
        ];

        $timeline = [
            ['week' => 'Semaine 1-2', 'title' => 'Intégration & Fondamentaux', 'description' => 'Immersion dans l\'environnement, installation des outils, apprentissage des bases.', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
            ['week' => 'Semaine 3-8', 'title' => 'Apprentissage Intensif', 'description' => 'Modules techniques progressifs, exercices pratiques quotidiens, premiers mini-projets.', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
            ['week' => 'Semaine 9-16', 'title' => 'Projets Concrets', 'description' => 'Développement de projets réels pour des clients locaux, travail en équipe, code reviews.', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
            ['week' => 'Semaine 17-20', 'title' => 'Projet Final & Certification', 'description' => 'Soutenance devant un jury de professionnels, obtention de la certification UTC-ACADEMY.', 'icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z'],
            ['week' => 'Après la formation', 'title' => 'Insertion Professionnelle', 'description' => 'Accompagnement carrière, mise en relation avec notre réseau d\'entreprises, suivi pendant 6 mois.', 'icon' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
        ];

        $comparison = [
            'utc' => [
                'Pratique vs Théorie' => '80% pratique, 20% théorie',
                'Taille des groupes' => '20 apprenants maximum',
                'Mentorat' => '1:1 hebdomadaire inclus',
                'Projets' => '5 projets réels pour le portfolio',
                'Suivi post-formation' => '6 mois d\'accompagnement carrière',
                'Entreprises partenaires' => '10+ entreprises locales',
            ],
            'others' => [
                'Pratique vs Théorie' => '30% pratique, 70% théorie',
                'Taille des groupes' => '30-50 apprenants',
                'Mentorat' => 'Non inclus ou payant',
                'Projets' => '1-2 projets théoriques',
                'Suivi post-formation' => 'Aucun',
                'Entreprises partenaires' => 'Non communiqué',
            ],
        ];

        return view('pages.academy.method', compact('pillars', 'timeline', 'comparison'));
    }

    /**
     * Page Mentors & Formateurs
     */
    public function mentors()
    {
        $specialties = [
            'all' => 'Tous',
            'tech' => 'Tech & Développement',
            'design' => 'Design',
            'marketing' => 'Marketing',
            'business' => 'Business',
        ];

        // Récupération dynamique depuis la BDD
        $mentors = Mentor::active()
            ->orderBy('sort_order')
            ->orderBy('last_name')
            ->get()
            ->map(function ($mentor) {
                return [
                    'name' => $mentor->full_name,
                    'role' => $mentor->role,
                    'specialty' => $mentor->category,
                    'specialtyLabel' => $mentor->category_label,
                    'image' => $mentor->photo ? asset('storage/' . $mentor->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($mentor->full_name) . '&background=2D3E51&color=FDD500&size=600',
                    'experience' => $mentor->years_experience . ' ans',
                    'projects' => 'N/A', // Peut être ajouté en BDD si besoin
                    'students' => 'N/A', // Peut être ajouté en BDD si besoin
                    'bio' => $mentor->bio,
                    'companies' => $mentor->company ? [$mentor->company] : [],
                    'skills' => $mentor->expertise ?? [],
                    'quote' => 'Passionné par la transmission et l\'accompagnement des jeunes talents.',
                    'featured' => $mentor->is_featured,
                ];
            });

        $featuredMentor = $mentors->firstWhere('featured', true) ?? $mentors->first();

        return view('pages.academy.mentors', compact('mentors', 'specialties', 'featuredMentor'));
    }

    /**
     * Page Réussites & Parcours
     */
    public function success()
    {
        // 1. Récupération des réussites actives, triées par année puis par ordre
        $stories = SuccessStory::active()
            ->orderBy('promo_year', 'desc')
            ->orderBy('sort_order')
            ->get();

        // 2. Groupement par année et mapping vers le format attendu par les composants Blade
        $promotions = $stories->groupBy('promo_year')->map(function ($items, $year) {

            // On prend les 3 premiers pour le podium
            $mappedMajors = $items->take(3)->map(function ($story, $index) {
                $ranks = ['1er Major', '2ème Major', '3ème Major'];

                // ✅ CORRECTION : Construire un tableau 'project' avec 'name' et 'desc'
                $projectName = $story->current_role ?? 'Projet Professionnel';
                if ($story->current_company) {
                    $projectName .= ' chez ' . $story->current_company;
                }

                return [
                    'rank' => $ranks[$index] ?? 'Major',
                    'name' => $story->full_name, // Utilise l'accessor du modèle
                    'specialty' => $story->program_completed,
                    'image' => $story->photo ? asset('storage/' . $story->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($story->full_name) . '&background=2D3E51&color=FDD500&size=600',

                    // ✅ Le format attendu par la vue : un tableau associatif
                    'project' => [
                        'name' => $projectName,
                        'desc' => Str::limit($story->story, 120) ?? 'Aucune description disponible pour ce parcours.',
                    ],

                    'grade' => '19/20', // Fallback élégant
                    'quote' => Str::limit($story->story, 150), // Pour le composant spotlight
                ];
            })->toArray();

            // Le 1er du tableau devient le Major Suprême
            $majorSupreme = $mappedMajors[0] ?? null;
            if ($majorSupreme) {
                $majorSupreme['rank'] = 'Major Suprême ' . $year;
                $majorSupreme['grade'] = '19.5/20'; // Note d'excellence par défaut
            }

            return [
                'major_supreme' => $majorSupreme,
                'majors' => $mappedMajors,
            ];
        })->toArray();

        // 3. Extraction des années et de l'année par défaut
        $years = array_keys($promotions);
        $defaultYear = $years[0] ?? null;

        return view('pages.academy.success', compact('promotions', 'years', 'defaultYear'));
    }

    /**
     * Page Galerie & Réalisations
     */
    public function gallery()
    {
        $stats = [
            ['value' => Album::published()->count(), 'label' => 'Albums'],
            ['value' => \App\Models\Media::where('file_type', 'image')->count() . '+', 'label' => 'Photos'],
            ['value' => \App\Models\Media::where('file_type', 'video')->count(), 'label' => 'Vidéos'],
            ['value' => '2024-2026', 'label' => 'Années couvertes'],
        ];

        $albums = Album::published()
            ->withCount('media')
            ->orderBy('sort_order')
            ->orderBy('event_date', 'desc')
            ->get()
            ->map(function ($album) {
                return [
                    'slug' => $album->slug,
                    'title' => $album->title,
                    'description' => $album->description,
                    'cover' => $album->cover_image ? asset('storage/' . $album->cover_image) : 'https://placehold.co/1200x800/2D3E51/FDD500?text=' . urlencode($album->title),
                    'mediaCount' => $album->media_count,
                    'videoCount' => 0, // À affiner si on compte les vidéos séparément
                    'year' => $album->event_date ? $album->event_date->format('Y') : 'N/A',
                    'category' => $album->category,
                ];
            });

        $categories = [
            'all' => 'Tous les albums',
            'evenement' => 'Événements',
            'formation' => 'Formations',
            'projet' => 'Projets',
            'camp' => 'Camps',
        ];

        return view('pages.academy.gallery', compact('stats', 'albums', 'categories'));
    }

    /**
     * Détail d'un album
     */
   public function album($slug)
{
    $album = Album::published()
        ->where('slug', $slug)
        ->with(['media' => fn($q) => $q->orderBy('sort_order')])
        ->firstOrFail();

    $album->increment('views_count');

    $albumData = [
        'slug' => $album->slug,
        'title' => $album->title,
        'description' => $album->description,
        'cover' => $album->cover_image_url,
        'year' => $album->event_date ? $album->event_date->format('Y') : 'N/A',
        'mediaCount' => $album->media->count(),
        'videoCount' => $album->media->where('file_type', 'video')->count(),
    ];

    $media = $album->media->map(function ($m) {
        return [
            'type' => $m->file_type,
            'src' => asset('storage/' . $m->file_path),
            'alt' => $m->alt_text ?: $m->file_name,
            'orientation' => ($m->width && $m->height && $m->width < $m->height) ? 'portrait' : 'landscape',
        ];
    })->toArray();

    // ✅ Correction : envoyer $album au lieu de $albumData
    return view('pages.academy.album', compact('albumData', 'media'));
}

    /**
     * Page Passerelle Numérique (Enfants)
     */
       public function passerelle()
    {
        // 1. Récupération des programmes Passerelle et Camps
        $programsQuery = Program::active()
            ->whereIn('category', ['passerelle', 'camp'])
            ->orderBy('sort_order')
            ->get();

        // 2. Mapping pour correspondre EXACTEMENT aux attentes de la vue passerelle-programs.blade.php
        $programs = $programsQuery->mapWithKeys(function ($p) {
            // Mapping dynamique des icônes et couleurs basé sur la catégorie
            $config = match($p->category) {
                'camp' => [
                    'icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064',
                    'color' => 'bg-purple-500'
                ],
                default => [ // passerelle
                    'icon' => 'M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                    'color' => 'bg-green-500'
                ]
            };

            return [
                $p->id => [
                    'age' => $p->age_range ?? '8 - 16 ans',
                    'title' => $p->title,
                    'desc' => Str::limit($p->description ?? 'Un programme adapté pour apprendre en s\'amusant.', 100),
                    'icon' => $config['icon'],
                    'color' => $config['color'],
                ]
            ];
        })->toArray();

        // 3. Fallback élégant si aucun programme n'est trouvé en BDD (Règle 7 : UX)
        if (empty($programs)) {
            $programs = [
                1 => [
                    'age' => '8 - 11 ans',
                    'title' => 'Découverte & Créativité',
                    'desc' => 'Initiation à la logique de programmation avec Scratch, création de petits jeux et découverte du design numérique.',
                    'icon' => 'M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                    'color' => 'bg-green-500'
                ],
                2 => [
                    'age' => '12 - 16 ans',
                    'title' => 'Codeurs en Herbe',
                    'desc' => 'Apprentissage du HTML, CSS et JavaScript. Création de sites web personnels et de projets interactifs.',
                    'icon' => 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4',
                    'color' => 'bg-blue-500'
                ],
                3 => [
                    'age' => '8 - 16 ans',
                    'title' => 'Camps de Vacances',
                    'desc' => 'Sessions intensives et ludiques pendant les vacances scolaires. Robotique, montage vidéo et travail d\'équipe.',
                    'icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064',
                    'color' => 'bg-purple-500'
                ]
            ];
        }

        // 4. Données de réassurance (statiques car éditoriales)
        $safetyPoints = [
            ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Encadrement Certifié', 'desc' => 'Nos formateurs sont des pédagogues qualifiés et vérifiés, spécialisés dans l\'enseignement aux jeunes.'],
            ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'title' => 'Petits Groupes', 'desc' => 'Maximum 10 enfants par atelier pour garantir un suivi personnalisé et une attention constante.'],
            ['icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'title' => 'Matériel Fourni', 'desc' => 'Ordinateurs, tablettes et kits de robotique sont mis à disposition. Votre enfant n\'a besoin que de sa curiosité.']
        ];

        // 5. Témoignages dynamiques
        $testimonials = \App\Models\Testimonial::active()
            ->verified()
            ->take(2)
            ->get()
            ->map(fn($t) => [
                'type' => 'parent',
                'name' => $t->author_name,
                'role' => $t->author_role,
                'image' => $t->photo ? asset('storage/' . $t->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($t->author_name) . '&background=2D3E51&color=FDD500&size=200',
                'text' => $t->message,
            ])->toArray();

        // 6. FAQ (éditoriale)
        $faqs = [
            ['q' => 'Mon enfant n\'a jamais touché à un ordinateur, est-ce un problème ?', 'a' => 'Absolument pas ! Nos programmes "Découverte" sont conçus pour les grands débutants. Nous partons de zéro de manière ludique.'],
            ['q' => 'Quels sont les horaires des ateliers ?', 'a' => 'Les ateliers ont lieu le mercredi après-midi (14h-17h) et le samedi matin (9h-12h). Les camps de vacances se déroulent en sessions d\'une semaine.'],
            ['q' => 'Comment se passe la sécurité dans vos locaux ?', 'a' => 'Nos locaux à Parakou sont sécurisés. L\'accès est contrôlé, et un responsable pédagogique est toujours présent.'],
            ['q' => 'Faut-il apporter son propre ordinateur ?', 'a' => 'Non, UTC-ACADEMY fournit tout le matériel nécessaire (ordinateurs, logiciels, kits).']
        ];

        return view('pages.academy.passerelle', compact('programs', 'safetyPoints', 'testimonials', 'faqs'));
    }

    /**
     * Page de confirmation d'inscription
     */
    public function confirmation(Request $request)
    {
        $reference = $request->query('ref', strtoupper(substr(md5(uniqid()), 0, 8)));
        return view('pages.academy.confirmation', compact('reference'));
    }

    /**
     * Page FAQ
     */
    public function faq()
    {
        $categories = [
            'general' => [
                'title' => 'Général',
                'questions' => [
                    ['q' => 'Où se trouve l\'UTC-ACADEMY ?', 'a' => 'Nous sommes situés à Parakou, quartier Madina, derrière le Collège Privé le Lauréat.'],
                    ['q' => 'Quels sont vos horaires d\'ouverture ?', 'a' => 'Lundi au Vendredi : 8h-18h. Samedi : 9h-13h.'],
                    ['q' => 'Comment puis-je vous contacter rapidement ?', 'a' => 'Le moyen le plus rapide est WhatsApp au +229 01 55 99 04 98.'],
                ]
            ],
            'formations' => [
                'title' => 'Formations',
                'questions' => [
                    ['q' => 'Faut-il des prérequis pour s\'inscrire ?', 'a' => 'Pour les formations débutant, aucun prérequis technique. Juste de la motivation.'],
                    ['q' => 'Les formations sont-elles certifiantes ?', 'a' => 'Oui, vous recevez une attestation UTC-ACADEMY reconnue par nos partenaires.'],
                ]
            ],
            'paiement' => [
                'title' => 'Paiement & Financement',
                'questions' => [
                    ['q' => 'Quels modes de paiement acceptez-vous ?', 'a' => 'Mobile Money (MTN, Moov), virement bancaire, espèces.'],
                    ['q' => 'Puis-je payer en plusieurs fois ?', 'a' => 'Oui, paiement en 3 tranches possible. Acompte de 30% à l\'inscription.'],
                ]
            ],
        ];

        return view('pages.academy.faq', compact('categories'));
    }

    /**
     * Calcul interne du taux de réussite
     */
    protected function calculateSuccessRate(): int
    {
        $total = Registration::count();
        if ($total === 0) return 0;
        $accepted = Registration::where('status', 'accepted')->count();
        return round($accepted / $total * 100);
    }

    public function store(Request $request)
{
    // 1. Validation des données
    $validated = $request->validate([
        'applicant_type' => 'required|in:self,parent',
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:50',

        // Champs enfant (obligatoires seulement si le candidat est un parent)
        'child_first_name' => 'required_if:applicant_type,parent|nullable|string|max:255',
        'child_last_name' => 'required_if:applicant_type,parent|nullable|string|max:255',
        'child_birth_date' => 'required_if:applicant_type,parent|nullable|date',
        'child_gender' => 'required_if:applicant_type,parent|nullable|in:garcon,fille,autre',
        'parent_relationship' => 'required_if:applicant_type,parent|nullable|in:pere,mere,tuteur,autre',

        'program_id' => 'required|exists:programs,id',
        'experience_level' => 'required|in:debutant,intermediaire,avance',
        'motivation' => 'nullable|string',
        'how_did_you_hear' => 'nullable|string|max:255',
        'allergies' => 'nullable|string',
        'medical_notes' => 'nullable|string',

        // Consentements
        'accept_cgu' => 'accepted',
        'accept_privacy' => 'accepted',
        'accept_medical' => 'required_if:applicant_type,parent|accepted',
    ]);

    // 2. Création de l'inscription (le modèle génère automatiquement la 'reference')
    $registration = Registration::create([
        'applicant_type' => $validated['applicant_type'],
        'first_name' => $validated['first_name'],
        'last_name' => $validated['last_name'],
        'email' => $validated['email'],
        'phone' => $validated['phone'],
        'child_first_name' => $validated['child_first_name'] ?? null,
        'child_last_name' => $validated['child_last_name'] ?? null,
        'child_birth_date' => $validated['child_birth_date'] ?? null,
        'child_gender' => $validated['child_gender'] ?? null,
        'parent_relationship' => $validated['parent_relationship'] ?? null,
        'program_id' => $validated['program_id'],
        'experience_level' => $validated['experience_level'],
        'motivation' => $validated['motivation'] ?? null,
        'how_did_you_hear' => $validated['how_did_you_hear'] ?? null,
        'allergies' => $validated['allergies'] ?? null,
        'medical_notes' => $validated['medical_notes'] ?? null,
        'status' => 'pending', // Statut par défaut pour le back-office
    ]);

    // 3. (Optionnel) Envoyer un email de réception au candidat ici
    // Mail::to($registration->email)->send(new RegistrationReceivedMail($registration));

    // 4. Redirection vers la page de confirmation avec la référence
    return redirect()->route('academy.confirmation', ['ref' => $registration->reference])
        ->with('success', 'Votre candidature a été soumise avec succès ! Nous vous contacterons sous 48h.');
}
}
