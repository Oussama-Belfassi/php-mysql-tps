<?php
// TP 01 CRUD : INSERT / SELECT (search + sort) / UPDATE / DELETE with PDO prepared statements
session_start();
require 'config.php';

$errors = [];
$old = ['nom' => '', 'prenom' => '', 'email' => ''];
$failedAction = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM etudiants WHERE id = ?");
        $stmt->execute([(int)$_POST['id']]);
        $_SESSION['flash'] = ['success', "Étudiant supprimé."];
        header("Location: crud.php"); exit;
    }

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nom === '') $errors[] = "Le nom est requis.";
    if ($prenom === '') $errors[] = "Le prénom est requis.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "L'adresse e-mail est invalide.";

    if (!$errors) {
        if ($action === 'update') {
            $stmt = $pdo->prepare("UPDATE etudiants SET nom=?, prenom=?, email=? WHERE id=?");
            $stmt->execute([$nom, $prenom, $email, (int)$_POST['id']]);
            $_SESSION['flash'] = ['success', "Étudiant modifié avec succès."];
        } else {
            $stmt = $pdo->prepare("INSERT INTO etudiants (nom, prenom, email) VALUES (?, ?, ?)");
            $stmt->execute([$nom, $prenom, $email]);
            $_SESSION['flash'] = ['success', "Étudiant ajouté avec succès."];
        }
        header("Location: crud.php"); exit;
    }
    $old = ['nom' => $nom, 'prenom' => $prenom, 'email' => $email];
    $failedAction = $action;
}

$toast = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Search + sort (column/direction from a whitelist, never raw input)
$q = trim($_GET['q'] ?? '');
$cols = ['id', 'nom', 'prenom', 'email'];
$sort = in_array($_GET['sort'] ?? '', $cols, true) ? $_GET['sort'] : 'id';
$dir = (($_GET['dir'] ?? '') === 'asc') ? 'ASC' : 'DESC';

$sql = "SELECT * FROM etudiants";
$params = [];
if ($q !== '') {
    $sql .= " WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ?";
    $like = "%$q%";
    $params = [$like, $like, $like];
}
$sql .= " ORDER BY $sort $dir";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = (int)$pdo->query("SELECT COUNT(*) FROM etudiants")->fetchColumn();

function sortLink($col, $label, $sort, $dir, $q) {
    $newDir = ($sort === $col && $dir === 'ASC') ? 'desc' : 'asc';
    $icon = $sort === $col ? ($dir === 'ASC' ? 'bi-sort-up' : 'bi-sort-down') : 'bi-chevron-expand';
    return '<a href="?q=' . urlencode($q) . '&sort=' . $col . '&dir=' . $newDir . '">' . $label . ' <i class="bi ' . $icon . '"></i></a>';
}

$pageTitle = 'CRUD';
include 'header.php';
?>

<div class="page-head fade-in">
  <span class="tp-tag">TP 01</span>
  <h1 class="fw-bold mb-1">Gestion des <span class="text-grad">étudiants</span></h1>
  <p class="text-body-secondary mb-0">Créer, lire, modifier et supprimer des enregistrements avec PDO et des requêtes préparées.</p>
</div>

<?php if ($errors): ?>
  <div class="alert alert-danger d-flex gap-2 align-items-start">
    <i class="bi bi-exclamation-octagon-fill fs-5"></i>
    <div><?php foreach ($errors as $e): ?><div><?= h($e) ?></div><?php endforeach; ?></div>
  </div>
<?php endif; ?>

<div class="row g-3 mb-4">
  <div class="col-sm-6 col-lg-3">
    <div class="card card-soft stat-card"><div class="card-body d-flex align-items-center gap-3">
      <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-people-fill"></i></div>
      <div><div class="stat-num"><?= $total ?></div><div class="small text-body-secondary">Étudiants</div></div>
    </div></div>
  </div>
  <div class="col-sm-6 col-lg-3">
    <div class="card card-soft stat-card"><div class="card-body d-flex align-items-center gap-3">
      <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-search"></i></div>
      <div><div class="stat-num"><?= count($rows) ?></div><div class="small text-body-secondary">Résultats affichés</div></div>
    </div></div>
  </div>
</div>

