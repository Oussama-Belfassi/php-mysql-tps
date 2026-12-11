</main>

<footer class="text-center text-body-secondary small py-4 border-top">
  <i class="bi bi-mortarboard-fill me-1"></i>ENSA Safi · Développement Web Dynamique · PHP &amp; MySQL
</footer>

<!-- Confirmation modal (used by any <form data-confirm="...">) -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content border-0 shadow-lg">
      <div class="modal-body text-center p-4">
        <div class="confirm-icon mb-3"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <h5 class="fw-bold">Êtes-vous sûr ?</h5>
        <p class="text-body-secondary mb-4 confirm-text">Cette action est irréversible.</p>
        <div class="d-flex gap-2 justify-content-center">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
          <button type="button" class="btn btn-danger" id="confirmYes">Confirmer</button>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if (!empty($toast)): ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div class="toast align-items-center border-0 text-bg-<?= h($toast[0]) ?>" role="alert">
    <div class="d-flex">
      <div class="toast-body">
        <i class="bi <?= $toast[0] === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill' ?> me-2"></i><?= h($toast[1]) ?>
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/app.js"></script>
<?= $pageScript ?? '' ?>
</body>
</html>
