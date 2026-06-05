<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <h2>📤 Uploader un ancien mémoire</h2>
    <p style="font-size:13px; color:#888; margin-bottom:20px;">
        Mémoire déjà validé — il sera directement mis en ligne.
    </p>

    <?php if (!empty($succes)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($succes) ?></div>
    <?php endif; ?>
    <?php if (!empty($erreur)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <form method="POST" action="?controller=admin&action=doUploadMemoire" enctype="multipart/form-data">

        <div class="form-group">
            <label>Titre *</label>
            <input type="text" name="titre" value="<?= htmlspecialchars($_POST['titre'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label>Résumé *</label>
            <textarea name="resume" rows="4" required><?= htmlspecialchars($_POST['resume'] ?? '') ?></textarea>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
                <label>Année *</label>
                <input type="number" name="annee" min="1990" max="<?= date('Y') ?>"
                       value="<?= htmlspecialchars($_POST['annee'] ?? date('Y')) ?>" required>
            </div>
            <div class="form-group">
                <label>Fichier PDF *</label>
                <input type="file" name="fichier_pdf" accept=".pdf" required>
            </div>
        </div>

        <!-- Auteur -->
        <div class="card" style="background:#f8f9fb; margin-bottom:16px;">
            <h3 style="font-size:15px; margin-bottom:12px;">👤 Auteur du mémoire</h3>
            <div class="form-group">
                <label>Choisir un étudiant existant (optionnel)</label>
                <select name="id_etudiant" id="sel_etudiant" onchange="toggleAuteurNom()">
                    <option value="">— Étudiant non enregistré (saisir manuellement) —</option>
                    <?php foreach ($etudiants as $e): ?>
                        <option value="<?= $e['id_utilisateur'] ?>">
                            <?= htmlspecialchars($e['nom'] . ' ' . $e['prenom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" id="div_auteur_nom">
                <label>Nom complet de l'auteur *</label>
                <input type="text" name="auteur_nom" value="<?= htmlspecialchars($_POST['auteur_nom'] ?? '') ?>"
                       placeholder="Ex: DUPONT Jean">
            </div>
        </div>

        <!-- Président du jury -->
        <div class="card" style="background:#f8f9fb; margin-bottom:16px;">
            <h3 style="font-size:15px; margin-bottom:12px;">👨‍🏫 Président du jury</h3>
            <div class="form-group">
                <label>Choisir un professeur existant (optionnel)</label>
                <select name="id_president" id="sel_president" onchange="toggleJuryNom()">
                    <option value="">— Professeur non enregistré (saisir manuellement) —</option>
                    <?php foreach ($professeurs as $p): ?>
                        <option value="<?= $p['id_utilisateur'] ?>">
                            <?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" id="div_jury_nom">
                <label>Nom complet du président du jury *</label>
                <input type="text" name="jury_nom" value="<?= htmlspecialchars($_POST['jury_nom'] ?? '') ?>"
                       placeholder="Ex: AGNIDE Vital">
            </div>
        </div>

        <div style="display:flex; gap:12px;">
            <button type="submit" class="btn btn-primary">📤 Uploader le mémoire</button>
            <a href="?controller=admin&action=dashboard" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<script>
function toggleAuteurNom() {
    const sel = document.getElementById('sel_etudiant');
    const div = document.getElementById('div_auteur_nom');
    div.style.display = sel.value ? 'none' : 'block';
}
function toggleJuryNom() {
    const sel = document.getElementById('sel_president');
    const div = document.getElementById('div_jury_nom');
    div.style.display = sel.value ? 'none' : 'block';
}
toggleAuteurNom();
toggleJuryNom();
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
