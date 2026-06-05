<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <h2>📋 Demandes d'inscription en attente</h2>
    <?php if (!empty($succes)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($succes) ?></div>
    <?php endif; ?>
</div>

<?php if (empty($inscriptions)): ?>
    <div class="card" style="text-align:center; color:#888; padding:40px;">
        ✅ Aucune demande d'inscription en attente.
    </div>
<?php else: ?>
    <?php foreach ($inscriptions as $u): ?>
    <div class="card" style="border-left:4px solid #f39c12;">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
            <div>
                <div style="font-size:15px; font-weight:700; color:#1a3a6b;">
                    <?= htmlspecialchars($u['nom'] . ' ' . $u['prenom']) ?>
                </div>
                <div style="font-size:13px; color:#777; margin-top:4px;">
                    📧 <?= htmlspecialchars($u['email']) ?>
                    &nbsp;|&nbsp; 🕐 <?= date('d/m/Y à H:i', strtotime($u['date_creation'])) ?>
                </div>
            </div>
            <div style="display:flex; gap:10px;">
                <form method="POST" action="?controller=admin&action=validerInscription">
                    <input type="hidden" name="id_utilisateur" value="<?= $u['id_utilisateur'] ?>">
                    <button type="submit" class="btn btn-success"
                            onclick="return confirm('Valider l\'inscription de <?= htmlspecialchars($u['prenom']) ?> ?')">
                        ✅ Valider
                    </button>
                </form>
                <form method="POST" action="?controller=admin&action=rejeterInscription">
                    <input type="hidden" name="id_utilisateur" value="<?= $u['id_utilisateur'] ?>">
                    <button type="submit" class="btn btn-danger"
                            onclick="return confirm('Rejeter l\'inscription de <?= htmlspecialchars($u['prenom']) ?> ?')">
                        ❌ Rejeter
                    </button>
                </form>

            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
