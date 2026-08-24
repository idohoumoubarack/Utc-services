<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;

class TeamController extends Controller
{
    public function index()
    {
        // 1. Récupération des membres actifs, triés
        $membersQuery = TeamMember::active()->orderBy('sort_order')->get();

        $members = $membersQuery->map(function ($member, $index) {
            return [
                'name'         => $member->name,
                'role'         => $member->role,
                'image'        => $member->image_url,
                'linkedin'     => $member->linkedin_url,
                'twitter'      => $member->twitter_url,
                // Délai AOS dynamique en cascade (100, 200, 300, 400, puis on boucle)
                'delay'        => (($index % 4) + 1) * 100,
            ];
        })->toArray();

        // 2. Fallback élégant (Règle 7 : UX) si la BDD est vide
        if (empty($members)) {
            $members = [
                ['name' => 'Jean-Marc Dossou', 'role' => 'Fondateur & CEO', 'image' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=600&q=80', 'linkedin' => '#', 'twitter' => null, 'delay' => 100],
                ['name' => 'Amina Sossou', 'role' => 'Directrice Technique', 'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=600&q=80', 'linkedin' => '#', 'twitter' => null, 'delay' => 200],
                ['name' => 'Paul H.', 'role' => 'Responsable Pédagogique', 'image' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=600&q=80', 'linkedin' => '#', 'twitter' => null, 'delay' => 300],
                ['name' => 'Sarah K.', 'role' => 'Responsable Communication', 'image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=600&q=80', 'linkedin' => '#', 'twitter' => null, 'delay' => 400],
            ];
        }

        return view('pages.equipe', compact('members'));
    }
}
