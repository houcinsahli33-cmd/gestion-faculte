'use strict';
(() => {
  const action = document.getElementById('fa-action-dialog');
  const logout = document.getElementById('fa-logout-dialog');
  if (!action || !logout || typeof action.showModal !== 'function') return;
  const content = action.querySelector('.fa-dialog-content');
  const title = action.querySelector('h2');
  const description = action.querySelector('.fa-dialog-description');
  const symbol = action.querySelector('.fa-dialog-icon use');
  const routes = /\/(?:createUser|createCours|searchUser|searchCours|editNom|editPrenom|editPassword|editUser2-\d+|deleteUser2-\d+|editCours2-\d+|deleteCours2-\d+|maj\d+|reject\d+|createEtudiant|searchEtudiant|editEtu2-\d+|deleteEtu2-\d+|createSeanceForm-\d+|editSeanceC\d+|deleteSeanceC\d+|assoEtuCou1-\d+-\d+|assoEnsCou1-\d+-\d+|deleteAssoC\d+-\d+|deleteAssoEnsCou-\d+-\d+|copierAssoForm-\d+-\d+)\/?$/;
  let pending = null, source = null, originalFocus = null;
  const show = (dialog, trigger) => {
    originalFocus = trigger;
    document.querySelector('.fa-account')?.removeAttribute('open');
    document.body.classList.remove('fa-open');
    document.querySelector('.fa-menu')?.setAttribute('aria-expanded','false');
    dialog.showModal();
  };
  [action, logout].forEach(dialog => {
    dialog.addEventListener('click', e => { if (e.target.closest('[data-fa-close]')) dialog.close(); });
    dialog.addEventListener('close', () => {
      if (dialog === action) { pending?.abort(); pending = null; source = null; content.replaceChildren(); }
      if (originalFocus?.isConnected) originalFocus.focus({preventScroll:true});
      originalFocus = null;
    });
  });
  function setTone(url) {
    const path = url.pathname;
    const danger = /\/(?:delete|reject)/.test(path);
    const success = /\/maj\d+/.test(path);
    action.dataset.tone = danger ? 'danger' : success ? 'success' : 'normal';
    symbol.setAttribute('href', danger ? '#fa-trash' : success ? '#fa-check' : /\/search/.test(path) ? '#fa-search' : /\/create/.test(path) ? '#fa-plus' : '#fa-edit');
  }
  async function openForm(link, url) {
    source = url.href;
    pending = new AbortController();
    const request = pending;
    title.textContent = 'Chargement du formulaire';
    description.textContent = '';
    const loading = document.createElement('p'); loading.className = 'fa-dialog-loading'; loading.setAttribute('role','status'); loading.textContent = 'Chargement…'; content.replaceChildren(loading);
    setTone(url); show(action, link);
    try {
      const response = await fetch(url.href,{credentials:'same-origin',cache:'no-store',signal:request.signal,headers:{Accept:'text/html'}});
      if (!response.ok || new URL(response.url).origin !== location.origin || response.redirected) throw new Error('Navigation nécessaire');
      const html = new DOMParser().parseFromString(await response.text(),'text/html');
      const panel = html.querySelector('.fa-main .fa-form-panel');
      const form = panel?.querySelector('form');
      const heading = html.querySelector('.fa-main .fa-heading h1');
      if (!form || !heading || !form.querySelector('input[name="_token"]') || new URL(form.getAttribute('action'),url.href).origin !== location.origin) throw new Error('Formulaire indisponible');
      if (pending !== request || !action.open) return;
      title.textContent = heading.textContent.trim();
      description.textContent = html.querySelector('.fa-main .fa-heading p')?.textContent.trim() || '';
      panel.querySelectorAll('script').forEach(node => node.remove());
      content.replaceChildren(document.importNode(panel,true));
      const first = content.querySelector('input:not([type=hidden]):not([readonly]), select');
      // For destructive actions focus Cancel, not the red confirmation button.
      const focus = action.dataset.tone === 'danger' ? content.querySelector('.fa-secondary') : first;
      (focus || action.querySelector('[data-fa-close]')).focus({preventScroll:true});
    } catch (err) {
      if (err.name === 'AbortError' || pending !== request || !action.open) return;
      action.close(); location.assign(url.href);
    }
  }
  document.addEventListener('click', e => {
    const exit = e.target.closest('[data-fa-logout]');
    if (exit) { e.preventDefault(); show(logout, exit); return; }
    if (e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
    const link = e.target.closest('a[href]');
    if (!link || link.target && link.target !== '_self' || link.hasAttribute('download') || action.open || logout.open) return;
    // Do not fetch a second copy of the same form on its own page.
    if (document.querySelector('.fa-main .fa-form-panel form')) return;
    const url = new URL(link.href,location.href);
    if (url.origin !== location.origin || !routes.test(url.pathname)) return;
    e.preventDefault(); openForm(link,url);
  });
  action.addEventListener('click',e => {
    if (e.target.closest('.fa-form-actions .fa-secondary')) { e.preventDefault(); action.close(); return; }
    const eye = e.target.closest('.fa-eye');
    if (eye) { const input = eye.parentElement.querySelector('input'); if (!input) return; const visible = input.type === 'password'; input.type = visible ? 'text' : 'password'; eye.setAttribute('aria-pressed',String(visible)); eye.setAttribute('aria-label',visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe'); }
  });
  action.addEventListener('submit',e => {
    if (!source || e.defaultPrevented) return;
    // Standard POST preserves Laravel CSRF, redirects, flash and server validation.
    // On validation failure the browser can return to the actual GET form route.
    try { history.replaceState(history.state,'',source); } catch (_) { /* Normal form submission remains available. */ }
  });
})();
