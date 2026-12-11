<?php
// TP 04 FORMULAIRE : server-side validation (preg_match, filter_var), sticky values, safe recap
require_once 'config_helpers_fallback.php';

$errors = ['name' => '', 'email' => '', 'password' => '', 'confirm' => '', 'phone' => ''];
$old = ['name' => '', 'email' => '', 'phone' => '', 'message' => ''];
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Raw values are validated; escaping is done only on output (h())
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($name === '') {
        $errors['name'] = "Le nom est requis.";
    } elseif (!preg_match("/^[\p{L}\-' ]{2,50}$/u", $name)) {
        $errors['name'] = "2 à 50 caractères : lettres, espaces, - et ' uniquement.";
    } else {
        $old['name'] = $name;
    }

    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    if ($email === '') {
        $errors['email'] = "L'e-mail est requis.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format d'e-mail invalide.";
    } else {
        $old['email'] = $email;
    }

    if ($phone !== '') {
        if (!preg_match('/^0[5-7]\d{8}$/', $phone)) {
            $errors['phone'] = "Numéro invalide (10 chiffres, ex : 0661234567).";
        } else {
            $old['phone'] = $phone;
        }
    }

    // Password: 8+ chars, upper, lower, digit, special char, no spaces
    $pwdRegex = '/^\S*(?=\S{8,})(?=\S*[A-Z])(?=\S*[a-z])(?=\S*\d)(?=\S*[\W_])\S*$/';
    if ($password === '') {
        $errors['password'] = "Le mot de passe est requis.";
    } elseif (!preg_match($pwdRegex, $password)) {
        $errors['password'] = "Min. 8 caractères avec majuscule, minuscule, chiffre et caractère spécial, sans espace.";
    }
    if ($confirm !== $password || $confirm === '') {
        $errors['confirm'] = "Les mots de passe ne correspondent pas.";
    }

    $old['message'] = $message;
    $success = !array_filter($errors);
    // On success the password would be stored with password_hash() - never echoed back.
}

function cls($err) { return $err !== '' ? ' is-invalid' : ''; }

$pageTitle = 'Formulaire';
include 'header.php';
?>

<div class="page-head fade-in">
  <span class="tp-tag">TP 04</span>
  <h1 class="fw-bold mb-1">Formulaire <span class="text-grad">sécurisé</span></h1>
  <p class="text-body-secondary mb-0">Validation côté serveur avec expressions régulières et filtres PHP.</p>
</div>

<?php if ($success): ?>
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="card card-soft fade-in"><div class="card-body p-4 p-md-5">
        <div class="text-center mb-4">
          <div class="avatar avatar-xl mx-auto mb-3" style="background:#16a34a"><i class="bi bi-check-lg"></i></div>
          <h3 class="fw-bold">Inscription validée</h3>
          <p class="text-body-secondary mb-0">Voici le récapitulatif sécurisé de vos informations.</p>
        </div>
        <ul class="list-group list-group-flush">
          <li class="list-group-item d-flex justify-content-between"><span class="text-body-secondary">Nom</span><strong><?= h($old['name']) ?></strong></li>
          <li class="list-group-item d-flex justify-content-between"><span class="text-body-secondary">E-mail</span><strong><?= h($old['email']) ?></strong></li>
          <li class="list-group-item d-flex justify-content-between"><span class="text-body-secondary">Téléphone</span><strong><?= h($old['phone'] ?: 'Non renseigné') ?></strong></li>
          <li class="list-group-item"><span class="text-body-secondary d-block mb-1">Message</span><?= $old['message'] !== '' ? nl2br(h($old['message'])) : '<em class="text-body-secondary">Aucun</em>' ?></li>
        </ul>
        <a href="formulaire.php" class="btn btn-grad w-100 mt-4 py-2"><i class="bi bi-arrow-repeat me-1"></i>Nouvelle inscription</a>
      </div></div>
    </div>
  </div>

