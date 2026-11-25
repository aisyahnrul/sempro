// SIPOLAR UI interactions; no external JS framework is required.
document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.getElementById('sipolar-sidebar');
  const overlay = document.querySelector('[data-sidebar-overlay]');
  const open = document.querySelector('[data-sidebar-open]');
  const close = document.querySelector('[data-sidebar-close]');
  const showSidebar = () => { sidebar?.classList.remove('-translate-x-full'); overlay?.classList.remove('hidden'); open?.setAttribute('aria-expanded', 'true'); document.body.classList.add('overflow-hidden'); };
  const hideSidebar = () => { sidebar?.classList.add('-translate-x-full'); overlay?.classList.add('hidden'); open?.setAttribute('aria-expanded', 'false'); document.body.classList.remove('overflow-hidden'); };
  open?.addEventListener('click', showSidebar);
  close?.addEventListener('click', hideSidebar);
  overlay?.addEventListener('click', hideSidebar);
  window.addEventListener('keydown', e => { if (e.key === 'Escape') hideSidebar(); });
  sidebar?.querySelectorAll('a').forEach(a => a.addEventListener('click', () => { if (window.innerWidth < 1024) hideSidebar(); }));
  document.querySelectorAll('[data-dismiss-flash]').forEach(button => button.addEventListener('click', () => button.closest('[data-flash]')?.remove()));

  document.querySelectorAll('input[required], select[required], textarea[required]').forEach(field => {
    if (field.type === 'hidden' || !field.id) return;
    const label = Array.from(document.querySelectorAll('label[for]')).find(el => el.htmlFor === field.id);
    if (label && !label.querySelector('[data-required-star]')) {
      const star = document.createElement('span'); star.dataset.requiredStar = 'true'; star.className = 'ml-1 text-rose-500'; star.textContent = '*'; label.appendChild(star);
    }
  });
  document.querySelectorAll('input[type="password"]').forEach(input => {
    if (input.closest('[data-password-wrap]')) return;
    const wrap = document.createElement('div'); wrap.className = 'relative'; wrap.dataset.passwordWrap = '';
    input.parentNode.insertBefore(wrap, input); wrap.appendChild(input); input.classList.add('pr-14');
    const button = document.createElement('button'); button.type = 'button'; button.className = 'absolute inset-y-0 right-3 flex items-center rounded-lg px-2 text-xs font-bold text-violet-700 hover:text-violet-950';
    button.textContent = 'Lihat'; button.setAttribute('aria-label', 'Tampilkan password');
    button.addEventListener('click', () => { const show = input.type === 'password'; input.type = show ? 'text' : 'password'; button.textContent = show ? 'Tutup' : 'Lihat'; button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password'); }); wrap.appendChild(button);
  });
  document.querySelectorAll('input[type="file"]').forEach(input => {
    const label = document.createElement('span'); label.className = 'mt-2 block text-xs font-medium text-violet-700'; label.setAttribute('aria-live', 'polite');
    input.insertAdjacentElement('afterend', label);
    input.addEventListener('change', () => { const file = input.files?.[0]; label.textContent = file ? `${file.name} · ${(file.size / 1024 / 1024).toFixed(2)} MB` : ''; });
  });
  // Progressive table enhancement: live search, row counts, and sortable headers.
  document.querySelectorAll('[data-enhanced-table]').forEach(wrapper => {
    const table = wrapper.querySelector('table'); const body = table?.querySelector('tbody');
    if (!body) return;
    const rows = Array.from(body.querySelectorAll('tr'));
    const input = wrapper.querySelector('[data-table-search]'); const count = wrapper.querySelector('[data-visible-count]');
    const pageSize = parseInt(wrapper.dataset.pageSize || '10', 10);
    let page = 1; let sortIndex = -1; let ascending = true;
    const nav = wrapper.querySelector('[data-table-pagination]');
    function render() {
      const key = (input?.value || '').toLocaleLowerCase('id').trim();
      let filtered = rows.filter(r => (r.dataset.search || r.textContent).toLocaleLowerCase('id').includes(key));
      if (sortIndex >= 0) filtered.sort((a,b) => { const x = a.children[sortIndex]?.textContent?.trim() || ''; const y = b.children[sortIndex]?.textContent?.trim() || ''; return x.localeCompare(y, 'id', {numeric:true}) * (ascending ? 1 : -1); });
      const totalPages = Math.max(1, Math.ceil(filtered.length/pageSize)); page = Math.min(page,totalPages);
      rows.forEach(r => { r.hidden = true; r.classList.add('hidden'); });
      filtered.slice((page-1)*pageSize,page*pageSize).forEach(r => { r.hidden=false; r.classList.remove('hidden'); body.appendChild(r); });
      if (count) count.textContent = `${filtered.length} data ditemukan`;
      if (nav) { nav.innerHTML = '';
        const make = (txt, target, disabled=false) => { const b=document.createElement('button'); b.type='button'; b.className='rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-700 hover:border-violet-300 hover:bg-violet-50 disabled:cursor-not-allowed disabled:opacity-40'; b.textContent=txt; b.disabled=disabled; b.addEventListener('click',()=>{page=target;render();}); nav.appendChild(b); };
        make('Sebelumnya',page-1,page===1); const label=document.createElement('span');label.className='px-2 text-xs font-medium text-slate-500';label.textContent=`Halaman ${page} / ${totalPages}`;nav.appendChild(label);make('Berikutnya',page+1,page===totalPages);
      }
    }
    input?.addEventListener('input',()=>{ page=1;render(); });
    table.querySelectorAll('thead th[data-sort]').forEach(th => { th.tabIndex=0; th.setAttribute('role','button'); th.setAttribute('aria-label','Urutkan berdasarkan '+th.textContent.trim()); const sort=()=>{ const i=Array.from(th.parentElement.children).indexOf(th); ascending = sortIndex===i ? !ascending : true; sortIndex=i; render(); }; th.addEventListener('click',sort); th.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();sort();}}); th.classList.add('cursor-pointer','select-none','hover:text-violet-700'); });
    render();
  });

  document.querySelectorAll('[data-searchable-select]').forEach(container => {
    const input = container.querySelector('[data-select-search]'); const hidden = container.querySelector('[data-select-value]'); const menu = container.querySelector('[data-select-options]');
    if (!input || !hidden || !menu) return;
    const options = Array.from(menu.querySelectorAll('[data-option-id]'));
    const empty = menu.querySelector('[data-select-empty]');
    function filter() { const term = input.value.toLocaleLowerCase('id').trim(); let visible=0; options.forEach(option=>{ const show = (option.dataset.optionSearch||option.textContent).toLocaleLowerCase('id').includes(term); option.classList.toggle('hidden', !show); if(show) visible++; }); empty?.classList.toggle('hidden', visible>0); menu.classList.remove('hidden'); input.setAttribute('aria-expanded','true'); }
    input.addEventListener('focus',filter);
    input.addEventListener('input',()=>{hidden.value='';filter();});
    options.forEach(option=>option.addEventListener('click',()=>{ input.value=option.dataset.optionLabel||option.textContent.trim(); hidden.value=option.dataset.optionId; menu.classList.add('hidden'); input.setAttribute('aria-expanded','false'); }));
    document.addEventListener('click',e=>{ if (!container.contains(e.target)) {menu.classList.add('hidden');input.setAttribute('aria-expanded','false');} });
    input.addEventListener('keydown',e=>{ if(e.key==='Escape'){menu.classList.add('hidden'); input.setAttribute('aria-expanded','false');} });
    container.closest('form')?.addEventListener('submit',e=>{ if(!hidden.value){e.preventDefault(); input.setCustomValidity('Pilih dosen dari daftar yang tersedia.'); input.reportValidity();} });
    input.addEventListener('input',()=>input.setCustomValidity(''));
  });
});
