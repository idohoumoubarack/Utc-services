<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\QuoteRequest;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Models\Partner; 
use App\Mail\NewQuoteRequestReceived;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class BusinessController extends Controller
{
    public function index()
    {
        // 1. Solutions (Filtrer les services pertinents pour le B2B)
        $solutions = Service::active()
            ->whereIn('category', ['consulting', 'ai-data', 'security', 'web']) // Adaptez selon vos besoins
            ->orderBy('sort_order')
            ->get()
            ->map(fn($s) => [
                'title' => $s->title,
                'desc' => $s->description,
                'features' => $s->flattened_features,
                'icon' => $s->icon_path,
                'slug' => $s->slug,
            ])->toArray();

             // ✅ Récupération dynamique des partenaires
        $partners = Partner::active()
            ->orderBy('sort_order')
            ->get()
            ->map(fn($p) => [
                'name' => $p->name,
                'logo' => $p->logo_url,
                'url' => $p->url,
            ])->toArray();

        // Fallback si vide
        if (empty($solutions)) {
            $solutions = [
                ['title' => 'Audit & Diagnostic Digital', 'desc' => 'Évaluation complète de votre maturité numérique.', 'features' => ['Audit processus', 'Benchmark'], 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'slug' => 'audit'],
                ['title' => 'Formations Sur Mesure', 'desc' => 'Programmes adaptés aux besoins spécifiques de vos équipes.', 'features' => ['Programmes personnalisés', 'Certification'], 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'slug' => 'formation'],
            ];
        }

        // 2. Métriques (Peuvent être dynamiques plus tard via une table 'settings')
        $metrics = [
            ['value' => '50+', 'label' => 'Entreprises accompagnées'],
            ['value' => '1 200+', 'label' => 'Collaborateurs formés'],
            ['value' => '95%', 'label' => 'Taux de satisfaction'],
            ['value' => '8', 'label' => 'Années d\'expertise'],
        ];

        // 3. Méthodologie (Statique, car c'est un processus métier fixe)
        $methodology = [
            ['step' => '01', 'title' => 'Diagnostic', 'desc' => 'Analyse approfondie de vos besoins, processus et objectifs business.'],
            ['step' => '02', 'title' => 'Proposition', 'desc' => 'Élaboration d\'une solution sur mesure avec planning et budget détaillés.'],
            ['step' => '03', 'title' => 'Déploiement', 'desc' => 'Mise en œuvre opérationnelle avec accompagnement de vos équipes.'],
            ['step' => '04', 'title' => 'Formation', 'desc' => 'Transfert de compétences et formation des utilisateurs finaux.'],
            ['step' => '05', 'title' => 'Suivi', 'desc' => 'Accompagnement post-déploiement et optimisation continue.'],
        ];

        // 4. Partenaires
        if (empty($partners)) {
            $partners = [
                ['name' => 'CCI Borgou', 'logo' => 'https://placehold.co/200x100/f3f4f6/9ca3af?text=CCI+Borgou', 'url' => '#'],
                ['name' => 'Banque Atlantique', 'logo' => 'https://placehold.co/200x100/f3f4f6/9ca3af?text=Banque+Atlantique', 'url' => '#'],
                ['name' => 'MTN Bénin', 'logo' => 'https://placehold.co/200x100/f3f4f6/9ca3af?text=MTN', 'url' => '#'],
                ['name' => 'Coris Bank', 'logo' => 'https://placehold.co/200x100/f3f4f6/9ca3af?text=Coris+Bank', 'url' => '#'],
            ];
        }

        // 5. Étude de cas B2B à la une
        $caseStudyModel = CaseStudy::active()->where('category', 'services')->featured()->first();
        if (!$caseStudyModel) {
            $caseStudyModel = CaseStudy::active()->where('category', 'services')->first();
        }

        $caseStudy = $caseStudyModel ? [
            'client' => $caseStudyModel->client_name,
            'sector' => 'Entreprise', // À adapter si vous ajoutez un champ sector
            'challenge' => $caseStudyModel->description,
            'solution' => $caseStudyModel->long_description ?? $caseStudyModel->description,
            'results' => [['metric' => $caseStudyModel->result, 'label' => 'Résultat clé']], // Simplifié pour l'exemple
            'quote' => 'Un accompagnement professionnel qui a transformé notre façon de travailler.',
            'author' => 'Directeur Général, ' . $caseStudyModel->client_name,
            'image' => $caseStudyModel->image_url,
        ] : null;

       return view('pages.business', compact('solutions', 'metrics', 'methodology', 'partners', 'caseStudy'));
    }

public function storeAudit(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'contact_email' => 'required|email|max:255',
            'contact_phone' => 'required|string|max:20',
            'company_size' => 'required|in:1-10,11-50,51-200,200+',
            'sector' => 'required|string|max:100',
            'needs' => 'required|array|min:1',
            'needs.*' => 'string|max:100',
            'budget' => 'nullable|in:less-500k,500k-2m,2m-5m,more-5m',
            'message' => 'nullable|string|max:2000',
            'accept_terms' => 'required|accepted',
        ], [
            'needs.min' => 'Veuillez sélectionner au moins un besoin.',
            'accept_terms.accepted' => 'Vous devez accepter les conditions pour continuer.',
        ]);

        // ✅ CORRECTION : Assigner le résultat de create() à la variable $quoteRequest
        $quoteRequest = QuoteRequest::create([
            'company_name' => $validated['company_name'],
            'contact_name' => $validated['contact_name'],
            'contact_email' => $validated['contact_email'],
            'contact_phone' => $validated['contact_phone'],
            'company_size' => $validated['company_size'],
            'sector' => $validated['sector'],
            'needs' => $validated['needs'],
            'budget' => $validated['budget'],
            'message' => $validated['message'],
            'accept_terms' => true,
            'status' => 'pending',
        ]);

        // ✅ Envoi de l'email de notification à l'admin
        // Note : Remplacez 'business@utc-services.bj' par votre vraie adresse email de test ou de production
        Mail::to('idohoumoubarack@gmail.com')->send(new NewQuoteRequestReceived($quoteRequest));

        return redirect()->route('business')
            ->with('success', 'Demande envoyée avec succès ! Un conseiller senior vous contactera sous 24h ouvrées.');
    }
}
