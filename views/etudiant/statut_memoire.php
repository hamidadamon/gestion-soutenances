<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php
$statut = $memoire->statut_validation ?? null;
$steps  = [
    ['key' => 'depose',  'label' => 'Mémoire déposé',         'icon' => '📤'],
    ['key' => 'soumis',  'label' => 'Soumis au jury',         'icon' => '📨'],
    ['key' => 'evalué',  'label' => 'En cours d\'évaluation', 'icon' => '🔍'],
    ['key' => 'decision','label' => 'Décision du président',  'icon' => '⚖️'],
    ['key' => 'ligne',   'label' => 'Mise en ligne',          'icon' => '🌐'],
];

// Étape active selon statut
$activeStep = match($statut) {
    'en_attente' => 2,
    'refuse'     => 3,
    'accepte'    => 4,
    default      => 0,
};
?>

<div class="container mt-4">

  <!-- Flash -->
  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible">
      <?= htmlspecialchars($_SESSION['flash']['msg']) ?>
      <button class="alert-close" onclick="this.parentElement.remove()">×</button>
    </div>
    <?php unset($_SESSION['flash']); ?>
  <?php endif; ?>

  <div class="page-header">
    <div>
      <h1 class="page-title">Suivi de mon mémoire</h1>
      <p class="page-sub">Consultez l'état d'avancement de votre mémoire en temps réel.</p></br>
    </div>
  </div>

  <?php if (!$memoire): ?>
    <div class="empty-state mt-4">
      <div class="empty-icon">📭</div>
      <h3>Aucun mémoire soumis</h3>
      <p>Vous n'avez pas encore soumis de mémoire.</p>
      <a href="?controller=etudiant&action=soumettreForm" class="btn btn-primary mt-3">+ Soumettre mon mémoire</a>
    </div>

  <?php else: ?>

    <!-- Carte statut principal -->
    <div class="status-hero mt-4 <?= $statut ?>">
      <?php if ($statut === 'en_attente'): ?>
        <div class="status-icon">⏳</div>
        <div class="status-body">
          <h2>En attente de validation</h2>
          <p>Votre mémoire a été transmis au président du jury. Il sera notifié par email.</p>
        </div>
      <?php elseif ($statut === 'refuse'): ?>
        <div class="status-icon">❌</div>
        <div class="status-body">
          <h2>Mémoire refusé</h2>
          <p>Votre mémoire n'a pas été validé. Consultez le motif ci-dessous, apportez vos corrections et resoumetez.</p>
        </div>
        <a href="?controller=etudiant&action=modifierForm" class="btn btn-light">↺ Corriger et resoumettre</a>
      <?php elseif ($statut === 'accepte'): ?>
        <div class="status-icon">✅</div>
        <div class="status-body">
          <h2>Mémoire validé et en ligne !</h2>
          <p>Félicitations ! Votre mémoire est publié et accessible à toute la communauté.</p>
        </div>
        <a href="?controller=memoire&action=liste" class="btn btn-light">Voir dans la bibliothèque →</a>
      <?php endif; ?>
    </div>

    <!-- Timeline -->
    <div class="timeline-section mt-4">
      <div class="timeline">
        <?php foreach ($steps as $i => $step): ?>
          <?php
            $isDone    = $i < $activeStep;
            $isCurrent = $i === $activeStep;
            $isError   = $isCurrent && $statut === 'refuse';
            $cls = $isDone ? 'done' : ($isError ? 'error' : ($isCurrent ? 'current' : 'pending'));
          ?>
          <div class="tl-step <?= $cls ?>">
            <div class="tl-dot"><?= $isDone ? '✓' : $step['icon'] ?></div>
            <div class="tl-label"><?= $step['label'] ?></div>
            <?php if ($i < count($steps)-1): ?>
              <div class="tl-line <?= $isDone ? 'done' : '' ?>"></div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div> </br>
   
    <!-- Infos mémoire -->
    <div class="card mt-4">
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; flex-wrap:wrap; gap:10px;">
        <div class="card-header"><h2 class="card-title">📄 Détails du mémoire</h2></div>
	<a href="?controller=etudiant&action=dashboard" class="btn btn-secondary" style="font-size:13px; padding:6px 14px;">
           ← Tableau de bord    
        </a>
    </div>
      <div class="card-body">
        <div style="display:grid; grid-template-columns:150px 1fr; gap:10px 20px; font-size:14px; margin-top:12px;">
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
          <div class="alert alert-danger mt-3">
            <strong>💬 Avis du jury :</strong><br>
            <?= nl2br(htmlspecialchars($memoire->avis_refus)) ?>
          </div>
          <div class="mt-3">
            <a href="?controller=etudiant&action=modifierForm" class="btn btn-primary">↺ Corriger et resoumettre</a>
          </div>
        <?php endif; ?>
      </div>
    </div>

  <?php endif; ?>

</div>

<style>
/* ── Status Hero ── */
.status-hero {
  border-radius: 12px; padding: 24px 28px;
  display: flex; align-items: center; gap: 20px;
  border: 1px solid;
}
.status-hero.en_attente {
  background: rgba(251,191,36,.06); border-color: rgba(251,191,36,.25);
}
.status-hero.refuse {
  background: rgba(248,113,113,.06); border-color: rgba(248,113,113,.25);
}
.status-hero.accepte {
  background: rgba(52,211,153,.06); border-color: rgba(52,211,153,.25);
}
.status-icon { font-size: 36px; flex-shrink: 0; }
.status-body { flex: 1; }
.status-body h2 { font-size: 18px; font-weight: 700; margin-bottom: 4px; }
.status-body p  { font-size: 13px; color: #94a3b8; }
.btn-light {
  background: #6c7a7b; border: 1px solid rgba(255,255,255,.15);
  color: #e2e8f0; padding: 9px 18px; border-radius: 8px;
  font-size: 13px; font-weight: 600; cursor: pointer; white-space: nowrap;
}
.btn-light:hover { opacity: 0.8; color: #fff;}

/* ── Timeline ── */
.timeline-section { background: #0e1219; border: 1px solid #1f2937; border-radius: 12px; padding: 24px 28px; }
.timeline { display: flex; align-items: flex-start; justify-content: space-between; gap: 0; }
.tl-step  { display: flex; flex-direction: column; align-items: center; flex: 1; position: relative; }
.tl-dot   {
  width: 40px; height: 40px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 16px; z-index: 1; position: relative;
  border: 2px solid #1f2937; background: #080b10;
}
.tl-step.done    .tl-dot { background: #34d399; border-color: #34d399; color: #000; font-size: 14px; font-weight: 800; }
.tl-step.current .tl-dot { border-color: #6c8fff; background: rgba(108,143,255,.15); }
.tl-step.error   .tl-dot { border-color: #f87171; background: rgba(248,113,113,.15); }
.tl-label { font-size: 11px; text-align: center; margin-top: 8px; color: #475569; max-width: 80px; }
.tl-step.done    .tl-label { color: #34d399; }
.tl-step.current .tl-label { color: #6c8fff; font-weight: 600; }
.tl-step.error   .tl-label { color: #f87171; font-weight: 600; }
.tl-line {
  position: absolute; top: 20px; left: calc(50% + 20px);
  width: calc(100% - 40px); height: 2px;
  background: #1f2937; z-index: 0;
}
.tl-line.done { background: #34d399; }

@media (max-width: 640px) {
  .status-hero { flex-direction: column; text-align: center; }
  .timeline { flex-direction: column; gap: 12px; }
  .tl-step { flex-direction: row; gap: 12px; }
  .tl-line { display: none; }
  .tl-label { max-width: none; text-align: left; }
}
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>