'use strict';
document.addEventListener('DOMContentLoaded',()=>{
  document.querySelectorAll('.fv4-list .fa-table-scroll').forEach((wrap,index)=>{
    const table=wrap.querySelector('table'); if(!table||!table.tBodies.length)return;
    const rows=Array.from(table.tBodies).flatMap(b=>Array.from(b.rows));
    const bar=document.createElement('div');bar.className='fv4-toolbar';
    const label=document.createElement('strong');label.textContent=rows.length+' élément(s) affiché(s)';
    const filter=document.createElement('input');filter.type='search';filter.className='fa-filter';filter.placeholder='Filtrer cette liste…';filter.setAttribute('aria-label','Filtrer cette liste');
    bar.append(label,filter);wrap.before(bar);
    const empty=document.createElement('div');empty.className='fv4-empty';empty.textContent='Aucun résultat à afficher.';empty.hidden=rows.length!==0;wrap.after(empty);
    const norm=v=>v.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase();
    filter.addEventListener('input',()=>{let n=0;for(const row of rows){row.hidden=!norm(row.textContent).includes(norm(filter.value.trim()));if(!row.hidden)n++;}label.textContent=n+' élément(s) affiché(s)';empty.hidden=n!==0;});
  });
});
