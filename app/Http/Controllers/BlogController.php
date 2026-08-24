<?php

namespace App\Http\Controllers;

use App\Models\Article;

class BlogController extends Controller
{
    public function index()
    {
        // 1. Catégories pour les filtres (doit correspondre au modèle)
        $categories = [
            'all' => 'Tous',
            'dev' => 'Développement',
            'academy' => 'Formation',
            'shine' => 'Entrepreneuriat',
            'news' => 'Actualités'
        ];

        // 2. Article à la une
        $featuredModel = Article::active()->featured()->first();

        // Fallback sur le dernier article si aucun n'est marqué "featured"
        if (!$featuredModel) {
            $featuredModel = Article::active()->latest('published_at')->first();
        }

        $featured = $featuredModel ? [
            'title' => $featuredModel->title,
            'excerpt' => $featuredModel->excerpt,
            'category' => $featuredModel->category_label,
            'date' => $featuredModel->formatted_date,
            'readTime' => $featuredModel->read_time ?? '5 min',
            'image' => $featuredModel->image_url,
            'slug' => $featuredModel->slug,
        ] : null;

        // 3. Tous les articles pour la grille
        $articlesQuery = Article::active()
            ->orderBy('published_at', 'desc')
            ->get();

        $articles = $articlesQuery->map(function ($a, $index) {
            return [
                'filter' => $a->category,
                'category' => $a->category_label,
                'title' => $a->title,
                'excerpt' => $a->excerpt,
                'date' => $a->formatted_date,
                'readTime' => $a->read_time ?? '5 min',
                'image' => $a->image_url,
                'slug' => $a->slug,
                'delay' => ($index % 3 + 1) * 100, // Délai AOS en cascade (100, 200, 300, 100...)
            ];
        })->toArray();

        // 4. Fallback élégant (Règle 7 : UX) si la BDD est vide
        if (empty($articles)) {
            $articles = [
                [
                    'filter' => 'dev', 'category' => 'Développement',
                    'title' => 'Optimiser son site web pour les réseaux 3G en Afrique',
                    'excerpt' => 'Découvrez les techniques essentielles (lazy loading, compression) pour une expérience fluide.',
                    'date' => '18 Juillet 2026', 'readTime' => '5 min',
                    'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&q=80',
                    'slug' => 'optimiser-site-3g', 'delay' => 100
                ],
                [
                    'filter' => 'academy', 'category' => 'Formation',
                    'title' => 'Retour sur le camp de vacances numérique 2026',
                    'excerpt' => 'Plus de 50 enfants de Parakou ont découvert les bases de la programmation.',
                    'date' => '10 Juillet 2026', 'readTime' => '4 min',
                    'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=800&q=80',
                    'slug' => 'camp-vacances-2026', 'delay' => 200
                ]
            ];
        }

        return view('pages.blog', compact('categories', 'featured', 'articles'));
    }

     public function show($slug)
    {
        // 1. Récupération de l'article ou erreur 404 propre
        $article = Article::active()->where('slug', $slug)->firstOrFail();

        // 2. Articles liés (3 articles aléatoires actifs, hors article actuel)
        $relatedArticles = Article::active()
            ->where('id', '!=', $article->id)
            ->inRandomOrder()
            ->limit(3)
            ->get()
            ->map(fn($a) => [
                'title'    => $a->title,
                'slug'     => $a->slug,
                'category' => $a->category_label,
                'date'     => $a->formatted_date,
                'image'    => $a->image_url,
            ])->toArray();

        return view('pages.blog.show', compact('article', 'relatedArticles'));
    }
}
