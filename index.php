<?php
$pageTitle = 'Accueil';
include 'header.php';

$tps = [
  ['TP 01', 'CRUD', 'crud.php', 'bi-database-fill', '#4f46e5',
   "Gérer des étudiants : ajout, liste avec recherche et tri, modification et suppression.", ['PDO', 'INSERT / SELECT', 'UPDATE / DELETE']],
  ['TP 02', 'CAPTCHA', 'captcha.php', 'bi-shield-lock-fill', '#0ea5e9',
   "Bloquer les robots avec un défi arithmétique ou un code image, vérifié via la session.", ['$_SESSION', 'GD', 'random_int']],
  ['TP 03', 'CHAT', 'chat.php', 'bi-chat-dots-fill', '#10b981',
   "Messagerie en direct avec pseudo, horodatage et actualisation automatique.", ['POST', 'MySQL', 'fetch / JSON']],
  ['TP 04', 'FORMULAIRE', 'formulaire.php', 'bi-ui-checks', '#f59e0b',
   "Inscription sécurisée : regex, filtres, force du mot de passe et protection XSS.", ['preg_match', 'filter_var', 'htmlspecialchars']],
  ['TP 05', 'SESSION', 'login.php', 'bi-person-lock', '#ec4899',
   "Authentification avec mot de passe haché, espace membre protégé et déconnexion.", ['session_start', 'password_verify', 'logout']],
  ['TP 06', 'UPLOAD', 'upload.php', 'bi-cloud-arrow-up-fill', '#8b5cf6',
   "Téléversement sécurisé : contrôle MIME, taille, renommage unique et galerie.", ['$_FILES', 'finfo', 'move_uploaded_file']],
];
?>

<section class="hero mb-5 fade-in">
  <span class="blob b1"></span><span class="blob b2"></span><span class="blob b3"></span>
  <div class="position-relative">
    <div class="d-flex flex-wrap gap-2 mb-3">
      <span class="hero-chip"><i class="bi bi-mortarboard-fill me-1"></i>ENSA Safi</span>
      <span class="hero-chip"><i class="bi bi-filetype-php me-1"></i>PHP 8</span>
      <span class="hero-chip"><i class="bi bi-database me-1"></i>MySQL</span>
    </div>
    <h1 class="display-5 mb-3">Travaux Pratiques<br>Développement Web Dynamique</h1>
    <p class="lead mb-4 opacity-75" style="max-width:620px">
      Six ateliers pour maîtriser le côté serveur : bases de données, sessions, formulaires sécurisés et gestion de fichiers.
    </p>
    <a href="crud.php" class="btn btn-light btn-lg fw-semibold px-4 me-2"><i class="bi bi-rocket-takeoff-fill me-2"></i>Commencer</a>
    <a href="#ateliers" class="btn btn-outline-light btn-lg px-4">Voir les ateliers</a>
  </div>
</section>

<div id="ateliers" class="row g-4">
  <?php foreach ($tps as $i => [$num, $name, $file, $icon, $color, $desc, $tags]): ?>
  <div class="col-md-6 col-xl-4 fade-in" style="animation-delay:<?= $i * 70 ?>ms">
    <a href="<?= $file ?>" class="card tp-card card-soft">
      <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div class="icon-bubble" style="background:<?= $color ?>"><i class="bi <?= $icon ?>"></i></div>
          <span class="badge text-bg-light border"><?= $num ?></span>
        </div>
        <h5 class="fw-bold mb-2"><?= $name ?></h5>
        <p class="text-body-secondary small mb-3"><?= $desc ?></p>
        <div class="d-flex flex-wrap gap-1 mb-3">
          <?php foreach ($tags as $t): ?>
            <span class="badge rounded-pill bg-body-secondary text-body-secondary fw-medium"><?= h($t) ?></span>
          <?php endforeach; ?>
        </div>
        <span class="fw-semibold small" style="color:<?= $color ?>">Ouvrir l'atelier <i class="bi bi-arrow-right arrow"></i></span>
      </div>
    </a>
  </div>
  <?php endforeach; ?>
</div>

<?php include 'footer.php'; ?>
