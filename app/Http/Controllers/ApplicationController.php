<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function create()
    {
        return view('pages.shine.apply');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'founder_name' => 'required|string|max:255',
            'founder_email' => 'required|email|max:255',
            'founder_phone' => 'required|string|max:20',
            'status' => 'required|in:student,graduate,professional,other',
            'team_size' => 'required|in:solo,2-3,4+',
            'project_name' => 'required|string|max:255',
            'sector' => 'required|string|max:100',
            'problem' => 'required|string|min:50',
            'solution' => 'required|string|min:50',
            'stage' => 'required|in:idea,prototype,launched',
            'traction' => 'nullable|string|max:500',
            'needs' => 'required|array|min:1',
            'pitch_deck' => 'nullable|file|mimes:pdf,ppt,pptx|max:10240', // Max 10MB
            'accept_terms' => 'required|accepted',
        ]);

        // TODO: Traitement du fichier uploadé et sauvegarde en base de données
        // $path = $request->file('pitch_deck')->store('applications', 'public');

        return redirect()->route('shine.apply')->with('success', 'Candidature envoyée avec succès ! Nous vous recontactons sous 72h.');
    }
}