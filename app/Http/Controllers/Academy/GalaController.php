<?php

namespace App\Http\Controllers\Academy;

use App\Http\Controllers\Controller;
use App\Mail\GalaTicketConfirmedMail;
use App\Models\GalaTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class GalaController extends Controller
{
    public function index()
    {
        return view('gala.index', [
            'alumni' => $this->alumni(),
            'prices' => GalaTicket::PRICES,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|min:2|max:100',
            'last_name' => 'required|string|min:2|max:100',
            'phone' => ['required', 'string', 'regex:/^[0-9 +().-]{8,30}$/'],
            'email' => 'required|email|max:255',
            'ticket_type' => 'required|in:standard,vip',
            'quantity' => 'required|integer|min:1|max:6',
            'profile' => 'nullable|string|max:100',
            'promo' => 'nullable|string|max:100',
            'message' => 'nullable|string|max:500',
            'consent' => 'accepted',
        ], [
            'first_name.required' => 'Merci d’indiquer votre prénom.',
            'last_name.required' => 'Merci d’indiquer votre nom.',
            'phone.regex' => 'Numéro de téléphone invalide.',
            'email.required' => 'L’adresse email est nécessaire pour recevoir votre confirmation.',
            'consent.accepted' => 'Merci d’accepter les conditions de réservation.',
        ]);

        $unitPrice = GalaTicket::PRICES[$validated['ticket_type']];

        $ticket = GalaTicket::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'ticket_type' => $validated['ticket_type'],
            'quantity' => $validated['quantity'],
            'unit_price' => $unitPrice,
            'total_price' => $unitPrice * $validated['quantity'],
            'profile' => $validated['profile'] ?? null,
            'promo' => $validated['promo'] ?? null,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        try {
            Mail::to($ticket->email)->send(new GalaTicketConfirmedMail($ticket));
            $ticket->forceFill(['email_sent_at' => now()])->save();
        } catch (\Throwable $e) {
            Log::error('Gala ticket email failed', [
                'reference' => $ticket->reference,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()
            ->route('academy.gala.confirmation', ['ref' => $ticket->reference])
            ->with('success', 'Votre réservation est enregistrée.');
    }

    public function confirmation(string $ref)
    {
        $ticket = GalaTicket::where('reference', strtoupper($ref))->firstOrFail();

        return view('gala.confirmation', compact('ticket'));
    }

    /**
     * Les huit alumni mis à l'honneur le 19 décembre 2026.
     * Photos : public/gala/img/. Modifier ce tableau pour ajuster la parade.
     */
    private function alumni(): array
    {
        return [
            [
                'name' => 'EL-HADJ KATO Amirath',
                'role' => 'Étudiante à HECM Parakou',
                'promo' => 'Promotion 1 · 2024–2025',
                'photo' => 'amirath.jpg',
                'quote' => 'Mon passage à UTC Academy m’a apporté des connaissances variées que je continue de mettre à profit aujourd’hui.',
                'highlight' => false,
            ],
            [
                'name' => 'Abdel Kaderh KONIGUI BAIRA',
                'role' => 'Freelance',
                'promo' => 'Promotion 1 · 2024–2025',
                'photo' => 'abdel.jpg',
                'quote' => 'J’y ai apprécié l’excellence des cours ainsi que la rigueur qui y est inculquée.',
                'highlight' => false,
            ],
            [
                'name' => 'LASSISSI Rahouda',
                'role' => 'Technicienne Sanitaire',
                'promo' => 'Promotion 1 · 2024–2025',
                'photo' => 'rahouda.jpg',
                'quote' => 'On apprend, on évolue, mais on sait aussi se distraire et profiter de bons moments.',
                'highlight' => false,
            ],
            [
                'name' => 'IDOHOU Moubarack',
                'role' => 'Développeur Web Full Stack',
                'promo' => 'Majeur de promotion · 2024–2025',
                'photo' => 'idohou.jpg',
                'quote' => null,
                'highlight' => true,
            ],
            [
                'name' => 'Elmancio MEHINTO',
                'role' => 'Chef Service Systèmes Informatique & Matériel',
                'promo' => 'Alumni UTC-ACADEMY',
                'photo' => 'mehinto.jpg',
                'quote' => null,
                'highlight' => false,
            ],
            [
                'name' => 'AMADOU Bachad',
                'role' => 'Développeur Web & Mobile Full Stack',
                'promo' => 'Alumni UTC-ACADEMY',
                'photo' => 'bachad.jpg',
                'quote' => null,
                'highlight' => false,
            ],
            [
                'name' => 'Boris ZANOU',
                'role' => 'Responsable Service Client & Support technique',
                'promo' => 'Alumni UTC-ACADEMY',
                'photo' => 'boris.jpg',
                'quote' => null,
                'highlight' => false,
            ],
            [
                'name' => 'Mouldyath SARE',
                'role' => 'Assistante de Direction',
                'promo' => 'Alumni UTC-ACADEMY',
                'photo' => 'sare.jpg',
                'quote' => null,
                'highlight' => false,
            ],
        ];
    }
}
