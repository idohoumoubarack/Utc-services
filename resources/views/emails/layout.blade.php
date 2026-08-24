<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? 'UTC-ACADEMY' }}</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: #f3f4f6;
            color: #2D3E51;
            line-height: 1.6;
        }
        .email-wrapper {
            max-width: 600px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .email-container {
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        .email-header {
            background-color: #2D3E51;
            padding: 32px 40px;
            text-align: center;
        }
        .email-logo {
            color: #FDD500;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .email-logo span {
            color: #ffffff;
        }
        .email-body {
            padding: 40px;
        }
        .email-footer {
            background-color: #f9fafb;
            padding: 24px 40px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
        }
        h1 {
            color: #2D3E51;
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 16px 0;
        }
        p {
            margin: 0 0 16px 0;
            color: #4b5563;
            font-size: 15px;
        }
        .info-box {
            background-color: #f9fafb;
            border-left: 4px solid #FDD500;
            padding: 16px 20px;
            margin: 24px 0;
            border-radius: 4px;
        }
        .info-box strong {
            color: #2D3E51;
        }
        .btn {
            display: inline-block;
            background-color: #FDD500;
            color: #2D3E51;
            padding: 14px 28px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 15px;
            margin: 16px 0;
        }
        .btn:hover {
            background-color: #E5C200;
        }
        .reference {
            display: inline-block;
            background-color: #2D3E51;
            color: #FDD500;
            padding: 8px 16px;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-container">
            <div class="email-header">
                <div class="email-logo">
                    <span>UTC-</span>ACADEMY
                </div>
            </div>
            <div class="email-body">
                @yield('content')
            </div>
            <div class="email-footer">
                <p style="margin: 0;">
                    <strong>UTC-ACADEMY</strong> — Parakou, Bénin<br>
                    +229 01 55 99 04 98 · contact@utc-services.bj
                </p>
                <p style="margin: 12px 0 0 0; font-size: 11px;">
                    © {{ date('Y') }} UTC-SERVICES. Tous droits réservés.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
