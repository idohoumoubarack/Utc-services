<?php

namespace App\Http\Controllers\Academy;

use App\Http\Controllers\Controller;
use App\Models\Mentor;
use App\Models\Program;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Affiche le catalogue des formations avec filtres
     */
       public function index(Request $request)
    {
        $query = Program::active()->withCount('registrations');

        // Application des filtres dynamiques
        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }
        if ($request->has('level') && $request->level !== 'all') {
            $query->where('level', $request->level);
        }
        if ($request->has('format') && $request->format !== 'all') {
            $query->where('format', $request->format);
        }
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // ✅ CORRECTION : Utiliser paginate(9) au lieu de get() pour la performance
        $programs = $query->orderBy('sort_order')->orderBy('created_at', 'desc')->paginate(9);

        $categories = [
            'all' => 'Toutes les catégories',
            'formation' => 'Formations professionnelles',
            'passerelle' => 'Passerelles Numériques',
            'camp' => 'Camps de vacances',
        ];

        $levels = [
            'all' => 'Tous les niveaux',
            'debutant' => 'Débutant',
            'intermediaire' => 'Intermédiaire',
            'avance' => 'Avancé',
        ];

        $formats = [
            'all' => 'Tous les formats',
            'presentiel' => 'Présentiel',
            'hybride' => 'Hybride',
            'en-ligne' => 'En ligne',
        ];

        return view('pages.academy.catalog', compact('programs', 'categories', 'levels', 'formats'));
    }

    /**
     * Affiche le détail d'une formation spécifique
     */
    public function show($slug)
    {
        // 1. Récupération du programme ou 404
        $program = Program::active()
            ->where('slug', $slug)
            ->withCount('registrations')
            ->firstOrFail();

        // 2. Formatage des données pour correspondre à la structure attendue par la vue existante
        $course = [
            'title' => $program->title,
            'subtitle' => $program->subtitle ?? 'Une formation d\'excellence pour maîtriser les compétences numériques de demain.',
            'image' => $program->cover_image ? asset('storage/' . $program->cover_image) : 'https://placehold.co/1920x1080/2D3E51/FDD500?text=' . urlencode($program->title),
            'duration' => $program->duration,
            'level' => $program->level_label,
            'format' => $program->format_label ?? 'Présentiel',
            'nextSession' => $program->next_session ?? 'Prochainement',
            'price' => $program->price ? number_format($program->price, 0, ',', ' ') : 'Nous consulter',
            'priceOld' => null,
            'currency' => 'FCFA',
            'rating' => '4.9',
            'students' => $program->registrations_count,
            'category' => $program->category_label,
            'categoryColor' => match($program->category) {
                'formation' => 'bg-blue-500',
                'passerelle' => 'bg-green-500',
                'camp' => 'bg-purple-500',
                default => 'bg-gray-500',
            },
        ];

        // 3. Traitement robuste des compétences (Outcomes)
        $rawOutcomes = $program->outcomes;
        $outcomes = [];

        if (is_array($rawOutcomes) && !empty($rawOutcomes)) {
            foreach ($rawOutcomes as $item) {
                if (is_array($item) && isset($item['item'])) {
                    $outcomes[] = $item['item'];
                } elseif (is_string($item)) {
                    $outcomes[] = $item;
                }
            }
        }

        if (empty($outcomes)) {
            $outcomes = [
                'Acquérir des compétences pratiques et opérationnelles',
                'Travailler sur des projets concrets et réels',
                'Bénéficier d\'un mentorat personnalisé',
                'Obtenir une certification reconnue par les entreprises',
            ];
        }

        // 4. Traitement robuste du programme (Syllabus/Modules)
        $rawModules = $program->modules;
        $syllabus = [];

        if (is_array($rawModules) && !empty($rawModules)) {
            foreach ($rawModules as $module) {
                if (is_array($module) && isset($module['title'])) {
                    $syllabus[] = $module;
                } else {
                    $syllabus[] = [
                        'title' => is_string($module) ? $module : 'Module',
                        'duration' => 'Variable',
                        'lessons' => ['Contenu du module']
                    ];
                }
            }
        }

        if (empty($syllabus)) {
            $syllabus = [
                [
                    'title' => 'Module 1 : Fondamentaux',
                    'duration' => 'Quelques semaines',
                    'lessons' => ['Introduction et bases essentielles', 'Premiers pas pratiques', 'Projet guidé'],
                ],
                [
                    'title' => 'Module 2 : Approfondissement',
                    'duration' => 'Quelques semaines',
                    'lessons' => ['Concepts avancés', 'Mise en pratique', 'Projet intermédiaire'],
                ],
                [
                    'title' => 'Module 3 : Projet Final',
                    'duration' => 'Quelques semaines',
                    'lessons' => ['Conception du projet', 'Développement et tests', 'Soutenance devant jury'],
                ],
            ];
        }

        // 5. Mentor associé (ou mentor en vedette par défaut)
        $mentorModel = \App\Models\Mentor::active()
            ->where('program_id', $program->id)
            ->inRandomOrder()
            ->first() ?? \App\Models\Mentor::active()->featured()->inRandomOrder()->first();

        $mentor = $mentorModel ? [
            'name' => $mentorModel->full_name,
            'role' => $mentorModel->role,
            'image' => $mentorModel->photo ? asset('storage/' . $mentorModel->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($mentorModel->full_name) . '&background=2D3E51&color=FDD500&size=400',
            'bio' => $mentorModel->bio,
            'experience' => $mentorModel->years_experience . ' ans',
            'projects' => 'N/A',
            'students' => 'N/A',
        ] : [
            'name' => 'Équipe Pédagogique UTC',
            'role' => 'Formateurs Experts',
            'image' => 'https://placehold.co/400x400/2D3E51/FDD500?text=UTC',
            'bio' => 'Nos formateurs sont des professionnels en activité, sélectionnés pour leur expertise et leur pédagogie.',
            'experience' => '10+ ans',
            'projects' => '100+',
            'students' => '500+',
        ];

        // 6. Témoignages associés à la formation (ou généraux vérifiés)
        $testimonialModels = \App\Models\Testimonial::active()
            ->verified()
            ->where('program_id', $program->id)
            ->orderBy('rating', 'desc')
            ->take(2)
            ->get();

        if ($testimonialModels->isEmpty()) {
            $testimonialModels = \App\Models\Testimonial::active()->verified()->orderBy('rating', 'desc')->take(2)->get();
        }

        $testimonials = $testimonialModels->map(fn($t) => [
            'name' => $t->author_name,
            'role' => $t->author_role,
            'image' => $t->photo ? asset('storage/' . $t->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($t->author_name) . '&background=2D3E51&color=FDD500&size=100',
            'text' => $t->message,
            'rating' => $t->rating,
        ])->toArray();

        // 7. FAQ (peut être rendue dynamique via une table 'faqs' plus tard)
        $faq = [
            [
                'question' => 'Faut-il avoir des connaissances préalables ?',
                'answer' => 'Non, cette formation est conçue pour les débutants. Nous commençons par les bases et progressons graduellement.',
            ],
            [
                'question' => 'Quels sont les horaires des cours ?',
                'answer' => 'Les horaires sont flexibles et adaptés, généralement en semaine avec des créneaux matin ou après-midi.',
            ],
            [
                'question' => 'Puis-je payer en plusieurs fois ?',
                'answer' => 'Oui, nous proposons un paiement en 3 tranches via Mobile Money (MTN ou Moov).',
            ],
            [
                'question' => 'Y a-t-il une garantie satisfait ou remboursé ?',
                'answer' => 'Oui, vous disposez de 14 jours après le début de la formation pour vous rétracter et être remboursé intégralement.',
            ],
        ];

        return view('pages.academy.course', compact('course', 'outcomes', 'syllabus', 'mentor', 'testimonials', 'faq'));
    }

    }
