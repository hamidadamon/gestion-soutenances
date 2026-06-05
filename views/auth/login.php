<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Plateforme de Gestion des Soutenances</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-wrapper {
            display: flex;
            width: 100%;
            max-width: 900px;
            min-height: 520px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }

        /* ── CÔTÉ GAUCHE ── */
        .login-left {
            background: linear-gradient(145deg, #1a3a6b 0%, #0f2347 100%);
            color: white;
            padding: 50px 40px;
            flex: 1.1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .login-logo {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin-bottom: 24px;
            position: relative;
            z-index: 1;
        }
        .login-left h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 12px;
            line-height: 1.3;
            position: relative;
            z-index: 1;
        }
        .login-left p {
            font-size: 13px;
            color: rgba(255,255,255,0.65);
            margin-bottom: 36px;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }
        .login-roles {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
            position: relative;
            z-index: 1;
        }
        .login-role-item {
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 8px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            color: rgba(255,255,255,0.85);
        }
        .login-role-badge {
            background: rgba(255,255,255,0.15);
            border-radius: 4px;
            padding: 3px 8px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #ffffff;
            white-space: nowrap;
        }

        /* ── CÔTÉ DROIT ── */
        .login-right {
            background: #ffffff;
            padding: 50px 44px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-right h2 {
            font-size: 26px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 6px;
        }
        .login-right .subtitle {
            font-size: 13px;
            color: #94a3b8;
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }
        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            color: #1a1a2e;
            background: #f9fafb;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .form-group input:focus {
            border-color: #1a3a6b;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(26,58,107,0.08);
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 4px solid #ef4444;
            color: #dc2626;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: #1a3a6b;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            margin-top: 8px;
        }
        .btn-submit:hover {
            background: #14305a;
        }
        .btn-submit:active {
            transform: scale(0.99);
        }

        .login-footer {
            margin-top: 28px;
            font-size: 12px;
            color: #94a3b8;
            text-align: center;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 640px) {
            body { padding: 12px; align-items: flex-start; padding-top: 30px; }
            .login-wrapper {
                flex-direction: column;
                min-height: auto;
                border-radius: 12px;
            }
            .login-left {
                padding: 36px 28px;
            }
            .login-left h1 { font-size: 20px; }
            .login-right {
                padding: 32px 24px;
            }
        }
    </style>
</head>
<body>

<div class="login-wrapper">

    <!-- GAUCHE -->
    <div class="login-left">
        <div class="login-logo">🎓</div>
        <h1>Plateforme de Gestion des Soutenances</h1>
        <p>Déposez, consultez et validez les mémoires de fin d'études en toute simplicité.</p>

        <div class="login-roles">
	    <div class="login-role-item">
    		<span class="login-role-badge">CONSULTANT</span>
    		Consulter &amp; rechercher les mémoires
	    </div>
            <div class="login-role-item">
                <span class="login-role-badge">ÉTUDIANT</span>
                Déposer &amp; suivre son mémoire
            </div>
            <div class="login-role-item">
                <span class="login-role-badge">PROF</span>
                Valider &amp; noter les mémoires
            </div>
            <div class="login-role-item">
                <span class="login-role-badge">ADMIN</span>
                Gérer les comptes &amp; archives
            </div>
        </div>
    </div>

    <!-- DROITE -->
    <div class="login-right">
        <h2>Connexion</h2>
        <p class="subtitle">Entrez vos identifiants pour accéder à votre espace.</p>

        <?php if (!empty($erreur)): ?>
            <div class="alert-error">
                ⚠️ <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="?controller=auth&action=doLogin">
            <div class="form-group">
                <label for="email">Adresse email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="exemple@email.com"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                    required
                    autofocus
                />
            </div>

            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <input
                    type="password"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    placeholder="••••••••••"
                    required
                />
            </div>

            <button type="submit" class="btn-submit">
                Se connecter
            </button>
        </form>
	<div style="text-align:center; margin-top:14px; font-size:14px;">
    <a href="?controller=auth&action=register" style="color:#1a3a6b; font-weight:600; text-decoration:none;">
        Créer un compte
    </a>
</div>
        <div class="login-footer">
            © <?= date('Y') ?> — Plateforme de Gestion des Soutenances
        </div>
    </div>

</div>

</body>
</html>