<?php else: ?>
  <div class="row g-4">
    <div class="col-lg-4 order-lg-2">
      <div class="side-panel p-4 fade-in">
        <h5 class="fw-bold mb-3"><i class="bi bi-shield-check me-2"></i>Mot de passe fort</h5>
        <div class="strength bg-white bg-opacity-25 mb-3"><div id="bar"></div></div>
        <div class="d-grid gap-2">
          <div class="rule" data-rule="len"><i class="bi bi-circle"></i> 8 caractères minimum</div>
          <div class="rule" data-rule="up"><i class="bi bi-circle"></i> Une majuscule</div>
          <div class="rule" data-rule="low"><i class="bi bi-circle"></i> Une minuscule</div>
          <div class="rule" data-rule="num"><i class="bi bi-circle"></i> Un chiffre</div>
          <div class="rule" data-rule="spe"><i class="bi bi-circle"></i> Un caractère spécial</div>
        </div>
        <hr class="border-white opacity-25 my-4">
        <p class="small mb-0 opacity-75"><i class="bi bi-info-circle me-1"></i>Les champs sont aussi vérifiés côté serveur avec <code class="text-white">preg_match</code> et <code class="text-white">filter_var</code>.</p>
      </div>
    </div>

    <div class="col-lg-8 order-lg-1">
      <div class="card card-soft fade-in">
        <div class="card-body p-4 p-md-5">
          <form method="post" action="<?= h($_SERVER["PHP_SELF"]) ?>" novalidate>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Nom complet *</label>
                <div class="input-group has-validation">
                  <span class="input-group-text"><i class="bi bi-person"></i></span>
                  <input type="text" name="name" class="form-control<?= cls($errors['name']) ?>" value="<?= h($old['name']) ?>">
                  <div class="invalid-feedback"><?= h($errors['name']) ?></div>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Téléphone</label>
                <div class="input-group has-validation">
                  <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                  <input type="text" name="phone" class="form-control<?= cls($errors['phone']) ?>" value="<?= h($old['phone']) ?>" placeholder="0661234567">
                  <div class="invalid-feedback"><?= h($errors['phone']) ?></div>
                </div>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Adresse e-mail *</label>
                <div class="input-group has-validation">
                  <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                  <input type="text" name="email" class="form-control<?= cls($errors['email']) ?>" value="<?= h($old['email']) ?>" placeholder="nom@exemple.ma">
                  <div class="invalid-feedback"><?= h($errors['email']) ?></div>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Mot de passe *</label>
                <div class="input-group has-validation">
                  <span class="input-group-text"><i class="bi bi-lock"></i></span>
                  <input type="password" name="password" id="pwd" class="form-control<?= cls($errors['password']) ?>">
                  <button type="button" class="btn btn-outline-secondary toggle-pwd" data-target="pwd"><i class="bi bi-eye"></i></button>
                  <div class="invalid-feedback"><?= h($errors['password']) ?></div>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Confirmation *</label>
                <div class="input-group has-validation">
                  <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                  <input type="password" name="confirm" id="cfm" class="form-control<?= cls($errors['confirm']) ?>">
                  <button type="button" class="btn btn-outline-secondary toggle-pwd" data-target="cfm"><i class="bi bi-eye"></i></button>
                  <div class="invalid-feedback"><?= h($errors['confirm']) ?></div>
                </div>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Message</label>
                <textarea name="message" rows="4" class="form-control"><?= h($old['message']) ?></textarea>
              </div>
              <div class="col-12">
                <button class="btn btn-grad w-100 py-2"><i class="bi bi-person-check-fill me-1"></i>S'inscrire</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

<?php ob_start(); ?>
<script>
const pwd = document.getElementById('pwd');
const bar = document.getElementById('bar');
const tests = {
  len: v => v.length >= 8,
  up:  v => /[A-Z]/.test(v),
  low: v => /[a-z]/.test(v),
  num: v => /\d/.test(v),
  spe: v => /[\W_]/.test(v)
};
function evaluate() {
  const v = pwd.value;
  let score = 0;
  document.querySelectorAll('.rule').forEach(el => {
    const ok = tests[el.dataset.rule](v);
    el.classList.toggle('ok', ok);
    el.querySelector('i').className = ok ? 'bi bi-check-circle-fill' : 'bi bi-circle';
    if (ok) score++;
  });
  bar.style.width = (score * 20) + '%';
  bar.style.background = ['#ef4444', '#ef4444', '#f59e0b', '#facc15', '#a3e635', '#22c55e'][score];
}
pwd.addEventListener('input', evaluate);
evaluate();

document.querySelectorAll('.toggle-pwd').forEach(b => b.addEventListener('click', () => {
  const input = document.getElementById(b.dataset.target);
  const show = input.type === 'password';
  input.type = show ? 'text' : 'password';
  b.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
}));
</script>
<?php $pageScript = ob_get_clean(); ?>
<?php endif; ?>

<?php include 'footer.php'; ?>
