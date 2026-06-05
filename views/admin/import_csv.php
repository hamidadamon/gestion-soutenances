<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <h2>📂 Import en masse — Fichier CSV</h2>

    <?php if (!empty($erreur)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <?php if (isset($resultats)): ?>
        <div class="alert <?= $resultats['success'] > 0 ? 'alert-success' : 'alert-error' ?>">
            ✅ <?= $resultats['success'] ?> compte(s) créé(s) sur <?= $resultats['total'] ?> ligne(s) traitée(s).
        </div>
        <?php if (!empty($resultats['erreurs'])): ?>
            <div class="card" style="background:#fff8f8; border-left:4px solid #e74c3c;">
                <h2 style="color:#c0392b;">⚠️ Erreurs rencontrées</h2>
                <ul style="font-size:13px; color:#555; padding-left:18px; line-height:2;">
                    <?php foreach ($resultats['erreurs'] as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <form method="POST" action="?controller=admin&action=doImportCsv" enctype="multipart/form-data">
        <div class="form-group">
            <label>Sélectionner un fichier CSV *</label>
            <input type="file" name="fichier_csv" accept=".csv" required>
        </div>

        <button type="submit" class="btn btn-primary">Importer</button>
        <a href="?controller=admin&action=dashboard" class="btn btn-secondary" style="margin-left:10px;">
            Retour
        </a>
    </form>
</div>

<!-- Format attendu -->
<div class="card">
    <h2>📋 Format du fichier CSV</h2>
    <p style="font-size:13px; color:#666; margin-bottom:16px;">
        La première ligne doit être l'en-tête. Séparateur : virgule <code>,</code>
    </p>

    <div class="table-wrapper">
	<table class="table">
        <thead>
            <tr>
                <th>#</th><th>Colonne</th><th>Obligatoire</th><th>Exemple</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>1</td><td>nom</td><td>✅</td><td>DUPONT</td></tr>
            <tr><td>2</td><td>prenom</td><td>✅</td><td>Jean</td></tr>
            <tr><td>3</td><td>email</td><td>✅</td><td>jean.dupont@email.com</td></tr>
            <tr><td>4</td><td>mot_de_passe</td><td>✅</td><td>motdepasse123</td></tr>
            <tr><td>5</td><td>role</td><td>✅</td><td>etudiant / professeur / admin</td></tr>
            <tr><td>6</td><td>numero_etudiant</td><td>Si étudiant</td><td>2024/SIL/001</td></tr>
            <tr><td>7</td><td>code_filiere</td><td>Si étudiant</td><td>SIL</td></tr>
            <tr><td>8</td><td>code_centre</td><td>Si étudiant</td><td>COTONOU</td></tr>
            <tr><td>9</td><td>specialite</td><td>Si professeur</td><td>Réseaux</td></tr>
            <tr><td>10</td><td>peut_valider</td><td>Si professeur</td><td>oui / non</td></tr>
        </tbody>
    </table>
	</div>

    <div style="margin-top:16px;">
        <p style="font-size:13px; font-weight:600; margin-bottom:6px;">Exemple de fichier :</p>
        <pre style="background:#f4f6f9; padding:14px; border-radius:4px; font-size:12px; overflow-x:auto;">
nom,prenom,email,mot_de_passe,role,numero_etudiant,code_filiere,code_centre,specialite,peut_valider
MARTIN,Sophie,sophie.martin@email.com,mdp123,etudiant,2024/SIL/002,SIL,COTONOU,,
DUPONT,Jean,jean.dupont@email.com,mdp123,etudiant,2024/RIT/001,RIT,PORTO-NOVO,,
AGNIDE,Vital,vital.agnide@email.com,mdp123,professeur,,,,Informatique,oui
        </pre>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
