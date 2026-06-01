<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <h2>Tableau de bord — Professeur</h2>

    <?php if (!empty($succes)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($succes) ?></div>
    <?php endif; ?>

    <?php if (!empty($erreur)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>
</div>

<?php if (empty($memoires)): ?>
    <div class="card">
        <p style="color:#888; text-align:center; padding:20px;">
            ✅ Aucun mémoire en attente de validation.
        </p>
    </div>

<?php else: ?>

    <div style="margin-bottom:14px; font-size:14px; color:#555;">
        <?= count($memoires) ?> mémoire(s) en attente de votre décision.
    </div>

    <?php foreach ($memoires as $m): ?>
    <div class="card" style="border-left: 4px solid #1a3a6b;">

        <!-- Infos du mémoire -->
        <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px;">
            <div style="flex:1;">
                <div style="font-size:16px; font-weight:700; color:#1a3a6b; margin-bottom:6px;">
                    <?= htmlspecialchars($m->titre) ?>
                </div>
                <div style="font-size:13px; color:#666; margin-bottom:4px;">
                    👤 <?= htmlspecialchars($m->nom . ' ' . $m->prenom) ?>
                    &nbsp;|&nbsp;
                    🎓 <?= htmlspecialchars($m->nom_filiere) ?>
                    &nbsp;|&nbsp;
                    📍 <?= htmlspecialchars($m->nom_centre) ?>
                    &nbsp;|&nbsp;
                    📅 <?= $m->annee ?>
                </div>
                <div style="font-size:13px; color:#888;">
                    Déposé le : <?= $m->date_depot ?>
                </div>
            </div>
            <span class="badge badge-warning">⏳ En attente</span>
        </div>

        <!-- Résumé -->
        <div style="margin:14px 0; padding:12px; background:#f8f9fb;
                    border-radius:4px; font-size:13px; color:#555; line-height:1.7;">
            <strong>Résumé :</strong><br>
            <?= nl2br(htmlspecialchars($m->resume)) ?>
        </div>

        <!-- Lien PDF -->
        <div style="margin-bottom:16px;">
            <a href="/gestion_soutenances/uploads/memoires/<?= htmlspecialchars($m->fichier_pdf) ?>"
               target="_blank"
               class="btn btn-secondary"
               style="font-size:13px; padding:6px 14px;">
                📄 Consulter le PDF
            </a>
        </div>

        <!-- Actions -->
        <div style="display:flex; gap:16px; flex-wrap:wrap; align-items:flex-start;">

            <!-- Bouton Valider -->
            <form method="POST" action="?controller=professeur&action=valider"
                  onsubmit="return confirm('Confirmer la validation de ce mémoire ?')">
                <input type="hidden" name="id_memoire" value="<?= $m->id_memoire ?>">
                <button type="submit" class="btn btn-success">
                    ✅ Valider
                </button>
            </form>

            <!-- Formulaire Refuser -->
            <div style="flex:1; min-width:260px;">
                <button type="button"
                        class="btn btn-danger"
                        onclick="toggleRefus(<?= $m->id_memoire ?>)">
                    ❌ Refuser
                </button>

                <div id="refus-<?= $m->id_memoire ?>"
                     style="display:none; margin-top:12px;">
                    <form method="POST" action="?controller=professeur&action=refuser">
                        <input type="hidden" name="id_memoire" value="<?= $m->id_memoire ?>">
                        <div class="form-group" style="margin-bottom:10px;">
                            <label style="font-size:13px;">Motif du refus * (obligatoire)</label>
                            <textarea name="avis_refus" rows="3"
                                      placeholder="Expliquez les corrections à apporter..."
                                      required
                                      style="font-size:13px;"></textarea>
                        </div>
                        <div style="display:flex; gap:10px;">
                            <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('Confirmer le refus ?')">
                                Confirmer le refus
                            </button>
                            <button type="button" class="btn btn-secondary"
                                    onclick="toggleRefus(<?= $m->id_memoire ?>)">
                                Annuler
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
    <?php endforeach; ?>

<?php endif; ?>

<script>
function toggleRefus(id) {
    const div = document.getElementById('refus-' + id);
    div.style.display = div.style.display === 'none' ? 'block' : 'none';
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
