<?php
// TP 02 CAPTCHA : arithmetic challenge stored in $_SESSION, refresh button, strict check
session_start();
require_once 'config_helpers_fallback.php';

function newChallenge() {
    $ops = ['+', '-', '*'];
    $op = $ops[array_rand($ops)];
    $a = random_int(1, 20);
    $b = random_int(1, 20);
    if ($op === '-' && $b > $a) { [$a, $b] = [$b, $a]; } // keep results non-negative
    if ($op === '*') { $a = random_int(2, 9); $b = random_int(2, 9); }
    $result = match ($op) { '+' => $a + $b, '-' => $a - $b, '*' => $a * $b };
    $_SESSION['captcha_question'] = "$a " . ($op === '*' ? '×' : $op) . " $b";
    $_SESSION['captcha_answer'] = $result;
}

$status = null; // ['success'|'danger', message]
$name = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $given = trim($_POST['captcha'] ?? '');
    $expected = $_SESSION['captcha_answer'] ?? null;

    // strict comparison: integer string equal to the expected result
    if ($expected !== null && preg_match('/^-?\d+$/', $given) && (int)$given === $expected) {
        $status = ['success', "Vérification réussie. Bienvenue " . $name . " !"];
        $name = "";
    } else {
        $status = ['danger', "Réponse incorrecte. Un nouveau défi a été généré."];
    }
    newChallenge(); // always renew after an attempt
} elseif (isset($_GET['refresh']) || !isset($_SESSION['captcha_question'])) {
    newChallenge();
}

$pageTitle = 'CAPTCHA';
include 'header.php';
?>

<div class="page-head text-center fade-in">
  <span class="tp-tag">TP 02</span>
  <h1 class="fw-bold mb-1">Vérification <span class="text-grad">anti-robot</span></h1>
  <p class="text-body-secondary mb-0">Prouvez que vous êtes humain en résolvant le calcul.</p>
</div>

<div class="row justify-content-center">
  <div class="col-md-8 col-lg-5">
    <div class="card card-soft fade-in">
      <div class="card-body p-4 p-md-5">

        <ul class="nav nav-pills nav-fill mb-4">
          <li class="nav-item"><a class="nav-link active" href="captcha.php"><i class="bi bi-calculator me-1"></i>Calcul</a></li>
          <li class="nav-item"><a class="nav-link" href="captcha_img.php"><i class="bi bi-image me-1"></i>Image</a></li>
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
              <input type="text" name="name" class="form-control" value="<?= h($name) ?>" required>
            </div>
          </div>

          <label class="form-label small fw-semibold">Résolvez le calcul</label>
          <div class="captcha-box mb-3"><span class="position-relative"><?= h($_SESSION['captcha_question']) ?> = ?</span></div>

          <div class="input-group mb-4">
            <span class="input-group-text"><i class="bi bi-123"></i></span>
            <input type="text" inputmode="numeric" name="captcha" class="form-control" placeholder="Votre réponse" required>
            <a href="?refresh=1" class="btn btn-outline-secondary spin" title="Nouveau défi"><i class="bi bi-arrow-repeat"></i></a>
          </div>

          <button class="btn btn-grad w-100 py-2"><i class="bi bi-shield-check me-1"></i>Vérifier et envoyer</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
