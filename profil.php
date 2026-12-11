<?php
// TP 05 SESSION : protected member area (redirects to login.php if not authenticated)
require 'auth.php';
require_login();

$since = (int)($_SESSION['since_ts'] ?? time());
$pageTitle = 'Mon profil';
include 'header.php';
?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card card-soft overflow-hidden fade-in">
      <div style="height:130px;background:var(--grad)"></div>
      <div class="card-body px-4 px-md-5 pb-5 text-center" style="margin-top:-52px">
        <div class="avatar avatar-xl mx-auto mb-3" style="background:<?= avatarColor($_SESSION['login']) ?>">
          <?= h(initials($_SESSION['nom_complet'])) ?>
        </div>
        <h2 class="fw-bold mb-0"><?= h($_SESSION['nom_complet']) ?></h2>
        <p class="text-body-secondary mb-3">@<?= h($_SESSION['login']) ?></p>
        <span class="badge rounded-pill text-bg-success px-3 py-2"><i class="bi bi-circle-fill me-1" style="font-size:.5rem"></i>Connecté</span>

        <div class="row g-3 mt-4 text-start">
          <div class="col-md-4">
            <div class="border rounded-4 p-3 h-100">
              <div class="small text-body-secondary mb-1"><i class="bi bi-envelope me-1"></i>E-mail</div>
              <div class="fw-semibold text-break"><?= h($_SESSION['email']) ?></div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="border rounded-4 p-3 h-100">
              <div class="small text-body-secondary mb-1"><i class="bi bi-calendar-check me-1"></i>Connecté depuis</div>
              <div class="fw-semibold"><?= h($_SESSION['since']) ?></div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="border rounded-4 p-3 h-100">
              <div class="small text-body-secondary mb-1"><i class="bi bi-stopwatch me-1"></i>Durée de session</div>
              <div class="fw-semibold" id="timer">00:00:00</div>
            </div>
          </div>
        </div>

        <div class="alert alert-info text-start mt-4 mb-4 small">
          <i class="bi bi-info-circle-fill me-1"></i>
          Cette page est protégée : sans session active, vous seriez redirigé vers la page de connexion.
          <span class="d-block mt-1 text-body-secondary">ID de session : <code><?= h(substr(session_id(), 0, 10)) ?>…</code></span>
        </div>

        <a href="logout.php" class="btn btn-outline-danger px-4"><i class="bi bi-box-arrow-right me-1"></i>Se déconnecter</a>
      </div>
    </div>
  </div>
</div>

<?php ob_start(); ?>
<script>
const start = <?= $since ?> * 1000;
const timer = document.getElementById('timer');
const pad = n => String(n).padStart(2, '0');
function tick() {
  const s = Math.max(0, Math.floor((Date.now() - start) / 1000));
  timer.textContent = pad(Math.floor(s / 3600)) + ':' + pad(Math.floor(s % 3600 / 60)) + ':' + pad(s % 60);
}
tick(); setInterval(tick, 1000);
</script>
<?php $pageScript = ob_get_clean(); include 'footer.php'; ?>
