<?php

namespace App\Http\Controllers;

use App\Mail\ApplicationSubmittedMail;
use App\Models\IncubationApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ShineApplicationController extends Controller
{
    /**
     * Affiche le formulaire de candidature
     */
    public function create()
    {
        return view('pages.shine.apply');
    }

    /**
     * Traite la soumission du formulaire
     */
    public function store(Request $request)
    {
        // 1. Validation stricte (Règle 17 : Sécurité)
        $validated = $request->validate([
            // Étape 1 : Fondateur
            'founder_name' => ['required', 'string', 'max:255'],
            'founder_email' => ['required', 'email', 'max:255'],
            'founder_phone' => ['required', 'string', 'max:20'],
            'status' => ['required', Rule::in(['student', 'graduate', 'professional', 'other'])],
            'team_size' => ['required', Rule::in(['solo', '2-3', '4+'])],

            // Étape 2 : Projet
            'project_name' => ['required', 'string', 'max:255'],
            'sector' => ['required', Rule::in(['fintech', 'edtech', 'agritech', 'ecommerce', 'health', 'services', 'other'])],
            'problem' => ['required', 'string', 'min:50'],
            'solution' => ['required', 'string', 'min:50'],

            // Étape 3 : Stade
            'stage' => ['required', Rule::in(['idea', 'prototype', 'launched'])],
            'traction' => ['nullable', 'string', 'max:1000'],
            'needs' => ['required', 'array', 'min:1'],
            'needs.*' => [Rule::in(['Mentorat', 'Espace Coworking', 'Financement', 'Réseau', 'Formation Tech', 'Formation Business'])],

            // Étape 4 : Upload
            'pitch_deck' => ['nullable', 'file', 'mimes:pdf,ppt,pptx', 'max:10240'], // 10MB
            'accept_terms' => ['required', 'accepted'],
        ], [
            // Messages de validation personnalisés (Règle 7 : UX)
            'problem.min' => 'La description du problème doit contenir au moins 50 caractères.',
            'solution.min' => 'La description de la solution doit contenir au moins 50 caractères.',
            'needs.min' => 'Veuillez sélectionner au moins un besoin.',
            'pitch_deck.mimes' => 'Le pitch deck doit être au format PDF, PPT ou PPTX.',
            'pitch_deck.max' => 'Le pitch deck ne doit pas dépasser 10 Mo.',
            'accept_terms.accepted' => 'Vous devez accepter les conditions pour continuer.',
        ]);

        // 2. Gestion du fichier uploadé
        $pitchDeckPath = null;
        $pitchDeckName = null;

        if ($request->hasFile('pitch_deck')) {
            $file = $request->file('pitch_deck');
            $pitchDeckName = $file->getClientOriginalName();
            $pitchDeckPath = $file->store('applications/pitch-decks', 'public');
        }

        // 3. Création de la candidature en BDD
        $application = IncubationApplication::create([
            // Étape 1
            'founder_name' => $validated['founder_name'],
            'founder_email' => $validated['founder_email'],
            'founder_phone' => $validated['founder_phone'],
            'status' => $validated['status'],
            'team_size' => $validated['team_size'],

            // Étape 2
            'project_name' => $validated['project_name'],
            'sector' => $validated['sector'],
            'problem' => $validated['problem'],
            'solution' => $validated['solution'],

            // Étape 3
            'stage' => $validated['stage'],
            'traction' => $validated['traction'] ?? null,
            'needs' => $validated['needs'],

            // Étape 4
            'pitch_deck_path' => $pitchDeckPath,
            'pitch_deck_name' => $pitchDeckName,
            'accept_terms' => true,
            'terms_accepted_at' => now(),

            // Statut initial
            'status_admin' => 'pending',
        ]);

        // 4. Envoi de l'email de confirmation (Règle 15 : Cohérence avec UTC-ACADEMY)
        try {
            Mail::to($application->founder_email)->send(new ApplicationSubmittedMail($application));
        } catch (\Exception $e) {
            report($e); // Log l'erreur mais ne bloque pas le flux
        }

        // 5. Redirection vers la page de confirmation
        return redirect()->route('shine.apply.confirmation', ['ref' => $application->reference])
            ->with('success', 'Votre candidature a bien été envoyée !');
    }

    /**
     * Affiche la page de confirmation après soumission
     */
    public function confirmation(Request $request)
    {
        $reference = $request->query('ref');

        if (!$reference) {
            return redirect()->route('shine.apply');
        }

        $application = IncubationApplication::where('reference', $reference)->first();

        if (!$application) {
            return redirect()->route('shine.apply')
                ->with('error', 'Référence de candidature introuvable.');
        }

        return view('pages.shine.apply-confirmation', compact('application'));
    }
}
