<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nouvelle demande de devis</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h1 style="color: #2D3E51;">Nouvelle demande de devis reçue</h1>
        
        <div style="background: #f9fafb; padding: 20px; border-radius: 8px; margin: 20px 0;">
            <h2 style="margin-top: 0; color: #2D3E51;">{{ $request->company_name }}</h2>
            <p><strong>Contact :</strong> {{ $request->contact_name }}</p>
            <p><strong>Email :</strong> {{ $request->contact_email }}</p>
            <p><strong>Téléphone :</strong> {{ $request->contact_phone }}</p>
            <p><strong>Secteur :</strong> {{ $request->sector }}</p>
            <p><strong>Taille :</strong> {{ $request->company_size }} employés</p>
        </div>

        <div style="background: #fffbeb; padding: 20px; border-radius: 8px; margin: 20px 0;">
            <h3 style="margin-top: 0; color: #92400e;">Besoins exprimés</h3>
            <ul style="margin: 0;">
                @foreach($request->needs as $need)
                    <li>{{ $need }}</li>
                @endforeach
            </ul>
        </div>

        @if($request->message)
            <div style="background: #f0f9ff; padding: 20px; border-radius: 8px; margin: 20px 0;">
                <h3 style="margin-top: 0; color: #0c4a6e;">Message du client</h3>
                <p style="margin: 0;">{{ $request->message }}</p>
            </div>
        @endif

        <p style="margin-top: 30px; color: #6b7280; font-size: 14px;">
            Cette demande a été soumise le {{ $request->created_at->format('d/m/Y à H:i') }}.
        </p>

        <p style="margin-top: 20px;">
            <a href="{{ url('/admin/quote-requests') }}" style="background: #FDD500; color: #2D3E51; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold;">
                Voir dans l'admin
            </a>
        </p>
    </div>
</body>
</html>