document.addEventListener('DOMContentLoaded', () => {

  // ---- Dark / light theme toggle ----
  const btn = document.getElementById('themeToggle');
  const icon = btn ? btn.querySelector('i') : null;
  const root = document.documentElement;
  const paintIcon = () => {
    if (icon) icon.className = root.getAttribute('data-bs-theme') === 'dark'
      ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
  };
  paintIcon();
  if (btn) btn.addEventListener('click', () => {
    const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-bs-theme', next);
    try { localStorage.setItem('theme', next); } catch (e) {}
    paintIcon();
  });

  // ---- Nice confirmation modal for <form data-confirm="..."> ----
  const modalEl = document.getElementById('confirmModal');
  if (modalEl && window.bootstrap) {
    const modal = new bootstrap.Modal(modalEl);
    let pending = null;
    document.querySelectorAll('form[data-confirm]').forEach(f => {
      f.addEventListener('submit', e => {
        e.preventDefault();
        pending = f;
        modalEl.querySelector('.confirm-text').textContent = f.dataset.confirm;
        modal.show();
      });
    });
    document.getElementById('confirmYes').addEventListener('click', () => {
      if (pending) { const f = pending; pending = null; modal.hide(); f.submit(); }
    });
  }

  // ---- Toasts ----
  if (window.bootstrap) {
    document.querySelectorAll('.toast').forEach(t => new bootstrap.Toast(t, { delay: 4500 }).show());
  }
});
