<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page introuvable — Gestion des Soutenances</title>
    <link rel="stylesheet" href="/public/css/style.css">
    <style>
        .error-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f4f6f9;
        }
        .error-card {
            background: white;
            border-radius: 8px;
            padding: 60px 50px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            max-width: 480px;
            width: 100%;
        }
        .error-code {
            font-size: 80px;
            font-weight: 700;
            color: #1a3a6b;
            line-height: 1;
            margin-bottom: 10px;
        }
        .error-title {
            font-size: 22px;
            font-weight: 600;
            color: #333;
            margin-bottom: 12px;
        }
        .error-message {
            font-size: 14px;
            color: #888;
            margin-bottom: 30px;
            line-height: 1.6;
        }
    </style>
</head>
<body>

<div class="error-wrapper">
    <div class="error-card">
        <div class="error-code">404</div>
        <div class="error-title">Page introuvable</div>
        <div class="error-message">
            La page que vous recherchez n'existe pas ou a été déplacée.
        </div>
        <a href="?controller=auth&action=login" class="btn btn-primary">
            ← Retour à l'accueil
        </a>
    </div>
</div>

</body>
</html>
