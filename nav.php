<?php $cur = basename($_SERVER['SCRIPT_NAME']); ?>
<nav class="nav">
  <span class="brand">TP PHP &amp; MySQL</span>
  <a href="crud.php"<?= $cur === 'crud.php' ? ' class="active"' : '' ?>>CRUD</a>
  <a href="captcha.php"<?= str_starts_with($cur, 'captcha') ? ' class="active"' : '' ?>>CAPTCHA</a>
  <a href="chat.php"<?= $cur === 'chat.php' ? ' class="active"' : '' ?>>CHAT</a>
  <a href="formulaire.php"<?= $cur === 'formulaire.php' ? ' class="active"' : '' ?>>FORMULAIRE</a>
  <a href="login.php"<?= in_array($cur, ['login.php', 'profil.php'], true) ? ' class="active"' : '' ?>>SESSION</a>
  <a href="upload.php"<?= $cur === 'upload.php' ? ' class="active"' : '' ?>>UPLOAD</a>
</nav>
