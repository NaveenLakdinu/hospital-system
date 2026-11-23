<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your MediCare24 Password</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f1f5f9;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #1e293b;
        }
        .wrapper {
            width: 100%;
            background-color: #f1f5f9;
            padding: 40px 15px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }
        .header {
            background: linear-gradient(135deg, #059669 0%, #0284c7 100%);
            padding: 32px 28px;
            text-align: center;
            color: #ffffff;
        }
        .header h1 {
            margin: 0 0 6px 0;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.025em;
        }
        .header p {
            margin: 0;
            font-size: 13px;
            color: #ecfdf5;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .body-content {
            padding: 36px 32px;
        }
        .greeting {
            font-size: 18px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 16px;
        }
        .lead-text {
            font-size: 15px;
            line-height: 1.6;
            color: #334155;
            margin-bottom: 24px;
        }
        .btn-container {
            text-align: center;
            margin: 32px 0;
        }
        .btn-primary {
            display: inline-block;
            background: linear-gradient(135deg, #059669 0%, #0d9488 100%);
            color: #ffffff !important;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            padding: 14px 36px;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(5, 150, 105, 0.25);
        }
        .notice-box {
            background-color: #f8fafc;
            border-left: 4px solid #0284c7;
            padding: 14px 16px;
            border-radius: 0 6px 6px 0;
            margin: 24px 0;
            font-size: 14px;
            color: #475569;
            line-height: 1.5;
        }
        .disclaimer {
            font-size: 13px;
            line-height: 1.5;
            color: #64748b;
            margin-top: 24px;
            border-top: 1px solid #f1f5f9;
            padding-top: 20px;
        }
        .fallback-box {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px dashed #cbd5e1;
            font-size: 12px;
            color: #64748b;
            word-break: break-all;
            line-height: 1.5;
        }
        .fallback-box a {
            color: #0284c7;
            text-decoration: underline;
        }
        .footer {
            background-color: #f8fafc;
            padding: 24px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            font-size: 12px;
            color: #94a3b8;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <!-- Header -->
            <div class="header">
                <h1>MediCare24</h1>
                <p>Family Care Medical Center & Pharmacy — Yapahuwa</p>
            </div>

            <!-- Content Area -->
            <div class="body-content">
                <div class="greeting">
                    Hello {{ $userName ?? ($user->name ?? 'Patient') }},
                </div>
                <p class="lead-text">
                    You are receiving this email because we received a password reset request for your <strong>MediCare24</strong> account at Family Care Medical Center & Pharmacy.
                </p>
                <p class="lead-text">
                    Click the button below to choose a new password. For clinical account security, please choose a strong password containing a mixture of uppercase, lowercase, and numbers.
                </p>
                <div class="btn-container">
                    <a href="{{ $url ?? '#' }}" class="btn-primary" target="_blank" rel="noopener noreferrer">Reset Password</a>
                </div>

                <div class="notice-box">
                    <strong>Notice:</strong> This password reset link will expire in {{ $expireMinutes ?? 60 }} minutes for your clinical account security.
                </div>

                <div class="disclaimer">
                    If you did not request a password reset, no further action is required; your account and clinical credentials remain secure.
                </div>

                <div class="fallback-box">
                    If you're having trouble clicking the "Reset Password" button, copy and paste the URL below into your web browser:<br>
                    <a href="{{ $url ?? '#' }}">{{ $url ?? '' }}</a>
                </div>
            </div>

            <!-- Footer -->
            <div class="footer">
                &copy; {{ date('Y') }} MediCare24 — Family Care Medical Center & Pharmacy.<br>
                Kurunegala Road, Yapahuwa, Sri Lanka. Confidential clinical communication.
            </div>
        </div>
    </div>
</body>
</html>
