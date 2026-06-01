<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php if (!empty($succes)): ?>
    <div class="alert alert-success"><?= htmlspecialchars($succes) ?></div>
<?php endif; ?>
<?php if (!empty($erreur)): ?>
    <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
<?php endif; ?>

<!-- Infos mémoire -->
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px;">
        <div style="flex:1;">
            <h2 style="margin-bottom:10px;"><?= htmlspecialchars($memoire->titre) ?></h2>
            <div style="font-size:13px; color:#777; margin-bottom:14px; line-height:2;">
                👤 <strong><?= htmlspecialchars($memoire->nom ?? '') . ' ' . htmlspecialchars($memoire->prenom ?? '') ?></strong>
                &nbsp;|&nbsp; 📅 <?= $memoire->annee ?>
                &nbsp;|&nbsp; ✅ Validé le <?= $memoire->date_validation ?>
            </div>
            <div style="font-size:14px; color:#555; line-height:1.8; margin-bottom:16px;">
                <?= nl2br(htmlspecialchars($memoire->resume)) ?>
            </div>
        </div>

        <!-- Like -->
        <div style="text-align:center; min-width:80px;">
            <form method="POST" action="?controller=memoire&action=like" id="form-like">
                <input type="hidden" name="id_memoire" value="<?= $memoire->id_memoire ?>">
                <button type="submit" id="btn-like"
                        style="background:none; border:none; cursor:pointer; font-size:28px;">
                    <?= $dejaLike ? '❤️' : '🤍' ?>
                </button>
            </form>
            <div id="nb-likes" style="font-size:14px; font-weight:600; color:#c0392b;">
                <?= $nbLikes ?>
            </div>
            <div style="font-size:11px; color:#aaa;">likes</div>
        </div>
    </div>
</div>

<!-- Visionneuse PDF (sans téléchargement) -->
<div class="card">
    <h2>📄 Consulter le mémoire</h2>
    <div style="position:relative;">
        <!-- Overlay pour bloquer clic droit sur le PDF -->
        <div style="position:absolute; top:0; left:0; width:100%; height:100%; z-index:10;"
             oncontextmenu="return false;"></div>
        <iframe
            src="/gestion_soutenances/uploads/memoires/<?= basename($memoire->fichier_pdf) ?>"
            width="100%"
            height="700px"
            style="border:1px solid #dde3f0; border-radius:4px;"
            oncontextmenu="return false;">
        </iframe>
    </div>
    <p style="font-size:12px; color:#aaa; margin-top:8px; text-align:center;">
        ⚠️ Le téléchargement de ce document n'est pas autorisé.
    </p>
</div>

<!-- Commentaires -->
<div class="card">
    <h2>💬 Commentaires (<?= count($commentaires) ?>)</h2>

    <!-- Formulaire ajout commentaire -->
    <form method="POST" action="?controller=memoire&action=commenter" style="margin-bottom:24px;">
        <input type="hidden" name="id_memoire" value="<?= $memoire->id_memoire ?>">
        <div class="form-group">
            <label>Laisser un commentaire</label>
            <textarea name="contenu" rows="3"
                      placeholder="Votre commentaire... (max 1000 caractères)"
                      maxlength="1000" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Publier</button>
    </form>

    <!-- Liste commentaires -->
    <?php if (empty($commentaires)): ?>
        <p style="color:#aaa; font-size:14px;">Aucun commentaire pour l'instant.</p>

    <?php else: ?>
        <?php foreach ($commentaires as $c): ?>
        <div style="padding:14px 0; border-bottom:1px solid #f0f0f0;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div style="flex:1;">
                    <div style="font-size:13px; font-weight:600; color:#1a3a6b; margin-bottom:4px;">
                        <?= htmlspecialchars($c['nom'] . ' ' . $c['prenom']) ?>
                        <span style="font-weight:400; color:#aaa; font-size:12px; margin-left:8px;">
                            <?= $c['date_commentaire'] ?>
                        </span>
                    </div>
                    <div style="font-size:14px; color:#444; line-height:1.6;">
                        <?= nl2br(htmlspecialchars($c['contenu'])) ?>
                    </div>
                </div>

                <!-- Suppression : auteur ou admin -->
                <?php
                $estAuteur = $c['id_utilisateur'] == $_SESSION['id_utilisateur'];
                $estAdmin  = $_SESSION['role'] === 'admin';
                ?>
                <?php if ($estAuteur || $estAdmin): ?>
                <form method="POST" action="?controller=memoire&action=supprimerComment"
                      style="margin-left:12px;"
                      onsubmit="return confirm('Supprimer ce commentaire ?')">
                    <input type="hidden" name="id_commentaire" value="<?= $c['id_commentaire'] ?>">
                    <input type="hidden" name="id_memoire"     value="<?= $memoire->id_memoire ?>">
                    <button type="submit"
                            style="background:none; border:none; cursor:pointer;
                                   color:#e74c3c; font-size:16px;" title="Supprimer">
                        🗑️
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Retour -->
<div style="margin-bottom:40px;">
    <a href="?controller=memoire&action=liste" class="btn btn-secondary">← Retour à la liste</a>
</div>

<!-- Like AJAX (optionnel) -->
<script>
document.getElementById('form-like').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch('?controller=memoire&action=like', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.getElementById('btn-like').textContent = data.action === 'like' ? '❤️' : '🤍';
            document.getElementById('nb-likes').textContent = data.total;
        }
    })
    .catch(() => { this.submit(); }); // Fallback si AJAX échoue
});

// Bloquer clic droit sur toute la page
document.addEventListener('contextmenu', function(e) {
    if (e.target.tagName === 'IFRAME') e.preventDefault();
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
