<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
// use App\Mail\ContactFormMail; // À créer plus tard pour l'envoi réel

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact');
    }

    public function send(Request $request)
    {
        // Validation basique (À remplacer par un FormRequest en production)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        // TODO: Envoyer l'email (ex: Mail::to('contact@utc-services.bj')->send(new ContactFormMail($validated));)

        // Redirection avec message de succès
        return back()->with('success', 'Merci ! Votre message a bien été envoyé. Notre équipe à Parakou vous répondra sous 24h.');
    }
}
