<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <h2>🔍 Rechercher un mémoire</h2>

    <form method="GET" action="?" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px,1fr)); gap:12px; align-items:end;">
        <input type="hidden" name="controller" value="memoire">
        <input type="hidden" name="action" value="liste">

        <div class="form-group" style="margin:0;">
            <label>Mot-clé</label>
            <input type="text" name="recherche"
                   value="<?= htmlspecialchars($filtres['recherche'] ?? '') ?>"
                   placeholder="Titre, résumé...">
        </div>

        <div class="form-group" style="margin:0;">
            <label>Filière</label>
            <select name="filiere">
                <option value="">Toutes</option>
                <?php foreach ($filieres as $f): ?>
                    <option value="<?= $f->id_filiere ?>"
                        <?= ($filtres['filiere'] ?? '') == $f->id_filiere ? 'selected' : '' ?>>
                        <?= htmlspecialchars($f->nom_filiere) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group" style="margin:0;">
            <label>Centre</label>
            <select name="centre">
                <option value="">Tous</option>
                <?php foreach ($centres as $c): ?>
                    <option value="<?= $c->id_centre ?>"
                        <?= ($filtres['centre'] ?? '') == $c->id_centre ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c->nom_centre) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group" style="margin:0;">
            <label>Professeur</label>
            <select name="professeur">
                <option value="">Tous</option>
                <?php foreach ($professeurs as $p): ?>
                    <option value="<?= $p['id_utilisateur'] ?>"
                        <?= ($filtres['professeur'] ?? '') == $p['id_utilisateur'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group" style="margin:0;">
            <label>Année</label>
            <input type="number" name="annee" min="2000" max="2100"
                   value="<?= htmlspecialchars($filtres['annee'] ?? '') ?>"
                   placeholder="Ex: 2024">
        </div>

        <div style="display:flex; gap:8px;">
            <button type="submit" class="btn btn-primary">Rechercher</button>
            <a href="?controller=memoire&action=liste" class="btn btn-secondary">Réinitialiser</a>
        </div>
    </form>
</div>

<!-- Résultats -->
<div style="margin-bottom:12px; font-size:14px; color:#666;">
    <?= count($memoires) ?> mémoire(s) trouvé(s)
</div>

<?php if (empty($memoires)): ?>
    <div class="card" style="text-align:center; color:#888; padding:40px;">
        Aucun mémoire ne correspond à votre recherche.
    </div>

<?php else: ?>
    <?php foreach ($memoires as $m): ?>
    <div class="card" style="border-left:4px solid #1a3a6b;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">

            <div style="flex:1;">
                <a href="?controller=memoire&action=detail&id=<?= $m->id_memoire ?>"
                   style="font-size:16px; font-weight:700; color:#1a3a6b; text-decoration:none;">
                    <?= htmlspecialchars($m->titre) ?>
                </a>

                <div style="font-size:13px; color:#777; margin-top:6px;">
                    👤 <?= htmlspecialchars($m->nom . ' ' . $m->prenom) ?>
                    &nbsp;|&nbsp;
                    🎓 <?= htmlspecialchars($m->nom_filiere) ?>
                    &nbsp;|&nbsp;
                    📍 <?= htmlspecialchars($m->nom_centre) ?>
                    &nbsp;|&nbsp;
                    📅 <?= $m->annee ?>
                </div>

                <div style="font-size:13px; color:#888; margin-top:8px; line-height:1.6;">
                    <?= htmlspecialchars(mb_substr($m->resume, 0, 200)) ?>
                    <?= mb_strlen($m->resume) > 200 ? '...' : '' ?>
                </div>
            </div>

            <div style="display:flex; flex-direction:column; align-items:flex-end; gap:8px;">
                <span class="badge badge-success">En ligne</span>
                <div style="font-size:13px; color:#888;">
                    ❤️ <?= Like::compter($m->id_memoire) ?>
                    &nbsp;
                    💬 <?= Commentaire::compter($m->id_memoire) ?>
                </div>
                <a href="?controller=memoire&action=detail&id=<?= $m->id_memoire ?>"
                   class="btn btn-primary" style="font-size:13px; padding:6px 14px;">
                    Voir →
                </a>
            </div>

        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
