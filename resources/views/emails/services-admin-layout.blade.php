<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $subject ?? 'UTC-SERVICES · Admin' }}</title>
    <!--[if mso]>
    <style type="text/css">
        body, table, td {font-family: Arial, Helvetica, sans-serif !important;}
    </style>
    <![endif]-->
    <style>
        /* Reset email */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
        
        /* Base styles */
        body {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f1f5f9;
            color: #2E3E50;
            line-height: 1.6;
        }
        
        .email-wrapper {
            max-width: 640px;
            margin: 0 auto;
            padding: 32px 20px;
        }
        
        .email-container {
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(46, 62, 80, 0.08);
            border: 1px solid #e2e8f0;
        }
        
        /* Header admin - Ton sobre et fonctionnel */
        .email-header {
            background: linear-gradient(135deg, #2E3E50 0%, #3a4d63 100%);
            padding: 24px 32px;
            position: relative;
        }
        
        .email-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(31, 200, 200, 0.15) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .email-brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            z-index: 1;
        }
        
        .email-logo {
            color: #ffffff;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.3px;
        }
        
        .email-logo span {
            color: #1FC8C8;
        }
        
        .admin-badge {
            display: inline-block;
            background-color: rgba(31, 200, 200, 0.15);
            color: #1FC8C8;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            border: 1px solid rgba(31, 200, 200, 0.3);
        }
        
        /* Notification bar */
        .notification-bar {
            background-color: #1FC8C8;
            color: #2E3E50;
            padding: 12px 32px;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        
        /* Body */
        .email-body {
            padding: 40px 32px;
        }
        
        /* Footer admin */
        .email-footer {
            background-color: #f8fafc;
            padding: 24px 32px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
        }
        
        .email-footer a {
            color: #2E3E50;
            text-decoration: none;
            font-weight: 600;
        }
        
        .email-footer a:hover {
            color: #1FC8C8;
        }
        
        /* Typography */
        h1 {
            color: #2E3E50;
            font-size: 22px;
            font-weight: 700;
            margin: 0 0 16px 0;
            line-height: 1.3;
            letter-spacing: -0.3px;
        }
        
        h2 {
            color: #2E3E50;
            font-size: 16px;
            font-weight: 700;
            margin: 28px 0 12px 0;
            line-height: 1.4;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        p {
            margin: 0 0 14px 0;
            color: #475569;
            font-size: 14px;
            line-height: 1.6;
        }
        
        /* Info card - Client */
        .info-card {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 24px;
            margin: 24px 0;
        }
        
        .info-card-header {
            display: flex;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .info-card-icon {
            width: 36px;
            height: 36px;
            background-color: #2E3E50;
            color: #1FC8C8;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            flex-shrink: 0;
        }
        
        .info-card-title {
            color: #2E3E50;
            font-size: 15px;
            font-weight: 700;
            margin: 0;
        }
        
        .info-card-subtitle {
            color: #64748b;
            font-size: 12px;
            margin: 2px 0 0 0;
        }
        
        /* Data table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table tr {
            border-bottom: 1px solid #e2e8f0;
        }
        
        .data-table tr:last-child {
            border-bottom: none;
        }
        
        .data-table td {
            padding: 10px 0;
            font-size: 14px;
            vertical-align: top;
        }
        
        .data-table .label {
            color: #64748b;
            font-weight: 500;
            width: 35%;
            font-size: 13px;
        }
        
        .data-table .value {
            color: #2E3E50;
            font-weight: 600;
        }
        
        /* Needs list - Besoins exprimés */
        .needs-box {
            background-color: #ecfeff;
            border-left: 4px solid #1FC8C8;
            padding: 20px 24px;
            margin: 24px 0;
            border-radius: 0 8px 8px 0;
        }
        
        .needs-box h3 {
            color: #155e75;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 12px 0;
        }
        
        .needs-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }
        
        .needs-list li {
            display: inline-block;
            background-color: #ffffff;
            color: #2E3E50;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin: 3px 4px 3px 0;
            border: 1px solid #1FC8C8;
        }
        
        /* Message box */
        .message-box {
            background-color: #f0f9ff;
            border-left: 4px solid #0ea5e9;
            padding: 20px 24px;
            margin: 24px 0;
            border-radius: 0 8px 8px 0;
        }
        
        .message-box h3 {
            color: #0c4a6e;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 10px 0;
        }
        
        .message-box p {
            color: #0c4a6e;
            margin: 0;
            font-size: 14px;
            font-style: italic;
            line-height: 1.6;
        }
        
        /* Primary button - Cyan accent */
        .btn-primary {
            display: inline-block;
            background-color: #1FC8C8;
            color: #2E3E50;
            padding: 14px 28px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            margin: 20px 0;
            box-shadow: 0 4px 12px rgba(31, 200, 200, 0.3);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: #1ab0b0;
            box-shadow: 0 6px 16px rgba(31, 200, 200, 0.4);
        }
        
        /* Secondary button */
        .btn-secondary {
            display: inline-block;
            background-color: #2E3E50;
            color: #ffffff;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            margin: 8px 4px 8px 0;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background-color: #3a4d63;
        }
        
        /* Timestamp */
        .timestamp {
            color: #94a3b8;
            font-size: 12px;
            margin: 24px 0 0 0;
            padding-top: 16px;
            border-top: 1px dashed #e2e8f0;
        }
        
        /* Divider */
        .divider {
            border: 0;
            height: 1px;
            background-color: #e2e8f0;
            margin: 28px 0;
        }
        
        /* Links */
        a {
            color: #2E3E50;
            text-decoration: underline;
        }
        
        a:hover {
            color: #1FC8C8;
        }
        
        /* Responsive */
        @media only screen and (max-width: 600px) {
            .email-wrapper {
                padding: 16px 12px !important;
            }
            
            .email-header {
                padding: 20px 20px !important;
            }
            
            .email-body {
                padding: 28px 20px !important;
            }
            
            .email-footer {
                padding: 20px !important;
            }
            
            .notification-bar {
                padding: 10px 20px !important;
                font-size: 11px !important;
            }
            
            h1 {
                font-size: 19px !important;
            }
            
            .btn-primary,
            .btn-secondary {
                display: block !important;
                width: 100% !important;
                text-align: center !important;
                margin: 8px 0 !important;
            }
            
            .data-table .label {
                width: 40%;
            }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9;">
    <div class="email-wrapper">
        <div class="email-container">
            
            <!-- Header avec badge admin -->
            <div class="email-header">
                <div class="email-brand">
                    <div class="email-logo">
                        <span>UTC-</span>SERVICES
                    </div>
                    <div class="admin-badge">Admin</div>
                </div>
            </div>
            
            <!-- Body -->
            <div class="email-body">
                @yield('content')
            </div>
            
            <!-- Footer admin -->
            <div class="email-footer">
                <p style="margin: 0 0 8px 0;">
                    <a href="{{ url('/admin') }}">Tableau de bord</a> · 
                    <a href="{{ url('/admin/quote-requests') }}">Demandes de devis</a> · 
                    <a href="{{ url('/admin/settings') }}">Paramètres</a>
                </p>
                <p style="margin: 0; font-size: 11px; color: #94a3b8;">
                    © {{ date('Y') }} UTC-SERVICES · Notification automatique
                </p>
            </div>
            
        </div>
    </div>
</body>
</html>