<div class="row g-4">
  <!-- Add form -->
  <div class="col-lg-4">
    <div class="card card-soft">
      <div class="card-body p-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-person-plus-fill text-primary me-2"></i>Nouvel étudiant</h5>
        <form method="post" novalidate>
          <input type="hidden" name="action" value="create">
          <?php $v = $failedAction === 'update' ? ['nom'=>'','prenom'=>'','email'=>''] : $old; ?>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Nom</label>
            <input name="nom" class="form-control" value="<?= h($v['nom']) ?>" placeholder="Ex : Alaoui">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Prénom</label>
            <input name="prenom" class="form-control" value="<?= h($v['prenom']) ?>" placeholder="Ex : Sara">
          </div>
          <div class="mb-4">
            <label class="form-label small fw-semibold">E-mail</label>
            <input name="email" class="form-control" value="<?= h($v['email']) ?>" placeholder="sara@exemple.ma">
          </div>
          <button class="btn btn-grad w-100 py-2"><i class="bi bi-plus-lg me-1"></i>Ajouter</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Table -->
  <div class="col-lg-8">
    <div class="card card-soft">
      <div class="card-body p-4">
        <form method="get" class="mb-3">
          <div class="input-group">
            <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
            <input name="q" class="form-control" placeholder="Rechercher un nom, prénom ou e-mail…" value="<?= h($q) ?>">
            <button class="btn btn-grad px-4">Rechercher</button>
            <?php if ($q !== ''): ?><a href="crud.php" class="btn btn-outline-secondary" title="Réinitialiser"><i class="bi bi-x-lg"></i></a><?php endif; ?>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-modern table-hover align-middle mb-0">
            <thead>
              <tr>
                <th><?= sortLink('id', '#', $sort, $dir, $q) ?></th>
                <th><?= sortLink('nom', 'Étudiant', $sort, $dir, $q) ?></th>
                <th><?= sortLink('email', 'E-mail', $sort, $dir, $q) ?></th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td class="text-body-secondary"><?= $r['id'] ?></td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <span class="avatar" style="background:<?= avatarColor($r['nom'] . $r['prenom']) ?>"><?= h(initials($r['prenom'], $r['nom'])) ?></span>
                    <div class="fw-semibold"><?= h($r['prenom']) ?> <?= h($r['nom']) ?></div>
                  </div>
                </td>
                <td><?= h($r['email']) ?></td>
                <td class="text-end text-nowrap">
                  <button type="button" class="btn btn-sm btn-outline-primary edit-btn"
                          data-bs-toggle="modal" data-bs-target="#editModal"
                          data-id="<?= $r['id'] ?>" data-nom="<?= h($r['nom']) ?>"
                          data-prenom="<?= h($r['prenom']) ?>" data-email="<?= h($r['email']) ?>">
                    <i class="bi bi-pencil-fill"></i>
                  </button>
                  <form method="post" class="d-inline" data-confirm="Supprimer <?= h($r['prenom'] . ' ' . $r['nom']) ?> ? Cette action est irréversible.">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $r['id'] ?>">
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash3-fill"></i></button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?>
              <tr><td colspan="4" class="text-center text-body-secondary py-5">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>Aucun enregistrement trouvé
              </td></tr>
            <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Edit modal (pre-filled with the selected row) -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" class="modal-content border-0 shadow-lg" novalidate>
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Modifier l'étudiant</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" id="e-id">
        <div class="mb-3"><label class="form-label small fw-semibold">Nom</label><input class="form-control" name="nom" id="e-nom"></div>
        <div class="mb-3"><label class="form-label small fw-semibold">Prénom</label><input class="form-control" name="prenom" id="e-prenom"></div>
        <div><label class="form-label small fw-semibold">E-mail</label><input class="form-control" name="email" id="e-email"></div>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
        <button class="btn btn-grad px-4">Enregistrer</button>
      </div>
    </form>
  </div>
</div>

<?php ob_start(); ?>
<script>
document.querySelectorAll('.edit-btn').forEach(b => b.addEventListener('click', () => {
  document.getElementById('e-id').value = b.dataset.id;
  document.getElementById('e-nom').value = b.dataset.nom;
  document.getElementById('e-prenom').value = b.dataset.prenom;
  document.getElementById('e-email').value = b.dataset.email;
}));
</script>
<?php $pageScript = ob_get_clean(); include 'footer.php'; ?>
