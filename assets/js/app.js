'use strict';

const API = { folders:'api/folders.php', files:'api/files.php', search:'api/search.php', stats:'api/stats.php', read:'api/read.php' };
const $ = id => document.getElementById(id);
const $$ = s => document.querySelectorAll(s);

const state = { folder:'all', folderLabel:'All Documents', type:'', page:1, totalPages:1, q:'', searchMode:false, loading:false };

const DOM = {
  sidebar:$('sidebar'), menuBtn:$('menu-btn'), sidebarToggle:$('sidebar-toggle'),
  fileGrid:$('file-grid'), pagination:$('pagination'),
  topbarTitle:$('topbar-title'), topbarSearch:$('topbar-search-input'),
  sidebarSearch:$('sidebar-search-input'),
  filterAll:$('filter-all'), filterMd:$('filter-md'), filterPdf:$('filter-pdf'),
  folderTree:$('folder-tree'),
  statTotal:$('stat-total'), statMd:$('stat-md'), statPdf:$('stat-pdf'), statFolders:$('stat-folders'),
  sectionTitle:$('section-title'), sectionSub:$('section-sub'),
  readerOverlay:$('reader-overlay'), readerTitle:$('reader-title'), readerBadge:$('reader-badge'),
  mdContent:$('md-content'), pdfViewer:$('pdf-viewer'), readerClose:$('reader-close'),
  focusOverlay:$('focus-overlay'), focusGrid:$('focus-grid'),
  focusModeBtn:$('focus-mode-btn'), focusExit:$('focus-exit'), focusAddPanel:$('focus-add-panel'),
  toast:$('toast'),
};

/* ── Init ── */
document.addEventListener('DOMContentLoaded', () => {
  initBgCanvas(); loadStats(); loadFolders(); loadFiles(); bindEvents();
});

/* ── Particle bg ── */
function initBgCanvas() {
  const c = $('bg-canvas'), ctx = c.getContext('2d');
  let W, H, pts = [];
  const resize = () => { W = c.width = innerWidth; H = c.height = innerHeight; };
  const mkP = () => ({ x:Math.random()*W, y:Math.random()*H, dx:(Math.random()-.5)*.18, dy:(Math.random()-.5)*.18, r:Math.random()*1.4+.3, a:Math.random()*.4+.1 });
  resize(); pts = Array.from({length:80}, mkP);
  (function draw() {
    ctx.clearRect(0,0,W,H);
    pts.forEach(p => {
      p.x=(p.x+p.dx+W)%W; p.y=(p.y+p.dy+H)%H;
      ctx.beginPath(); ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
      ctx.fillStyle=`rgba(108,99,255,${p.a})`; ctx.fill();
    });
    for (let i=0;i<pts.length;i++) for(let j=i+1;j<pts.length;j++){
      const d=Math.hypot(pts[i].x-pts[j].x,pts[i].y-pts[j].y);
      if(d<110){ ctx.beginPath(); ctx.moveTo(pts[i].x,pts[i].y); ctx.lineTo(pts[j].x,pts[j].y);
        ctx.strokeStyle=`rgba(108,99,255,${.05*(1-d/110)})`; ctx.lineWidth=.5; ctx.stroke(); }
    }
    requestAnimationFrame(draw);
  })();
  window.addEventListener('resize', resize);
}

/* ── Stats ── */
async function loadStats() {
  try {
    const d = await apiFetch(API.stats);
    animCount(DOM.statTotal,d.total); animCount(DOM.statMd,d.md);
    animCount(DOM.statPdf,d.pdf); animCount(DOM.statFolders,d.folders);
  } catch(e){}
}
function animCount(el,n){ if(!el)return; let v=0,step=Math.ceil(n/40); const iv=setInterval(()=>{ v=Math.min(v+step,n); el.textContent=v.toLocaleString(); if(v>=n)clearInterval(iv); },20); }

