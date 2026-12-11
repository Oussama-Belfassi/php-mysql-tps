<?php
// TP 06 UPLOAD : extension + real MIME + size checks, unique names, gallery, explicit errors, delete
session_start();
require_once 'config_helpers_fallback.php';

$dir = __DIR__ . '/uploads/';
if (!is_dir($dir)) mkdir($dir, 0755, true);
// Block script execution inside uploads/ (Apache)
if (!file_exists($dir . '.htaccess')) {
    file_put_contents($dir . '.htaccess', "php_flag engine off\nRemoveHandler .php .phtml\nOptions -ExecCGI\n");
}

$maxSize = 2 * 1024 * 1024; // 2 MB
$allowed = [
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    'gif'  => 'image/gif',
    'pdf'  => 'application/pdf',
];

$uploadErrors = [
    UPLOAD_ERR_INI_SIZE   => "Le fichier dépasse upload_max_filesize (php.ini).",
    UPLOAD_ERR_FORM_SIZE  => "Le fichier dépasse MAX_FILE_SIZE du formulaire.",
    UPLOAD_ERR_PARTIAL    => "Le fichier n'a été que partiellement envoyé.",
    UPLOAD_ERR_NO_FILE    => "Aucun fichier n'a été sélectionné.",
    UPLOAD_ERR_NO_TMP_DIR => "Dossier temporaire manquant sur le serveur.",
    UPLOAD_ERR_CANT_WRITE => "Échec d'écriture du fichier sur le disque.",
    UPLOAD_ERR_EXTENSION  => "Une extension PHP a arrêté l'envoi.",
];

$toast = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ---- delete ----
    if (($_POST['action'] ?? '') === 'delete') {
        $file = basename($_POST['file'] ?? ''); // basename blocks path traversal
        $path = $dir . $file;
        if ($file !== '' && $file[0] !== '.' && is_file($path)) {
            unlink($path);
            if (is_file($path . '.name')) unlink($path . '.name');
            $toast = ['success', "Fichier supprimé."];
        } else {
            $toast = ['danger', "Fichier introuvable."];
        }

    // ---- upload ----
    } elseif (isset($_FILES['userfile'])) {
        $f = $_FILES['userfile'];

        if ($f['error'] !== UPLOAD_ERR_OK) {
            $toast = ['danger', $uploadErrors[$f['error']] ?? "Erreur inconnue (code " . (int)$f['error'] . ")."];
        } elseif ($f['size'] > $maxSize) {
            $toast = ['danger', "Fichier trop volumineux (max 2 Mo)."];
        } elseif (!is_uploaded_file($f['tmp_name'])) {
            $toast = ['danger', "Attaque potentielle par téléchargement de fichier."];
        } else {
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);

            if (!isset($allowed[$ext]) || $allowed[$ext] !== $mime) {
                $toast = ['danger', "Type non autorisé (jpg, png, gif, pdf) ou extension différente du contenu réel."];
            } else {
                // unique name: no overwrite, original name never used on disk
                $newName = bin2hex(random_bytes(8)) . '.' . $ext;
                if (move_uploaded_file($f['tmp_name'], $dir . $newName)) {
                    file_put_contents($dir . $newName . '.name', basename($f['name'])); // original name for display
                    $toast = ['success', "« " . basename($f['name']) . " » envoyé avec succès."];
                } else {
                    $toast = ['danger', "Impossible d'enregistrer le fichier."];
                }
            }
        }
    }
}

// List real files only (skip helper files)
$files = [];
$totalSize = 0;
foreach (scandir($dir) as $file) {
    if ($file[0] === '.' || str_ends_with($file, '.name')) continue;
    $label = is_file("$dir$file.name") ? file_get_contents("$dir$file.name") : $file;
    $size = filesize($dir . $file);
    $totalSize += $size;
    $files[] = ['file' => $file, 'label' => $label, 'size' => $size, 'ext' => strtolower(pathinfo($file, PATHINFO_EXTENSION))];
}

$pageTitle = 'Upload';
include 'header.php';
?>

<div class="page-head fade-in">
  <span class="tp-tag">TP 06</span>
  <h1 class="fw-bold mb-1">Téléversement de <span class="text-grad">fichiers</span></h1>
  <p class="text-body-secondary mb-0">Contrôle du type MIME réel, de la taille, renommage unique et galerie.</p>
</div>

