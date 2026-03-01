<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .section {
            background: #f9fafb;
            padding: 15px;
            border-left: 4px solid #2563eb;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .label {
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 5px;
        }
        .error-box {
            background: #fee2e2;
            border: 2px solid #dc2626;
            padding: 15px;
            border-radius: 5px;
            font-family: monospace;
            white-space: pre-wrap;
            word-wrap: break-word;
            margin: 10px 0;
        }
        .stack-trace {
            background: #1f2937;
            color: #f3f4f6;
            padding: 15px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 12px;
            white-space: pre-wrap;
            word-wrap: break-word;
            overflow-x: auto;
        }
        .footer {
            text-align: center;
            color: #6b7280;
            font-size: 12px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin: 0;">🐛 Rapport de Bug - StockOS</h1>
        <p style="margin: 10px 0 0 0; opacity: 0.9;">Un bug a été détecté dans l'application</p>
    </div>

    <div class="section">
        <div class="label">📅 Date et Heure:</div>
        <div>{{ $timestamp }}</div>
    </div>

    <div class="section">
        <div class="label">👤 Utilisateur:</div>
        <div>
            <strong>Nom:</strong> {{ $user_name }}<br>
            <strong>Email:</strong> {{ $user_email }}<br>
            <strong>ID:</strong> {{ $user_id }}
        </div>
    </div>

    <div class="section">
        <div class="label">🌐 Informations de Navigation:</div>
        <div>
            <strong>URL:</strong> {{ $url }}<br>
            <strong>Navigateur:</strong> {{ $user_agent }}
        </div>
    </div>

    <div class="section">
        <div class="label">❌ Message d'Erreur:</div>
        <div class="error-box">{{ $error_message }}</div>
    </div>

    @if($error_stack)
    <div class="section">
        <div class="label">📋 Stack Trace:</div>
        <div class="stack-trace">{{ $error_stack }}</div>
    </div>
    @endif

    <div class="footer">
        <p>Ce rapport a été généré automatiquement par StockOS</p>
        <p>Application de Gestion de Stock</p>
    </div>
</body>
</html>
