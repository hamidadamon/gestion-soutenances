<?php
// views/auth/register.php
$erreur = $erreur ?? '';
$succes = $succes ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — GestionSoutenances</title>
    <link rel="stylesheet" href="/gestion_soutenances/public/css/style.css">
    <style>
        body { background:#1a3a6b; min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .register-wrap { background:#fff; border-radius:14px; box-shadow:0 8px 32px rgba(0,0,0,.10); padding:40px 36px; width:100%; max-width:480px; }
        .register-wrap h2 { color:#1a3a6b; margin-bottom:6px; }
        .register-wrap p.sub { color:#888; font-size:14px; margin-bottom:28px; }
        .form-group { margin-bottom:18px; }
        .form-group label { display:block; font-size:13px; font-weight:600; color:#444; margin-bottom:6px; }
        .form-group input, .form-group select { width:100%; padding:10px 14px; border:1.5px solid #dde1e7; border-radius:8px; font-size:14px; outline:none; transition:border-color .2s; }
        .form-group input:focus, .form-group select:focus { border-color:#1a3a6b; }
        .btn-block { width:100%; padding:13px; background:#1a3a6b; color:#fff; border:none; border-radius:8px; font-size:15px; font-weight:600; cursor:pointer; margin-top:6px; }
        .btn-block:hover { background:#122b47; }
        .link-row { text-align:center; margin-top:18px; font-size:13px; color:#888; }
        .link-row a { color:#1a3a6b; font-weight:600; }
        @media(max-width:520px){ .register-wrap{ margin:20px; padding:28px 20px; } }
    </style>
</head>
<body>
<div class="register-wrap">
    <h2>Créer un compte</h2>
    <p class="sub">Accédez à la bibliothèque des mémoires de l'établissement.</p>

    <?php if ($succes): ?>
        <div class="alert alert-success"><?= htmlspecialchars($succes) ?></div>
    <?php endif; ?>
    <?php if ($erreur): ?>
        <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <?php if (!$succes): ?>
    <form method="POST" action="?controller=auth&action=doRegister">
        <div class="form-group">
            <label>Nom *</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Prénom *</label>
            <input type="text" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Adresse email *</label>
            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Mot de passe * (8 caractères minimum)</label>
            <input type="password" name="mot_de_passe" required minlength="8">
        </div>
        <button type="submit" class="btn-block">S'inscrire</button>
    </form>
    <?php endif; ?>

    <div class="link-row">
        Déjà inscrit ? <a href="?controller=auth&action=login">Se connecter</a>
    </div>
</div>
</body>
</html>
