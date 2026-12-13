// Menu mobile
document.getElementById('menu').addEventListener('click', () =>
  document.querySelector('nav').classList.toggle('ouvert'));
// Confirmation avant suppression
document.querySelectorAll('[data-confirm]').forEach(b =>
  b.addEventListener('click', ev => { if (!confirm(b.dataset.confirm)) ev.preventDefault(); }));
