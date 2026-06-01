<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <h2>➕ Créer un compte utilisateur</h2>

    <?php if (!empty($succes)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($succes) ?></div>
    <?php endif; ?>

    <?php if (!empty($erreur)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <form method="POST" action="?controller=admin&action=doCreerCompte">

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
            <div class="form-group">
                <label>Nom *</label>
                <input type="text" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Prénom *</label>
                <input type="text" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label>Mot de passe *</label>
            <input type="password" name="mot_de_passe" placeholder="Minimum 6 caractères" required>
        </div>

        <div class="form-group">
            <label>Rôle *</label>
            <select name="role" id="role" onchange="afficherChamps(this.value)" required>
                <option value="" selected="off">-- Choisir un rôle --</option>
                <option value="etudiant"   <?= ($_POST['role'] ?? '') === 'etudiant'   ? 'selected' : '' ?>>Étudiant</option>
                <option value="professeur" <?= ($_POST['role'] ?? '') === 'professeur' ? 'selected' : '' ?>>Professeur</option>
                <option value="admin"      <?= ($_POST['role'] ?? '') === 'admin'      ? 'selected' : '' ?>>Admin (DE/Tech)</option>
            </select>
        </div>

        <!-- Champs ETUDIANT -->
        <div id="champs-etudiant" style="display:none;">
            <div class="form-group">
                <label>Numéro étudiant *</label>
                <input type="text" name="numero_etudiant" value="<?= htmlspecialchars($_POST['numero_etudiant'] ?? '') ?>">
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="form-group">
                    <label>Filière *</label>
                    <select name="id_filiere">
                        <option value="" selected="off">-- Choisir --</option>
                        <?php foreach ($filieres as $f): ?>
                            <option value="<?= $f->id_filiere ?>"
                                <?= ($_POST['id_filiere'] ?? '') == $f->id_filiere ? 'selected' : '' ?>>
                                <?= htmlspecialchars($f->nom_filiere) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Centre *</label>
                    <select name="id_centre">
                        <option value="" selected="off">-- Choisir --</option>
                        <?php foreach ($centres as $c): ?>
                            <option value="<?= $c->id_centre ?>"
                                <?= ($_POST['id_centre'] ?? '') == $c->id_centre ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c->nom_centre) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <!-- Champs PROFESSEUR -->
        <div id="champs-professeur" style="display:none;">
            <div class="form-group">
                <label>Spécialité</label>
                <input type="text" name="specialite" value="<?= htmlspecialchars($_POST['specialite'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="checkbox" name="peut_valider" value="1"
                        <?= isset($_POST['peut_valider']) ? 'checked' : '' ?>>
                    Président du jury (peut valider les mémoires)
                </label>
            </div>
        </div>

        <div style="display:flex; gap:12px; margin-top:10px;">
            <button type="submit" class="btn btn-primary">Créer le compte</button>
            <a href="?controller=admin&action=dashboard" class="btn btn-secondary">Annuler</a>
        </div>

    </form>
</div>

<script>
function afficherChamps(role) {
    document.getElementById('champs-etudiant').style.display   = role === 'etudiant'   ? 'block' : 'none';
    document.getElementById('champs-professeur').style.display = role === 'professeur' ? 'block' : 'none';
}
// Afficher les bons champs au chargement si le formulaire a été soumis avec erreur
afficherChamps('<?= htmlspecialchars($_POST['role'] ?? '') ?>');
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
