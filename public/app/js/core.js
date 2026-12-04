'use strict';
/* ============================================================
   Inti aplikasi: API client, auth, router, komponen bersama
   ============================================================ */
window.App = { actions: {}, forms: {}, routes: [], layout: null, nav: {}, cats: null, timers: [], current: { path: '/', q: {}, params: {} } };

const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
App.$ = $; App.$$ = $$;

/* ---------- helper umum ---------- */
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const rupiah = n => 'Rp' + Number(n || 0).toLocaleString('id-ID');
const dt = s => s ? new Date(s).toLocaleString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) : '-';
const dd = s => s ? new Date(s).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) : '-';
const PLACEHOLDER = 'data:image/svg+xml;utf8,' + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120"><rect width="120" height="120" fill="#ebe9e3"/><path d="M30 80l20-24 14 16 10-12 16 20z" fill="#c9c5bb"/><circle cx="46" cy="42" r="7" fill="#c9c5bb"/></svg>');
// alamat gambar dari backend dibuat relatif agar tetap jalan walau APP_URL tidak sama dengan alamat yang dibuka
const img = u => { if (!u) return PLACEHOLDER; const i = u.indexOf('/storage/'); return i >= 0 ? u.slice(i) : u; };
const relApi = u => { const i = u.indexOf('/api/'); return i >= 0 ? u.slice(i) : u; };
Object.assign(App, { esc, rupiah, dt, dd, img, PLACEHOLDER });

const ICON = {
  logo: '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/></svg>',
  cart: '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2l2.4 10.2a1 1 0 0 0 1 .8h8.2a1 1 0 0 0 1-.8L19 8H6"/><circle cx="9" cy="19" r="1.2"/><circle cx="17" cy="19" r="1.2"/></svg>',
  bell: '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9a6 6 0 1 1 12 0c0 5 2 6 2 6H4s2-1 2-6"/><path d="M10 19a2 2 0 0 0 4 0"/></svg>',
  search: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>',
};
App.ICON = ICON;

/* ---------- label status ---------- */
const L = {
  tx: { pending_payment: ['Menunggu pembayaran', 'warn'], paid: ['Dibayar', 'info'], processing: ['Diproses', 'info'], shipped: ['Dikirim', 'info'], delivered: ['Diterima', 'ok'], completed: ['Selesai', 'ok'], cancelled: ['Dibatalkan', 'muted'], refund_requested: ['Refund diajukan', 'warn'], refunded: ['Dana dikembalikan', 'muted'] },
  verif: { pending: ['Menunggu pemeriksaan', 'warn'], approved: ['Disetujui', 'ok'], rejected: ['Ditolak', 'danger'], revision: ['Perlu perbaikan', 'warn'], not_submitted: ['Belum diajukan', 'muted'] },
  product: { draft: ['Draf', 'muted'], active: ['Aktif', 'ok'], inactive: ['Nonaktif', 'muted'], banned: ['Diblokir', 'danger'] },
  refund: { requested: ['Diajukan', 'warn'], seller_responded: ['Ditanggapi penjual', 'info'], under_review: ['Ditinjau admin', 'info'], approved: ['Disetujui', 'ok'], rejected: ['Ditolak', 'danger'], completed: ['Selesai', 'ok'] },
  payout: { held: ['Tertahan', 'muted'], pending: ['Menunggu', 'warn'], processing: ['Diproses', 'info'], paid: ['Dibayar', 'ok'], failed: ['Gagal', 'danger'] },
  report: { pending: ['Baru', 'warn'], reviewed: ['Ditinjau', 'info'], resolved: ['Selesai', 'ok'], dismissed: ['Ditolak', 'muted'] },
  pay: { pending: ['Menunggu', 'warn'], paid: ['Lunas', 'ok'], expired: ['Kedaluwarsa', 'muted'], failed: ['Gagal', 'danger'] },
  ship: { pending: ['Belum dikirim', 'muted'], shipped: ['Dikirim', 'info'], in_transit: ['Dalam perjalanan', 'info'], delivered: ['Diterima', 'ok'] },
};
const CONDITION = { like_new: 'Seperti baru', good: 'Baik', fair: 'Cukup (ada kekurangan)', needs_repair: 'Perlu perbaikan' };
const REFUND_REASON = { not_as_described: 'Tidak sesuai deskripsi', damaged: 'Barang rusak', wrong_item: 'Barang yang diterima salah', other: 'Lainnya' };
const REPORT_REASON = { fraud: 'Penipuan', fake_item: 'Barang palsu', not_as_described: 'Tidak sesuai deskripsi', prohibited_item: 'Barang terlarang', harassment: 'Pelecehan', other: 'Lainnya' };
Object.assign(App, { L, CONDITION, REFUND_REASON, REPORT_REASON });
App.badge = (kind, s) => { const m = L[kind] && L[kind][s]; return m ? `<span class="badge ${m[1]}">${m[0]}</span>` : `<span class="badge muted">${esc(s || '-')}</span>`; };
App.cond = c => `<span class="tag ${c === 'like_new' || c === 'good' ? 'good' : 'fair'}">${esc(CONDITION[c] || c)}</span>`;
App.stars = n => { n = Math.round(Number(n) || 0); return `<span class="stars">${'★'.repeat(n)}<i>${'★'.repeat(5 - n)}</i></span>`; };
App.kv = rows => `<dl class="kv">${rows.map(([k, v]) => `<dt>${k}</dt><dd>${v === undefined || v === null || v === '' ? '-' : v}</dd>`).join('')}</dl>`;
App.opts = (list, sel) => list.map(([v, l]) => `<option value="${esc(v)}" ${String(v) === String(sel ?? '') ? 'selected' : ''}>${esc(l)}</option>`).join('');
App.vals = f => { const o = {}; new FormData(f).forEach((v, k) => { o[k] = v; }); return o; };

