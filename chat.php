<?php
// TP 03 CHAT : pseudo in session, POST, MySQL storage, last N messages, auto + manual refresh
session_start();
require 'config.php';

const LAST_N = 30; // number of most recent messages displayed

// ---- JSON API ----
if (isset($_GET['api'])) {
    header("Content-Type: application/json; charset=utf-8");

    if ($_GET['api'] === 'list') {
        // The LAST_N most recent messages, in chronological order
        $stmt = $pdo->prepare(
            "SELECT * FROM (
                SELECT id, pseudo, message, DATE_FORMAT(created_at,'%H:%i') AS t
                FROM messages ORDER BY id DESC LIMIT " . LAST_N . "
             ) AS recent ORDER BY id ASC"
        );
        $stmt->execute();
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }

    if ($_GET['api'] === 'send' && $_SERVER["REQUEST_METHOD"] === "POST") {
        $pseudo = $_SESSION['pseudo'] ?? '';
        $msg = trim($_POST['message'] ?? '');
        if ($pseudo === '' || $msg === '' || mb_strlen($msg) > 500) {
            http_response_code(400);
            echo json_encode(['error' => 'invalid']); exit;
        }
        $stmt = $pdo->prepare("INSERT INTO messages (pseudo, message) VALUES (?, ?)");
        $stmt->execute([$pseudo, $msg]);
        echo json_encode(['ok' => true]); exit;
    }
    http_response_code(404); exit;
}

// ---- pseudo choice / leave ----
if (isset($_GET['logout'])) {
    unset($_SESSION['pseudo']);
    header("Location: chat.php"); exit;
}
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['pseudo'])) {
    $p = trim($_POST['pseudo']);
    if (preg_match('/^[A-Za-z0-9_\-]{2,20}$/', $p)) {
        $_SESSION['pseudo'] = $p;
        header("Location: chat.php"); exit;
    }
    $error = "Pseudo invalide : 2 à 20 caractères (lettres, chiffres, _ ou -).";
}

$pageTitle = 'Chat';
include 'header.php';
?>

<div class="page-head text-center fade-in">
  <span class="tp-tag">TP 03</span>
  <h1 class="fw-bold mb-1">Salon de <span class="text-grad">discussion</span></h1>
  <p class="text-body-secondary mb-0">Messagerie instantanée multi-utilisateurs.</p>
</div>

<?php if (empty($_SESSION['pseudo'])): ?>
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-4">
      <div class="card card-soft fade-in"><div class="card-body p-4 p-md-5 text-center">
        <div class="avatar avatar-xl mx-auto mb-3" style="background:var(--grad)"><i class="bi bi-person-fill"></i></div>
        <h5 class="fw-bold mb-3">Choisissez un pseudo</h5>
        <?php if ($error): ?><div class="alert alert-danger py-2 small"><?= h($error) ?></div><?php endif; ?>
        <form method="post">
          <div class="input-group mb-3">
            <span class="input-group-text"><i class="bi bi-at"></i></span>
            <input name="pseudo" class="form-control" placeholder="votre_pseudo" maxlength="20" required autofocus>
          </div>
          <button class="btn btn-grad w-100 py-2"><i class="bi bi-box-arrow-in-right me-1"></i>Entrer dans le salon</button>
        </form>
      </div></div>
    </div>
  </div>

<?php else: ?>
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card card-soft fade-in overflow-hidden">
        <div class="card-header bg-transparent d-flex align-items-center justify-content-between py-3">
          <div class="d-flex align-items-center gap-2">
            <span class="online-dot"></span>
            <strong>Salon général</strong>
            <span class="badge text-bg-light border">Derniers <?= LAST_N ?> messages</span>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="small text-body-secondary d-none d-sm-inline">Connecté : <strong><?= h($_SESSION['pseudo']) ?></strong></span>
            <a href="?logout=1" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i></a>
          </div>
        </div>

        <div id="box" class="chat-box p-3"></div>

        <div class="card-footer bg-transparent p-3">
          <form id="f" class="input-group">
            <input id="msg" class="form-control" maxlength="500" placeholder="Écrivez votre message…" autocomplete="off" required>
            <button type="button" id="refresh" class="btn btn-outline-secondary" title="Actualiser"><i class="bi bi-arrow-clockwise"></i></button>
            <button class="btn btn-grad px-4"><i class="bi bi-send-fill"></i></button>
          </form>
        </div>
      </div>
    </div>
  </div>

<?php ob_start(); ?>
<script>
const ME = <?= json_encode($_SESSION['pseudo']) ?>;
const box = document.getElementById('box');
let signature = '';

function color(s) { let h = 0; for (const c of s) h = (h * 31 + c.charCodeAt(0)) % 360; return `hsl(${h},62%,46%)`; }

function build(m) {
  const mine = m.pseudo === ME;
  const row = document.createElement('div');
  row.className = 'd-flex gap-2 mb-2 align-items-end' + (mine ? ' justify-content-end' : '');

  if (!mine) {
    const av = document.createElement('span');
    av.className = 'avatar';
    av.style.background = color(m.pseudo);
    av.textContent = m.pseudo.slice(0, 2).toUpperCase();
    row.appendChild(av);
  }

  const bubble = document.createElement('div');
  bubble.className = 'bubble ' + (mine ? 'me' : 'other');
  if (!mine) {
    const name = document.createElement('div');
    name.className = 'small fw-bold';
    name.style.color = color(m.pseudo);
    name.textContent = m.pseudo;
    bubble.appendChild(name);
  }
  const text = document.createElement('div');
  text.textContent = m.message; // textContent: safe against XSS
  const meta = document.createElement('div');
  meta.className = 'meta text-end';
  meta.textContent = m.t;
  bubble.append(text, meta);
  row.appendChild(bubble);
  return row;
}

async function poll() {
  try {
    const r = await fetch('chat.php?api=list');
    const data = await r.json();
    const sig = data.length + ':' + (data.length ? data[data.length - 1].id : 0);
    if (sig === signature) return;            // nothing new, skip re-render
    signature = sig;
    const atBottom = box.scrollTop + box.clientHeight >= box.scrollHeight - 40;
    box.replaceChildren(...data.map(build));
    if (atBottom || data.length) box.scrollTop = box.scrollHeight;
  } catch (e) {}
}

document.getElementById('f').addEventListener('submit', async e => {
  e.preventDefault();
  const input = document.getElementById('msg');
  const value = input.value.trim();
  if (!value) return;
  input.value = '';
  await fetch('chat.php?api=send', { method: 'POST', body: new URLSearchParams({ message: value }) });
  await poll();
});
document.getElementById('refresh').addEventListener('click', () => { signature = ''; poll(); });

poll();
setInterval(poll, 3000); // automatic refresh
</script>
<?php $pageScript = ob_get_clean(); ?>
<?php endif; ?>

<?php include 'footer.php'; ?>
