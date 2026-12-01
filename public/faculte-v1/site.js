'use strict';
document.querySelectorAll('[data-password]').forEach(button => {
  const input = document.getElementById(button.dataset.password);
  if (!input) return;
  button.addEventListener('click', () => {
    const visible = input.type === 'password';
    input.type = visible ? 'text' : 'password';
    button.setAttribute('aria-pressed', String(visible));
    button.setAttribute('aria-label', visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
    button.querySelector('use').setAttribute('href', visible ? '#i-eye' : '#i-eye-off');
  });
});
