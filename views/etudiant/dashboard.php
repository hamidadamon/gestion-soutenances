<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php
$statut      = $memoire ? $memoire->statut_validation : null;
$statutLabel = ['en_attente' => 'En attente', 'accepte' => 'Accepté', 'refuse' => 'Refusé'];
$statutClass = ['en_attente' => 'badge-warning', 'accepte' => 'badge-success', 'refuse' => 'badge-danger'];
?>

<div class="container mt-4">

  <!-- Flash message -->
  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible">
      <?= htmlspecialchars($_SESSION['flash']['msg']) ?>
      <button class="alert-close" onclick="this.parentElement.remove()">×</button>
    </div>
    <?php unset($_SESSION['flash']); ?>
  <?php endif; ?>

  <!-- En-tête -->
  <div class="page-header">
    <div>
      <h1 class="page-title">Mon espace</h1>
      <p class="page-sub">Bonjour, <strong><?= htmlspecialchars(($etudiant->prenom ?? '') . ' ' . ($etudiant->nom ?? '')) ?></strong></p>
    </div>
    <?php if (!$memoire || $memoire->statut_validation === 'refuse'): ?>
      <a href="?controller=etudiant&action=soumettreForm" class="btn btn-primary">
        <?= $memoire ? '↺ Resoumettre' : '+ Soumettre mon mémoire' ?>
      </a>
    <?php elseif ($memoire && $memoire->statut_validation === 'en_attente'): ?>
      <a href="?controller=etudiant&action=modifierForm" class="btn btn-outline">✏ Modifier</a>
    <?php endif; ?>
  </div>

  <!-- Statut global -->
  <div class="cards-row">

    <div class="stat-card">
      <div class="stat-icon">📄</div>
      <div class="stat-body">
        <div class="stat-label">Statut du mémoire</div>
        <div class="stat-value">
          <?php if ($memoire): ?>
            <span class="badge <?= $statutClass[$statut] ?? 'badge-warning' ?>">
              <?= $statutLabel[$statut] ?? $statut ?>
            </span>
          <?php else: ?>
            <span class="badge badge-muted">Aucun mémoire</span>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon">🎓</div>
      <div class="stat-body">
        <div class="stat-label">Filière</div>
        <div class="stat-value"><?= htmlspecialchars($etudiant->nom_filiere ?? '—') ?></div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon">📍</div>
      <div class="stat-body">
        <div class="stat-label">Centre</div>
        <div class="stat-value"><?= htmlspecialchars($etudiant->nom_centre ?? '—') ?></div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon">🔢</div>
      <div class="stat-body">
        <div class="stat-label">Matricule</div>
        <div class="stat-value"><?= htmlspecialchars($etudiant->numero_etudiant ?? '—') ?></div>
      </div>
    </div>

  </div><!-- /cards-row -->

  <!-- Détail mémoire -->
  <?php if ($memoire): ?>
  <div class="card mt-4">
    <div class="card-header">
      <h2 class="card-title">📖 Mon mémoire</h2>
      <a href="?controller=etudiant&action=statut" class="btn btn-sm btn-outline">Voir le suivi complet →</a>
    </div>
    <div class="card-body">

      <div class="detail-grid">
        <div class="detail-group">
          <label>Titre</label>
          <p><?= htmlspecialchars($memoire->titre) ?></p>
        </div>
        <div class="detail-group">
          <label>Année</label>
          <p><?= htmlspecialchars($memoire->annee) ?></p>
        </div>
        <div class="detail-group span-2">
          <label>Résumé</label>
          <p><?= nl2br(htmlspecialchars($memoire->resume)) ?></p>
        </div>
        <div class="detail-group">
          <label>Déposé le</label>
          <p><?= date('d/m/Y à H:i', strtotime($memoire->date_depot)) ?></p>
        </div>
        <?php if ($memoire->date_validation): ?>
        <div class="detail-group">
          <label>Validé le</label>
          <p><?= date('d/m/Y à H:i', strtotime($memoire->date_validation)) ?></p>
        </div>
        <?php endif; ?>
      </div>

      <?php if ($statut === 'refuse' && !empty($memoire->avis_refus)): ?>
        <div class="alert alert-danger mt-3">
          <strong>Motif du refus :</strong>
          <?= nl2br(htmlspecialchars($memoire->avis_refus)) ?>
        </div>
        <div class="mt-3">
          <a href="?controller=etudiant&action=soumettreForm" class="btn btn-primary">↺ Corriger et resoumettre</a>
        </div>
      <?php endif; ?>

      <?php if ($statut === 'accepte'): ?>
        <div class="alert alert-success mt-3">
          ✅ Votre mémoire est validé et disponible en ligne dans la bibliothèque.
          <a href="?controller=memoire&action=liste" class="ml-2">Voir dans la bibliothèque →</a>
        </div>
      <?php endif; ?>

    </div>
  </div>
  <?php else: ?>
  <div class="empty-state mt-4">
    <div class="empty-icon">📭</div>
    <h3>Vous n'avez pas encore soumis de mémoire</h3>
    <p>Soumettez votre mémoire pour commencer le processus de validation.</p>
    <a href="?controller=etudiant&action=soumettreForm" class="btn btn-primary mt-3">+ Soumettre mon mémoire</a>
  </div>
  <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
