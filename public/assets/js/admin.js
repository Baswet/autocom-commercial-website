/* AutoCom admin helpers: confirmation for destructive actions. */
(function () {
  'use strict';
  document.addEventListener('submit', function (e) {
    var f = e.target;
    var msg = f.getAttribute('data-confirm');
    var btn = e.submitter;
    if (btn && btn.hasAttribute('data-confirm')) msg = btn.getAttribute('data-confirm');
    if (msg && !window.confirm(msg)) e.preventDefault();
  }, true);
})();

// Promotions: filter the long product list while typing (selected options always stay visible).
document.querySelectorAll('[data-filter-select]').forEach((input) => {
  const sel = document.getElementById(input.dataset.filterSelect);
  if (!sel) return;
  input.addEventListener('input', () => {
    const q = input.value.trim().toLowerCase();
    sel.querySelectorAll('option').forEach((o) => { o.hidden = q !== '' && !o.selected && !o.textContent.toLowerCase().includes(q); });
    sel.querySelectorAll('optgroup').forEach((g) => { g.hidden = ![...g.children].some((o) => !o.hidden); });
  });
});
