<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php
$statut      = $memoire ? $memoire->statut_validation : null;
$statutLabel = ['en_attente' => 'En attente', 'accepte' => 'Accepté', 'refuse' => 'Refusé'];
$statutClass = ['en_attente' => 'badge-warning', 'accepte' => 'badge-success', 'refuse' => 'badge-danger'];
?>

<!-- Flash message -->
<?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-<?= $_SESSION['flash']['type'] ?>" style="margin-bottom:16px;">
        <?= htmlspecialchars($_SESSION['flash']['msg']) ?>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<!-- En-tête -->
<div class="card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <div>
        <h1 style="font-size:24px; font-weight:700; color:#1a3a6b; margin-bottom:4px;">Mon espace</h1>
        <p style="font-size:14px; color:#666;">
            Bonjour, <strong><?= htmlspecialchars(($etudiant->prenom ?? '') . ' ' . ($etudiant->nom ?? '')) ?></strong>
        </p>
    </div>
    <?php if (!$memoire || $memoire->statut_validation === 'refuse'): ?>
        <a href="?controller=etudiant&action=soumettreForm" class="btn btn-primary">
            <?= $memoire ? '↺ Resoumettre' : '+ Soumettre mon mémoire' ?>
        </a>
    <?php elseif ($memoire && $memoire->statut_validation === 'en_attente'): ?>
        <a href="?controller=etudiant&action=modifierForm" class="btn btn-secondary">✏ Modifier</a>
    <?php endif; ?>
</div>

<!-- 4 cartes info -->
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(160px,1fr)); gap:16px; margin:16px 0;">

    <div class="card" style="text-align:center; margin:0; padding:16px;">
        <div style="font-size:24px; margin-bottom:8px;">📄</div>
        <div style="font-size:11px; color:#888; text-transform:uppercase; letter-spacing:.5px; margin-bottom:8px;">Statut</div>
        <?php if ($memoire): ?>
            <span class="badge <?= $statutClass[$statut] ?? 'badge-warning' ?>">
                <?= $statutLabel[$statut] ?? $statut ?>
            </span>
        <?php else: ?>
            <span style="font-size:13px; color:#aaa;">Aucun mémoire</span>
        <?php endif; ?>
    </div>

    <div class="card" style="text-align:center; margin:0; padding:16px;">
        <div style="font-size:24px; margin-bottom:8px;">🎓</div>
        <div style="font-size:11px; color:#888; text-transform:uppercase; letter-spacing:.5px; margin-bottom:8px;">Filière</div>
        <div style="font-size:13px; font-weight:600; color:#1a3a6b;">
            <?= htmlspecialchars($etudiant->nom_filiere ?? '—') ?>
        </div>
    </div>

    <div class="card" style="text-align:center; margin:0; padding:16px;">
        <div style="font-size:24px; margin-bottom:8px;">📍</div>
        <div style="font-size:11px; color:#888; text-transform:uppercase; letter-spacing:.5px; margin-bottom:8px;">Centre</div>
        <div style="font-size:13px; font-weight:600; color:#1a3a6b;">
            <?= htmlspecialchars($etudiant->nom_centre ?? '—') ?>
        </div>
    </div>

    <div class="card" style="text-align:center; margin:0; padding:16px;">
        <div style="font-size:24px; margin-bottom:8px;">🔢</div>
        <div style="font-size:11px; color:#888; text-transform:uppercase; letter-spacing:.5px; margin-bottom:8px;">Matricule</div>
        <div style="font-size:13px; font-weight:600; color:#1a3a6b;">
            <?= htmlspecialchars($etudiant->numero_etudiant ?? '—') ?>
        </div>
    </div>

</div>

<!-- Détail mémoire -->
<?php if ($memoire): ?>
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; flex-wrap:wrap; gap:10px;">
        <h2 style="font-size:17px; font-weight:700; color:#1a3a6b; margin:0;">📖 Mon mémoire</h2>
        <a href="?controller=etudiant&action=statut" class="btn btn-secondary" style="font-size:13px; padding:6px 14px;">
            Voir le suivi complet →
        </a>
    </div>

    <div style="display:grid; grid-template-columns:140px 1fr; gap:12px 20px; font-size:14px;">
        <span style="color:#888; font-weight:600;">Titre</span>
        <span><?= htmlspecialchars($memoire->titre) ?></span>

        <span style="color:#888; font-weight:600;">Année</span>
        <span><?= $memoire->annee ?></span>

        <span style="color:#888; font-weight:600;">Déposé le</span>
        <span><?= date('d/m/Y à H:i', strtotime($memoire->date_depot)) ?></span>

        <?php if ($memoire->date_validation): ?>
        <span style="color:#888; font-weight:600;">Validé le</span>
        <span><?= date('d/m/Y à H:i', strtotime($memoire->date_validation)) ?></span>
        <?php endif; ?>

        <span style="color:#888; font-weight:600;">Résumé</span>
        <span><?= nl2br(htmlspecialchars($memoire->resume)) ?></span>
    </div>

    <?php if ($statut === 'refuse' && !empty($memoire->avis_refus)): ?>
        <div class="alert alert-error" style="margin-top:16px;">
            <strong>Motif du refus :</strong>
            <?= nl2br(htmlspecialchars($memoire->avis_refus)) ?>
        </div>
        <div style="margin-top:12px;">
            <a href="?controller=etudiant&action=soumettreForm" class="btn btn-primary">↺ Corriger et resoumettre</a>
        </div>
    <?php endif; ?>

    <?php if ($statut === 'accepte'): ?>
        <div class="alert alert-success" style="margin-top:16px;">
            ✅ Votre mémoire est validé et disponible en ligne dans la bibliothèque.
        </div>
    <?php endif; ?>
</div>

<?php else: ?>
<div class="card" style="text-align:center; padding:48px 20px;">
    <div style="font-size:48px; margin-bottom:16px;">📭</div>
    <h3 style="color:#1a3a6b; margin-bottom:8px;">Vous n'avez pas encore soumis de mémoire</h3>
    <p style="color:#888; margin-bottom:20px;">Soumettez votre mémoire pour commencer le processus de validation.</p>
    <a href="?controller=etudiant&action=soumettreForm" class="btn btn-primary">+ Soumettre mon mémoire</a>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>