'use strict';
document.addEventListener('DOMContentLoaded',()=>{
 const menu=document.querySelector('.fa-menu');
 const close=()=>{document.body.classList.remove('fa-open');menu?.setAttribute('aria-expanded','false');};
 menu?.addEventListener('click',()=>{const open=document.body.classList.toggle('fa-open');menu.setAttribute('aria-expanded',String(open));});
 document.querySelector('.fa-scrim')?.addEventListener('click',close);
 document.addEventListener('keydown',e=>{if(e.key==='Escape')close();});
 document.querySelectorAll('.fa-filter').forEach(input=>{const panel=input.closest('.fa-table-panel');const rows=[...panel.querySelectorAll('tbody tr:not(.fa-empty-row)')];const empty=panel.querySelector('.fa-filter-empty');const normalize=s=>s.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase();input.addEventListener('input',()=>{let n=0;rows.forEach(row=>{row.hidden=!normalize(row.textContent).includes(normalize(input.value.trim()));if(!row.hidden)n++;});if(empty)empty.hidden=n!==0||rows.length===0;});});
 document.querySelectorAll('.fa-eye').forEach(btn=>btn.addEventListener('click',()=>{const input=btn.parentElement.querySelector('input');const show=input.type==='password';input.type=show?'text':'password';btn.setAttribute('aria-label',show?'Masquer le mot de passe':'Afficher le mot de passe');btn.setAttribute('aria-pressed',String(show));}));
});
