<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="card">
    <h2>📊 Tableau de bord — Administration</h2>

    <div style="display:flex; gap:20px; margin-bottom:30px;">
        <div class="card" style="flex:1; text-align:center; margin:0;">
            <div style="font-size:36px; font-weight:700; color:#1a3a6b;">
                <?= count($etudiants) ?>
            </div>
            <div style="font-size:14px; color:#888; margin-top:4px;">Étudiants</div>
        </div>
        <div class="card" style="flex:1; text-align:center; margin:0;">
            <div style="font-size:36px; font-weight:700; color:#1a3a6b;">
                <?= count($professeurs) ?>
            </div>
            <div style="font-size:14px; color:#888; margin-top:4px;">Professeurs</div>
        </div>
    </div>

    <div style="display:flex; gap:12px; margin-bottom:30px;">
        <a href="?controller=admin&action=creerCompte" class="btn btn-primary">
            ➕ Créer un compte
        </a>
        <a href="?controller=admin&action=importCsv" class="btn btn-secondary">
            📂 Importer CSV
        </a>
    </div>
</div>

<!-- Liste étudiants -->
<div class="card">
    <h2>👨‍🎓 Liste des étudiants</h2>
    <?php if (empty($etudiants)): ?>
        <p style="color:#888;">Aucun étudiant enregistré.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Matricule</th>
                    <th>Filière</th>
                    <th>Centre</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($etudiants as $e): ?>
                <tr>
                    <td><?= htmlspecialchars($e['nom']) ?></td>
                    <td><?= htmlspecialchars($e['prenom']) ?></td>
                    <td><?= htmlspecialchars($e['email']) ?></td>
                    <td><?= htmlspecialchars($e['numero_etudiant']) ?></td>
                    <td><?= htmlspecialchars($e['nom_filiere']) ?></td>
                    <td><?= htmlspecialchars($e['nom_centre']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<!-- Liste professeurs -->
<div class="card">
    <h2>👨‍🏫 Liste des professeurs</h2>
    <?php if (empty($professeurs)): ?>
        <p style="color:#888;">Aucun professeur enregistré.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Spécialité</th>
                    <th>Peut valider</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($professeurs as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['nom']) ?></td>
                    <td><?= htmlspecialchars($p['prenom']) ?></td>
                    <td><?= htmlspecialchars($p['email']) ?></td>
                    <td><?= htmlspecialchars($p['specialite']) ?></td>
                    <td>
                        <?php if ($p['peut_valider']): ?>
                            <span class="badge badge-success">Oui (Président)</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Non</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