/* ── Folders ── */
async function loadFolders() {
  try { const d=await apiFetch(API.folders); renderFolderTree(d.folders); } catch(e){}
}
function renderFolderTree(folders) {
  const tree = DOM.folderTree;
  tree.innerHTML = '';
  const allBtn = mkNavBtn('📚','All Documents','',true);
  allBtn.dataset.tip = 'All Documents';
  allBtn.addEventListener('click',()=>{ setActive(allBtn); navigateTo('all','All Documents'); });
  tree.appendChild(allBtn);
  const sep=document.createElement('div'); sep.className='nav-section-title'; sep.textContent='Study Vault'; tree.appendChild(sep);

  folders.forEach((f,i) => {
    const item=document.createElement('div'); item.className='folder-item';
    const icon=folderIcon(f.name);
    const hdr=document.createElement('button'); hdr.className='folder-header'; hdr.dataset.tip=f.name;
    hdr.innerHTML=`<span class="fh-icon">${icon}</span><span class="fh-name">${esc(f.name)}</span><span class="fh-count">${f.total}</span><span class="fh-arrow">▶</span>`;
    const subs=document.createElement('div'); subs.className='folder-subs';
    hdr.addEventListener('click',()=>{
      const isOpen=hdr.classList.contains('open');
      $$('.folder-header.open').forEach(h=>h.classList.remove('open'));
      $$('.folder-subs.open').forEach(s=>s.classList.remove('open'));
      if(!isOpen){ hdr.classList.add('open'); subs.classList.add('open'); }
      setActive(null); navigateTo(f.name,f.name);
    });
    (f.sub_dirs||[]).forEach(sub=>{
      const btn=document.createElement('button'); btn.className='sub-folder-btn';
      btn.innerHTML=`<span>${subDirIcon(sub.name)}</span><span>${esc(sub.name)}</span><span class="sf-count">${sub.md+sub.pdf}</span>`;
      btn.addEventListener('click',e=>{ e.stopPropagation(); $$('.sub-folder-btn.active').forEach(b=>b.classList.remove('active')); btn.classList.add('active'); navigateTo(`${f.name}/${sub.name}`,`${f.name} › ${sub.name}`); });
      subs.appendChild(btn);
    });
    item.appendChild(hdr); item.appendChild(subs); tree.appendChild(item);
  });
}
function mkNavBtn(icon,label,count,active=false){
  const b=document.createElement('button'); b.className='nav-btn'+(active?' active':'');
  b.innerHTML=`<span class="nav-icon">${icon}</span><span>${label}</span>${count!==''?`<span class="nav-count">${count}</span>`:''}`;
  return b;
}
function setActive(el){ $$('.nav-btn.active').forEach(b=>b.classList.remove('active')); if(el)el.classList.add('active'); }
function folderIcon(n){ n=n.toLowerCase(); if(n.includes('ai')||n.includes('intell'))return'🤖'; if(n.includes('web'))return'🌐'; if(n.includes('prog'))return'💻'; if(n.includes('stat'))return'📊'; if(n.includes('novel')||n.includes('book'))return'📖'; if(n.includes('inbox'))return'📥'; if(n.includes('nust'))return'🎓'; if(n.includes('hackathon')||n.includes('zitf')||n.includes('texpo'))return'🏆'; if(n.includes('music'))return'🎵'; if(n.includes('research'))return'🔬'; return'📁'; }
function subDirIcon(n){ n=n.toLowerCase(); if(n==='notes')return'📝'; if(n==='pdfs')return'📄'; if(n==='slides')return'📑'; if(n==='images')return'🖼️'; return'📦'; }

