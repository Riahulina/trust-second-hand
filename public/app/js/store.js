'use strict';
/* ============================================================
   Etalase publik + halaman pembeli
   ============================================================ */
(function () {
  const { esc, rupiah, dt, dd, img, badge, cond, stars, kv, opts, vals, toast, modal, Auth, $, $$ } = App;
  const R = (p, h, o) => App.route(p, h, o);
  const BUYER = { role: ['buyer'] };

  /* ---------- komponen kecil ---------- */
  const pcard = p => `<a class="pcard" href="#/produk/${esc(p.slug)}">
    <div class="ph"><img src="${img(p.thumbnail)}" alt="${esc(p.name)}" loading="lazy"></div>
    <div class="pb"><div class="pn">${esc(p.name)}</div><div class="pp">${rupiah(p.price)}</div><div>${cond(p.item_condition)}</div>
    <div class="pm">${esc(p.seller ? p.seller.store_name : '')}${p.seller && p.seller.city ? ' · ' + esc(p.seller.city) : ''}</div></div></a>`;
  const empty = (t, s = '', extra = '') => `<div class="card empty"><strong>${esc(t)}</strong>${esc(s)}${extra}</div>`;
  const needBuyer = () => {
    if (!Auth.token) { location.hash = '#/masuk?next=' + encodeURIComponent(App.current.path); return false; }
    if (Auth.role !== 'buyer') { toast('Masuk dengan akun pembeli untuk berbelanja.', 'err'); return false; }
    return true;
  };

  // bukti foto/video yang butuh token; dipakai juga oleh panel penjual & admin
  App.evidenceHtml = list => (list && list.length)
    ? `<div class="thumbs">${list.map(e => `<div class="thumb">${e.type === 'video'
      ? `<video controls preload="metadata" data-auth-src="${esc(e.url)}"></video>`
      : `<img data-auth-src="${esc(e.url)}" data-act="zoom" style="cursor:zoom-in" alt="Bukti">`}</div>`).join('')}</div>`
    : '<p class="muted">Tidak ada bukti.</p>';
  App.logsHtml = logs => (logs && logs.length)
    ? `<ul class="timeline">${logs.map(l => `<li><b>${esc(l.actor || 'Sistem')}</b> · ${esc(l.action.replace(/_/g, ' '))}${l.note ? `<br><span class="muted">${esc(l.note)}</span>` : ''}<br><small>${dt(l.at)}</small></li>`).join('')}</ul>` : '';

  /* ---------- beranda ---------- */
  R('/', async (p, q, v) => {
    const [cats, prods] = await Promise.all([App.cats ? { data: App.cats } : App.get('/categories'), App.get('/products', { query: { per_page: 12 } })]);
    App.cats = cats.data;
    v.innerHTML = `
      <section class="hero"><div>
        <h1>Barang bekas berkualitas, kondisinya dijelaskan apa adanya.</h1>
        <p class="muted">Identitas setiap penjual diperiksa admin. Cacat dan kekurangan barang wajib ditulis, dan kamu bisa mengajukan refund kalau barang yang datang tidak sesuai.</p>
        <div class="row mt"><a class="btn" href="#/produk">Lihat semua barang</a><a class="btn outline" href="#/daftar?role=seller">Mulai berjualan</a></div>
      </div>
      <ul><li><b>Penjual terverifikasi</b>KTP diperiksa admin sebelum toko boleh berjualan.</li>
      <li><b>Kekurangan ditulis jujur</b>Barang berkondisi cukup wajib menjelaskan cacatnya.</li>
      <li><b>Ada jalur refund</b>Ajukan dengan bukti foto atau video setelah barang diterima.</li></ul></section>
      <div class="sechead"><h2>Kategori</h2></div>
      <div class="chips">${cats.data.map(c => `<a class="chip" href="#/produk?category=${esc(c.slug)}">${esc(c.name)}</a>`).join('')}</div>
      <div class="sechead"><h2>Barang terbaru</h2><a href="#/produk">Lihat semua</a></div>
      ${prods.data.length ? `<div class="grid">${prods.data.map(pcard).join('')}</div>` : empty('Belum ada barang dijual', 'Jadilah penjual pertama di sini.', '<div class="mt-s"><a class="btn" href="#/daftar?role=seller">Buka toko</a></div>')}`;
  });

  /* ---------- daftar produk ---------- */
  R('/produk', async (p, q, v) => {
    const [cats, res] = await Promise.all([App.cats ? { data: App.cats } : App.get('/categories'),
      App.get('/products', { query: { q: q.q, category: q.category, condition: q.condition, min_price: q.min_price, max_price: q.max_price, sort: q.sort, seller: q.seller, page: q.page, per_page: 15 } })]);
    App.cats = cats.data;
    const mk = over => { const o = { ...q, ...over }; delete o.page; Object.keys(o).forEach(k => { if (o[k] === '' || o[k] == null) delete o[k]; }); const s = new URLSearchParams(o).toString(); return '#/produk' + (s ? '?' + s : ''); };
    const tree = cats.data.map(c => `<li><a class="${q.category === c.slug ? 'on' : ''}" href="${mk({ category: c.slug })}">${esc(c.name)}</a>${(c.children || []).length ? `<ul>${c.children.map(k => `<li><a class="${q.category === k.slug ? 'on' : ''}" href="${mk({ category: k.slug })}">${esc(k.name)}</a></li>`).join('')}</ul>` : ''}</li>`).join('');
    v.innerHTML = `<div class="cols">
      <aside class="card filter">
        <h4>Kategori</h4><ul><li><a class="${q.category ? '' : 'on'}" href="${mk({ category: '' })}">Semua kategori</a></li>${tree}</ul>
        <form data-form="filter"><input type="hidden" name="q" value="${esc(q.q || '')}"><input type="hidden" name="category" value="${esc(q.category || '')}"><input type="hidden" name="seller" value="${esc(q.seller || '')}">
          <h4>Kondisi</h4><select name="condition">${opts([['', 'Semua'], ...Object.entries(App.CONDITION)], q.condition)}</select>
          <h4>Harga</h4><div class="two"><input type="number" name="min_price" min="0" placeholder="Min" value="${esc(q.min_price || '')}"><input type="number" name="max_price" min="0" placeholder="Maks" value="${esc(q.max_price || '')}"></div>
          <h4>Urutkan</h4><select name="sort">${opts([['', 'Terbaru'], ['price_asc', 'Harga terendah'], ['price_desc', 'Harga tertinggi']], q.sort)}</select>
          <button class="btn block mt-s">Terapkan</button></form>
      </aside>
      <section><div class="row between mb"><h2 style="margin:0">${q.q ? `Hasil untuk "${esc(q.q)}"` : 'Semua barang'}</h2><span class="muted">${(res.meta || {}).total ?? res.data.length} barang</span></div>
      ${res.data.length ? `<div class="grid">${res.data.map(pcard).join('')}</div>${App.pager(res)}` : empty('Barang tidak ditemukan', 'Coba kata kunci lain atau longgarkan filter.')}</section></div>`;
  });

  /* ---------- detail produk ---------- */
  R('/produk/:slug', async (P, q, v) => {
    const p = (await App.get('/products/' + encodeURIComponent(P.slug))).data;
    const imgs = p.images && p.images.length ? p.images : [{ url: null, is_primary: true }];
    const defect = p.defect_notes ? `<div class="defect"><b>Kekurangan / kerusakan barang</b>${esc(p.defect_notes).replace(/\n/g, '<br>')}</div>` : '';
    const conds = (p.conditions || []).length ? `<table><thead><tr><th>Bagian</th><th>Keterangan</th><th>Tingkat</th></tr></thead><tbody>${p.conditions.map(c => `<tr><td>${esc(c.aspect)}</td><td>${esc(c.description)}</td><td>${{ minor: 'Ringan', moderate: 'Sedang', major: 'Berat' }[c.severity] || ''}</td></tr>`).join('')}</tbody></table>` : '';
    v.innerHTML = `<div class="crumbs"><a href="#/">Beranda</a> / <a href="#/produk?category=${esc(p.category.slug)}">${esc(p.category.name)}</a> / ${esc(p.name)}</div>
      <div class="pd">
        <div class="gallery"><div class="main"><img id="gmain" src="${img(imgs[0].url)}" alt="${esc(p.name)}"></div>
          ${imgs.length > 1 ? `<div class="strip">${imgs.map((i, n) => `<button type="button" class="${n === 0 ? 'on' : ''}" data-act="gallery.pick" data-src="${esc(img(i.url))}"><img src="${img(i.url)}" alt=""></button>`).join('')}</div>` : ''}</div>
        <div>
          <h1>${esc(p.name)}</h1>
          <div class="price">${rupiah(p.price)}</div>
          <div class="row mt-s">${cond(p.item_condition)}<span class="muted">Stok ${p.stock}</span><span class="muted">Berat ${(p.weight_gram / 1000).toLocaleString('id-ID')} kg</span></div>
          <a class="sellerbox" href="#/toko/${esc(p.seller.store_slug)}"><b>${esc(p.seller.store_name)}</b><br>${stars(p.seller.rating_average)} <small>${p.seller.rating_count ? Number(p.seller.rating_average).toFixed(1) + ' (' + p.seller.rating_count + ' ulasan)' : 'Belum ada ulasan'}</small>${p.seller.city ? `<br><small>${esc(p.seller.city)}</small>` : ''}</a>
          <div class="row">
            <div class="qty"><button type="button" data-act="qty.step" data-d="-1">&minus;</button><input id="qty" type="number" value="1" min="1" max="${p.stock}"><button type="button" data-act="qty.step" data-d="1">+</button></div>
            <button class="btn outline" data-act="cart.add" data-id="${p.id}">Tambah ke keranjang</button>
            <button class="btn" data-act="cart.add" data-id="${p.id}" data-buy="1">Beli sekarang</button>
          </div>
          <p class="mt"><a href="#" data-act="report.open" data-product="${p.id}">Laporkan produk ini</a></p>
        </div>
      </div>
      <div class="card mt"><h3>Deskripsi</h3><p>${esc(p.description).replace(/\n/g, '<br>')}</p>${defect}${conds ? `<h3 class="mt">Rincian kondisi</h3><div class="tablewrap">${conds}</div>` : ''}</div>`;
  });
  App.actions['gallery.pick'] = el => { $('#gmain').src = el.dataset.src; $$('.gallery .strip button').forEach(b => b.classList.toggle('on', b === el)); };
  App.actions['qty.step'] = el => { const i = $('#qty'); const n = Math.min(+i.max || 99, Math.max(1, (+i.value || 1) + +el.dataset.d)); i.value = n; };
  App.actions['cart.add'] = async el => {
    if (!needBuyer()) return;
    const qty = parseInt(($('#qty') || {}).value || '1', 10) || 1;
    await App.post('/buyer/cart/items', { body: { product_id: +el.dataset.id, quantity: qty } });
    App.updateCounts();
    if (el.dataset.buy) location.hash = '#/keranjang'; else toast('Ditambahkan ke keranjang.', 'ok');
  };
  App.actions['report.open'] = el => {
    if (!Auth.token) { location.hash = '#/masuk?next=' + encodeURIComponent(App.current.path); return; }
    if (!['buyer', 'seller'].includes(Auth.role)) { toast('Akun ini tidak bisa membuat laporan.', 'err'); return; }
    modal('Laporkan produk', `<form data-form="report"><input type="hidden" name="product_id" value="${esc(el.dataset.product)}">
      <div class="field"><label>Alasan</label><select name="reason">${opts(Object.entries(App.REPORT_REASON))}</select></div>
      <div class="field"><label>Penjelasan</label><textarea name="description" required minlength="10" placeholder="Ceritakan apa yang tidak wajar dari produk ini"></textarea></div>
      <div class="form-error"></div><div class="modal-foot"><button type="button" class="btn outline" data-close>Batal</button><button class="btn">Kirim laporan</button></div></form>`);
  };
  App.forms.report = async f => {
    const d = vals(f); await App.post('/reports', { body: { product_id: +d.product_id, reason: d.reason, description: d.description } });
    App.closeModal(f); toast('Laporan terkirim. Admin akan memeriksanya.', 'ok');
  };

  /* ---------- halaman toko ---------- */
  R('/toko/:slug', async (P, q, v) => {
    const [s, prods, rev] = await Promise.all([App.get('/stores/' + P.slug), App.get('/products', { query: { seller: P.slug, per_page: 12, page: q.page } }), App.get('/stores/' + P.slug + '/reviews')]);
    const st = s.store;
    v.innerHTML = `<div class="card"><div class="row between"><div><h1>${esc(st.name)}</h1>${st.city ? `<span class="muted">${esc(st.city)} · </span>` : ''}<span class="muted">Bergabung ${dd(st.joined_at)}</span>
      ${st.description ? `<p class="mt-s">${esc(st.description)}</p>` : ''}</div>
      <div class="right">${stars(st.rating_average)}<br><b>${st.rating_count ? Number(st.rating_average).toFixed(1) : '-'}</b> <small>(${st.rating_count} ulasan)</small><br><small>${st.products_count} barang dijual</small></div></div></div>
      <div class="sechead"><h2>Barang dari toko ini</h2></div>
      ${prods.data.length ? `<div class="grid">${prods.data.map(pcard).join('')}</div>${App.pager(prods)}` : empty('Belum ada barang dijual')}
      <div class="sechead"><h2>Ulasan pembeli</h2></div>
      <div class="card flush">${rev.data.length ? rev.data.map(r => `<div class="notif">${stars(r.rating)} <b style="display:inline">${esc(r.buyer_name)}</b><br>${r.comment ? esc(r.comment) : '<span class="muted">Tanpa komentar</span>'}<small>${dd(r.created_at)}</small></div>`).join('') : '<div class="empty">Belum ada ulasan.</div>'}</div>`;
  });

  /* ---------- masuk & daftar ---------- */
  R('/masuk', async (p, q, v) => {
    v.innerHTML = `<div class="authbox"><div class="card"><h1>Masuk</h1><p class="muted">Belum punya akun? <a href="#/daftar">Daftar sekarang</a></p>
      <form data-form="login"><div class="field"><label>Email</label><input type="email" name="email" required autocomplete="email"></div>
      <div class="field"><label>Kata sandi</label><input type="password" name="password" required autocomplete="current-password"></div>
      <div class="form-error"></div><button class="btn block">Masuk</button></form></div></div>`;
  });
  App.forms.login = async f => {
    const d = vals(f);
    const r = await App.post('/auth/login', { body: { email: d.email, password: d.password } });
    App.Auth.set(r.user, r.token); App.layout = null;
    const next = App.current.q.next;
    location.hash = '#' + (next && next !== '/masuk' ? next : App.homeFor(r.user.role));
    toast('Selamat datang, ' + r.user.name.split(' ')[0] + '.', 'ok');
  };
  R('/daftar', async (p, q, v) => {
    const seller = q.role === 'seller';
    v.innerHTML = `<div class="authbox"><div class="card"><h1>Buat akun</h1><p class="muted">Sudah punya akun? <a href="#/masuk">Masuk</a></p>
      <form data-form="register">
        <div class="tabs"><label><input type="radio" name="role" value="buyer" ${seller ? '' : 'checked'}>Pembeli</label><label><input type="radio" name="role" value="seller" ${seller ? 'checked' : ''}>Penjual</label></div>
        <div class="field"><label>Nama lengkap</label><input type="text" name="name" required></div>
        <div class="field"><label>Email</label><input type="email" name="email" required></div>
        <div class="field"><label>Nomor HP</label><input type="tel" name="phone" placeholder="08xxxxxxxxxx"></div>
        <div id="sellerfields" style="display:${seller ? 'block' : 'none'}"><div class="field"><label>Nama toko</label><input type="text" name="store_name"></div><div class="field"><label>Kota</label><input type="text" name="city"></div>
          <p class="alert info">Setelah mendaftar, toko baru bisa berjualan setelah identitas (KTP) diverifikasi admin.</p></div>
        <div class="two"><div class="field"><label>Kata sandi</label><input type="password" name="password" required minlength="8"></div><div class="field"><label>Ulangi</label><input type="password" name="password_confirmation" required></div></div>
        <p class="hint muted">Minimal 8 karakter, mengandung huruf dan angka.</p>
        <div class="form-error"></div><button class="btn block">Daftar</button></form></div></div>`;
    $$('input[name=role]', v).forEach(r => r.addEventListener('change', () => { $('#sellerfields').style.display = r.value === 'seller' && r.checked ? 'block' : 'none'; }));
  });
  App.forms.register = async f => {
    const d = vals(f);
    if (d.role === 'seller' && !(d.store_name || '').trim()) throw new Error('Nama toko wajib diisi untuk penjual.');
    const body = { name: d.name, email: d.email, phone: d.phone || null, password: d.password, password_confirmation: d.password_confirmation, role: d.role };
    if (d.role === 'seller') { body.store_name = d.store_name; body.city = d.city || null; }
    const r = await App.post('/auth/register', { body });
    App.Auth.set(r.user, r.token); App.layout = null;
    toast('Akun berhasil dibuat.', 'ok');
    location.hash = d.role === 'seller' ? '#/penjual/verifikasi' : '#/';
  };

  /* ---------- keranjang ---------- */
  R('/keranjang', async (p, q, v) => {
    const c = (await App.get('/buyer/cart')).cart;
    if (!c.groups.length) { v.innerHTML = empty('Keranjang masih kosong', 'Cari barang yang kamu suka dulu.', '<div class="mt-s"><a class="btn" href="#/produk">Mulai belanja</a></div>'); return; }
    v.innerHTML = `<div class="pagehead"><h1>Keranjang</h1><button class="btn ghost sm" data-act="cart.clear">Kosongkan</button></div>
      ${c.groups.map(g => `<div class="card flush mb"><div class="cardhead"><h3>${esc(g.seller.store_name)}</h3></div>
        ${g.items.map(i => `<div class="itemrow ${i.available ? '' : 'off'}">
          <input type="checkbox" class="sel" data-id="${i.id}" data-sub="${i.subtotal}" ${i.available ? 'checked' : 'disabled'} aria-label="Pilih">
          <div class="pic"><img src="${img(i.thumbnail)}" alt=""></div>
          <div>${i.slug ? `<a href="#/produk/${esc(i.slug)}">${esc(i.name)}</a>` : '<b>Produk tidak tersedia</b>'}<br><span class="muted">${rupiah(i.price)}</span>${i.issue ? `<br><small style="color:var(--danger)">${esc(i.issue)}</small>` : ''}</div>
          <div class="row"><div class="qty"><button type="button" data-act="cart.qty" data-id="${i.id}" data-q="${i.quantity}" data-d="-1">&minus;</button><input type="number" value="${i.quantity}" readonly><button type="button" data-act="cart.qty" data-id="${i.id}" data-q="${i.quantity}" data-d="1">+</button></div>
          <b class="nowrap">${rupiah(i.subtotal)}</b><button class="btn ghost sm" data-act="cart.del" data-id="${i.id}" aria-label="Hapus">Hapus</button></div></div>`).join('')}</div>`).join('')}
      <div class="stickybar"><div><span class="muted">Total terpilih</span><br><b id="seltotal" style="font-size:1.2rem">${rupiah(c.total_available)}</b></div><button class="btn" data-act="cart.checkout">Lanjut ke checkout</button></div>`;
    const upd = () => { const s = $$('.sel:checked', v); $('#seltotal').textContent = rupiah(s.reduce((a, e) => a + +e.dataset.sub, 0)); };
    $$('.sel', v).forEach(e => e.addEventListener('change', upd));
  }, BUYER);
  App.actions['cart.qty'] = async el => {
    const n = +el.dataset.q + +el.dataset.d; if (n < 1) return;
    await App.patch('/buyer/cart/items/' + el.dataset.id, { body: { quantity: n } }); App.navigate();
  };
  App.actions['cart.del'] = async el => { await App.delete('/buyer/cart/items/' + el.dataset.id); App.navigate(); };
  App.actions['cart.clear'] = async () => { if (await App.confirm('Kosongkan seluruh keranjang?', { danger: true })) { await App.delete('/buyer/cart'); App.navigate(); } };
  App.actions['cart.checkout'] = () => {
    const ids = $$('.sel:checked').map(e => +e.dataset.id);
    if (!ids.length) { toast('Pilih minimal satu barang.', 'err'); return; }
    sessionStorage.setItem('ts_ids', JSON.stringify(ids)); location.hash = '#/checkout';
  };

  /* ---------- alamat ---------- */
  const addrForm = a => `<form data-form="address" data-id="${a ? a.id : ''}">
    <div class="two"><div class="field"><label>Label</label><input type="text" name="label" required placeholder="Rumah / Kantor" value="${esc(a ? a.label : '')}"></div>
    <div class="field"><label>Nama penerima</label><input type="text" name="recipient_name" required value="${esc(a ? a.recipient_name : (Auth.user || {}).name || '')}"></div></div>
    <div class="two"><div class="field"><label>Nomor HP</label><input type="tel" name="phone" required value="${esc(a ? a.phone : (Auth.user || {}).phone || '')}"></div>
    <div class="field"><label>Kode pos</label><input type="text" name="postal_code" required maxlength="5" pattern="[0-9]{5}" value="${esc(a ? a.postal_code : '')}"></div></div>
    <div class="three"><div class="field"><label>Provinsi</label><input type="text" name="province" required value="${esc(a ? a.province : '')}"></div>
    <div class="field"><label>Kota/Kab.</label><input type="text" name="city" required value="${esc(a ? a.city : '')}"></div>
    <div class="field"><label>Kecamatan</label><input type="text" name="district" required value="${esc(a ? a.district : '')}"></div></div>
    <div class="field"><label>Alamat lengkap</label><textarea name="full_address" required minlength="10" placeholder="Nama jalan, nomor rumah, RT/RW, patokan">${esc(a ? a.full_address : '')}</textarea></div>
    <label><input type="checkbox" name="is_default" ${a && a.is_default ? 'checked' : ''}> Jadikan alamat utama</label>
    <div class="form-error mt-s"></div><div class="modal-foot"><button type="button" class="btn outline" data-close>Batal</button><button class="btn">Simpan alamat</button></div></form>`;
  let addrCache = {};
  App.actions['addr.open'] = el => {
    const a = el.dataset.id ? addrCache[el.dataset.id] : null;
    modal(a ? 'Ubah alamat' : 'Tambah alamat', addrForm(a), { wide: true });
  };
  App.forms.address = async f => {
    const d = vals(f), id = f.dataset.id;
    const body = { ...d, is_default: !!d.is_default };
    if (id) await App.put('/buyer/addresses/' + id, { body }); else await App.post('/buyer/addresses', { body });
    App.closeModal(f); toast('Alamat disimpan.', 'ok'); App.navigate();
  };
  App.actions['addr.default'] = async el => { await App.post(`/buyer/addresses/${el.dataset.id}/default`); App.navigate(); };
  App.actions['addr.del'] = async el => { if (await App.confirm('Hapus alamat ini?', { danger: true })) { await App.delete('/buyer/addresses/' + el.dataset.id); App.navigate(); } };
  R('/alamat', async (p, q, v) => {
    const list = (await App.get('/buyer/addresses')).addresses; addrCache = Object.fromEntries(list.map(a => [a.id, a]));
    v.innerHTML = `<div class="pagehead"><h1>Alamat pengiriman</h1><button class="btn" data-act="addr.open">Tambah alamat</button></div>
      ${list.length ? list.map(a => `<div class="card mb"><div class="row between"><div><b>${esc(a.label)}</b> ${a.is_default ? '<span class="badge ok">Utama</span>' : ''}<br>${esc(a.recipient_name)} · ${esc(a.phone)}<br><span class="muted">${esc(a.full_address)}, ${esc(a.district)}, ${esc(a.city)}, ${esc(a.province)} ${esc(a.postal_code)}</span></div>
        <div class="actions"><button class="btn outline sm" data-act="addr.open" data-id="${a.id}">Ubah</button>${a.is_default ? '' : `<button class="btn outline sm" data-act="addr.default" data-id="${a.id}">Jadikan utama</button>`}<button class="btn danger outline sm" data-act="addr.del" data-id="${a.id}">Hapus</button></div></div></div>`).join('')
      : empty('Belum ada alamat', 'Tambahkan alamat agar bisa checkout.')}`;
  }, BUYER);

  /* ---------- checkout ---------- */
  R('/checkout', async (p, q, v) => {
    const [ad, cart] = await Promise.all([App.get('/buyer/addresses'), App.get('/buyer/cart')]);
    addrCache = Object.fromEntries(ad.addresses.map(a => [a.id, a]));
    let ids = null; try { ids = JSON.parse(sessionStorage.getItem('ts_ids') || 'null'); } catch (e) { ids = null; }
    const groups = cart.cart.groups.map(g => ({ ...g, items: g.items.filter(i => i.available && (!ids || ids.includes(i.id))) })).filter(g => g.items.length);
    if (!groups.length) { v.innerHTML = empty('Tidak ada barang untuk di-checkout', 'Pilih barang dari keranjang dulu.', '<div class="mt-s"><a class="btn" href="#/keranjang">Ke keranjang</a></div>'); return; }
    const def = ad.addresses.find(a => a.is_default) || ad.addresses[0];
    const total = groups.reduce((s, g) => s + g.items.reduce((a, i) => a + i.subtotal, 0), 0);
    v.innerHTML = `<h1 class="mb">Checkout</h1>
      <form data-form="checkout" class="cols r">
        <div>
          <div class="card"><div class="row between"><h3 style="margin:0">Alamat pengiriman</h3><button type="button" class="btn outline sm" data-act="addr.open">Tambah alamat</button></div><div class="mt-s">
            ${ad.addresses.length ? ad.addresses.map(a => `<label class="radio-card"><input type="radio" name="address_id" value="${a.id}" ${def && def.id === a.id ? 'checked' : ''}><span><b>${esc(a.label)}</b> · ${esc(a.recipient_name)} (${esc(a.phone)})<br><span class="muted">${esc(a.full_address)}, ${esc(a.district)}, ${esc(a.city)} ${esc(a.postal_code)}</span></span></label>`).join('') : '<p class="alert warn">Belum ada alamat. Tambahkan alamat dulu.</p>'}</div></div>
          ${groups.map(g => `<div class="card flush"><div class="cardhead"><h3>Dikirim oleh ${esc(g.seller.store_name)}</h3></div>${g.items.map(i => `<div class="itemrow" style="grid-template-columns:64px 1fr auto"><div class="pic"><img src="${img(i.thumbnail)}" alt=""></div><div>${esc(i.name)}<br><span class="muted">${i.quantity} x ${rupiah(i.price)}</span></div><b>${rupiah(i.subtotal)}</b></div>`).join('')}</div>`).join('')}
        </div>
        <aside><div class="card"><h3>Ringkasan</h3>
          <div class="total"><span>Subtotal barang</span><span>${rupiah(total)}</span></div>
          <div class="total"><span>Ongkos kirim</span><span class="muted">dihitung otomatis</span></div>
          <p class="sidebar-note">Pesanan dibuat per toko. Ongkos kirim (berdasarkan berat) dan total akhir tampil di rincian pesanan, lalu kamu memilih bank untuk Virtual Account.</p>
          <div class="form-error"></div><button class="btn block" ${ad.addresses.length ? '' : 'disabled'}>Buat pesanan</button></div></aside></form>`;
  }, BUYER);
  App.forms.checkout = async f => {
    const d = vals(f); if (!d.address_id) throw new Error('Pilih alamat pengiriman.');
    let ids = null; try { ids = JSON.parse(sessionStorage.getItem('ts_ids') || 'null'); } catch (e) { ids = null; }
    const body = { address_id: +d.address_id }; if (ids && ids.length) body.cart_item_ids = ids;
    const r = await App.post('/buyer/checkout', { body });
    sessionStorage.removeItem('ts_ids'); App.updateCounts();
    toast('Pesanan dibuat. Selesaikan pembayaran sebelum batas waktu.', 'ok');
    location.hash = r.transactions.length === 1 ? '#/pesanan/' + r.transactions[0].id : '#/pesanan?status=pending_payment';
  };

  /* ---------- daftar pesanan ---------- */
  const TXTABS = [['', 'Semua'], ['pending_payment', 'Belum dibayar'], ['paid', 'Dibayar'], ['processing', 'Diproses'], ['shipped', 'Dikirim'], ['delivered', 'Diterima'], ['completed', 'Selesai'], ['refund_requested', 'Refund'], ['cancelled', 'Dibatalkan']];
  R('/pesanan', async (p, q, v) => {
    const res = await App.get('/buyer/transactions', { query: { status: q.status, page: q.page } });
    v.innerHTML = `<h1 class="mb">Pesanan saya</h1><div class="chips mb">${TXTABS.map(([s, l]) => `<a class="chip ${(q.status || '') === s ? 'on' : ''}" href="#/pesanan${s ? '?status=' + s : ''}">${l}</a>`).join('')}</div>
      ${res.data.length ? res.data.map(t => `<a class="ordercard" href="#/pesanan/${t.id}"><div class="row between"><span><b>${esc(t.invoice_number)}</b> <span class="muted">· ${dt(t.ordered_at)}</span></span>${badge('tx', t.status)}</div>
        <div class="mt-s">${esc(t.seller ? t.seller.store_name : '')}</div><div class="muted">${(t.items || []).map(i => esc(i.product_name) + ' x' + i.quantity).join(', ')}</div>
        <div class="row between mt-s"><b>${rupiah(t.total_amount)}</b>${t.status === 'pending_payment' ? '<span class="btn sm">Bayar sekarang</span>' : '<span class="muted">Lihat detail</span>'}</div></a>`).join('') + App.pager(res)
      : empty('Belum ada pesanan', '', '<div class="mt-s"><a class="btn" href="#/produk">Mulai belanja</a></div>')}`;
  }, BUYER);

  /* ---------- detail pesanan ---------- */
  const STEPS = [['paid', 'Dibayar'], ['processing', 'Diproses'], ['shipped', 'Dikirim'], ['delivered', 'Diterima'], ['completed', 'Selesai']];
  const stepsHtml = st => {
    const idx = st === 'refund_requested' ? 3 : STEPS.findIndex(s => s[0] === st);
    if (idx < 0) return '';
    return `<div class="steps">${STEPS.map((s, i) => `<div class="${i <= idx ? 'done' : ''} ${i === idx ? 'now' : ''}">${s[1]}</div>`).join('')}</div>`;
  };
  App.stepsHtml = stepsHtml;
  App.txDetail = (t, role) => `
    <div class="card"><h3>Barang</h3><div class="tablewrap"><table><tbody>${(t.items || []).map(i => `<tr><td>${esc(i.product_name)}</td><td class="right nowrap">${i.quantity} x ${rupiah(i.price)}</td><td class="right nowrap">${rupiah(i.subtotal)}</td></tr>`).join('')}</tbody></table></div>
      <div class="mt-s"><div class="total"><span>Subtotal</span><span>${rupiah(t.subtotal)}</span></div><div class="total"><span>Ongkos kirim</span><span>${rupiah(t.shipping_cost)}</span></div>
      ${+t.admin_fee ? `<div class="total"><span>Biaya layanan</span><span>${rupiah(t.admin_fee)}</span></div>` : ''}<div class="total big"><span>Total</span><span>${rupiah(t.total_amount)}</span></div></div></div>
    <div class="card"><h3>Pengiriman</h3>${App.kv([['Penerima', esc(t.shipping.recipient) + ' (' + esc(t.shipping.phone) + ')'], ['Alamat', esc(t.shipping.address)],
      ['Kurir', t.shipment ? esc(t.shipment.courier) + (t.shipment.service ? ' ' + esc(t.shipment.service) : '') : null],
      ['Nomor resi', t.shipment ? `<b>${esc(t.shipment.tracking_number)}</b> <button class="btn ghost sm" data-act="copy" data-text="${esc(t.shipment.tracking_number)}">Salin</button>` : null],
      ['Status kirim', t.shipment ? badge('ship', t.shipment.status) : null], ['Dikirim', t.shipment ? dt(t.shipment.shipped_at) : null], ['Diterima', t.shipment && t.shipment.delivered_at ? dt(t.shipment.delivered_at) : null]].filter(r => r[1] !== null))}</div>`;

  R('/pesanan/:id', async (P, q, v) => {
    const t = (await App.get('/buyer/transactions/' + P.id)).data;
    let paymentBox = '';
    if (t.status === 'pending_payment') {
      const banks = (await App.get('/buyer/payment-methods')).banks;
      const pay = t.payment && t.payment.status === 'pending' && t.payment.va_number ? t.payment : null;
      paymentBox = `<div class="card"><h3>Pembayaran</h3>
        <p class="alert warn">Bayar sebelum <b>${dt(t.expires_at)}</b>. Pesanan dibatalkan otomatis jika melewati batas waktu.</p>
        ${pay ? `<div class="vabox"><small>Virtual Account ${esc(pay.bank)}</small><div class="row between"><span class="vano">${esc(pay.va_number)}</span><button class="btn outline sm" data-act="copy" data-text="${esc(pay.va_number)}">Salin</button></div>
          <div class="mt-s">Nominal: <b>${rupiah(pay.amount)}</b> (harus tepat)</div></div><p class="muted">Transfer lewat ATM, mobile banking, atau internet banking. Status berubah otomatis setelah pembayaran diterima.</p>` : ''}
        <div class="row"><select id="bank" style="max-width:200px">${banks.map(b => `<option value="${esc(b.code)}" ${pay && pay.bank === b.name ? 'selected' : ''}>${esc(b.name)}</option>`).join('')}</select>
          <button class="btn" data-act="pay.create" data-id="${t.id}">${pay ? 'Ganti bank' : 'Buat Virtual Account'}</button>
          <button class="btn danger outline" data-act="tx.cancel" data-id="${t.id}">Batalkan pesanan</button></div></div>`;
      App.poll(async () => { try { const n = (await App.get('/buyer/transactions/' + P.id)).data; if (n.status !== t.status) App.navigate(); } catch (e) { /* abaikan */ } }, 8000);
    }
    let actions = '';
    if (t.status === 'shipped') actions = `<button class="btn" data-act="tx.receive" data-id="${t.id}">Barang sudah saya terima</button>`;
    if (t.status === 'delivered') actions = `<button class="btn" data-act="tx.complete" data-id="${t.id}">Pesanan selesai, barang sesuai</button><button class="btn danger outline" data-act="refund.open" data-id="${t.id}">Ajukan refund</button>`;
    const refund = (t.refunds || [])[0];
    const note = t.status === 'delivered' && t.refund_deadline ? `<p class="alert info">Kalau barang bermasalah, ajukan refund sebelum <b>${dt(t.refund_deadline)}</b>. Setelah itu transaksi selesai otomatis dan dana diteruskan ke penjual.</p>` : '';
    v.innerHTML = `<div class="crumbs"><a href="#/pesanan">Pesanan saya</a> / ${esc(t.invoice_number)}</div>
      <div class="pagehead"><div><h1>${esc(t.invoice_number)}</h1><span class="muted">Dipesan ${dt(t.ordered_at)} · ${esc(t.seller ? t.seller.store_name : '')}</span></div>${badge('tx', t.status)}</div>
      ${stepsHtml(t.status)}${note}
      ${t.status === 'cancelled' ? '<p class="alert danger">Pesanan ini dibatalkan.</p>' : ''}${t.status === 'refunded' ? '<p class="alert info">Dana pesanan ini sudah dikembalikan.</p>' : ''}
      ${refund ? `<p class="alert warn">Refund: ${badge('refund', refund.status)} <a href="#/refund/${refund.id}">Lihat pengajuan</a></p>` : ''}
      ${paymentBox}${App.txDetail(t, 'buyer')}
      ${t.status === 'completed' ? `<div class="card"><h3>Ulasan</h3>${t.review ? `${stars(t.review.rating)}<p>${esc(t.review.comment || '')}</p>` : `<button class="btn" data-act="review.open" data-id="${t.id}">Beri ulasan</button>`}</div>` : ''}
      ${actions ? `<div class="stickybar"><span class="muted">Tindakan</span><div class="actions">${actions}</div></div>` : ''}`;
  }, BUYER);
  App.actions['pay.create'] = async el => {
    const r = await App.post(`/buyer/transactions/${el.dataset.id}/pay`, { body: { bank: $('#bank').value } });
    toast(r.message, 'ok'); App.navigate();
  };
  App.actions['tx.cancel'] = async el => { if (await App.confirm('Batalkan pesanan ini?', { danger: true, ok: 'Ya, batalkan' })) { await App.post(`/buyer/transactions/${el.dataset.id}/cancel`); toast('Pesanan dibatalkan.', 'ok'); App.navigate(); } };
  App.actions['tx.receive'] = async el => { if (await App.confirm('Konfirmasi bahwa barang sudah kamu terima?')) { const r = await App.post(`/buyer/transactions/${el.dataset.id}/receive`); toast(r.message, 'ok'); App.navigate(); } };
  App.actions['tx.complete'] = async el => { if (await App.confirm('Selesaikan pesanan? Dana diteruskan ke penjual dan kamu tidak bisa mengajukan refund lagi.')) { await App.post(`/buyer/transactions/${el.dataset.id}/complete`); toast('Pesanan selesai.', 'ok'); App.navigate(); } };

  App.actions['review.open'] = el => modal('Beri ulasan', `<form data-form="review" data-id="${el.dataset.id}">
    <div class="field"><label>Rating</label><select name="rating">${opts([[5, '5 - Sangat puas'], [4, '4 - Puas'], [3, '3 - Cukup'], [2, '2 - Kurang'], [1, '1 - Buruk']], 5)}</select></div>
    <div class="field"><label>Komentar</label><textarea name="comment" maxlength="1000" placeholder="Bagaimana kondisi barang dan pelayanan penjual?"></textarea></div>
    <div class="form-error"></div><div class="modal-foot"><button type="button" class="btn outline" data-close>Batal</button><button class="btn">Kirim ulasan</button></div></form>`);
  App.forms.review = async f => {
    const d = vals(f); await App.post(`/buyer/transactions/${f.dataset.id}/review`, { body: { rating: +d.rating, comment: d.comment || null } });
    App.closeModal(f); toast('Terima kasih atas ulasanmu.', 'ok'); App.navigate();
  };

  App.actions['refund.open'] = el => {
    const w = modal('Ajukan refund', `<form data-form="refund" data-id="${el.dataset.id}">
      <div class="field"><label>Alasan</label><select name="reason_type">${opts(Object.entries(App.REFUND_REASON))}</select></div>
      <div class="field"><label>Jelaskan masalahnya</label><textarea name="description" required minlength="20" placeholder="Minimal 20 karakter. Apa yang tidak sesuai dengan deskripsi?"></textarea></div>
      <div class="field"><label>Bukti foto / video</label><div data-picker></div><div class="hint">Maksimal 6 berkas. Foto JPG/PNG/WEBP atau video MP4/MOV, tiap berkas maks. 20 MB.</div></div>
      <h4>Rekening tujuan pengembalian dana</h4><p class="muted">Pembayaran Virtual Account tidak bisa dikembalikan ke sumbernya, jadi dana ditransfer admin ke rekeningmu.</p>
      <div class="two"><div class="field"><label>Nama bank</label><input type="text" name="refund_bank_name" required placeholder="BCA / BNI / Mandiri"></div><div class="field"><label>Nomor rekening</label><input type="text" name="refund_account_number" required pattern="[0-9]{6,20}"></div></div>
      <div class="field"><label>Nama pemilik rekening</label><input type="text" name="refund_account_holder" required></div>
      <div class="form-error"></div><div class="modal-foot"><button type="button" class="btn outline" data-close>Batal</button><button class="btn danger">Kirim pengajuan</button></div></form>`, { wide: true });
    App.picker($('[data-picker]', w), { max: 6, accept: 'image/jpeg,image/png,image/webp,video/mp4,video/quicktime', maxMB: 20, label: 'Pilih foto atau video', hint: 'Tunjukkan bagian yang bermasalah dengan jelas' });
  };
  App.forms.refund = async f => {
    const pk = $('[data-picker]', f)._picker; if (!pk.count()) throw new Error('Unggah minimal 1 foto atau video bukti.');
    const fd = new FormData(); const d = vals(f);
    ['reason_type', 'description', 'refund_bank_name', 'refund_account_number', 'refund_account_holder'].forEach(k => fd.append(k, d[k]));
    pk.files().forEach(file => fd.append('evidence[]', file));
    const r = await App.post(`/buyer/transactions/${f.dataset.id}/refund`, { form: fd });
    App.closeModal(f); toast(r.message, 'ok'); location.hash = '#/refund/' + r.refund.id;
  };

  /* ---------- refund pembeli ---------- */
  R('/refund', async (p, q, v) => {
    const res = await App.get('/buyer/refunds', { query: { page: q.page } });
    v.innerHTML = `<h1 class="mb">Refund saya</h1>${res.data.length ? res.data.map(r => `<a class="ordercard" href="#/refund/${r.id}"><div class="row between"><b>${esc(r.transaction ? r.transaction.invoice_number : '#' + r.id)}</b>${badge('refund', r.status)}</div>
      <div class="muted mt-s">${esc(App.REFUND_REASON[r.reason_type] || r.reason_type)} · diajukan ${dt(r.created_at)}</div></a>`).join('') + App.pager(res) : empty('Belum ada pengajuan refund')}`;
  }, BUYER);
  R('/refund/:id', async (P, q, v) => {
    const r = (await App.get('/buyer/refunds/' + P.id)).data;
    v.innerHTML = `<div class="crumbs"><a href="#/refund">Refund saya</a> / #${r.id}</div>
      <div class="pagehead"><div><h1>Refund ${esc(r.transaction.invoice_number)}</h1><a href="#/pesanan/${r.transaction.id}">Lihat pesanan</a></div>${badge('refund', r.status)}</div>
      <div class="card">${App.kv([['Alasan', esc(App.REFUND_REASON[r.reason_type] || r.reason_type)], ['Penjelasan', esc(r.description)], ['Diajukan', dt(r.created_at)],
        ['Rekening tujuan', r.destination ? esc(r.destination.bank_name) + ' ' + esc(r.destination.account_number) + ' a.n. ' + esc(r.destination.account_holder) : null],
        ['Nominal disetujui', r.refund_amount ? rupiah(r.refund_amount) : null], ['Ref. transfer', r.destination ? r.destination.reference : null]])}</div>
      <div class="card"><h3>Bukti yang kamu unggah</h3>${App.evidenceHtml(r.evidences)}</div>
      ${r.seller_response ? `<div class="card"><h3>Tanggapan penjual</h3><p>${esc(r.seller_response)}</p><small>${dt(r.seller_responded_at)}</small></div>` : '<p class="alert info">Menunggu tanggapan penjual. Jika tidak ditanggapi tepat waktu, kasus otomatis diteruskan ke admin.</p>'}
      ${r.admin_decision_note ? `<div class="card"><h3>Keputusan admin</h3><p>${esc(r.admin_decision_note)}</p></div>` : ''}
      ${r.status === 'approved' ? '<p class="alert ok">Refund disetujui. Admin akan mentransfer dana ke rekening di atas.</p>' : ''}
      <div class="card"><h3>Riwayat</h3>${App.logsHtml(r.logs)}</div>`;
  }, BUYER);

  /* ---------- akun & notifikasi ---------- */
  R('/akun', async (p, q, v) => {
    const d = await App.get('/buyer/dashboard'), u = Auth.user, s = d.transactions_by_status || {};
    v.innerHTML = `<h1 class="mb">Akun saya</h1>
      <div class="stats"><div class="stat hl"><small>Menunggu pembayaran</small><b>${d.awaiting_payment}</b></div><div class="stat"><small>Barang di keranjang</small><b>${d.cart_items}</b></div>
      <div class="stat"><small>Refund berjalan</small><b>${d.open_refunds}</b></div><div class="stat"><small>Total belanja</small><b>${rupiah(d.total_spent)}</b></div></div>
      <div class="cols r"><div class="card"><h3>Ringkasan pesanan</h3>${Object.keys(s).length ? App.kv(Object.entries(s).map(([k, n]) => [App.L.tx[k] ? App.L.tx[k][0] : k, n])) : '<p class="muted">Belum ada pesanan.</p>'}</div>
      <div class="card"><h3>Profil</h3>${App.kv([['Nama', esc(u.name)], ['Email', esc(u.email)], ['HP', esc(u.phone || '-')]])}<div class="mt-s"><a href="#/alamat">Kelola alamat</a></div></div></div>`;
  }, BUYER);
  R('/notifikasi', App.notificationsPage, { role: ['buyer', 'seller', 'admin'] });
})();