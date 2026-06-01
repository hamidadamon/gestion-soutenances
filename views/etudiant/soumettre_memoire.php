<?php require_once __DIR__ . '/../layouts/header.php';
error_log("CONTROLLER APPELE: controller=" . ($_GET['controller'] ?? 'none') . " action=" . ($_GET['action'] ?? 'none'));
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
      <h1 class="page-title">Soumettre mon mémoire</h1>
      <p class="page-sub">Remplissez le formulaire et déposez votre fichier PDF.</p>
    </div>
    <a href="?controller=etudiant&action=dashboard" class="btn btn-outline">← Retour</a>
  </div>

  <div class="card mt-3">
    <div class="card-body">

      <form action="?controller=etudiant&action=doSoumettre" method="POST" enctype="multipart/form-data" id="form-soumettre" novalidate>

        <!-- Titre -->
        <div class="form-group">
          <label for="titre">Titre du mémoire <span class="required">*</span></label>
          <input
            type="text"
            id="titre"
            name="titre"
            class="form-control"
            placeholder="Ex : Analyse des systèmes distribués en environnement cloud"
            value="<?= htmlspecialchars($_POST['titre'] ?? '') ?>"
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
            placeholder="Décrivez brièvement le contenu et les objectifs de votre mémoire..."
            required
          ><?= htmlspecialchars($_POST['resume'] ?? '') ?></textarea>
          <small class="form-hint">Minimum 100 caractères recommandés.</small>
        </div>

        <!-- Ligne : Année + Professeur -->
        <div class="form-row-2">

          <div class="form-group">
            <label for="annee">Année académique <span class="required">*</span></label>
            <select id="annee" name="annee" class="form-control" required>
              <?php for ($y = date('Y'); $y >= 2010; $y--): ?>
                <option value="<?= $y ?>" <?= (($_POST['annee'] ?? date('Y')) == $y) ? 'selected' : '' ?>>
                  <?= $y ?>
                </option>
              <?php endfor; ?>
            </select>
          </div>

          <div class="form-group">
            <label for="id_professeur">Président du jury <span class="required">*</span></label>
            <select id="id_professeur" name="id_professeur" class="form-control" required>
              <option value="">— Sélectionnez le président du jury —</option>
              <?php foreach ($professeurs as $p): ?>
                <option
                  value="<?= $p['id_professeur'] ?>"
                  <?= (($_POST['id_professeur'] ?? '') == $p['id_professeur']) ? 'selected' : '' ?>
                >
                  <?= htmlspecialchars($p['prenom'] . ' ' . $p['nom']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <small class="form-hint">Seul le président du jury peut valider votre mémoire.</small>
          </div>

        </div>

        <!-- Upload PDF -->
        <div class="form-group">
          <label>Fichier PDF <span class="required">*</span></label>
          <div class="upload-zone" id="upload-zone">
            <input
              type="file"
              id="fichier_pdf"
              name="fichier_pdf"
              accept=".pdf,application/pdf"
              required
            >
            <div class="upload-ui" id="upload-ui">
              <span class="upload-icon">📄</span>
              <p class="upload-text">Glissez-déposez votre PDF ici ou <label for="fichier_pdf" class="upload-link">parcourir</label></p>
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

        <!-- Submit -->
        <div class="form-actions">
          <a href="?controller=etudiant&action=dashboard" class="btn btn-outline">Annuler</a>
          <button type="submit" class="btn btn-primary" id="btn-submit">
            <span id="btn-text">Soumettre le mémoire</span>
            <span id="btn-loader" style="display:none;">Envoi en cours…</span>
          </button>
        </div>

      </form>

    </div>
  </div>

</div>

<style>
.required { color: #f87171; }
.form-hint { font-size: 12px; color: #64748b; margin-top: 4px; }
.form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

/* Upload zone */
.upload-zone {
  border: 2px dashed #2a3045; border-radius: 10px;
  background: #0f1117; padding: 28px 20px; text-align: center;
  transition: border-color .2s, background .2s; position: relative; cursor: pointer;
}
.upload-zone:hover, .upload-zone.drag-over {
  border-color: #6c8fff; background: rgba(108,143,255,.04);
}
.upload-zone input[type="file"] {
  position: absolute; inset: 0; opacity: 0; cursor: pointer; z-index: 2;
}
.upload-icon { font-size: 32px; display: block; margin-bottom: 8px; }
.upload-text { font-size: 14px; margin-bottom: 4px; }
.upload-link { color: #6c8fff; cursor: pointer; text-decoration: underline; }
.upload-hint { font-size: 12px; color: #64748b; }
.upload-preview {
  display: flex; align-items: center; gap: 10px; justify-content: center;
}
.preview-icon { font-size: 22px; }
.preview-name { font-weight: 600; font-size: 14px; }
.preview-size { font-size: 12px; color: #64748b; }
.preview-remove {
  margin-left: auto; background: none; border: none; cursor: pointer;
  color: #f87171; font-size: 18px; z-index: 3; position: relative;
}

@media (max-width: 600px) {
  .form-row-2 { grid-template-columns: 1fr; }
}
</style>

<script>
const input    = document.getElementById('fichier_pdf');
const zone     = document.getElementById('upload-zone');
const ui       = document.getElementById('upload-ui');
const preview  = document.getElementById('upload-preview');
const nameEl   = document.getElementById('preview-name');
const sizeEl   = document.getElementById('preview-size');

function formatSize(bytes) {
  return bytes < 1024 * 1024
    ? (bytes / 1024).toFixed(1) + ' Ko'
    : (bytes / (1024 * 1024)).toFixed(2) + ' Mo';
}

function showPreview(file) {
  ui.style.display      = 'none';
  preview.style.display = 'flex';
  nameEl.textContent    = file.name;
  sizeEl.textContent    = '(' + formatSize(file.size) + ')';
}

function resetUpload() {
  input.value           = '';
  ui.style.display      = 'block';
  preview.style.display = 'none';
}

input.addEventListener('change', () => { if (input.files[0]) showPreview(input.files[0]); });

zone.addEventListener('dragover',  e => { e.preventDefault(); zone.classList.add('drag-over'); });
zone.addEventListener('dragleave', ()  => zone.classList.remove('drag-over'));
zone.addEventListener('drop', e => {
  e.preventDefault();
  zone.classList.remove('drag-over');
  if (e.dataTransfer.files[0]) {
    input.files = e.dataTransfer.files;
    showPreview(e.dataTransfer.files[0]);
  }
});

// Loader sur submit
document.getElementById('form-soumettre').addEventListener('submit', function () {
  document.getElementById('btn-text').style.display   = 'none';
  document.getElementById('btn-loader').style.display = 'inline';
  document.getElementById('btn-submit').disabled      = true;
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>