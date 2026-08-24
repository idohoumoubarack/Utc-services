<?php
namespace App\Http\Controllers\Academy;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    /**
     * Affiche le formulaire d'inscription multi-étapes
     */
    public function create()
    {
        // Récupération DYNAMIQUE des programmes actifs depuis la base de données
        $programs = Program::active()
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get()
            ->mapWithKeys(function ($p) {
                return [
                    $p->id => [ // La clé DOIT être l'ID réel de la BDD
                        'name' => $p->title,
                        'type' => $p->category ?? 'formation',
                        'duration' => $p->duration ?? 'Non spécifié',
                        'schedule' => $p->format_label ?? 'Flexible',
                        'price' => $p->formatted_price ?? 'Nous consulter',
                        'next_session' => $p->next_session ?? 'Bientôt',
                        'age_range' => $p->age_range ?? 'Tout âge',
                    ]
                ];
            })
            ->toArray(); // Conversion en tableau pur pour compatibilité Alpine.js (@json)

        return view('pages.academy.registration', compact('programs'));
    }

    /**
     * Traite la soumission du formulaire d'inscription
     */
    public function store(Request $request)
    {
        // 1. Validation stricte des données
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

            // Consentements obligatoires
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
            'status' => 'pending', // Statut par défaut pour le back-office Filament
        ]);

        // 3. Redirection vers la page de confirmation avec la référence unique
        return redirect()->route('academy.confirmation', ['ref' => $registration->reference])
            ->with('success', 'Votre candidature a été soumise avec succès ! Nous vous contacterons sous 48h.');
    }
}