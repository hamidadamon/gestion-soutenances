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
</head>
<body>

<?php if (!empty($_SESSION['id_utilisateur'])): ?>
<nav class="navbar">
    <div class="navbar-brand">🎓 GestionSoutenances</div>
    <div class="navbar-links">
        <?php if ($role === 'admin'): ?>
            <a href="?controller=admin&action=dashboard">Tableau de bord</a>
            <a href="?controller=admin&action=creerCompte">Créer un compte</a>
            <a href="?controller=admin&action=importCsv">Import CSV</a>
        <?php elseif ($role === 'etudiant'): ?>
            <a href="?controller=etudiant&action=dashboard">Mon espace</a>
            <a href="?controller=etudiant&action=soumettreForm">Soumettre</a>
        <?php elseif ($role === 'professeur'): ?>
            <a href="?controller=professeur&action=dashboard">Mes mémoires</a>
        <?php endif; ?>
        <a href="?controller=memoire&action=liste">Mémoires</a>
        <span class="navbar-user">👤 <?= htmlspecialchars($nom) ?></span>
        <a href="?controller=auth&action=logout" class="btn-logout">Déconnexion</a>
    </div>
</nav>
<?php endif; ?>

<main class="container">
