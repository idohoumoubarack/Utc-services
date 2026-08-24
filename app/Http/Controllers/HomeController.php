<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partner;
use App\Models\Service; 
class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil de UTC-SERVICES.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        /*
         * NOTE ARCHITECTURE :
         * Pour l'instant, la page est statique.
         * À l'avenir, vous pourrez récupérer les données dynamiques ici
         * avant de les passer à la vue.
         *
         * Exemple :
         * $latestTestimonials = Testimonial::where('is_featured', true)->take(3)->get();
         * $latestPosts = Post::latest()->take(3)->get();
         *
         * return view('pages.home', compact('latestTestimonials', 'latestPosts'));
         */
    $homeServices = Service::active()
            ->orderBy('sort_order')
            ->take(6)
            ->get()
            ->map(fn($s) => [
                'icon' => $s->icon_path,
                'title' => $s->title,
                'desc' => $s->description,
                'slug' => $s->slug,
            ])->toArray();
      
 $partners = Partner::active()
            ->orderBy('sort_order')
            ->get()
            ->map(fn($p) => [
                'name' => $p->name,
                'logo' => $p->logo_url,
                'url' => $p->url,
            ])->toArray();

        // Fallback élégant si la base de données est vide
        if (empty($partners)) {
            $partners = [
                ['name' => 'CCI Borgou', 'logo' => 'https://placehold.co/200x100/f3f4f6/9ca3af?text=CCI+Borgou', 'url' => '#'],
                ['name' => 'Banque Atlantique', 'logo' => 'https://placehold.co/200x100/f3f4f6/9ca3af?text=Banque+Atlantique', 'url' => '#'],
                ['name' => 'MTN Bénin', 'logo' => 'https://placehold.co/200x100/f3f4f6/9ca3af?text=MTN', 'url' => '#'],
                ['name' => 'Moov Africa', 'logo' => 'https://placehold.co/200x100/f3f4f6/9ca3af?text=Moov', 'url' => '#'],
                ['name' => 'Coris Bank', 'logo' => 'https://placehold.co/200x100/f3f4f6/9ca3af?text=Coris+Bank', 'url' => '#'],
                ['name' => 'SBEE', 'logo' => 'https://placehold.co/200x100/f3f4f6/9ca3af?text=SBEE', 'url' => '#'],
            ];
        }
 if (empty($homeServices)) {
            $homeServices = [
                [
                    'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                    'title' => 'Formation Professionnelle',
                    'desc' => 'Programmes intensifs en développement web, design UI/UX et compétences numériques.',
                    'slug' => 'formation-professionnelle'
                ],
                [
                    'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z',
                    'title' => 'Incubation de Projets',
                    'desc' => 'Accompagnement complet via UTC-SHINE pour transformer vos idées en entreprises viables.',
                    'slug' => 'incubation-projets'
                ],
                [
                    'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                    'title' => 'Développement Web',
                    'desc' => 'Création de sites web et applications sur mesure avec les technologies les plus modernes.',
                    'slug' => 'developpement-web'
                ]
            ];
        }

        return view('pages.home', compact('partners', 'homeServices')); // Adaptez le nom de la vue
     }
}
