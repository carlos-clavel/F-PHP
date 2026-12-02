document.addEventListener('DOMContentLoaded',()=>{
 const clock=document.querySelector('[data-clock]'); if(clock){const update=()=>clock.textContent=new Intl.DateTimeFormat('pt-BR',{hour:'2-digit',minute:'2-digit'}).format(new Date());update();setInterval(update,30000)}
 document.querySelectorAll('[data-confirm]').forEach(form=>form.addEventListener('submit',e=>{const msg=form.dataset.confirm||'Deseja confirmar esta ação?';if(!window.confirm(msg))e.preventDefault()}));
 const search=document.querySelector('[data-table-search]');if(search){search.addEventListener('input',()=>{const q=search.value.toLocaleLowerCase('pt-BR');document.querySelectorAll('[data-search-row]').forEach(row=>row.hidden=!row.textContent.toLocaleLowerCase('pt-BR').includes(q))})}
 const filter=document.querySelector('[data-status-filter]');if(filter){filter.addEventListener('change',()=>{document.querySelectorAll('[data-search-row]').forEach(row=>row.hidden=(filter.value&&row.dataset.status!==filter.value))})}
});
