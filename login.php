<?php
// TP 05 SESSION : login form (verifies hashed password)
require 'auth.php';

if (!empty($_SESSION['user_id'])) { header("Location: profil.php"); exit; }

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = trim($_POST['login'] ?? '');
    $pass = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT id, login, nom_complet, email, mot_de_passe FROM utilisateurs WHERE login = ?");
    $stmt->execute([$login]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($u && password_verify($pass, $u['mot_de_passe'])) {
        session_regenerate_id(true); // prevents session fixation
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['login'] = $u['login'];
        $_SESSION['nom_complet'] = $u['nom_complet'];
        $_SESSION['email'] = $u['email'];
        $_SESSION['since'] = date('d/m/Y H:i:s');
        $_SESSION['since_ts'] = time();
        header("Location: profil.php"); exit;
    }
    $error = "Identifiant ou mot de passe incorrect.";
}

$pageTitle = 'Connexion';
include 'header.php';
?>

<div class="row justify-content-center">
  <div class="col-lg-9 col-xl-8">
    <div class="card card-soft overflow-hidden fade-in">
      <div class="row g-0">
        <div class="col-md-5 auth-side p-4 p-md-5 d-flex flex-column justify-content-center">
          <div class="position-relative">
            <span class="tp-tag" style="background:rgba(255,255,255,.2);color:#fff">TP 05</span>
            <h2 class="fw-bold mt-2">Espace membre</h2>
            <p class="opacity-75">Connectez-vous pour accéder à votre profil. Votre mot de passe est stocké haché (bcrypt) et vérifié avec <code class="text-white">password_verify()</code>.</p>
            <hr class="border-white opacity-25">
            <div class="small fw-semibold mb-2">Comptes de démonstration</div>
            <div class="d-grid gap-2">
              <button type="button" class="btn btn-light btn-sm text-start demo" data-u="admin"><i class="bi bi-shield-fill-check me-2"></i>admin</button>
              <button type="button" class="btn btn-light btn-sm text-start demo" data-u="etudiant"><i class="bi bi-mortarboard-fill me-2"></i>etudiant</button>
            </div>
            <div class="small opacity-75 mt-2">Mot de passe : ensa2024</div>
          </div>
        </div>

        <div class="col-md-7 p-4 p-md-5">
          <h3 class="fw-bold mb-1">Connexion</h3>
          <p class="text-body-secondary mb-4">Heureux de vous revoir 👋</p>

          <?php if ($error): ?>
            <div class="alert alert-danger d-flex align-items-center gap-2 py-2">
              <i class="bi bi-x-octagon-fill"></i><div><?= h($error) ?></div>
            </div>
          <?php endif; ?>

          <form method="post">
            <div class="mb-3">
              <label class="form-label small fw-semibold">Identifiant</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input name="login" id="login" class="form-control" value="<?= h($_POST['login'] ?? '') ?>" required autofocus>
              </div>
            </div>
            <div class="mb-4">
              <label class="form-label small fw-semibold">Mot de passe</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" id="password" class="form-control" required>
              </div>
            </div>
            <button class="btn btn-grad w-100 py-2"><i class="bi bi-box-arrow-in-right me-1"></i>Se connecter</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php ob_start(); ?>
<script>
// One-click demo fill
document.querySelectorAll('.demo').forEach(b => b.addEventListener('click', () => {
  document.getElementById('login').value = b.dataset.u;
  document.getElementById('password').value = 'ensa2024';
}));
</script>
<?php $pageScript = ob_get_clean(); include 'footer.php'; ?>
