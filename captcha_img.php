<?php
// TP 02 variante : CAPTCHA alphanumérique (image GD), sensible à la casse
session_start();
require_once 'config_helpers_fallback.php';

$status = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $given = trim($_POST['captcha'] ?? '');
    $expected = $_SESSION['captcha'] ?? null;
    unset($_SESSION['captcha']); // one-time use: new code on every attempt
    $status = ($expected !== null && hash_equals($expected, $given))
        ? ['success', "Code correct. Bienvenue " . ($_POST['name'] ?? '') . " !"]
        : ['danger', "Code incorrect (attention à la casse). Un nouveau code a été généré."];
}

$pageTitle = 'CAPTCHA image';
include 'header.php';
?>

<div class="page-head text-center fade-in">
  <span class="tp-tag">TP 02 · variante</span>
  <h1 class="fw-bold mb-1">CAPTCHA <span class="text-grad">alphanumérique</span></h1>
  <p class="text-body-secondary mb-0">Recopiez le code affiché sur l'image (majuscules et minuscules comptent).</p>
</div>

<div class="row justify-content-center">
  <div class="col-md-8 col-lg-5">
    <div class="card card-soft fade-in">
      <div class="card-body p-4 p-md-5">

        <ul class="nav nav-pills nav-fill mb-4">
          <li class="nav-item"><a class="nav-link" href="captcha.php"><i class="bi bi-calculator me-1"></i>Calcul</a></li>
          <li class="nav-item"><a class="nav-link active" href="captcha_img.php"><i class="bi bi-image me-1"></i>Image</a></li>
        </ul>

        <?php if ($status): ?>
          <div class="alert alert-<?= $status[0] ?> d-flex align-items-center gap-2">
            <i class="bi <?= $status[0] === 'success' ? 'bi-check-circle-fill' : 'bi-x-octagon-fill' ?>"></i>
            <div><?= h($status[1]) ?></div>
          </div>
        <?php endif; ?>

        <form method="post" autocomplete="off">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Votre nom</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input type="text" name="name" class="form-control" required>
            </div>
          </div>

          <div class="d-flex align-items-center gap-3 mb-3">
            <img src="captcha_img_generator.php?<?= time() ?>" id="cap" class="captcha-img" alt="captcha">
            <button type="button" class="btn btn-outline-secondary spin" id="refresh" title="Actualiser"><i class="bi bi-arrow-repeat"></i></button>
          </div>

          <div class="input-group mb-4">
            <span class="input-group-text"><i class="bi bi-key"></i></span>
            <input type="text" name="captcha" class="form-control" placeholder="Recopiez le code" required>
          </div>

          <button class="btn btn-grad w-100 py-2"><i class="bi bi-shield-check me-1"></i>Vérifier et envoyer</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php ob_start(); ?>
<script>
document.getElementById('refresh').addEventListener('click', () => {
  document.getElementById('cap').src = 'captcha_img_generator.php?' + Date.now();
});
</script>
<?php $pageScript = ob_get_clean(); include 'footer.php'; ?>