/* ---------- auth ---------- */
const LS = window.localStorage;
const Auth = {
  get token() { return LS.getItem('ts_token'); },
  get user() { try { return JSON.parse(LS.getItem('ts_user') || 'null'); } catch (e) { return null; } },
  get role() { const u = this.user; return u ? u.role : null; },
  set(user, token) { LS.setItem('ts_token', token); LS.setItem('ts_user', JSON.stringify(user)); },
  setUser(user) { LS.setItem('ts_user', JSON.stringify(user)); },
  clear() { LS.removeItem('ts_token'); LS.removeItem('ts_user'); },
};
App.Auth = Auth;
App.homeFor = r => r === 'admin' ? '/admin' : r === 'seller' ? '/penjual' : '/';

/* ---------- API ---------- */
class ApiError extends Error {
  constructor(status, data) { super((data && data.message) || 'Terjadi kesalahan pada server.'); this.status = status; this.data = data || {}; this.errors = this.data.errors || null; }
}
App.ApiError = ApiError;
const errMsg = e => {
  if (!(e instanceof ApiError)) return e.message || 'Terjadi kesalahan.';
  const list = e.errors ? Object.values(e.errors).flat() : [];
  return list.length ? list.join('\n') : e.message;
};
App.errMsg = errMsg;

async function api(method, path, opt = {}) {
  const headers = { Accept: 'application/json' };
  if (Auth.token) headers.Authorization = 'Bearer ' + Auth.token;
  let url = '/api' + path;
  if (opt.query) {
    const qs = new URLSearchParams();
    Object.entries(opt.query).forEach(([k, v]) => { if (v !== undefined && v !== null && v !== '') qs.append(k, v); });
    const s = qs.toString(); if (s) url += (url.includes('?') ? '&' : '?') + s;
  }
  let body;
  if (opt.form) body = opt.form;
  else if (opt.body !== undefined) { headers['Content-Type'] = 'application/json'; body = JSON.stringify(opt.body); }
  let res;
  try { res = await fetch(url, { method, headers, body }); }
  catch (e) { throw new ApiError(0, { message: 'Tidak dapat terhubung ke server. Pastikan server Laravel berjalan.' }); }
  const data = await res.json().catch(() => null);
  if (!res.ok) {
    if (res.status === 401 && Auth.token && !path.startsWith('/auth/login')) {
      Auth.clear(); App.layout = null; location.hash = '#/masuk';
    }
    throw new ApiError(res.status, data);
  }
  return data;
}
App.api = api;
['get', 'post', 'put', 'patch', 'delete'].forEach(m => { App[m] = (p, o) => api(m.toUpperCase(), p, o); });

