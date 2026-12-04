'use strict';
/* ============================================================
   Panel penjual
   ============================================================ */
(function () {
  const { esc, rupiah, dt, dd, img, badge, cond, stars, kv, opts, vals, toast, modal, Auth, $, $$ } = App;
  const SELLER = { role: ['seller'], layout: 'seller' };
  const R = (p, h, o = {}) => App.route(p, h, { ...SELLER, ...o });
  const empty = (t, s = '', extra = '') => `<div class="card empty"><strong>${esc(t)}</strong>${esc(s)}${extra}</div>`;

  App.nav.seller = [
    { sec: 'Toko' }, { href: '/penjual', label: 'Dashboard', exact: true }, { href: '/penjual/verifikasi', label: 'Verifikasi & toko' },
    { sec: 'Berjualan' }, { href: '/penjual/produk', label: 'Produk' }, { href: '/penjual/pesanan', label: 'Pesanan' }, { href: '/penjual/refund', label: 'Refund' },
    { sec: 'Keuangan' }, { href: '/penjual/dana', label: 'Pencairan dana' }, { href: '/penjual/notifikasi', label: 'Notifikasi' },
  ];

  // halaman yang butuh toko aktif: bila ditolak (403) tampilkan arahan, bukan pesan error mentah
  const needActive = fn => async (p, q, v) => {
    try { await fn(p, q, v); }
    catch (e) {
      if (e.status === 403) { v.innerHTML = `<div class="card empty"><strong>Toko belum aktif</strong>${esc(App.errMsg(e))}<div class="mt-s"><a class="btn" href="#/penjual/verifikasi">Buka verifikasi & toko</a></div></div>`; return; }
      throw e;
    }
  };

  /* ---------- dashboard ---------- */
  R('/penjual', async (p, q, v) => {
    const d = await App.get('/seller/dashboard'), st = d.store, po = d.payouts_amount_by_status || {};
    const waiting = (po.pending || 0) + (po.held || 0) + (po.processing || 0);
    let alert = '';
    if (st.verification_status !== 'approved') alert = `<p class="alert warn">Toko belum bisa berjualan. Status verifikasi: ${badge('verif', st.verification_status)} <a href="#/penjual/verifikasi">Selesaikan verifikasi</a></p>`;
    else if (!st.is_active) alert = `<p class="alert info">Verifikasi disetujui, tetapi toko belum aktif. <button class="btn sm" data-act="store.toggle" data-on="1">Aktifkan toko</button></p>`;
    v.innerHTML = `<div class="pagehead"><div><h1>${esc(st.name)}</h1><span class="muted">${st.is_active ? 'Toko aktif' : 'Toko belum aktif'}</span></div></div>${alert}
      <div class="stats"><div class="stat hl"><small>Pesanan perlu ditangani</small><b>${d.orders_need_action}</b></div>
        <div class="stat"><small>Produk aktif</small><b>${(d.products_by_status || {}).active || 0}</b></div>
        <div class="stat"><small>Dana menunggu cair</small><b>${rupiah(waiting)}</b></div>
        <div class="stat"><small>Dana sudah dicairkan</small><b>${rupiah(po.paid || 0)}</b></div>
        <div class="stat"><small>Rating toko</small><b>${st.rating_count ? Number(st.rating_average).toFixed(1) : '-'}</b><small>${st.rating_count} ulasan</small></div></div>
      <div class="cols r"><div class="card"><h3>Pesanan menurut status</h3>${Object.keys(d.orders_by_status || {}).length ? kv(Object.entries(d.orders_by_status).map(([k, n]) => [App.L.tx[k] ? App.L.tx[k][0] : k, `<a href="#/penjual/pesanan?status=${k}">${n}</a>`])) : '<p class="muted">Belum ada pesanan.</p>'}</div>
      <div class="card"><h3>Produk menurut status</h3>${Object.keys(d.products_by_status || {}).length ? kv(Object.entries(d.products_by_status).map(([k, n]) => [App.L.product[k] ? App.L.product[k][0] : k, n])) : '<p class="muted">Belum ada produk.</p>'}<div class="mt-s"><a class="btn sm" href="#/penjual/produk/baru">Tambah produk</a></div></div></div>`;
  });
  App.actions['store.toggle'] = async el => {
    const r = await App.post('/seller/store/' + (el.dataset.on ? 'activate' : 'deactivate')); toast(r.message, 'ok'); App.navigate();
  };

  /* ---------- verifikasi identitas & status toko ---------- */
  R('/penjual/verifikasi', async (p, q, v) => {
    const [pr, vr] = await Promise.all([App.get('/seller/profile'), App.get('/seller/verification')]);
    const ver = vr.verification, st = pr.verification_status, prof = pr.profile;
    v.innerHTML = `<div class="pagehead"><h1>Verifikasi & toko</h1></div>
      <div class="card"><div class="row between"><h3 style="margin:0">Status verifikasi identitas</h3>${badge('verif', st)}</div>
        ${st === 'not_submitted' ? '<p class="mt-s muted">Unggah KTP agar admin dapat memeriksa identitasmu. Toko baru bisa berjualan setelah disetujui.</p>' : ''}
        ${ver ? `<div class="mt-s">${kv([['Nama sesuai KTP', esc(ver.full_name)], ['NIK', esc(ver.identity_number)], ['Diajukan', dt(ver.submitted_at)], ['Diperiksa', ver.reviewed_at ? dt(ver.reviewed_at) : null]].filter(r => r[1] !== null))}</div>` : ''}
        ${ver && ver.admin_note && ['rejected', 'revision'].includes(ver.status) ? `<p class="alert ${ver.status === 'rejected' ? 'danger' : 'warn'} mt-s"><b>Catatan admin:</b> ${esc(ver.admin_note)}</p>` : ''}
        ${st === 'pending' ? '<p class="alert info mt-s">Pengajuanmu sedang diperiksa admin. Kamu akan mendapat notifikasi saat ada keputusan.</p>' : ''}</div>
      ${st === 'approved' ? `<div class="card"><div class="row between"><div><h3 style="margin:0">Status toko</h3><span class="muted">${prof.is_store_active ? 'Toko aktif: produkmu tampil di etalase.' : 'Toko nonaktif: produkmu disembunyikan dari etalase.'}</span></div>
        ${prof.is_store_active ? '<button class="btn danger outline" data-act="store.toggle">Nonaktifkan toko</button>' : '<button class="btn" data-act="store.toggle" data-on="1">Aktifkan toko</button>'}</div></div>` : ''}
      ${vr.can_submit ? `<div class="card"><h3>${ver ? 'Kirim ulang verifikasi' : 'Ajukan verifikasi'}</h3>
        <form data-form="verify"><div class="two"><div class="field"><label>Nama lengkap (sesuai KTP)</label><input type="text" name="full_name" required value="${esc(ver ? ver.full_name : (Auth.user || {}).name || '')}"></div>
        <div class="field"><label>NIK (16 digit)</label><input type="text" name="identity_number" required pattern="[0-9]{16}" maxlength="16" inputmode="numeric"></div></div>
        <div class="two"><div class="field"><label>Foto KTP <span class="muted">(wajib)</span></label><div data-picker="id"></div></div>
        <div class="field"><label>Foto selfie sambil memegang KTP <span class="muted">(disarankan)</span></label><div data-picker="selfie"></div></div></div>
        <div class="field"><label>Dokumen tambahan <span class="muted">(opsional: NPWP, SIUP, dll.)</span></label><input type="file" name="extra_document" accept=".jpg,.jpeg,.png,.pdf"></div>
        <p class="hint muted">Berkas disimpan privat dan hanya bisa dilihat admin. Format JPG/PNG, maksimal 4 MB.</p>
        <div class="form-error"></div><button class="btn">Kirim untuk diperiksa</button></form></div>` : ''}`;
    if (vr.can_submit) {
      App.picker($('[data-picker=id]', v), { max: 1, label: 'Pilih foto KTP', hint: 'JPG/PNG, maks. 4 MB', accept: 'image/jpeg,image/png' });
      App.picker($('[data-picker=selfie]', v), { max: 1, label: 'Pilih foto selfie', hint: 'JPG/PNG, maks. 4 MB', accept: 'image/jpeg,image/png' });
    }
  });
  App.forms.verify = async f => {
    const idp = $('[data-picker=id]', f)._picker, sp = $('[data-picker=selfie]', f)._picker, d = vals(f);
    if (!idp.count()) throw new Error('Foto KTP wajib diunggah.');
    const fd = new FormData(); fd.append('full_name', d.full_name); fd.append('identity_number', d.identity_number);
    fd.append('id_card', idp.files()[0]); if (sp.count()) fd.append('selfie', sp.files()[0]);
    const ex = $('[name=extra_document]', f).files[0]; if (ex) fd.append('extra_document', ex);
    const r = await App.post('/seller/verification', { form: fd }); toast(r.message, 'ok'); App.navigate();
  };

  /* ---------- daftar produk ---------- */
  R('/penjual/produk', needActive(App.tablePage({
    title: 'Produk', sub: 'Kelola barang yang kamu jual.',
    head: '<a class="btn" href="#/penjual/produk/baru">Tambah produk</a>',
    filters: [{ name: 'q', label: 'Cari nama', ph: 'Nama produk' }, { name: 'status', label: 'Status', options: Object.entries(App.L.product).map(([k, m]) => [k, m[0]]) }],
    load: q => App.get('/seller/products', { query: { q: q.q, status: q.status, page: q.page } }),
    empty: 'Belum ada produk', emptySub: 'Tambahkan barang pertamamu untuk mulai berjualan.',
    cols: [
      { h: 'Produk', c: r => `<div class="row" style="flex-wrap:nowrap"><img src="${img(r.thumbnail)}" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:4px"><div><a href="#/penjual/produk/${r.id}"><b>${esc(r.name)}</b></a><span class="sub">${esc(r.category ? r.category.name : '')}</span></div></div>` },
      { h: 'Harga', c: r => `<span class="nowrap">${rupiah(r.price)}</span>` }, { h: 'Stok', c: r => r.stock },
      { h: 'Kondisi', c: r => cond(r.item_condition) }, { h: 'Status', c: r => badge('product', r.status) },
      { h: '', cls: 'right', c: r => `<div class="actions" style="justify-content:flex-end"><a class="btn outline sm" href="#/penjual/produk/${r.id}">Ubah</a><button class="btn danger outline sm" data-act="prod.del" data-id="${r.id}">Hapus</button></div>` },
    ],
  })));
  App.actions['prod.del'] = async el => {
    if (!await App.confirm('Hapus produk ini? Produk tidak akan tampil lagi di etalase.', { danger: true, ok: 'Hapus' })) return;
    await App.delete('/seller/products/' + el.dataset.id); toast('Produk dihapus.', 'ok'); App.navigate();
  };

  /* ---------- form produk (baru & ubah) ---------- */
  const CONDS = [['like_new', 'Seperti baru', 'Nyaris tanpa bekas pemakaian.'], ['good', 'Baik', 'Bekas pakai normal, fungsi sempurna.'], ['fair', 'Cukup', 'Ada kekurangan; wajib dijelaskan.'], ['needs_repair', 'Perlu perbaikan', 'Ada kerusakan; wajib dijelaskan.']];
  const condRow = c => `<div class="cond-row"><input type="text" class="c-aspect" placeholder="Bagian (mis. Layar)" value="${esc(c ? c.aspect : '')}">
    <input type="text" class="c-desc" placeholder="Keterangan (mis. goresan halus di pojok)" value="${esc(c ? c.description : '')}">
    <select class="c-sev">${opts([['minor', 'Ringan'], ['moderate', 'Sedang'], ['major', 'Berat']], c ? c.severity : 'minor')}</select>
    <button type="button" class="btn ghost sm" data-act="cond.rm" aria-label="Hapus baris">Hapus</button></div>`;
  App.actions['cond.add'] = () => { $('#condrows').insertAdjacentHTML('beforeend', condRow()); };
  App.actions['cond.rm'] = el => el.closest('.cond-row').remove();

  const catOptions = (cats, sel) => `<option value="">Pilih kategori</option>` + cats.map(c =>
    (c.children || []).length
      ? `<optgroup label="${esc(c.name)}"><option value="${c.id}" ${+sel === c.id ? 'selected' : ''}>${esc(c.name)} (umum)</option>${c.children.map(k => `<option value="${k.id}" ${+sel === k.id ? 'selected' : ''}>${esc(k.name)}</option>`).join('')}</optgroup>`
      : `<option value="${c.id}" ${+sel === c.id ? 'selected' : ''}>${esc(c.name)}</option>`).join('');

  const productForm = async (v, P) => {
    if (!App.cats) App.cats = (await App.get('/categories')).data;
    const p = P ? (await App.get('/seller/products/' + P.id)).data : null;
    if (p && p.status === 'banned') { v.innerHTML = `<div class="crumbs"><a href="#/penjual/produk">Produk</a> / ${esc(p.name)}</div><p class="alert danger">Produk ini diblokir admin dan tidak dapat diubah. Hubungi admin bila merasa ini keliru.</p>`; return; }
    const imgs = p ? p.images || [] : [];
    v.innerHTML = `<div class="crumbs"><a href="#/penjual/produk">Produk</a> / ${p ? esc(p.name) : 'Produk baru'}</div>
      <div class="pagehead"><h1>${p ? 'Ubah produk' : 'Tambah produk'}</h1></div>
      ${p ? `<div class="card"><h3>Foto produk <span class="muted" style="font-weight:400">(${imgs.length} dari 5)</span></h3>
        <div class="photoadmin">${imgs.map(i => `<div class="thumb"><img src="${img(i.url)}" alt="">${i.is_primary ? '<span class="tag">Foto utama</span>' : ''}<div class="ops">${i.is_primary ? '' : `<button type="button" data-act="img.primary" data-id="${i.id}">Jadikan utama</button>`}<button type="button" data-act="img.del" data-id="${i.id}">Hapus</button></div></div>`).join('')}</div>
        ${imgs.length < 5 ? `<div class="mt"><div data-picker="more"></div><button type="button" class="btn outline mt-s" data-act="img.upload">Unggah foto yang dipilih</button></div>` : ''}</div>` : ''}
      <form data-form="product" data-id="${p ? p.id : ''}">
        ${p ? '' : `<div class="card"><h3>Foto produk</h3><div data-picker="new"></div><p class="hint muted mt-s">Foto pertama menjadi foto utama. Foto yang jelas dan dari berbagai sisi, termasuk bagian yang cacat, membuat pembeli lebih percaya.</p></div>`}
        <div class="card"><h3>Informasi barang</h3>
          <div class="field"><label>Nama produk</label><input type="text" name="name" required maxlength="255" value="${esc(p ? p.name : '')}" placeholder="Contoh: Laptop ASUS A416 i5 Gen 11, RAM 8GB"></div>
          <div class="field"><label>Kategori</label><select name="category_id" required>${catOptions(App.cats, p && p.category ? p.category.id : '')}</select></div>
          <div class="field"><label>Deskripsi</label><textarea name="description" required minlength="10" style="min-height:130px" placeholder="Spesifikasi, lama pemakaian, kelengkapan (dus, charger, nota), alasan dijual">${esc(p ? p.description : '')}</textarea></div></div>
        <div class="card"><h3>Kondisi barang</h3>
          ${CONDS.map(([k, l, d]) => `<label class="radio-card"><input type="radio" name="item_condition" value="${k}" ${(p ? p.item_condition : 'good') === k ? 'checked' : ''}><span><b>${l}</b><br><span class="muted">${d}</span></span></label>`).join('')}
          <div class="field mt"><label>Kekurangan / kerusakan <span id="defreq" class="muted"></span></label><textarea name="defect_notes" placeholder="Tuliskan jujur semua cacat: goresan, retak, bagian yang tidak berfungsi, dll.">${esc(p ? p.defect_notes || '' : '')}</textarea>
            <div class="hint">Wajib diisi untuk kondisi Cukup atau Perlu perbaikan. Pembeli bisa mengajukan refund bila kekurangan tidak ditulis.</div></div>
          <label class="lbl">Rincian per bagian <span class="muted" style="font-weight:400">(opsional)</span></label><div id="condrows">${(p ? p.conditions || [] : []).map(condRow).join('')}</div>
          <button type="button" class="btn outline sm" data-act="cond.add">Tambah baris</button></div>
        <div class="card"><h3>Harga, stok, dan pengiriman</h3><div class="three">
          <div class="field"><label>Harga (Rp)</label><input type="number" name="price" required min="100" step="100" value="${p ? Math.round(p.price) : ''}"></div>
          <div class="field"><label>Stok</label><input type="number" name="stock" required min="0" value="${p ? p.stock : 1}"></div>
          <div class="field"><label>Berat (gram)</label><input type="number" name="weight_gram" required min="1" value="${p ? p.weight_gram : 1000}"><div class="hint">Dipakai menghitung ongkir.</div></div></div>
          <div class="field" style="max-width:260px"><label>Status</label><select name="status">${opts([['draft', 'Draf (belum tampil)'], ['active', 'Aktif (tampil di etalase)'], ['inactive', 'Nonaktif']], p ? p.status : 'active')}</select></div></div>
        <div class="form-error"></div>
        <div class="row"><button class="btn">${p ? 'Simpan perubahan' : 'Terbitkan produk'}</button><a class="btn outline" href="#/penjual/produk">Batal</a></div>
      </form>`;
    const sync = () => { const c = $('[name=item_condition]:checked', v).value, need = ['fair', 'needs_repair'].includes(c); $('[name=defect_notes]', v).required = need; $('#defreq').textContent = need ? '(wajib)' : ''; };
    $$('[name=item_condition]', v).forEach(r => r.addEventListener('change', sync)); sync();
    if (p) { const m = $('[data-picker=more]', v); if (m) App.picker(m, { max: 5 - imgs.length, label: 'Tambah foto', hint: 'JPG/PNG/WEBP, maks. 4 MB per foto' }); }
    else App.picker($('[data-picker=new]', v), { max: 5, label: 'Pilih foto produk', hint: 'Maksimal 5 foto, JPG/PNG/WEBP, tiap foto maks. 4 MB', primaryTag: true });
  };
  R('/penjual/produk/baru', needActive((p, q, v) => productForm(v, null)));
  R('/penjual/produk/:id', needActive((P, q, v) => productForm(v, P)));

  App.forms.product = async f => {
    const id = f.dataset.id, d = vals(f);
    const conds = $$('.cond-row', f).map(r => ({ aspect: $('.c-aspect', r).value.trim(), description: $('.c-desc', r).value.trim(), severity: $('.c-sev', r).value })).filter(c => c.aspect && c.description);
    const base = { name: d.name, category_id: +d.category_id, description: d.description, price: +d.price, stock: +d.stock, item_condition: d.item_condition, defect_notes: (d.defect_notes || '').trim() || null, weight_gram: +d.weight_gram, status: d.status };
    if (id) {
      await App.put('/seller/products/' + id, { body: { ...base, conditions: conds } });
      toast('Perubahan disimpan.', 'ok'); App.navigate(); return;
    }
    const pk = $('[data-picker=new]', f)._picker; if (!pk.count()) throw new Error('Unggah minimal 1 foto produk.');
    const fd = new FormData();
    Object.entries(base).forEach(([k, val]) => { if (val !== null) fd.append(k, val); });
    conds.forEach((c, i) => { fd.append(`conditions[${i}][aspect]`, c.aspect); fd.append(`conditions[${i}][description]`, c.description); fd.append(`conditions[${i}][severity]`, c.severity); });
    pk.files().forEach(file => fd.append('images[]', file));
    await App.post('/seller/products', { form: fd });
    toast('Produk berhasil dibuat.', 'ok'); location.hash = '#/penjual/produk';
  };
  const pid = () => App.current.params.id;
  App.actions['img.primary'] = async el => { await App.patch(`/seller/products/${pid()}/images/${el.dataset.id}/primary`); App.navigate(); };
  App.actions['img.del'] = async el => { if (await App.confirm('Hapus foto ini?', { danger: true, ok: 'Hapus' })) { await App.delete(`/seller/products/${pid()}/images/${el.dataset.id}`); App.navigate(); } };
  App.actions['img.upload'] = async () => {
    const pk = $('[data-picker=more]')._picker; if (!pk.count()) throw new Error('Pilih foto dulu.');
    const fd = new FormData(); pk.files().forEach(file => fd.append('images[]', file));
    await App.post(`/seller/products/${pid()}/images`, { form: fd }); toast('Foto ditambahkan.', 'ok'); App.navigate();
  };

  /* ---------- pesanan ---------- */
  const txStatuses = Object.entries(App.L.tx).filter(([k]) => k !== 'pending_payment').map(([k, m]) => [k, m[0]]);
  R('/penjual/pesanan', needActive(App.tablePage({
    title: 'Pesanan', sub: 'Pesanan yang sudah dibayar pembeli.',
    filters: [{ name: 'q', label: 'No. invoice', ph: 'INV-...' }, { name: 'status', label: 'Status', options: txStatuses }],
    load: q => App.get('/seller/orders', { query: { q: q.q, status: q.status, page: q.page } }),
    empty: 'Belum ada pesanan', emptySub: 'Pesanan muncul di sini setelah pembeli membayar.',
    cols: [
      { h: 'Invoice', c: r => `<a href="#/penjual/pesanan/${r.id}"><b>${esc(r.invoice_number)}</b></a><span class="sub">${dt(r.ordered_at)}</span>` },
      { h: 'Pembeli', c: r => esc(r.buyer ? r.buyer.name : '-') },
      { h: 'Barang', c: r => (r.items || []).map(i => `${esc(i.product_name)} x${i.quantity}`).join('<br>') },
      { h: 'Total', c: r => `<span class="nowrap">${rupiah(r.total_amount)}</span>` }, { h: 'Status', c: r => badge('tx', r.status) },
      { h: '', cls: 'right', c: r => `<a class="btn outline sm" href="#/penjual/pesanan/${r.id}">${r.status === 'paid' || r.status === 'processing' ? 'Proses' : 'Detail'}</a>` },
    ],
  })));
  R('/penjual/pesanan/:id', needActive(async (P, q, v) => {
    const t = (await App.get('/seller/orders/' + P.id)).data;
    const canShip = ['paid', 'processing'].includes(t.status), refund = (t.refunds || [])[0];
    v.innerHTML = `<div class="crumbs"><a href="#/penjual/pesanan">Pesanan</a> / ${esc(t.invoice_number)}</div>
      <div class="pagehead"><div><h1>${esc(t.invoice_number)}</h1><span class="muted">Pembeli: ${esc(t.buyer ? t.buyer.name : '-')} · dipesan ${dt(t.ordered_at)}</span></div>${badge('tx', t.status)}</div>
      ${App.stepsHtml(t.status)}
      ${refund ? `<p class="alert warn">Ada pengajuan refund: ${badge('refund', refund.status)} <a href="#/penjual/refund/${refund.id}">Buka pengajuan</a></p>` : ''}
      ${t.status === 'paid' ? '<p class="alert info">Pembayaran sudah diterima. Kemas barang, lalu isi nomor resi di bawah.</p>' : ''}
      ${canShip ? `<div class="card"><h3>Kirim pesanan</h3><form data-form="ship" data-id="${t.id}" class="three">
        <div class="field"><label>Kurir</label><input type="text" name="courier" list="couriers" required placeholder="JNE, J&T, SiCepat..."><datalist id="couriers"><option>JNE</option><option>J&T Express</option><option>SiCepat</option><option>AnterAja</option><option>Pos Indonesia</option><option>Ninja Xpress</option></datalist></div>
        <div class="field"><label>Layanan</label><input type="text" name="service" placeholder="REG / YES / ..."></div>
        <div class="field"><label>Nomor resi</label><input type="text" name="tracking_number" required></div>
        <div style="grid-column:1/-1"><div class="form-error"></div><div class="actions">${t.status === 'paid' ? `<button type="button" class="btn outline" data-act="order.process" data-id="${t.id}">Tandai sedang diproses</button>` : ''}<button class="btn">Kirim & simpan resi</button></div></div></form></div>` : ''}
      ${t.status === 'shipped' ? `<div class="card"><h3>Perbarui pengiriman</h3><form data-form="shipupd" data-id="${t.id}" class="three">
        <div class="field"><label>Nomor resi</label><input type="text" name="tracking_number" value="${esc(t.shipment ? t.shipment.tracking_number : '')}"></div>
        <div class="field"><label>Status perjalanan</label><select name="status">${opts([['shipped', 'Dikirim'], ['in_transit', 'Dalam perjalanan']], t.shipment ? t.shipment.status : 'shipped')}</select></div>
        <div style="align-self:end"><button class="btn outline">Simpan</button></div><div class="form-error" style="grid-column:1/-1"></div></form>
        <p class="muted">Setelah pembeli menekan "barang diterima" (atau otomatis setelah beberapa hari), transaksi berlanjut ke penyelesaian.</p></div>` : ''}
      ${App.txDetail(t, 'seller')}
      ${t.payout ? `<div class="card"><h3>Pencairan dana</h3>${kv([['Status', badge('payout', t.payout.status)], ['Dana diterima', rupiah(t.payout.net_amount)]])}<a href="#/penjual/dana">Lihat pencairan</a></div>` : ''}`;
  }));
  App.actions['order.process'] = async el => { await App.post(`/seller/orders/${el.dataset.id}/process`); toast('Pesanan ditandai diproses.', 'ok'); App.navigate(); };
  App.forms.ship = async f => {
    const d = vals(f); await App.post(`/seller/orders/${f.dataset.id}/ship`, { body: { courier: d.courier, service: d.service || null, tracking_number: d.tracking_number } });
    toast('Pesanan ditandai dikirim.', 'ok'); App.navigate();
  };
  App.forms.shipupd = async f => {
    const d = vals(f); await App.patch(`/seller/orders/${f.dataset.id}/shipment`, { body: { tracking_number: d.tracking_number, status: d.status } });
    toast('Data pengiriman disimpan.', 'ok'); App.navigate();
  };

  /* ---------- refund ---------- */
  R('/penjual/refund', needActive(App.tablePage({
    title: 'Refund', sub: 'Pengajuan refund dari pembeli. Tanggapi dalam 2 hari agar tidak otomatis diteruskan ke admin.',
    filters: [{ name: 'status', label: 'Status', options: Object.entries(App.L.refund).map(([k, m]) => [k, m[0]]) }],
    load: q => App.get('/seller/refunds', { query: { status: q.status, page: q.page } }),
    empty: 'Belum ada pengajuan refund',
    cols: [
      { h: 'Pesanan', c: r => `<a href="#/penjual/refund/${r.id}"><b>${esc(r.transaction ? r.transaction.invoice_number : '#' + r.id)}</b></a><span class="sub">${dt(r.created_at)}</span>` },
      { h: 'Alasan', c: r => esc(App.REFUND_REASON[r.reason_type] || r.reason_type) }, { h: 'Pembeli', c: r => esc(r.buyer ? r.buyer.name : '-') },
      { h: 'Status', c: r => badge('refund', r.status) },
      { h: '', cls: 'right', c: r => `<a class="btn outline sm" href="#/penjual/refund/${r.id}">${r.status === 'requested' ? 'Tanggapi' : 'Detail'}</a>` },
    ],
  })));
  R('/penjual/refund/:id', needActive(async (P, q, v) => {
    const r = (await App.get('/seller/refunds/' + P.id)).data;
    v.innerHTML = `<div class="crumbs"><a href="#/penjual/refund">Refund</a> / #${r.id}</div>
      <div class="pagehead"><div><h1>Refund ${esc(r.transaction.invoice_number)}</h1><a href="#/penjual/pesanan/${r.transaction.id}">Lihat pesanan</a></div>${badge('refund', r.status)}</div>
      <div class="card">${kv([['Pembeli', esc(r.buyer ? r.buyer.name : '-')], ['Alasan', esc(App.REFUND_REASON[r.reason_type] || r.reason_type)], ['Penjelasan pembeli', esc(r.description)], ['Diajukan', dt(r.created_at)], ['Total pesanan', rupiah(r.transaction.total_amount)]])}</div>
      <div class="card"><h3>Bukti dari pembeli</h3>${App.evidenceHtml(r.evidences)}</div>
      ${r.status === 'requested' ? `<div class="card"><h3>Tanggapan kamu</h3><form data-form="respond" data-id="${r.id}"><div class="field"><textarea name="response" required minlength="10" placeholder="Jelaskan kondisi barang saat dikirim, atau setujui pengajuan ini"></textarea></div><div class="form-error"></div><button class="btn">Kirim tanggapan</button></form></div>`
        : r.seller_response ? `<div class="card"><h3>Tanggapan kamu</h3><p>${esc(r.seller_response)}</p><small>${dt(r.seller_responded_at)}</small></div>` : ''}
      ${r.admin_decision_note ? `<div class="card"><h3>Keputusan admin</h3><p>${esc(r.admin_decision_note)}</p></div>` : ''}
      <div class="card"><h3>Riwayat</h3>${App.logsHtml(r.logs)}</div>`;
  }));
  App.forms.respond = async f => {
    await App.post(`/seller/refunds/${f.dataset.id}/respond`, { body: { response: vals(f).response } }); toast('Tanggapan terkirim.', 'ok'); App.navigate();
  };

  /* ---------- pencairan dana & rekening ---------- */
  App.actions['bank.open'] = () => modal('Tambah rekening bank', `<form data-form="bank">
    <div class="field"><label>Nama bank</label><input type="text" name="bank_name" required placeholder="BCA / BNI / BRI / Mandiri"></div>
    <div class="field"><label>Nomor rekening</label><input type="text" name="account_number" required pattern="[0-9]{6,20}" inputmode="numeric"></div>
    <div class="field"><label>Nama pemilik rekening</label><input type="text" name="account_holder" required></div>
    <label><input type="checkbox" name="is_primary"> Jadikan rekening utama</label>
    <div class="form-error mt-s"></div><div class="modal-foot"><button type="button" class="btn outline" data-close>Batal</button><button class="btn">Simpan</button></div></form>`);
  App.forms.bank = async f => {
    const d = vals(f); await App.post('/seller/bank-accounts', { body: { bank_name: d.bank_name, account_number: d.account_number, account_holder: d.account_holder, is_primary: !!d.is_primary } });
    App.closeModal(f); toast('Rekening ditambahkan.', 'ok'); App.navigate();
  };
  App.actions['bank.primary'] = async el => { await App.post(`/seller/bank-accounts/${el.dataset.id}/primary`); toast('Rekening utama diperbarui.', 'ok'); App.navigate(); };
  App.actions['bank.del'] = async el => { if (await App.confirm('Hapus rekening ini?', { danger: true, ok: 'Hapus' })) { await App.delete('/seller/bank-accounts/' + el.dataset.id); App.navigate(); } };
  R('/penjual/dana', async (p, q, v) => {
    const [po, bk] = await Promise.all([App.get('/seller/payouts', { query: { page: q.page, status: q.status } }), App.get('/seller/bank-accounts')]);
    const s = po.summary || {}, amt = k => rupiah((s[k] || {}).amount || 0), accounts = bk.bank_accounts;
    v.innerHTML = `<div class="pagehead"><h1>Pencairan dana</h1></div>
      ${accounts.length ? '' : '<p class="alert warn">Kamu belum mengisi rekening bank. Dana dari transaksi selesai tertahan sampai rekening utama ditambahkan.</p>'}
      <div class="stats"><div class="stat"><small>Tertahan (belum ada rekening)</small><b>${amt('held')}</b></div><div class="stat hl"><small>Menunggu dicairkan</small><b>${amt('pending')}</b></div>
        <div class="stat"><small>Sedang diproses</small><b>${amt('processing')}</b></div><div class="stat"><small>Sudah dicairkan</small><b>${amt('paid')}</b></div></div>
      <div class="card flush"><div class="cardhead"><h3>Rekening bank</h3><button class="btn sm" data-act="bank.open">Tambah rekening</button></div>
        ${accounts.length ? accounts.map(a => `<div class="itemrow" style="grid-template-columns:1fr auto"><div><b>${esc(a.bank_name)}</b> ${esc(a.account_number)} ${a.is_primary ? '<span class="badge ok">Utama</span>' : ''}<br><span class="muted">a.n. ${esc(a.account_holder)}</span></div>
        <div class="actions">${a.is_primary ? '' : `<button class="btn outline sm" data-act="bank.primary" data-id="${a.id}">Jadikan utama</button>`}<button class="btn danger outline sm" data-act="bank.del" data-id="${a.id}">Hapus</button></div></div>`).join('') : '<div class="empty">Belum ada rekening.</div>'}</div>
      <div class="card flush mt"><div class="cardhead"><h3>Riwayat pencairan</h3></div>${po.data.length ? `<div class="tablewrap"><table><thead><tr><th>Transaksi</th><th>Dana kotor</th><th>Potongan</th><th>Diterima</th><th>Status</th><th>Dibayar</th></tr></thead><tbody>
        ${po.data.map(r => `<tr><td>${esc(r.transaction ? r.transaction.invoice_number : '-')}<span class="sub">${dt(r.created_at)}</span></td><td>${rupiah(r.amount)}</td><td>${rupiah(r.fee)}</td><td><b>${rupiah(r.net_amount)}</b></td><td>${badge('payout', r.status)}${r.note ? `<span class="sub">${esc(r.note)}</span>` : ''}</td><td>${r.paid_at ? dt(r.paid_at) + (r.reference ? `<span class="sub">Ref. ${esc(r.reference)}</span>` : '') : '-'}</td></tr>`).join('')}</tbody></table></div>` : '<div class="empty"><strong>Belum ada pencairan</strong>Dana masuk setelah transaksi selesai.</div>'}</div>${App.pager(po)}`;
  });
  R('/penjual/notifikasi', App.notificationsPage);
})();
