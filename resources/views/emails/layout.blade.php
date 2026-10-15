<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $subject ?? 'UTC-ACADEMY' }}</title>
    <!--[if mso]>
    <style type="text/css">
        body, table, td {font-family: Arial, Helvetica, sans-serif !important;}
    </style>
    <![endif]-->
    <style>
        /* Reset */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
        
        /* Base styles */
        body {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f8fafc;
            color: #2E3E50;
            line-height: 1.6;
        }
        
        /* Email wrapper */
        .email-wrapper {
            max-width: 600px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        /* Email container */
        .email-container {
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(46, 62, 80, 0.08);
        }
        
        /* Header - Bleu ardoise officiel Academy */
        .email-header {
            background: linear-gradient(135deg, #2E3E50 0%, #3a4d63 100%);
            padding: 40px 40px 32px;
            text-align: center;
            position: relative;
        }
        
        /* Décorations subtiles */
        .email-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(252, 215, 11, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        /* Logo - Jaune d'or officiel Academy */
        .email-logo {
            color: #FCD70B;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.5px;
            position: relative;
            z-index: 1;
        }
        
        .email-logo span {
            color: #ffffff;
        }
        
        /* Tagline */
        .email-tagline {
            color: rgba(255, 255, 255, 0.7);
            font-size: 13px;
            font-weight: 500;
            margin-top: 8px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            position: relative;
            z-index: 1;
        }
        
        /* Body */
        .email-body {
            padding: 48px 40px;
        }
        
        /* Footer */
        .email-footer {
            background-color: #f9fafb;
            padding: 32px 40px;
            text-align: center;
            font-size: 13px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
        }
        
        .email-footer strong {
            color: #2E3E50;
            font-weight: 700;
        }
        
        /* Typography */
        h1 {
            color: #2E3E50;
            font-size: 26px;
            font-weight: 800;
            margin: 0 0 20px 0;
            line-height: 1.3;
            letter-spacing: -0.3px;
        }
        
        h2 {
            color: #2E3E50;
            font-size: 20px;
            font-weight: 700;
            margin: 32px 0 16px 0;
            line-height: 1.4;
        }
        
        p {
            margin: 0 0 16px 0;
            color: #4b5563;
            font-size: 15px;
            line-height: 1.7;
        }
        
        /* Info box - Accent jaune d'or */
        .info-box {
            background-color: #FFFBEB;
            border-left: 4px solid #FCD70B;
            padding: 20px 24px;
            margin: 28px 0;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(252, 215, 11, 0.1);
        }
        
        .info-box strong {
            color: #2E3E50;
            font-weight: 700;
        }
        
        .info-box p {
            color: #2E3E50;
            margin: 0;
            font-size: 14px;
        }
        
        /* Warning box */
        .warning-box {
            background-color: #FEF3C7;
            border-left: 4px solid #F59E0B;
            padding: 20px 24px;
            margin: 28px 0;
            border-radius: 8px;
        }
        
        .warning-box strong {
            color: #92400E;
            font-weight: 700;
        }
        
        .warning-box p {
            color: #78350F;
            margin: 0;
            font-size: 14px;
        }
        
        /* Success box */
        .success-box {
            background-color: #D1FAE5;
            border-left: 4px solid #10B981;
            padding: 20px 24px;
            margin: 28px 0;
            border-radius: 8px;
        }
        
        .success-box strong {
            color: #065F46;
            font-weight: 700;
        }
        
        .success-box p {
            color: #064E3B;
            margin: 0;
            font-size: 14px;
        }
        
        /* Primary button - Jaune d'or officiel */
        .btn-primary {
            display: inline-block;
            background-color: #FCD70B;
            color: #2E3E50;
            padding: 16px 32px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 15px;
            margin: 20px 0;
            box-shadow: 0 4px 12px rgba(252, 215, 11, 0.3);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: #e5c200;
            box-shadow: 0 6px 16px rgba(252, 215, 11, 0.4);
            transform: translateY(-1px);
        }
        
        /* Secondary button - Bleu ardoise */
        .btn-secondary {
            display: inline-block;
            background-color: #2E3E50;
            color: #ffffff;
            padding: 14px 28px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 15px;
            margin: 20px 0;
            box-shadow: 0 4px 12px rgba(46, 62, 80, 0.2);
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background-color: #3a4d63;
            box-shadow: 0 6px 16px rgba(46, 62, 80, 0.3);
            transform: translateY(-1px);
        }
        
        /* Reference badge - Contraste AAA */
        .reference {
            display: inline-block;
            background-color: #2E3E50;
            color: #FCD70B;
            padding: 10px 20px;
            border-radius: 8px;
            font-family: 'Courier New', Courier, monospace;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 1.5px;
            box-shadow: 0 2px 8px rgba(46, 62, 80, 0.15);
        }
        
        /* Steps/Process */
        .steps {
            margin: 32px 0;
        }
        
        .step {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        
        .step-number {
            flex-shrink: 0;
            width: 32px;
            height: 32px;
            background-color: #FCD70B;
            color: #2E3E50;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            margin-right: 16px;
            box-shadow: 0 2px 6px rgba(252, 215, 11, 0.3);
        }
        
        .step-content {
            flex: 1;
            padding-top: 4px;
        }
        
        .step-title {
            color: #2E3E50;
            font-weight: 700;
            font-size: 15px;
            margin: 0 0 4px 0;
        }
        
        .step-desc {
            color: #6b7280;
            font-size: 14px;
            margin: 0;
            line-height: 1.5;
        }
        
        /* Divider */
        .divider {
            border: 0;
            height: 1px;
            background-color: #e5e7eb;
            margin: 32px 0;
        }
        
        /* Links */
        a {
            color: #2E3E50;
            text-decoration: underline;
            transition: color 0.2s ease;
        }
        
        a:hover {
            color: #FCD70B;
        }
        
        /* Responsive */
        @media only screen and (max-width: 600px) {
            .email-wrapper {
                padding: 20px 12px !important;
            }
            
            .email-header {
                padding: 32px 24px 24px !important;
            }
            
            .email-body {
                padding: 32px 24px !important;
            }
            
            .email-footer {
                padding: 24px !important;
            }
            
            h1 {
                font-size: 22px !important;
            }
            
            h2 {
                font-size: 18px !important;
            }
            
            p {
                font-size: 14px !important;
            }
            
            .btn-primary,
            .btn-secondary {
                display: block !important;
                width: 100% !important;
                text-align: center !important;
            }
            
            .email-logo {
                font-size: 24px !important;
            }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f8fafc;">
    <div class="email-wrapper">
        <div class="email-container">
            
            <!-- Header -->
            <div class="email-header">
                <div class="email-logo">
                    <span>UTC-</span>ACADEMY
                </div>
                <div class="email-tagline">Formation & Éducation</div>
            </div>
            
            <!-- Body -->
            <div class="email-body">
                @yield('content')
            </div>
            
            <!-- Footer -->
            <div class="email-footer">
                <p style="margin: 0 0 12px 0;">
                    <strong>UTC-ACADEMY</strong> — Parakou, Bénin<br>
                    <a href="tel:+2290155990498" style="color: #6b7280; text-decoration: none;">+229 01 55 99 04 98</a> · 
                    <a href="mailto:contact@utc-services.bj" style="color: #6b7280; text-decoration: none;">contact@utc-services.bj</a>
                </p>
                <p style="margin: 0; font-size: 11px; color: #9ca3af;">
                    © {{ date('Y') }} UTC-SERVICES. Tous droits réservés.<br>
                    <a href="{{ route('conditions') }}" style="color: #9ca3af; font-size: 11px;">Conditions d'utilisation</a> · 
                    <a href="{{ route('confidentialite') }}" style="color: #9ca3af; font-size: 11px;">Politique de confidentialité</a>
                </p>
            </div>
            
        </div>
    </div>
</body>
</html>