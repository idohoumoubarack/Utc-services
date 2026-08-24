<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class PrestationController extends Controller
{
    /**
     * Affiche la liste des prestations.
     */
    public function index()
    {
        // 1. Récupération des services actifs, triés par ordre d'affichage
        $servicesQuery = Service::active()
            ->orderBy('sort_order')
            ->get();

        // 2. Mapping des données pour la vue
        $services = $servicesQuery->map(function ($service, $index) {
            return [
                'title'       => $service->title,
                'description' => $service->description,
                'features'    => $service->flattened_features,
                'icon'        => $service->icon_path,
                'slug'        => $service->slug,
                'delay'       => ($index + 1) * 100,
            ];
        })->toArray();

        // 3. Fallback élégant si la base de données est vide (Règle 7 : UX)
        if (empty($services)) {
            $services = [
                [
                    'title'       => 'Développement Web & Mobile',
                    'description' => 'Conception d\'applications web et mobiles performantes, sécurisées et évolutives, adaptées aux réalités du marché béninois.',
                    'features'    => ['Sites vitrines & E-commerce', 'Applications sur mesure (Laravel, React)', 'Maintenance et hébergement sécurisé', 'Optimisation SEO'],
                    'icon'        => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                    'slug'        => 'developpement-web-mobile',
                    'delay'       => 100
                ],
                [
                    'title'       => 'Conseil & Transformation Numérique',
                    'description' => 'Nous auditons vos processus et vous accompagnons dans l\'adoption des outils numériques pour gagner en productivité.',
                    'features'    => ['Audit de maturité numérique', 'Automatisation des processus', 'Formation des équipes', 'Stratégie de présence en ligne'],
                    'icon'        => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                    'slug'        => 'conseil-transformation',
                    'delay'       => 200
                ],
                [
                    'title'       => 'Design UI/UX & Branding',
                    'description' => 'Création d\'identités visuelles fortes et d\'interfaces utilisateur intuitives qui captivent votre audience.',
                    'features'    => ['Logo et charte graphique', 'Maquettage et prototypage (Figma)', 'Design d\'expérience utilisateur (UX)', 'Supports print & digital'],
                    'icon'        => 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01',
                    'slug'        => 'design-ui-ux-branding',
                    'delay'       => 300
                ]
            ];
        }

        return view('pages.prestations', compact('services'));
    }

    /**
     * Affiche le détail d'une prestation spécifique.
     */
    public function show($slug)
    {
        // 1. Récupération du service ou erreur 404 propre
        $serviceModel = Service::active()->where('slug', $slug)->firstOrFail();

        // 2. Préparation des données pour la vue
        $service = [
            'title'            => $serviceModel->title,
            'subtitle'         => $serviceModel->subtitle,
            'description'      => $serviceModel->description,
            'long_description' => $serviceModel->long_description,
            'category_label'   => $serviceModel->category_label,
            'category_color'   => $serviceModel->category_color,
            'icon'             => $serviceModel->icon_path,
            'image'            => $serviceModel->image_url,
            'features'         => $serviceModel->flattened_features,
            'benefits'         => $serviceModel->flattened_benefits,
            'technologies'     => $serviceModel->flattened_technologies,
            'process_steps'    => $serviceModel->process_steps ?? [],
            'price'            => $serviceModel->formatted_price,
            'cta_label'        => $serviceModel->cta_label,
            'cta_url'          => $serviceModel->cta_url ?: route('contact'),
        ];

        // 3. Récupération des autres services pour la section "Vous pourriez aussi aimer"
        $relatedServices = Service::active()
            ->where('id', '!=', $serviceModel->id)
            ->inRandomOrder()
            ->limit(3)
            ->get()
            ->map(function ($s) {
                return [
                    'title'          => $s->title,
                    'description'    => $s->description,
                    'icon'           => $s->icon_path,
                    'slug'           => $s->slug,
                    'category_label' => $s->category_label,
                ];
            })->toArray();

        return view('pages.prestations.show', compact('service', 'relatedServices'));
    }
}