<div class="row g-4">
  <div class="col-lg-5">
    <div class="card card-soft fade-in">
      <div class="card-body p-4">
        <form method="post" enctype="multipart/form-data" id="upForm">
          <input type="hidden" name="MAX_FILE_SIZE" value="<?= $maxSize ?>">
          <input type="file" name="userfile" id="userfile" class="d-none" accept=".jpg,.jpeg,.png,.gif,.pdf">

          <div class="dropzone" id="dropzone">
            <i class="bi bi-cloud-arrow-up-fill dz-icon"></i>
            <div class="fw-semibold mt-2">Glissez un fichier ici</div>
            <div class="small text-body-secondary">ou cliquez pour parcourir</div>
            <div class="mt-3">
              <span class="badge text-bg-light border">JPG</span>
              <span class="badge text-bg-light border">PNG</span>
              <span class="badge text-bg-light border">GIF</span>
              <span class="badge text-bg-light border">PDF</span>
              <span class="badge text-bg-warning">max 2 Mo</span>
            </div>
          </div>

          <div id="fileInfo" class="d-none mt-3 p-3 border rounded-4 d-flex align-items-center gap-3"></div>
          <div id="clientError" class="alert alert-danger py-2 small mt-3 d-none"></div>

          <button class="btn btn-grad w-100 py-2 mt-3" id="uploadBtn" disabled>
            <i class="bi bi-upload me-1"></i>Envoyer le fichier
          </button>
        </form>
      </div>
    </div>

    <div class="row g-3 mt-1">
      <div class="col-6"><div class="card card-soft stat-card"><div class="card-body d-flex align-items-center gap-3">
        <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-files"></i></div>
        <div><div class="stat-num"><?= count($files) ?></div><div class="small text-body-secondary">Fichiers</div></div>
      </div></div></div>
      <div class="col-6"><div class="card card-soft stat-card"><div class="card-body d-flex align-items-center gap-3">
        <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-hdd-fill"></i></div>
        <div><div class="stat-num" style="font-size:1.2rem"><?= h(formatSize($totalSize)) ?></div><div class="small text-body-secondary">Espace utilisé</div></div>
      </div></div></div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card card-soft fade-in">
      <div class="card-body p-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-images text-primary me-2"></i>Galerie</h5>

        <?php if (!$files): ?>
          <div class="text-center text-body-secondary py-5">
            <i class="bi bi-folder2-open fs-1 d-block mb-2"></i>Aucun fichier pour le moment
          </div>
        <?php else: ?>
        <div class="row g-3">
          <?php foreach ($files as $it): $isImg = in_array($it['ext'], ['jpg', 'jpeg', 'png', 'gif'], true); ?>
          <div class="col-sm-6">
            <div class="card gallery-card position-relative h-100">
              <span class="badge ext-badge <?= $isImg ? 'text-bg-primary' : 'text-bg-danger' ?>"><?= h(strtoupper($it['ext'])) ?></span>
              <?php if ($isImg): ?>
                <a href="uploads/<?= h($it['file']) ?>" target="_blank"><img class="gallery-thumb" src="uploads/<?= h($it['file']) ?>" alt=""></a>
              <?php else: ?>
                <div class="pdf-thumb"><i class="bi bi-file-earmark-pdf-fill"></i></div>
              <?php endif; ?>
              <div class="card-body p-3">
                <div class="fw-semibold small text-truncate" title="<?= h($it['label']) ?>"><?= h($it['label']) ?></div>
                <div class="small text-body-secondary mb-2"><?= h(formatSize($it['size'])) ?></div>
                <div class="d-flex gap-2">
                  <a class="btn btn-sm btn-outline-primary flex-fill" href="uploads/<?= h($it['file']) ?>" download="<?= h($it['label']) ?>"><i class="bi bi-download"></i></a>
                  <form method="post" class="flex-fill" data-confirm="Supprimer « <?= h($it['label']) ?> » ?">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="file" value="<?= h($it['file']) ?>">
                    <button class="btn btn-sm btn-outline-danger w-100"><i class="bi bi-trash3-fill"></i></button>
                  </form>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php ob_start(); ?>
<script>
const MAX = <?= $maxSize ?>;
const EXT = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
const dz = document.getElementById('dropzone');
const input = document.getElementById('userfile');
const info = document.getElementById('fileInfo');
const err = document.getElementById('clientError');
const btn = document.getElementById('uploadBtn');

function fmt(b) { return b >= 1048576 ? (b / 1048576).toFixed(2) + ' Mo' : (b / 1024).toFixed(1) + ' Ko'; }

function show(file) {
  err.classList.add('d-none');
  info.classList.add('d-none');
  btn.disabled = true;

  const ext = file.name.split('.').pop().toLowerCase();
  if (!EXT.includes(ext)) { err.textContent = "Type non autorisé : " + ext; err.classList.remove('d-none'); return; }
  if (file.size > MAX)    { err.textContent = "Fichier trop volumineux (" + fmt(file.size) + ", max 2 Mo)."; err.classList.remove('d-none'); return; }

  info.replaceChildren();
  let thumb;
  if (file.type.startsWith('image/')) {
    thumb = document.createElement('img');
    thumb.className = 'preview-thumb';
    thumb.src = URL.createObjectURL(file);
  } else {
    thumb = document.createElement('div');
    thumb.className = 'preview-thumb d-grid';
    thumb.style.placeItems = 'center';
    thumb.innerHTML = '<i class="bi bi-file-earmark-pdf-fill text-danger fs-2"></i>';
  }
  const text = document.createElement('div');
  text.className = 'text-truncate';
  const n = document.createElement('div'); n.className = 'fw-semibold text-truncate'; n.textContent = file.name;
  const s = document.createElement('div'); s.className = 'small text-body-secondary'; s.textContent = fmt(file.size);
  text.append(n, s);
  info.append(thumb, text);
  info.classList.remove('d-none');
  btn.disabled = false;
}

dz.addEventListener('click', () => input.click());
input.addEventListener('change', () => { if (input.files[0]) show(input.files[0]); });
['dragenter', 'dragover'].forEach(ev => dz.addEventListener(ev, e => { e.preventDefault(); dz.classList.add('drag'); }));
['dragleave', 'drop'].forEach(ev => dz.addEventListener(ev, e => { e.preventDefault(); dz.classList.remove('drag'); }));
dz.addEventListener('drop', e => {
  if (e.dataTransfer.files.length) { input.files = e.dataTransfer.files; show(input.files[0]); }
});
</script>
<?php $pageScript = ob_get_clean(); include 'footer.php'; ?>