/* ── Files ── */
async function loadFiles(resetPage=false) {
  if(state.loading)return; if(resetPage)state.page=1;
  state.loading=true; showSkeletons();
  try {
    let url=(state.searchMode&&state.q.length>=2)
      ?`${API.search}?q=${enc(state.q)}&type=${state.type}&page=${state.page}`
      :`${API.files}?folder=${enc(state.folder)}&type=${state.type}&page=${state.page}&q=${enc(state.q)}`;
    const d=await apiFetch(url);
    state.totalPages=d.total_pages||1;
    renderFiles(d.files,d.total);
    renderPagination(d.page,d.total_pages,d.total);
    updateSectionMeta(d.total);
  } catch(e){ DOM.fileGrid.innerHTML=`<div class="empty-state"><span class="es-icon">⚠️</span><h3>${e.message}</h3></div>`; }
  finally{ state.loading=false; }
}
function showSkeletons(){ DOM.fileGrid.innerHTML=Array(6).fill('<div class="skeleton shimmer"></div>').join(''); DOM.pagination.innerHTML=''; }
function renderFiles(files,total){
  if(!files||!files.length){ DOM.fileGrid.innerHTML='<div class="empty-state"><span class="es-icon">📭</span><h3>No documents found</h3><p>Try a different folder or search term.</p></div>'; return; }
  DOM.fileGrid.className='stagger'; DOM.fileGrid.innerHTML='';
  files.forEach(f=>DOM.fileGrid.appendChild(buildFileCard(f)));
}
function buildFileCard(f){
  const bType = (f.type==='md'||f.type==='pdf') ? f.type : 'other';
  const card=document.createElement('div'); card.className='file-card ripple';
  card.setAttribute('role','button'); card.setAttribute('tabindex','0');
  card.innerHTML=`<div class="fc-top"><div class="fc-type-badge ${bType}">${f.type.toUpperCase()}</div><div class="fc-title">${esc(f.title)}</div></div><div class="fc-folder">📁 ${esc(f.folder)}</div><div class="fc-meta"><span>🗓 ${f.modified_h||''}</span><span>📦 ${f.size_h||''}</span></div><button class="fc-read-btn"><span>${f.type==='pdf'?'📄':f.type==='md'?'📖':'🗂️'}</span><span>${f.type==='pdf'?'View PDF':f.type==='md'?'Read Note':'Open File'}</span></button>`;
  card.querySelector('.fc-read-btn').addEventListener('click',e=>{ e.stopPropagation(); openReader(f.rel_path,f.type,f.title); });
  card.addEventListener('keydown',e=>{ if(e.key==='Enter')openReader(f.rel_path,f.type,f.title); });
  return card;
}
function renderPagination(page,total_pages,total){
  const p=DOM.pagination; p.innerHTML=''; if(total_pages<=1)return;
  const addBtn=(label,target,disabled=false,active=false)=>{
    const b=document.createElement('button'); b.className='page-btn'+(active?' active':'');
    b.textContent=label; if(disabled)b.disabled=true;
    b.addEventListener('click',()=>{ state.page=target; loadFiles(); $('content').scrollTo({top:0,behavior:'smooth'}); });
    p.appendChild(b);
  };
  addBtn('‹',page-1,page===1);
  let start=Math.max(1,page-2), end=Math.min(total_pages,start+4);
  if(end-start<4)start=Math.max(1,end-4);
  if(start>1){ addBtn('1',1); if(start>2){const s=document.createElement('span');s.className='page-info';s.textContent='…';p.appendChild(s);} }
  for(let i=start;i<=end;i++)addBtn(i,i,false,i===page);
  if(end<total_pages){ if(end<total_pages-1){const s=document.createElement('span');s.className='page-info';s.textContent='…';p.appendChild(s);} addBtn(total_pages,total_pages); }
  addBtn('›',page+1,page===total_pages);
  const info=document.createElement('span'); info.className='page-info'; info.textContent=`${total} files`; p.appendChild(info);
}
function updateSectionMeta(total){ if(DOM.sectionTitle)DOM.sectionTitle.textContent=state.folderLabel; if(DOM.sectionSub)DOM.sectionSub.textContent=`${total} document${total!==1?'s':''}`; }
function navigateTo(folder,label){ state.folder=folder; state.folderLabel=label; state.searchMode=false; state.q=''; DOM.topbarSearch.value=''; DOM.topbarTitle.textContent=label; loadFiles(true); }

/* ── Main reader ── */
async function openReader(path,type,title){
  if(type !== 'md' && type !== 'pdf') {
    showToast('Opening in external app...');
    try { await apiFetch(`${API.read}?path=${enc(path)}`); } catch(e) { showToast('Error: ' + e.message); }
    return;
  }
  DOM.readerOverlay.classList.add('open');
  DOM.readerTitle.textContent=title;
  DOM.readerBadge.className=`reader-badge ${type}`; DOM.readerBadge.textContent=type.toUpperCase();
  DOM.mdContent.innerHTML=`<div style="text-align:center;padding:60px 0"><div class="spin"></div></div>`;
  DOM.mdContent.style.display=type==='md'?'block':'none';
  DOM.pdfViewer.style.display=type==='pdf'?'block':'none'; DOM.pdfViewer.src='';
  try {
    if(type==='pdf'){ DOM.pdfViewer.src=`${API.read}?path=${enc(path)}`; }
    else { const d=await apiFetch(`${API.read}?path=${enc(path)}`); DOM.mdContent.innerHTML=d.html||'<p>Empty note.</p>'; }
  } catch(e){ DOM.mdContent.innerHTML=`<p style="color:var(--rose)">Error: ${e.message}</p>`; }
  document.body.style.overflow='hidden';
}
function closeReader(){ DOM.readerOverlay.classList.remove('open'); DOM.pdfViewer.src=''; document.body.style.overflow=''; }

