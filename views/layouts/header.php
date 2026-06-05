<?php
// views/layouts/header.php
$role = $_SESSION['role'] ?? '';
$nom  = $_SESSION['nom']  ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plateforme de Gestion des Soutenances</title>
    <link rel="stylesheet" href="./public/css/style.css">
    <style>
        /* ── NAVBAR RESPONSIVE ── */
        .navbar {
            background: #1a3a6b;
            padding: 0 24px;
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
            justify-content: space-between;
            height: 60px;
            position: relative;
        }
        .navbar-brand {
            color: #ffffff;
            font-size: 18px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }
        .navbar-links {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: nowrap;
        }
        .navbar-links a {
            color: #cdd8f0;
            text-decoration: none;
            font-size: 14px;
            white-space: nowrap;
            transition: color 0.2s;
        }
        .navbar-links a:hover { color: #ffffff; }
        .navbar-user {
            color: #a0b4d6;
            font-size: 13px;
            white-space: nowrap;
        }
        .btn-logout {
            background: #c0392b;
            color: white !important;
            padding: 6px 14px;
            border-radius: 4px;
            font-size: 13px !important;
        }

        /* ── HAMBURGER ── */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            background: none;
            border: none;
            padding: 4px;
        }
        .hamburger span {
            display: block;
            width: 24px;
            height: 2px;
            background: #ffffff;
            border-radius: 2px;
            transition: all 0.3s;
        }

        /* ── MOBILE ── */
        @media (max-width: 768px) {
            .hamburger {
                display: flex;
            }
            .navbar-links {
                display: none;
                position: absolute;
                top: 60px;
                left: 0;
                right: 0;
                background: #1a3a6b;
                flex-direction: column;
                align-items: flex-start;
                gap: 0;
                padding: 8px 0;
                z-index: 1000;
                box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            }
            .navbar-links.open {
                display: flex;
            }
            .navbar-links a,
            .navbar-links span {
                width: 100%;
                padding: 12px 24px;
                border-bottom: 1px solid rgba(255,255,255,0.06);
                font-size: 14px !important;
            }
            .navbar-links a:last-child {
                border-bottom: none;
            }
            .btn-logout {
                background: transparent !important;
                color: #f87171 !important;
                border-radius: 0 !important;
                padding: 12px 24px !important;
            }
            .navbar-user {
                padding: 12px 24px;
                border-bottom: 1px solid rgba(255,255,255,0.06);
                display: block;
            }
        }
    </style>
</head>
<body>

<?php if (!empty($_SESSION['id_utilisateur'])): ?>
<nav class="navbar">
    <div class="navbar-brand">🎓 GestionSoutenances</div>

    <!-- Bouton hamburger -->
    <button class="hamburger" id="hamburger" aria-label="Menu">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <div class="navbar-links" id="navbar-links">
        <?php if ($role === 'admin'): ?>
            <a href="?controller=admin&action=dashboard">Tableau de bord</a>
            <a href="?controller=admin&action=creerCompte">Créer un compte</a>
            <a href="?controller=admin&action=importCsv">Import CSV</a>
            <a href="?controller=admin&action=uploadMemoire">Uploader</a>
        <?php elseif ($role === 'etudiant'): ?>
            <a href="?controller=etudiant&action=dashboard">Mon espace</a>
            <?php if (($_SESSION['statut_memoire'] ?? null) !== 'accepte'): ?>
        	<a href="?controller=etudiant&action=soumettreForm">Soumettre</a>
   	    <?php endif; ?>
        <?php elseif ($role === 'professeur'): ?>
            <a href="?controller=professeur&action=dashboard">Mes mémoires</a>
        <?php endif; ?>
        <a href="?controller=memoire&action=liste">Mémoires</a>
        <span class="navbar-user">👤 <?= htmlspecialchars($nom) ?></span>
        <a href="?controller=auth&action=logout" class="btn-logout">Déconnexion</a>
    </div>
</nav>

<script>
    const hamburger = document.getElementById('hamburger');
    const navLinks  = document.getElementById('navbar-links');
    hamburger.addEventListener('click', function() {
        navLinks.classList.toggle('open');
    });
    // Fermer le menu si on clique ailleurs
    document.addEventListener('click', function(e) {
        if (!hamburger.contains(e.target) && !navLinks.contains(e.target)) {
            navLinks.classList.remove('open');
        }
    });
</script>

<?php endif; ?>
<main class="container">