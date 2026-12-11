<?php
// TP SESSION : login/logout, per-user data in $_SESSION, visit counter, inactivity timeout
session_start();
require_once 'config_helpers_fallback.php';

// Demo users (password: "ensa2024" for both). In a real app, read these from the database.
$users = [
    'admin'   => password_hash('ensa2024', PASSWORD_DEFAULT),
    'etudiant' => password_hash('ensa2024', PASSWORD_DEFAULT),
];

$timeout = 300; // seconds of inactivity before automatic logout
$error = "";

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: session.php"); exit;
}

if (isset($_SESSION['user']) && isset($_SESSION['last']) && time() - $_SESSION['last'] > $timeout) {
    session_unset();
    session_destroy();
    session_start();
    $error = "Session expirée, reconnectez-vous.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $u = $_POST['login'] ?? '';
    $p = $_POST['password'] ?? '';
    if (isset($users[$u]) && password_verify($p, $users[$u])) {
        session_regenerate_id(true); // prevents session fixation
        $_SESSION['user'] = $u;
        $_SESSION['visits'] = 0;
        $_SESSION['since'] = date('H:i:s');
        header("Location: session.php"); exit;
    }
    $error = "Identifiants incorrects.";
}

if (isset($_SESSION['user'])) {
    $_SESSION['last'] = time();
    $_SESSION['visits']++;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><title>TP SESSION</title>
<style>body{font-family:Arial;max-width:500px;margin:30px auto}</style></head>
<body>
<h1>Gestion de session</h1>
<?php if ($error): ?><p style="color:#c00"><?= h($error) ?></p><?php endif; ?>

<?php if (isset($_SESSION['user'])): ?>
  <p>Bonjour <b><?= h($_SESSION['user']) ?></b> !</p>
  <ul>
    <li>Connecté depuis : <?= h($_SESSION['since']) ?></li>
    <li>Pages vues pendant cette session : <?= (int)$_SESSION['visits'] ?></li>
    <li>Inactivité maximale : <?= $timeout ?> s</li>
  </ul>
  <p><a href="session.php">Recharger</a> | <a href="?logout=1">Se déconnecter</a></p>
<?php else: ?>
  <form method="post">
    <input name="login" placeholder="Login" required><br><br>
    <input type="password" name="password" placeholder="Mot de passe" required><br><br>
    <button>Connexion</button>
  </form>
  <p><small>Comptes de démonstration : admin / etudiant — mot de passe : ensa2024</small></p>
<?php endif; ?>
</body>
</html>