/* ════════════════════════════════════════════════
   FOCUS MODE
   ════════════════════════════════════════════════ */
const focus = {
  active: false,
  layout: '4',
  panels: [],  // array of panel state objects {id, q, page, files, loading, view:'list'|'reader', filePath, fileType, fileTitle}
  nextId: 1,
};

function openFocusMode() {
  focus.active = true;
  DOM.focusOverlay.classList.add('open');
  DOM.focusModeBtn.classList.add('active');
  document.body.style.overflow = 'hidden';
  if (focus.panels.length === 0) {
    // Start with 4 panels
    ['Panel 1','Panel 2','Panel 3','Panel 4'].forEach(label => addFocusPanel(label));
  }
  applyLayout(focus.layout);
}

function closeFocusMode() {
  focus.active = false;
  DOM.focusOverlay.classList.remove('open');
  DOM.focusModeBtn.classList.remove('active');
  document.body.style.overflow = '';
}

function addFocusPanel(label) {
  if (focus.panels.length >= 4) { showToast('Maximum 4 panels reached'); return; }
  const id = focus.nextId++;
  const pState = { id, label: label||`Panel ${id}`, q:'', page:1, files:[], loading:false, view:'list', filePath:'', fileType:'', fileTitle:'' };
  focus.panels.push(pState);
  renderFocusPanels();
  loadPanelFiles(id, '');
  // Update add button state
  DOM.focusAddPanel.disabled = focus.panels.length >= 4;
}

function removeFocusPanel(id) {
  focus.panels = focus.panels.filter(p => p.id !== id);
  renderFocusPanels();
  if (focus.panels.length === 0) { closeFocusMode(); return; }
  // Auto-adjust layout to a sensible preset
  const len = focus.panels.length;
  const map = { 1:'1', 2:'2h', 3:'3', 4:'4' };
  applyLayout(map[len] || '4');
  DOM.focusAddPanel.disabled = false;
}

function renderFocusPanels() {
  DOM.focusGrid.innerHTML = '';
  focus.panels.forEach(p => DOM.focusGrid.appendChild(buildPanel(p)));
}

function buildPanel(p) {
  const el = document.createElement('div');
  el.className = 'focus-panel'; el.id = `panel-${p.id}`;

  // Header
  const hdr = document.createElement('div'); hdr.className = 'panel-header';
  hdr.innerHTML = `<span class="ph-title">${esc(p.view==='reader'?p.fileTitle:p.label)}</span>`;
  if (p.view === 'reader') {
    const back = document.createElement('button'); back.className = 'panel-back-btn'; back.textContent = '← Back';
    back.addEventListener('click', () => { p.view='list'; p.filePath=''; refreshPanel(p.id); });
    hdr.appendChild(back);
  }
  const closeBtn = document.createElement('button'); closeBtn.className = 'panel-close'; closeBtn.textContent = '✕';
  closeBtn.title = 'Close panel'; closeBtn.addEventListener('click', () => removeFocusPanel(p.id));
  hdr.appendChild(closeBtn); el.appendChild(hdr);

  if (p.view === 'reader') {
    buildPanelReader(el, p);
  } else {
    buildPanelBrowser(el, p);
  }
  return el;
}

