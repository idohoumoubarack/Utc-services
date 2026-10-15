@extends('emails.services-admin-layout')

@section('content')
    {{-- Titre avec emoji pour identification rapide --}}
    <h1>📬 Nouvelle demande de devis reçue</h1>
    
    <p>Une nouvelle demande de devis a été soumise via le formulaire de contact. Consultez les détails ci-dessous pour traiter cette demande dans les meilleurs délais.</p>

    {{-- =========================================
         CARTE CLIENT - Informations principales
         ========================================= --}}
    <div class="info-card">
        <div class="info-card-header">
            <div class="info-card-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div>
                <h3 class="info-card-title">{{ $request->company_name }}</h3>
                <p class="info-card-subtitle">Informations du prospect</p>
            </div>
        </div>

        <table class="data-table">
            <tr>
                <td class="label">Contact</td>
                <td class="value">{{ $request->contact_name }}</td>
            </tr>
            <tr>
                <td class="label">Email</td>
                <td class="value">
                    <a href="mailto:{{ $request->contact_email }}" style="color: #1FC8C8; text-decoration: none; font-weight: 600;">
                        {{ $request->contact_email }}
                    </a>
                </td>
            </tr>
            <tr>
                <td class="label">Téléphone</td>
                <td class="value">
                    <a href="tel:{{ $request->contact_phone }}" style="color: #2E3E50; text-decoration: none; font-weight: 600;">
                        {{ $request->contact_phone }}
                    </a>
                </td>
            </tr>
            <tr>
                <td class="label">Secteur</td>
                <td class="value">{{ $request->sector }}</td>
            </tr>
            <tr>
                <td class="label">Taille</td>
                <td class="value">{{ $request->company_size }} employés</td>
            </tr>
        </table>
    </div>

    {{-- =========================================
         BESOINS EXPRIMÉS - Badges cyan
         ========================================= --}}
    @if(!empty($request->needs) && count($request->needs) > 0)
        <div class="needs-box">
            <h3>🎯 Besoins exprimés</h3>
            <ul class="needs-list">
                @foreach($request->needs as $need)
                    <li>{{ $need }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- =========================================
         MESSAGE DU CLIENT - Citation
         ========================================= --}}
    @if(!empty($request->message))
        <div class="message-box">
            <h3>💬 Message du client</h3>
            <p>"{{ $request->message }}"</p>
        </div>
    @endif

    {{-- =========================================
         ACTIONS ADMIN - Boutons d'action
         ========================================= --}}
    <hr class="divider">

    <h2>Actions rapides</h2>

    <p style="margin-bottom: 16px;">Connectez-vous au tableau de bord pour traiter cette demande :</p>

    <p style="text-align: center; margin: 24px 0 8px 0;">
        <a href="{{ url('/admin/quote-requests/' . ($request->id ?? '')) }}" class="btn-primary">
            Voir le détail de la demande
        </a>
    </p>

    <p style="text-align: center; margin: 8px 0 24px 0;">
        <a href="{{ url('/admin/quote-requests') }}" class="btn-secondary">
            Toutes les demandes
        </a>
        <a href="{{ url('/admin') }}" class="btn-secondary">
            Tableau de bord
        </a>
    </p>

    {{-- =========================================
         TIMESTAMP - Information contextuelle
         ========================================= --}}
    <p class="timestamp">
        📅 Soumise le {{ $request->created_at->format('d/m/Y \à H:i') }} · 
        ID #{{ $request->id ?? 'N/A' }}
    </p>
@endsection