/* ---------- toast, modal, konfirmasi ---------- */
App.toast = (msg, type = '') => {
  const t = document.createElement('div'); t.className = 'toast ' + type; t.textContent = msg;
  $('#toasts').appendChild(t); setTimeout(() => t.remove(), 4200);
};
App.toastErr = e => App.toast(errMsg(e), 'err');
App.modal = (title, body, opt = {}) => {
  const w = document.createElement('div'); w.className = 'modal-wrap';
  w.innerHTML = `<div class="modal ${opt.wide ? 'wide' : ''}" role="dialog"><div class="modal-head"><h3>${esc(title)}</h3><button class="x" data-close aria-label="Tutup">&times;</button></div><div class="modal-body">${body}</div></div>`;
  document.body.appendChild(w);
  w.addEventListener('mousedown', e => { if (e.target === w || e.target.closest('[data-close]')) w.remove(); });
  hydrateAuth(w);
  return w;
};
App.closeModal = el => { const w = el.closest('.modal-wrap'); if (w) w.remove(); };
App.confirm = (msg, { ok = 'Ya, lanjutkan', danger = false } = {}) => new Promise(res => {
  const w = App.modal('Konfirmasi', `<p>${esc(msg)}</p><div class="modal-foot"><button class="btn outline" data-close>Batal</button><button class="btn ${danger ? 'danger' : ''}" data-yes>${esc(ok)}</button></div>`);
  w.addEventListener('mousedown', e => { if (e.target.closest('[data-yes]')) { w.remove(); res(true); } else if (e.target === w || e.target.closest('[data-close]')) res(false); });
});

/* ---------- gambar yang butuh token (KTP, bukti refund) ---------- */
async function hydrateAuth(root = document) {
  for (const el of $$('[data-auth-src]', root)) {
    const u = el.dataset.authSrc; delete el.dataset.authSrc;
    try {
      const r = await fetch(relApi(u), { headers: { Authorization: 'Bearer ' + Auth.token } });
      if (!r.ok) throw new Error();
      el.src = URL.createObjectURL(await r.blob());
    } catch (e) { el.alt = 'Gagal memuat file'; }
  }
}
App.hydrateAuth = hydrateAuth;

/* ---------- delegasi event ---------- */
document.addEventListener('submit', async e => {
  const f = e.target.closest('form[data-form]'); if (!f) return;
  e.preventDefault();
  const h = App.forms[f.dataset.form]; if (!h) return;
  const btn = $('button[type=submit], button:not([type])', f); const err = $('.form-error', f);
  if (btn) { btn.disabled = true; btn.classList.add('busy'); }
  if (err) err.textContent = '';
  try { await h(f, e); }
  catch (ex) { if (err) { err.textContent = errMsg(ex); err.scrollIntoView({ block: 'nearest' }); } else App.toastErr(ex); }
  finally { if (btn) { btn.disabled = false; btn.classList.remove('busy'); } }
});
document.addEventListener('click', async e => {
  $$('.usermenu[open]').forEach(d => { if (!d.contains(e.target) || e.target.closest('a,[data-act]')) d.removeAttribute('open'); });
  const el = e.target.closest('[data-act]'); if (!el) return;
  const fn = App.actions[el.dataset.act]; if (!fn) return;
  e.preventDefault(); if (el.disabled) return;
  el.disabled = true;
  try { await fn(el, e); } catch (ex) { App.toastErr(ex); } finally { el.disabled = false; }
});
App.forms.filter = f => {
  const q = new URLSearchParams();
  new FormData(f).forEach((v, k) => { if (v !== '') q.set(k, v); });
  const h = '#' + App.current.path + (q.toString() ? '?' + q : '');
  if (h === location.hash) navigate(); else location.hash = h;
};
App.actions.reload = () => navigate();
App.actions.copy = el => { navigator.clipboard.writeText(el.dataset.text).then(() => App.toast('Disalin.', 'ok')); };
App.actions.zoom = el => { App.modal('Pratinjau', `<div class="lightbox"><img src="${el.src}" alt=""></div>`, { wide: true }); };
App.actions.logout = async () => {
  try { await api('POST', '/auth/logout'); } catch (e) { /* abaikan */ }
  Auth.clear(); App.layout = null; location.hash = '#/'; navigate();
};