function buildPanelBrowser(el, p) {
  // Search bar
  const sb = document.createElement('div'); sb.className = 'panel-searchbar';
  const input = document.createElement('input'); input.type='search'; input.placeholder='Search…'; input.value=p.q; input.autocomplete='off';
  let timer;
  input.addEventListener('input', e => {
    clearTimeout(timer);
    timer = setTimeout(() => { p.q=e.target.value.trim(); p.page=1; loadPanelFiles(p.id, p.q); }, 400);
  });
  const btn = document.createElement('button'); btn.className='panel-search-btn'; btn.textContent='🔍';
  btn.addEventListener('click', () => { p.q=input.value.trim(); p.page=1; loadPanelFiles(p.id, p.q); });
  sb.appendChild(input); sb.appendChild(btn); el.appendChild(sb);

  // Body
  const body = document.createElement('div'); body.className = 'panel-body';
  if (p.loading) {
    body.innerHTML = '<div class="panel-loading"><div class="spin"></div><span>Loading…</span></div>';
  } else if (!p.files || !p.files.length) {
    body.innerHTML = `<div class="panel-empty"><span class="pe-icon">📭</span><span>${p.q?'No results':'No files found'}</span></div>`;
  } else {
    const list = document.createElement('div'); list.className='panel-file-list';
    p.files.forEach(f => {
      const bType = (f.type==='md'||f.type==='pdf') ? f.type : 'other';
      const item = document.createElement('div'); item.className='panel-file-item';
      item.innerHTML=`<span class="pfi-badge ${bType}">${f.type.toUpperCase()}</span><span class="pfi-title">${esc(f.title)}</span><span class="pfi-date">${f.modified_h||''}</span>`;
      item.addEventListener('click', () => openFileInPanel(p.id, f.rel_path, f.type, f.title));
      list.appendChild(item);
    });

    // Mini pagination
    if (p.totalPages > 1) {
      const pg = document.createElement('div');
      pg.style.cssText='display:flex;gap:4px;padding:6px 8px;border-top:1px solid var(--border);flex-shrink:0;justify-content:center;flex-wrap:wrap;';
      const mkPb = (label, target, disabled=false, active=false) => {
        const b=document.createElement('button');
        b.style.cssText=`min-width:28px;height:28px;border-radius:5px;font-size:.72rem;border:1px solid var(--border);background:${active?'var(--accent)':'var(--glass)'};color:${active?'#fff':'var(--text2)'};cursor:pointer;padding:0 6px;`;
        b.textContent=label; if(disabled)b.disabled=true;
        b.addEventListener('click', () => { p.page=target; loadPanelFiles(p.id, p.q); });
        return b;
      };
      if(p.page>1) pg.appendChild(mkPb('‹',p.page-1));
      const start=Math.max(1,p.page-1), end=Math.min(p.totalPages,start+3);
      for(let i=start;i<=end;i++) pg.appendChild(mkPb(i,i,false,i===p.page));
      if(p.page<p.totalPages) pg.appendChild(mkPb('›',p.page+1));
      body.appendChild(list); body.appendChild(pg);
    } else {
      body.appendChild(list);
    }
  }
  el.appendChild(body);
}

function buildPanelReader(el, p) {
  const reader = document.createElement('div'); reader.className = 'panel-reader';
  if (p.fileType === 'pdf') {
    const iframe = document.createElement('iframe'); iframe.className='panel-pdf-frame';
    iframe.title='PDF'; iframe.src=`${API.read}?path=${enc(p.filePath)}`;
    reader.appendChild(iframe);
  } else {
    const md = document.createElement('div'); md.className='panel-md-content';
    if (p._html) { md.innerHTML = p._html; }
    else { md.innerHTML = '<div class="panel-loading"><div class="spin"></div></div>'; }
    reader.appendChild(md);
  }
  el.appendChild(reader);
}

async function openFileInPanel(id, path, type, title) {
  if (type !== 'md' && type !== 'pdf') {
    showToast('Opening in external app...');
    try { await apiFetch(`${API.read}?path=${enc(path)}`); } catch(e) { showToast('Error: ' + e.message); }
    return;
  }
  const p = focus.panels.find(x => x.id === id);
  if (!p) return;
  p.view = 'reader'; p.filePath = path; p.fileType = type; p.fileTitle = title; p._html = null;
  refreshPanel(id);
  if (type === 'md') {
    try {
      const d = await apiFetch(`${API.read}?path=${enc(path)}`);
      p._html = d.html || '<p>Empty note.</p>';
      refreshPanel(id);
    } catch(e) { p._html = `<p style="color:var(--rose)">Error: ${e.message}</p>`; refreshPanel(id); }
  }
}

