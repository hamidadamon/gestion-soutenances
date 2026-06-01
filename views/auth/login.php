<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Plateforme de Gestion des Soutenances</title>
    <link rel="stylesheet" href="/gestion_soutenances/public/css/style.css">
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">

        <h1>🎓 Gestion des Soutenances</h1>
        <p>Connectez-vous à votre espace</p>

        <?php if (!empty($erreur)): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($erreur) ?>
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
                    placeholder="••••••••"
                    required
                />
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; margin-top:10px;">
                Se connecter
            </button>

        </form>

    </div>
</div>

</body>
</html>
