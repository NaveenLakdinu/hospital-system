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
                    Hello {{ $user->name ?? 'Valued User' }},
                </div>
                <p class="lead-text">
                    You are receiving this email because we received a password reset request for your <strong>MediCare24</strong> account at Family Care Medical Center & Pharmacy.
                </p>
                <p class="lead-text">
                    Click the button below to choose a new password. For clinical account security, please choose a strong password containing a mixture of uppercase, lowercase, and numbers.
                </p>
                <div class="btn-container">
                    <a href="{{ $url }}" class="btn-primary" target="_blank" rel="noopener noreferrer">Reset Password</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
