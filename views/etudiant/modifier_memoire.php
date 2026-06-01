<?php require_once __DIR__ . '/../layouts/header.php'; ?>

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
      <h1 class="page-title">Modifier mon mémoire</h1>
      <p class="page-sub">Apportez vos corrections puis resoumetez pour validation.</p>
    </div>
    <a href="?controller=etudiant&action=dashboard" class="btn btn-outline">← Retour</a>
  </div>

  <!-- Statut actuel -->
  <?php if ($memoire->statut_validation === 'refuse' && !empty($memoire->avis_refus)): ?>
  <div class="alert alert-danger mt-3">
    <strong>Motif du refus :</strong><br>
    <?= nl2br(htmlspecialchars($memoire->avis_refus)) ?>
  </div>
  <?php endif; ?>

  <div class="card mt-3">
    <div class="card-body">

      <form action="?controller=etudiant&action=doModifier" method="POST" enctype="multipart/form-data" id="form-modifier" novalidate>

        <!-- Titre -->
        <div class="form-group">
          <label for="titre">Titre du mémoire <span class="required">*</span></label>
          <input
            type="text"
            id="titre"
            name="titre"
            class="form-control"
            value="<?= htmlspecialchars($_POST['titre'] ?? $memoire->titre) ?>"
            required
          >
        </div>

        <!-- Résumé -->
        <div class="form-group">
          <label for="resume">Résumé <span class="required">*</span></label>
          <textarea
            id="resume"
            name="resume"
            class="form-control"
            rows="5"
            required
          ><?= htmlspecialchars($_POST['resume'] ?? $memoire->resume) ?></textarea>
        </div>

        <!-- Ligne : Année + Professeur -->
        <div class="form-row-2">

          <div class="form-group">
            <label for="annee">Année académique <span class="required">*</span></label>
            <select id="annee" name="annee" class="form-control" required>
              <?php for ($y = date('Y'); $y >= 2010; $y--): ?>
                <option value="<?= $y ?>" <?= (($_POST['annee'] ?? $memoire->annee) == $y) ? 'selected' : '' ?>>
                  <?= $y ?>
                </option>
              <?php endfor; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="id_professeur">Président du jury <span class="required">*</span></label>
            <select id="id_professeur" name="id_professeur" class="form-control" required>
              <option value="">— Sélectionnez —</option>
              <?php foreach ($professeurs as $p): ?>
                <option
                  value="<?= $p['id_professeur'] ?>"
                  <?= (($_POST['id_professeur'] ?? $president) == $p['id_professeur']) ? 'selected' : '' ?>
                >
                  <?= htmlspecialchars($p['prenom'] . ' ' . $p['nom']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

        </div>

        <!-- Fichier actuel -->
        <div class="form-group">
          <label>Fichier actuel</label>
          <div class="current-file">
            <span>📄</span>
            <span><?= htmlspecialchars($memoire->fichier_pdf) ?></span>
            <span class="form-hint">Déposez un nouveau fichier uniquement si vous souhaitez remplacer celui-ci.</span>
          </div>
        </div>

        <!-- Nouveau fichier (optionnel) -->
        <div class="form-group">
          <label>Remplacer le fichier PDF <span class="form-hint">(optionnel)</span></label>
          <div class="upload-zone" id="upload-zone">
            <input type="file" id="fichier_pdf" name="fichier_pdf" accept=".pdf,application/pdf">
            <div class="upload-ui" id="upload-ui">
              <span class="upload-icon">📄</span>
              <p class="upload-text">Glissez-déposez un nouveau PDF ou <label for="fichier_pdf" class="upload-link">parcourir</label></p>
              <p class="upload-hint">PDF uniquement — max 10 Mo</p>
            </div>
            <div class="upload-preview" id="upload-preview" style="display:none;">
              <span class="preview-icon">✅</span>
              <span class="preview-name" id="preview-name"></span>
              <span class="preview-size" id="preview-size"></span>
              <button type="button" class="preview-remove" onclick="resetUpload()">✕</button>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="form-actions">
          <a href="?controller=etudiant&action=dashboard" class="btn btn-outline">Annuler</a>
          <button type="submit" class="btn btn-primary" id="btn-submit">
            <span id="btn-text">Enregistrer et resoumettre</span>
            <span id="btn-loader" style="display:none;">Envoi en cours…</span>
          </button>
        </div>

      </form>

    </div>
  </div>

</div>

<style>
.required  { color: #f87171; }
.form-hint { font-size: 12px; color: #64748b; margin-top: 4px; }
.form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.current-file {
  display: flex; align-items: center; gap: 10px;
  background: #0f1117; border: 1px solid #2a3045; border-radius: 8px; padding: 12px 14px;
  font-size: 13px;
}
.upload-zone {
  border: 2px dashed #2a3045; border-radius: 10px;
  background: #0f1117; padding: 24px 20px; text-align: center;
  transition: border-color .2s, background .2s; position: relative; cursor: pointer;
}
.upload-zone:hover, .upload-zone.drag-over { border-color: #6c8fff; background: rgba(108,143,255,.04); }
.upload-zone input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; z-index: 2; }
.upload-icon  { font-size: 28px; display: block; margin-bottom: 8px; }
.upload-text  { font-size: 13px; margin-bottom: 4px; }
.upload-link  { color: #6c8fff; cursor: pointer; text-decoration: underline; }
.upload-hint  { font-size: 12px; color: #64748b; }
.upload-preview { display: flex; align-items: center; gap: 10px; justify-content: center; }
.preview-icon { font-size: 20px; }
.preview-name { font-weight: 600; font-size: 13px; }
.preview-size { font-size: 11px; color: #64748b; }
.preview-remove { margin-left:8px; background:none; border:none; cursor:pointer; color:#f87171; font-size:16px; }
@media (max-width: 600px) { .form-row-2 { grid-template-columns: 1fr; } }
</style>

<script>
const input   = document.getElementById('fichier_pdf');
const zone    = document.getElementById('upload-zone');
const ui      = document.getElementById('upload-ui');
const preview = document.getElementById('upload-preview');
const nameEl  = document.getElementById('preview-name');
const sizeEl  = document.getElementById('preview-size');

function formatSize(b) { return b < 1048576 ? (b/1024).toFixed(1)+' Ko' : (b/1048576).toFixed(2)+' Mo'; }
function showPreview(f) { ui.style.display='none'; preview.style.display='flex'; nameEl.textContent=f.name; sizeEl.textContent='('+formatSize(f.size)+')'; }
function resetUpload()  { input.value=''; ui.style.display='block'; preview.style.display='none'; }

input.addEventListener('change', () => { if (input.files[0]) showPreview(input.files[0]); });
zone.addEventListener('dragover',  e => { e.preventDefault(); zone.classList.add('drag-over'); });
zone.addEventListener('dragleave', ()  => zone.classList.remove('drag-over'));
zone.addEventListener('drop', e => {
  e.preventDefault(); zone.classList.remove('drag-over');
  if (e.dataTransfer.files[0]) { input.files = e.dataTransfer.files; showPreview(e.dataTransfer.files[0]); }
});

document.getElementById('form-modifier').addEventListener('submit', function () {
  document.getElementById('btn-text').style.display   = 'none';
  document.getElementById('btn-loader').style.display = 'inline';
  document.getElementById('btn-submit').disabled      = true;
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>