/* ---------- router ---------- */
App.route = (pattern, handler, opt = {}) => {
  const keys = [];
  const re = new RegExp('^' + pattern.replace(/:([a-z]+)/g, (_, k) => { keys.push(k); return '([^/]+)'; }) + '/?$');
  App.routes.push({ re, keys, handler, opt });
};
App.poll = (fn, ms) => { App.timers.push(setInterval(fn, ms)); };
const clearTimers = () => { App.timers.forEach(clearInterval); App.timers = []; };
const parseHash = () => {
  const h = location.hash.replace(/^#/, '') || '/';
  const i = h.indexOf('?');
  const path = i >= 0 ? h.slice(0, i) : h;
  return { path, q: Object.fromEntries(new URLSearchParams(i >= 0 ? h.slice(i + 1) : '')) };
};
const loadingHtml = '<div class="card"><div class="skeleton" style="width:40%"></div><div class="skeleton"></div><div class="skeleton" style="width:80%"></div></div>';
const errorBox = e => `<div class="card empty"><strong>${e.status === 404 ? 'Data tidak ditemukan' : 'Terjadi masalah'}</strong>${esc(errMsg(e))}<div class="mt-s"><button class="btn outline" data-act="reload">Coba lagi</button></div></div>`;

async function navigate() {
  const { path, q } = parseHash();
  clearTimers();
  for (const r of App.routes) {
    const m = path.match(r.re); if (!m) continue;
    const params = {}; r.keys.forEach((k, i) => { params[k] = decodeURIComponent(m[i + 1]); });
    const o = r.opt;
    if (o.role) {
      if (!Auth.token) { location.replace('#/masuk?next=' + encodeURIComponent(path)); return; }
      if (!o.role.includes(Auth.role)) { App.toast('Halaman ini tidak tersedia untuk akun Anda.', 'err'); location.replace('#' + App.homeFor(Auth.role)); return; }
    }
    App.current = { path, q, params };
    window.scrollTo(0, 0);
    App.mount(o.layout || 'store');
    highlightNav();
    const v = $('#view'); v.innerHTML = loadingHtml;
    try { await r.handler(params, q, v); }
    catch (e) { if (e.status !== 401) v.innerHTML = errorBox(e); }
    hydrateAuth(v);
    App.updateCounts();
    return;
  }
  App.mount('store');
  $('#view').innerHTML = '<div class="card empty"><strong>Halaman tidak ditemukan</strong><a class="btn outline mt-s" href="#/">Kembali ke beranda</a></div>';
}
App.navigate = navigate;

/* ---------- kerangka tampilan ---------- */
const storeShell = () => `
  <header class="topbar"><div class="container">
    <a class="logo" href="#/">${ICON.logo}<span>Trust<em>-</em> Second Hand</span></a>
    <form class="search" data-form="search"><input type="search" name="q" placeholder="Cari barang bekas, mis. laptop, sepeda, kamera" aria-label="Cari"><button aria-label="Cari">${ICON.search}</button></form>
    <nav class="navr" id="navr"></nav>
  </div></header>
  <div class="catnav"><div class="container" id="catnav"></div></div>
  <main class="main"><div class="container" id="view"></div></main>
  <footer class="footer"><div class="container">
    <div><h4>Trust- Second Hand</h4><p>Marketplace barang bekas dengan kondisi yang dijelaskan apa adanya.<br>Pembayaran lewat Virtual Account dan ada jalur refund bila barang tidak sesuai.</p></div>
    <div><h4>Belanja</h4><a href="#/produk">Semua barang</a><br><a href="#/pesanan">Pesanan saya</a><br><a href="#/keranjang">Keranjang</a></div>
    <div><h4>Berjualan</h4><a href="#/daftar?role=seller">Buka toko</a><br><a href="#/penjual">Panel penjual</a></div>
  </div></footer>`;

const panelShell = kind => `
  <div class="panel">
    <aside class="side">
      <a class="logo" href="${kind === 'admin' ? '#/admin' : '#/penjual'}">${ICON.logo}<span>Trust<em>-</em> ${kind === 'admin' ? 'Admin' : 'Penjual'}</span></a>
      <nav id="sidenav"></nav>
      <div class="sec">Akun</div>
      <a href="#/">Lihat etalase</a>
      <button data-act="logout">Keluar</button>
    </aside>
    <div class="pmain">
      <div class="ptop"><strong id="ptitle"></strong>
        <div class="who"><a class="iconbtn" href="#${kind === 'admin' ? '/admin' : '/penjual'}/notifikasi" aria-label="Notifikasi">${ICON.bell}<span class="count notif-count"></span></a><span id="whoami"></span></div></div>
      <div class="pbody" id="view"></div>
    </div>
  </div>`;

App.mount = kind => {
  if (App.layout === kind) { App.refreshChrome(); return; }
  App.layout = kind;
  $('#app').innerHTML = kind === 'store' ? storeShell() : panelShell(kind);
  if (kind === 'store') App.loadCats();
  App.refreshChrome();
};

App.refreshChrome = () => {
  const u = Auth.user;
  if (App.layout === 'store') {
    const n = $('#navr'); if (!n) return;
    if (!u) n.innerHTML = `<a class="btn ghost" href="#/masuk">Masuk</a><a class="btn" href="#/daftar">Daftar</a>`;
    else {
      const panel = u.role === 'admin' ? '<a class="btn outline sm" href="#/admin">Panel Admin</a>' : u.role === 'seller' ? '<a class="btn outline sm" href="#/penjual">Panel Penjual</a>' : '';
      const menu = u.role === 'buyer'
        ? '<a href="#/akun">Akun saya</a><a href="#/pesanan">Pesanan</a><a href="#/refund">Refund</a><a href="#/alamat">Alamat</a>'
        : '<a href="' + (u.role === 'admin' ? '#/admin' : '#/penjual') + '">Buka panel</a>';
      n.innerHTML = `${panel}
        ${u.role === 'buyer' ? `<a class="iconbtn" href="#/keranjang" aria-label="Keranjang">${ICON.cart}<span class="count cart-count"></span></a>` : ''}
        <a class="iconbtn" href="#/notifikasi" aria-label="Notifikasi">${ICON.bell}<span class="count notif-count"></span></a>
        <details class="usermenu"><summary>${esc(u.name.split(' ')[0])}</summary><div class="menu">${menu}<button data-act="logout">Keluar</button></div></details>`;
    }
  } else {
    const w = $('#whoami'); if (w && u) w.textContent = u.name;
    const sn = $('#sidenav');
    if (sn) sn.innerHTML = (App.nav[App.layout] || []).map(i => i.sec ? `<div class="sec">${i.sec}</div>` : `<a href="#${i.href}" data-m="${i.href}" data-exact="${i.exact ? 1 : ''}">${i.label}</a>`).join('');
  }
};

function highlightNav() {
  const p = App.current.path;
  $$('#sidenav a').forEach(a => {
    const h = a.dataset.m;
    const on = a.dataset.exact ? p === h : (p === h || p.startsWith(h + '/'));
    a.classList.toggle('on', on);
    if (on) { const t = $('#ptitle'); if (t) t.textContent = a.textContent; }
  });
}

App.loadCats = async () => {
  try {
    if (!App.cats) App.cats = (await api('GET', '/categories')).data || [];
    const c = $('#catnav'); if (c) c.innerHTML = App.cats.map(k => `<a href="#/produk?category=${esc(k.slug)}">${esc(k.name)}</a>`).join('');
  } catch (e) { /* kategori gagal dimuat bukan masalah fatal */ }
};

App.updateCounts = async () => {
  if (!Auth.token) return;
  const set = (sel, n) => $$(sel).forEach(el => { el.textContent = n > 99 ? '99+' : n; el.classList.toggle('on', n > 0); });
  try {
    set('.notif-count', (await api('GET', '/notifications/unread-count')).unread);
    if (Auth.role === 'buyer') set('.cart-count', (await api('GET', '/buyer/cart')).cart.groups.reduce((s, g) => s + g.items.length, 0));
  } catch (e) { /* abaikan */ }
};

App.forms.search = f => { location.hash = '#/produk?q=' + encodeURIComponent(new FormData(f).get('q') || ''); };

/* ---------- komponen: paginasi, filter, tabel ---------- */
App.pager = res => {
  const m = res.meta || res;
  if (!m || !m.last_page || m.last_page <= 1) return '';
  const cur = m.current_page, last = m.last_page, q = { ...App.current.q };
  const link = (p, l, c = '') => { q.page = p; return `<a class="pg ${c}" href="#${App.current.path}?${new URLSearchParams(q)}">${l}</a>`; };
  let h = ''; if (cur > 1) h += link(cur - 1, '&lsaquo;');
  for (let i = Math.max(1, cur - 2); i <= Math.min(last, cur + 2); i++) h += link(i, i, i === cur ? 'on' : '');
  if (cur < last) h += link(cur + 1, '&rsaquo;');
  return `<nav class="pager">${h}</nav>`;
};
App.filterBar = (fs, q) => `<form class="filters" data-form="filter">${fs.map(f => f.options
  ? `<div class="field"><label>${f.label}</label><select name="${f.name}">${App.opts([['', 'Semua'], ...f.options], q[f.name])}</select></div>`
  : `<div class="field"><label>${f.label}</label><input type="${f.type || 'search'}" name="${f.name}" value="${esc(q[f.name] || '')}" placeholder="${esc(f.ph || '')}"></div>`).join('')}
  <button class="btn outline">Terapkan</button><a class="btn ghost" href="#${App.current.path}">Atur ulang</a></form>`;

App.tablePage = cfg => async (p, q, v) => {
  const res = await cfg.load(q);
  const rows = res.data || [];
  v.innerHTML = `<div class="pagehead"><div><h1>${esc(cfg.title)}</h1>${cfg.sub ? `<p class="muted">${cfg.sub}</p>` : ''}</div>${cfg.head || ''}</div>
    ${cfg.top ? cfg.top(res) : ''}
    ${cfg.filters ? App.filterBar(cfg.filters, q) : ''}
    <div class="card flush">${rows.length
      ? `<div class="tablewrap"><table><thead><tr>${cfg.cols.map(c => `<th class="${c.cls || ''}">${c.h}</th>`).join('')}</tr></thead><tbody>${rows.map(r => `<tr>${cfg.cols.map(c => `<td class="${c.cls || ''}">${c.c(r)}</td>`).join('')}</tr>`).join('')}</tbody></table></div>`
      : `<div class="empty"><strong>${esc(cfg.empty || 'Belum ada data')}</strong>${esc(cfg.emptySub || '')}</div>`}</div>
    ${App.pager(res)}`;
};

/* ---------- komponen: pemilih foto/berkas (seret & lepas + pratinjau) ---------- */
App.picker = (root, { max = 5, accept = 'image/jpeg,image/png,image/webp', maxMB = 4, label = 'Pilih foto', hint = '', primaryTag = false } = {}) => {
  const files = [];
  root.innerHTML = `<label class="dropzone"><input type="file" multiple accept="${accept}" hidden><strong>${esc(label)}</strong> atau seret ke sini<small>${esc(hint)}</small></label><div class="thumbs"></div>`;
  const input = $('input', root), box = $('.thumbs', root), dz = $('.dropzone', root);
  if (max === 1) input.multiple = false;
  const okType = f => accept.split(',').some(a => a.endsWith('/*') ? f.type.startsWith(a.slice(0, -1)) : f.type === a.trim());
  const draw = () => {
    box.innerHTML = files.map((f, i) => {
      const u = URL.createObjectURL(f);
      return `<div class="thumb">${f.type.startsWith('video/') ? `<video src="${u}" muted></video>` : `<img src="${u}" alt="">`}<button type="button" class="rm" data-i="${i}" aria-label="Hapus">&times;</button>${primaryTag && i === 0 ? '<span class="tag">Foto utama</span>' : ''}</div>`;
    }).join('');
  };
  const add = list => {
    for (const f of list) {
      if (!okType(f)) { App.toast(`"${f.name}" bukan format yang diizinkan.`, 'err'); continue; }
      if (f.size > maxMB * 1048576) { App.toast(`"${f.name}" lebih dari ${maxMB} MB.`, 'err'); continue; }
      if (max === 1) files.length = 0;
      if (files.length >= max) { App.toast(`Maksimal ${max} berkas.`, 'err'); break; }
      files.push(f);
    }
    draw();
  };
  input.addEventListener('change', () => { add(Array.from(input.files)); input.value = ''; });
  ['dragenter', 'dragover'].forEach(ev => dz.addEventListener(ev, e => { e.preventDefault(); dz.classList.add('over'); }));
  ['dragleave', 'drop'].forEach(ev => dz.addEventListener(ev, e => { e.preventDefault(); dz.classList.remove('over'); }));
  dz.addEventListener('drop', e => add(Array.from(e.dataTransfer.files)));
  box.addEventListener('click', e => { const b = e.target.closest('.rm'); if (b) { files.splice(+b.dataset.i, 1); draw(); } });
  const api_ = { files: () => files.slice(), count: () => files.length, clear: () => { files.length = 0; draw(); } };
  root._picker = api_;
  return api_;
};

/* ---------- notifikasi (dipakai semua role) ---------- */
App.notifLink = n => {
  const r = Auth.role, e = n.event || '', d = n.data || {};
  if (r === 'admin') {
    if (e.startsWith('verification')) return '/admin/verifikasi';
    if (e.startsWith('refund')) return d.refund_id ? '/admin/refund/' + d.refund_id : '/admin/refund';
    if (e.startsWith('report')) return '/admin/laporan';
    return '/admin';
  }
  if (r === 'seller') {
    if (e.startsWith('order')) return d.transaction_id ? '/penjual/pesanan/' + d.transaction_id : '/penjual/pesanan';
    if (e.startsWith('refund')) return d.refund_id ? '/penjual/refund/' + d.refund_id : '/penjual/refund';
    if (e.startsWith('verification')) return '/penjual/verifikasi';
    if (e.startsWith('payout')) return '/penjual/dana';
    if (e.startsWith('product')) return '/penjual/produk';
    return '/penjual';
  }
  if (e.startsWith('order')) return d.transaction_id ? '/pesanan/' + d.transaction_id : '/pesanan';
  if (e.startsWith('refund')) return d.refund_id ? '/refund/' + d.refund_id : '/refund';
  return '/notifikasi';
};
App.notificationsPage = async (p, q, v) => {
  const res = await api('GET', '/notifications', { query: { page: q.page, unread: q.unread } });
  const rows = res.data || [];
  v.innerHTML = `<div class="pagehead"><h1>Notifikasi</h1><div class="actions">
      <a class="btn outline sm" href="#${App.current.path}${q.unread ? '' : '?unread=1'}">${q.unread ? 'Tampilkan semua' : 'Hanya belum dibaca'}</a>
      <button class="btn outline sm" data-act="notif.readall">Tandai semua dibaca</button></div></div>
    <div class="card flush">${rows.length ? rows.map(n => `<a class="notif ${n.read_at ? '' : 'unread'}" href="#${App.notifLink(n)}" data-act="notif.open" data-id="${n.id}"><b>${esc(n.title)}</b>${esc(n.message)}<small>${dt(n.created_at)}</small></a>`).join('')
      : '<div class="empty"><strong>Belum ada notifikasi</strong></div>'}</div>${App.pager(res)}`;
};
App.actions['notif.open'] = async el => { try { await api('POST', `/notifications/${el.dataset.id}/read`); } catch (e) { /* abaikan */ } location.hash = el.getAttribute('href'); };
App.actions['notif.readall'] = async () => { await api('POST', '/notifications/read-all'); App.toast('Semua notifikasi ditandai dibaca.', 'ok'); navigate(); };