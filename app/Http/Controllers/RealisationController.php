<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;

class RealisationController extends Controller
{
    public function index()
    {
        // 1. Projet à la une
        $featuredModel = CaseStudy::active()->featured()->first();
        $featured = $featuredModel ? [
            'title' => $featuredModel->title,
            'description' => $featuredModel->description,
            'client' => $featuredModel->client_name,
            'result' => $featuredModel->result,
            'image' => $featuredModel->image_url,
        ] : null;

        // 2. Tous les projets pour la grille
        $projectsQuery = CaseStudy::active()->orderBy('sort_order')->get();
        $projects = $projectsQuery->map(function ($p) {
            return [
                'filter' => $p->category, // Correspond aux boutons Alpine.js
                'category' => $p->category_label,
                'title' => $p->title,
                'description' => $p->description,
                'tags' => $p->flattened_tags, // Tableau aplati sécurisé
                'image' => $p->image_url,
            ];
        })->toArray();

        // 3. Fallback élégant (Règle 7 : UX)
        if (empty($projects)) {
            $projects = [
                [
                    'filter' => 'services', 'category' => 'Développement Web',
                    'title' => 'Site Vitrine pour Clinique Priorité Santé',
                    'description' => 'Conception et développement d\'un site web performant, optimisé pour le SEO local.',
                    'tags' => ['Laravel', 'Tailwind', 'SEO'],
                    'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=800&q=80'
                ],
                [
                    'filter' => 'shine', 'category' => 'Incubation & Branding',
                    'title' => 'Identité visuelle de FinTech Parakou',
                    'description' => 'Création de la charte graphique complète et accompagnement stratégique.',
                    'tags' => ['Branding', 'Figma', 'Stratégie'],
                    'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&q=80'
                ]
            ];
        }

        return view('pages.realisations', compact('featured', 'projects'));
    }
}