async function loadPanelFiles(id, q) {
  const p = focus.panels.find(x => x.id === id);
  if (!p) return;
  p.loading = true; refreshPanel(id);
  try {
    const url = q && q.length >= 2
      ? `${API.search}?q=${enc(q)}&page=${p.page}`
      : `${API.files}?folder=all&page=${p.page}`;
    const d = await apiFetch(url);
    p.files = d.files || [];
    p.totalPages = d.total_pages || 1;
  } catch(e) { p.files = []; }
  p.loading = false;
  refreshPanel(id);
}

function refreshPanel(id) {
  const p = focus.panels.find(x => x.id === id);
  const existing = document.getElementById(`panel-${id}`);
  if (!p || !existing) return;
  const newEl = buildPanel(p);
  existing.replaceWith(newEl);
}

function applyLayout(layout) {
  focus.layout = layout;
  DOM.focusGrid.className = `layout-${layout}`;
  $$('.layout-btn').forEach(b => b.classList.toggle('active', b.dataset.layout === layout));
}

/* ── Events ── */
function bindEvents() {
  // Sidebar toggle via logo
  DOM.sidebarToggle.addEventListener('click', () => {
    if (window.innerWidth > 800) {
      DOM.sidebar.classList.toggle('collapsed');
    } else {
      DOM.sidebar.classList.toggle('open');
    }
  });
  DOM.sidebarToggle.addEventListener('keydown', e => { if(e.key==='Enter'||e.key===' ') DOM.sidebarToggle.click(); });

  // Mobile hamburger
  DOM.menuBtn.addEventListener('click', () => DOM.sidebar.classList.toggle('open'));

  // Close sidebar on outside click (mobile)
  document.addEventListener('click', e => {
    if (window.innerWidth<=800 && DOM.sidebar.classList.contains('open') && !DOM.sidebar.contains(e.target) && e.target!==DOM.menuBtn) {
      DOM.sidebar.classList.remove('open');
    }
  });

  // Type chips
  DOM.filterAll.addEventListener('click', () => setType(''));
  DOM.filterMd.addEventListener('click',  () => setType('md'));
  DOM.filterPdf.addEventListener('click', () => setType('pdf'));

  // Topbar search
  let searchTimer;
  DOM.topbarSearch.addEventListener('input', e => {
    clearTimeout(searchTimer);
    const q = e.target.value.trim();
    searchTimer = setTimeout(() => {
      if (q.length >= 2) { state.q=q; state.searchMode=true; DOM.topbarTitle.textContent=`Search: "${q}"`; loadFiles(true); }
      else if (!q) { state.q=''; state.searchMode=false; DOM.topbarTitle.textContent=state.folderLabel; loadFiles(true); }
    }, 380);
  });

  // Sidebar search filter
  DOM.sidebarSearch.addEventListener('input', e => {
    const q = e.target.value.toLowerCase();
    $$('.folder-item').forEach(item => { item.style.display = (item.querySelector('.fh-name')?.textContent.toLowerCase()||'').includes(q)?'':'none'; });
  });

  // Reader
  DOM.readerClose.addEventListener('click', closeReader);
  DOM.readerOverlay.addEventListener('click', e => { if(e.target===DOM.readerOverlay)closeReader(); });
  document.addEventListener('keydown', e => { if(e.key==='Escape'){ closeReader(); if(focus.active)closeFocusMode(); } });

  // Focus mode
  DOM.focusModeBtn.addEventListener('click', () => focus.active ? closeFocusMode() : openFocusMode());
  DOM.focusExit.addEventListener('click', closeFocusMode);
  DOM.focusAddPanel.addEventListener('click', () => addFocusPanel());
  $$('.layout-btn').forEach(b => b.addEventListener('click', () => applyLayout(b.dataset.layout)));
}

function setType(t){ state.type=t; $$('.chip').forEach(c=>c.classList.remove('active')); ({'':(DOM.filterAll),'md':DOM.filterMd,'pdf':DOM.filterPdf}[t]||DOM.filterAll).classList.add('active'); loadFiles(true); }

/* ── Helpers ── */
async function apiFetch(url){ const r=await fetch(url); if(!r.ok)throw new Error(`HTTP ${r.status}`); return r.json(); }
function esc(s){ return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
function enc(s){ return encodeURIComponent(s||''); }
function showToast(msg,dur=3000){ DOM.toast.textContent=msg; DOM.toast.classList.add('show'); setTimeout(()=>DOM.toast.classList.remove('show'),dur); }
