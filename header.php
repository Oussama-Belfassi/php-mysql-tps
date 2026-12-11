<?php
// Shared layout - top part. Set $pageTitle before including.
require_once __DIR__ . '/config_helpers_fallback.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$pageTitle = $pageTitle ?? 'TP PHP & MySQL';
$cur = basename($_SERVER['SCRIPT_NAME']);

$links = [
    ['index.php',      'Accueil',    'bi-house-door-fill',   ['index.php']],
    ['crud.php',       'CRUD',       'bi-database-fill',     ['crud.php']],
    ['captcha.php',    'CAPTCHA',    'bi-shield-lock-fill',  ['captcha.php', 'captcha_img.php']],
    ['chat.php',       'Chat',       'bi-chat-dots-fill',    ['chat.php']],
    ['formulaire.php', 'Formulaire', 'bi-ui-checks',         ['formulaire.php']],
    ['login.php',      'Session',    'bi-person-lock',       ['login.php', 'profil.php']],
    ['upload.php',     'Upload',     'bi-cloud-arrow-up-fill', ['upload.php']],
];
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($pageTitle) ?> · TP PHP &amp; MySQL</title>
<script>
  // Apply saved / system theme before paint (no flash)
  try {
    var t = localStorage.getItem('theme') ||
            (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    document.documentElement.setAttribute('data-bs-theme', t);
  } catch (e) {}
</script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="assets/app.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top glass">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="index.php">
      <span class="brand-badge"><i class="bi bi-braces-asterisk"></i></span>
      <span>TP <span class="text-grad">PHP</span> &amp; MySQL</span>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav mx-lg-auto gap-lg-1">
        <?php foreach ($links as [$href, $label, $icon, $match]): ?>
          <li class="nav-item">
            <a class="nav-link<?= in_array($cur, $match, true) ? ' active' : '' ?>" href="<?= $href ?>">
              <i class="bi <?= $icon ?> me-1"></i><?= $label ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
        <?php if (!empty($_SESSION['user_id'])): ?>
          <span class="badge rounded-pill text-bg-light border d-flex align-items-center gap-1 py-2 px-3">
            <i class="bi bi-person-circle"></i> <?= h($_SESSION['login']) ?>
          </span>
          <a class="btn btn-sm btn-outline-danger" href="logout.php" title="Déconnexion"><i class="bi bi-box-arrow-right"></i></a>
        <?php endif; ?>
        <button class="btn btn-sm btn-outline-secondary rounded-circle theme-btn" id="themeToggle" type="button" title="Changer de thème">
          <i class="bi bi-moon-stars-fill"></i>
        </button>
      </div>
    </div>
  </div>
</nav>

<main class="container py-4 py-lg-5">
