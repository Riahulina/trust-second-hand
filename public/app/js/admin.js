'use strict';
/* ============================================================
   Panel admin
   ============================================================ */
(function () {
  const { esc, rupiah, dt, dd, img, badge, cond, stars, kv, opts, vals, toast, modal, $, $$ } = App;
  const R = (p, h, o = {}) => App.route(p, h, { role: ['admin'], layout: 'admin', ...o });

  App.nav.admin = [
    { sec: 'Ringkasan' }, { href: '/admin', label: 'Dashboard', exact: true },
    { sec: 'Penjual & katalog' }, { href: '/admin/verifikasi', label: 'Verifikasi penjual' }, { href: '/admin/kategori', label: 'Kategori' }, { href: '/admin/produk', label: 'Produk' }, { href: '/admin/ulasan', label: 'Ulasan' },
    { sec: 'Transaksi' }, { href: '/admin/transaksi', label: 'Transaksi' }, { href: '/admin/refund', label: 'Refund' }, { href: '/admin/pencairan', label: 'Pencairan dana' },
    { sec: 'Pengguna' }, { href: '/admin/pengguna', label: 'Pengguna' }, { href: '/admin/laporan', label: 'Laporan' }, { href: '/admin/notifikasi', label: 'Notifikasi' },
  ];

  /* form catatan serbaguna untuk modal keputusan */
  const noteForm = ({ form, data = {}, label = 'Catatan', required = true, extra = '', btn = 'Kirim', danger = false, ph = '' }) =>
    `<form data-form="${form}" ${Object.entries(data).map(([k, v]) => `data-${k}="${esc(v)}"`).join(' ')}>${extra}
    ${label ? `<div class="field"><label>${label}</label><textarea name="note" ${required ? 'required minlength="5"' : ''} placeholder="${esc(ph)}"></textarea></div>` : ''}
    <div class="form-error"></div><div class="modal-foot"><button type="button" class="btn outline" data-close>Batal</button><button class="btn ${danger ? 'danger' : ''}">${btn}</button></div></form>`;
  const done = (f, msg) => { App.closeModal(f); toast(msg, 'ok'); App.navigate(); };

  /* ---------- dashboard ---------- */
  R('/admin', async (p, q, v) => {
    const d = await App.get('/admin/dashboard'), tx = d.transactions.by_status || {};
    const todo = [
      ['Verifikasi penjual menunggu', d.sellers.pending_verifications, '/admin/verifikasi?status=pending'],
      ['Refund perlu diputuskan', d.refunds.open, '/admin/refund'],
      ['Refund menunggu transfer', d.refunds.awaiting_transfer, '/admin/refund?status=approved'],
      ['Pencairan menunggu diproses', d.payouts.pending_count, '/admin/pencairan?status=pending'],
      ['Laporan baru', d.reports.pending, '/admin/laporan?status=pending'],
    ];
    v.innerHTML = `<div class="pagehead"><h1>Dashboard</h1></div>
      <div class="card flush mb"><div class="cardhead"><h3>Perlu tindakan</h3></div>${todo.map(([l, n, h]) => `<a class="notif ${n ? 'unread' : ''}" href="#${h}"><div class="row between"><span>${l}</span><b style="display:inline">${n}</b></div></a>`).join('')}</div>
      <div class="stats"><div class="stat hl"><small>Penjualan kotor</small><b>${rupiah(d.transactions.gross_sales)}</b></div><div class="stat"><small>Transaksi hari ini</small><b>${d.transactions.today}</b></div>
        <div class="stat"><small>Dana menunggu dicairkan</small><b>${rupiah(d.payouts.pending_amount)}</b></div><div class="stat"><small>Dana tertahan (tanpa rekening)</small><b>${d.payouts.held_count}</b></div></div>
      <div class="cols r"><div class="card"><h3>Transaksi menurut status</h3>${Object.keys(tx).length ? kv(Object.entries(tx).map(([k, n]) => [App.L.tx[k] ? App.L.tx[k][0] : k, `<a href="#/admin/transaksi?status=${k}">${n}</a>`])) : '<p class="muted">Belum ada transaksi.</p>'}</div>
      <div class="card"><h3>Pengguna & katalog</h3>${kv([['Total pengguna', d.users.total], ['Penjual', d.users.sellers], ['Pembeli', d.users.buyers], ['Akun nonaktif', d.users.inactive], ['Toko aktif', d.sellers.active_stores], ['Produk aktif', d.products.active], ['Produk diblokir', d.products.banned]])}</div></div>`;
  });

  /* ---------- verifikasi penjual ---------- */
  R('/admin/verifikasi', App.tablePage({
    title: 'Verifikasi penjual', sub: 'Periksa KTP penjual sebelum tokonya boleh berjualan.',
    filters: [{ name: 'status', label: 'Status', options: Object.entries(App.L.verif).filter(([k]) => k !== 'not_submitted').map(([k, m]) => [k, m[0]]) }],
    load: q => App.get('/admin/seller-verifications', { query: { status: q.status, page: q.page } }),
    empty: 'Tidak ada pengajuan',
    cols: [
      { h: 'Toko', c: r => `<a href="#/admin/verifikasi/${r.id}"><b>${esc(r.seller ? r.seller.store_name : '-')}</b></a><span class="sub">${esc(r.seller ? r.seller.owner_email : '')}</span>` },
      { h: 'Nama di KTP', c: r => esc(r.full_name) }, { h: 'NIK', c: r => esc(r.identity_number) }, { h: 'Diajukan', c: r => dt(r.submitted_at) },
      { h: 'Status', c: r => badge('verif', r.status) }, { h: '', cls: 'right', c: r => `<a class="btn ${r.status === 'pending' ? '' : 'outline'} sm" href="#/admin/verifikasi/${r.id}">${r.status === 'pending' ? 'Periksa' : 'Detail'}</a>` },
    ],
  }));
  R('/admin/verifikasi/:id', async (P, q, v) => {
    const r = (await App.get('/admin/seller-verifications/' + P.id)).data, d = r.documents || {};
    v.innerHTML = `<div class="crumbs"><a href="#/admin/verifikasi">Verifikasi penjual</a> / #${r.id}</div>
      <div class="pagehead"><div><h1>${esc(r.seller ? r.seller.store_name : 'Toko')}</h1><span class="muted">${esc(r.seller ? r.seller.owner_name + ' · ' + r.seller.owner_email : '')}</span></div>${badge('verif', r.status)}</div>
      <div class="card">${kv([['Nama di KTP', esc(r.full_name)], ['NIK', esc(r.identity_number)], ['Diajukan', dt(r.submitted_at)], ['Diperiksa', r.reviewed_at ? dt(r.reviewed_at) + ' oleh ' + esc(r.reviewer || '-') : null], ['Catatan admin', r.admin_note ? esc(r.admin_note) : null]].filter(x => x[1] !== null))}</div>
      <div class="card"><h3>Dokumen</h3><div class="two"><div><div class="lbl">Foto KTP</div><div class="gallery"><div class="main"><img data-auth-src="${esc(d.id_card)}" data-act="zoom" style="cursor:zoom-in" alt="KTP"></div></div></div>
        <div><div class="lbl">Selfie dengan KTP</div>${d.selfie ? `<div class="gallery"><div class="main"><img data-auth-src="${esc(d.selfie)}" data-act="zoom" style="cursor:zoom-in" alt="Selfie"></div></div>` : '<p class="muted">Tidak dilampirkan.</p>'}
        ${d.extra ? `<div class="mt"><button class="btn outline sm" data-act="doc.open" data-url="${esc(d.extra)}">Buka dokumen tambahan</button></div>` : ''}</div></div></div>
      ${r.status === 'pending' ? `<div class="stickybar"><span class="muted">Cocokkan nama dan NIK dengan foto KTP, lalu putuskan.</span><div class="actions">
        <button class="btn danger outline" data-act="verif.decide" data-kind="reject" data-id="${r.id}">Tolak</button><button class="btn outline" data-act="verif.decide" data-kind="revision" data-id="${r.id}">Minta perbaikan</button><button class="btn" data-act="verif.decide" data-kind="approve" data-id="${r.id}">Setujui</button></div></div>` : ''}`;
  });
  App.actions['doc.open'] = async el => {
    const r = await fetch(el.dataset.url.slice(el.dataset.url.indexOf('/api/')), { headers: { Authorization: 'Bearer ' + App.Auth.token } });
    if (!r.ok) throw new Error('Dokumen tidak dapat dibuka.');
    window.open(URL.createObjectURL(await r.blob()), '_blank');
  };
  App.actions['verif.decide'] = el => {
    const k = el.dataset.kind, t = { approve: 'Setujui verifikasi', reject: 'Tolak verifikasi', revision: 'Minta perbaikan' }[k];
    modal(t, noteForm({ form: 'verif', data: { id: el.dataset.id, kind: k }, label: k === 'approve' ? 'Catatan (opsional)' : 'Alasan untuk penjual', required: k !== 'approve', btn: t, danger: k === 'reject', ph: k === 'approve' ? '' : 'Jelaskan bagian yang tidak sesuai agar penjual bisa memperbaiki' }));
  };
  App.forms.verif = async f => { const n = vals(f).note; await App.post(`/admin/seller-verifications/${f.dataset.id}/${f.dataset.kind}`, { body: { admin_note: n || null } }); done(f, 'Keputusan disimpan.'); };

  /* ---------- kategori ---------- */
  let catCache = {};
  R('/admin/kategori', async (p, q, v) => {
    const list = (await App.get('/admin/categories')).data; catCache = Object.fromEntries(list.map(c => [c.id, c]));
    const ordered = [...list.filter(c => !c.parent_id)].flatMap(c => [c, ...list.filter(k => k.parent_id === c.id)]);
    v.innerHTML = `<div class="pagehead"><div><h1>Kategori</h1><p class="muted">Maksimal dua tingkat: kategori utama dan subkategori.</p></div><button class="btn" data-act="cat.open">Tambah kategori</button></div>
      <div class="card flush">${ordered.length ? `<div class="tablewrap"><table><thead><tr><th>Nama</th><th>Slug</th><th>Produk</th><th>Status</th><th></th></tr></thead><tbody>${ordered.map(c => `<tr><td>${c.parent_id ? '<span class="muted">&nbsp;&nbsp;&boxur;&nbsp;</span>' : ''}<b>${esc(c.name)}</b></td><td class="muted">${esc(c.slug)}</td><td>${c.products_count ?? 0}</td><td>${c.is_active ? '<span class="badge ok">Aktif</span>' : '<span class="badge muted">Nonaktif</span>'}</td>
        <td class="right"><div class="actions" style="justify-content:flex-end"><button class="btn outline sm" data-act="cat.open" data-id="${c.id}">Ubah</button><button class="btn danger outline sm" data-act="cat.del" data-id="${c.id}">Hapus</button></div></td></tr>`).join('')}</tbody></table></div>` : '<div class="empty"><strong>Belum ada kategori</strong></div>'}</div>`;
  });
  App.actions['cat.open'] = el => {
    const c = el.dataset.id ? catCache[el.dataset.id] : null;
    const hasKids = c && Object.values(catCache).some(x => x.parent_id === c.id);
    const parents = Object.values(catCache).filter(x => !x.parent_id && (!c || x.id !== c.id));
    modal(c ? 'Ubah kategori' : 'Tambah kategori', `<form data-form="category" data-id="${c ? c.id : ''}">
      <div class="field"><label>Nama</label><input type="text" name="name" required maxlength="100" value="${esc(c ? c.name : '')}"></div>
      <div class="field"><label>Induk</label><select name="parent_id" ${hasKids ? 'disabled' : ''}>${opts([['', 'Tidak ada (kategori utama)'], ...parents.map(x => [x.id, x.name])], c ? c.parent_id : '')}</select>${hasKids ? '<div class="hint">Kategori ini punya subkategori, jadi tetap menjadi kategori utama.</div>' : ''}</div>
      <div class="field"><label>Deskripsi</label><textarea name="description" maxlength="500">${esc(c ? c.description || '' : '')}</textarea></div>
      <label><input type="checkbox" name="is_active" ${!c || c.is_active ? 'checked' : ''}> Aktif (tampil di etalase)</label>
      <div class="form-error mt-s"></div><div class="modal-foot"><button type="button" class="btn outline" data-close>Batal</button><button class="btn">Simpan</button></div></form>`);
  };
  App.forms.category = async f => {
    const d = vals(f), id = f.dataset.id;
    const body = { name: d.name, description: d.description || null, is_active: !!d.is_active };
    if (d.parent_id !== undefined) body.parent_id = d.parent_id ? +d.parent_id : null;
    if (id) await App.put('/admin/categories/' + id, { body }); else await App.post('/admin/categories', { body });
    App.cats = null; done(f, 'Kategori disimpan.');
  };
  App.actions['cat.del'] = async el => {
    if (!await App.confirm('Hapus kategori ini? Kategori yang sudah dipakai produk tidak bisa dihapus (nonaktifkan saja).', { danger: true, ok: 'Hapus' })) return;
    await App.delete('/admin/categories/' + el.dataset.id); App.cats = null; toast('Kategori dihapus.', 'ok'); App.navigate();
  };

  /* ---------- produk ---------- */
  R('/admin/produk', App.tablePage({
    title: 'Produk', sub: 'Pantau semua produk dan blokir yang melanggar aturan.',
    filters: [{ name: 'q', label: 'Cari nama', ph: 'Nama produk' }, { name: 'seller', label: 'Slug toko', ph: 'toko-abc' }, { name: 'status', label: 'Status', options: Object.entries(App.L.product).map(([k, m]) => [k, m[0]]) }],
    load: q => App.get('/admin/products', { query: { q: q.q, seller: q.seller, status: q.status, page: q.page } }),
    empty: 'Tidak ada produk',
    cols: [
      { h: 'Produk', c: r => `<div class="row" style="flex-wrap:nowrap"><img src="${img(r.thumbnail)}" alt="" style="width:44px;height:44px;object-fit:cover;border-radius:4px"><div><a href="#/produk/${esc(r.slug)}"><b>${esc(r.name)}</b></a><span class="sub">${esc(r.category ? r.category.name : '')}</span></div></div>` },
      { h: 'Toko', c: r => r.seller ? `<a href="#/admin/produk?seller=${esc(r.seller.store_slug)}">${esc(r.seller.store_name)}</a>` : '-' },
      { h: 'Harga', c: r => `<span class="nowrap">${rupiah(r.price)}</span>` }, { h: 'Stok', c: r => r.stock }, { h: 'Kondisi', c: r => cond(r.item_condition) }, { h: 'Status', c: r => badge('product', r.status) },
      { h: '', cls: 'right', c: r => r.status === 'banned' ? `<button class="btn outline sm" data-act="prod.unban" data-id="${r.id}">Buka blokir</button>` : `<button class="btn danger outline sm" data-act="prod.ban" data-id="${r.id}">Blokir</button>` },
    ],
  }));
  App.actions['prod.ban'] = el => modal('Blokir produk', noteForm({ form: 'ban', data: { id: el.dataset.id }, label: 'Alasan pemblokiran', btn: 'Blokir produk', danger: true, ph: 'Contoh: barang palsu, foto tidak sesuai, barang terlarang' }));
  App.forms.ban = async f => { await App.post(`/admin/products/${f.dataset.id}/ban`, { body: { reason: vals(f).note } }); done(f, 'Produk diblokir dan penjual diberi tahu.'); };
  App.actions['prod.unban'] = async el => { if (await App.confirm('Buka blokir produk ini? Statusnya menjadi nonaktif sampai penjual mengaktifkannya.')) { await App.post(`/admin/products/${el.dataset.id}/unban`); toast('Blokir dibuka.', 'ok'); App.navigate(); } };

  /* ---------- transaksi ---------- */
  R('/admin/transaksi', App.tablePage({
    title: 'Transaksi', sub: 'Monitoring seluruh transaksi di platform.',
    filters: [{ name: 'q', label: 'No. invoice', ph: 'INV-...' }, { name: 'status', label: 'Status', options: Object.entries(App.L.tx).map(([k, m]) => [k, m[0]]) }, { name: 'from', label: 'Dari tanggal', type: 'date' }, { name: 'to', label: 'Sampai', type: 'date' }],
    load: q => App.get('/admin/transactions', { query: { q: q.q, status: q.status, from: q.from, to: q.to, page: q.page } }),
    empty: 'Tidak ada transaksi',
    cols: [
      { h: 'Invoice', c: r => `<a href="#/admin/transaksi/${r.id}"><b>${esc(r.invoice_number)}</b></a><span class="sub">${dt(r.ordered_at)}</span>` },
      { h: 'Pembeli', c: r => esc(r.buyer ? r.buyer.name : '-') + `<span class="sub">${esc(r.buyer ? r.buyer.email || '' : '')}</span>` }, { h: 'Toko', c: r => esc(r.seller ? r.seller.store_name : '-') },
      { h: 'Total', c: r => `<span class="nowrap">${rupiah(r.total_amount)}</span>` }, { h: 'Status', c: r => badge('tx', r.status) },
      { h: '', cls: 'right', c: r => `<a class="btn outline sm" href="#/admin/transaksi/${r.id}">Detail</a>` },
    ],
  }));
  R('/admin/transaksi/:id', async (P, q, v) => {
    const t = (await App.get('/admin/transactions/' + P.id)).data, pay = t.payment, refund = (t.refunds || [])[0];
    v.innerHTML = `<div class="crumbs"><a href="#/admin/transaksi">Transaksi</a> / ${esc(t.invoice_number)}</div>
      <div class="pagehead"><div><h1>${esc(t.invoice_number)}</h1><span class="muted">Dipesan ${dt(t.ordered_at)}</span></div>${badge('tx', t.status)}</div>${App.stepsHtml(t.status)}
      ${refund ? `<p class="alert warn">Refund: ${badge('refund', refund.status)} <a href="#/admin/refund/${refund.id}">Buka pengajuan</a></p>` : ''}
      <div class="card"><h3>Pihak terkait</h3>${kv([['Pembeli', esc(t.buyer ? t.buyer.name + ' (' + t.buyer.email + ')' : '-')], ['Toko', esc(t.seller ? t.seller.store_name : '-')], ['Batas bayar', dt(t.expires_at)], ['Dibayar', t.paid_at ? dt(t.paid_at) : null], ['Selesai', t.completed_at ? dt(t.completed_at) : null], ['Dibatalkan', t.cancelled_at ? dt(t.cancelled_at) : null]].filter(x => x[1] !== null))}</div>
      ${pay ? `<div class="card"><h3>Pembayaran</h3>${kv([['Status', badge('pay', pay.status)], ['Bank', esc(pay.bank)], ['Nomor VA', esc(pay.va_number)], ['Nominal', rupiah(pay.amount)], ['Referensi', esc(pay.reference)], ['Dibayar', pay.paid_at ? dt(pay.paid_at) : null]].filter(x => x[1] !== null))}</div>` : ''}
      ${App.txDetail(t, 'admin')}
      ${t.payout ? `<div class="card"><h3>Pencairan ke penjual</h3>${kv([['Status', badge('payout', t.payout.status)], ['Dana diterima penjual', rupiah(t.payout.net_amount)]])}<a href="#/admin/pencairan">Buka daftar pencairan</a></div>` : ''}`;
  });

  /* ---------- refund ---------- */
  R('/admin/refund', App.tablePage({
    title: 'Refund', sub: 'Periksa bukti, lihat tanggapan penjual, lalu putuskan.',
    filters: [{ name: 'status', label: 'Status', options: Object.entries(App.L.refund).map(([k, m]) => [k, m[0]]) }],
    load: q => App.get('/admin/refunds', { query: { status: q.status, page: q.page } }),
    empty: 'Tidak ada pengajuan refund',
    cols: [
      { h: 'Pesanan', c: r => `<a href="#/admin/refund/${r.id}"><b>${esc(r.transaction ? r.transaction.invoice_number : '#' + r.id)}</b></a><span class="sub">${dt(r.created_at)}</span>` },
      { h: 'Pembeli', c: r => esc(r.buyer ? r.buyer.name : '-') }, { h: 'Alasan', c: r => esc(App.REFUND_REASON[r.reason_type] || r.reason_type) },
      { h: 'Total pesanan', c: r => r.transaction ? rupiah(r.transaction.total_amount) : '-' }, { h: 'Status', c: r => badge('refund', r.status) },
      { h: '', cls: 'right', c: r => `<a class="btn ${['requested', 'seller_responded', 'under_review', 'approved'].includes(r.status) ? '' : 'outline'} sm" href="#/admin/refund/${r.id}">${['requested', 'seller_responded', 'under_review'].includes(r.status) ? 'Putuskan' : 'Detail'}</a>` },
    ],
  }));
  R('/admin/refund/:id', async (P, q, v) => {
    const r = (await App.get('/admin/refunds/' + P.id)).data, open = ['requested', 'seller_responded', 'under_review'].includes(r.status), dst = r.destination || {};
    v.innerHTML = `<div class="crumbs"><a href="#/admin/refund">Refund</a> / #${r.id}</div>
      <div class="pagehead"><div><h1>Refund ${esc(r.transaction.invoice_number)}</h1><a href="#/admin/transaksi/${r.transaction.id}">Lihat transaksi</a></div>${badge('refund', r.status)}</div>
      <div class="card">${kv([['Pembeli', esc(r.buyer ? r.buyer.name : '-')], ['Alasan', esc(App.REFUND_REASON[r.reason_type] || r.reason_type)], ['Penjelasan pembeli', esc(r.description)], ['Total pesanan', rupiah(r.transaction.total_amount)], ['Diajukan', dt(r.created_at)],
        ['Rekening tujuan', `<b>${esc(dst.bank_name)} ${esc(dst.account_number)}</b> a.n. ${esc(dst.account_holder)}`], ['Nominal disetujui', r.refund_amount ? rupiah(r.refund_amount) : null], ['Ref. transfer', dst.reference || null]].filter(x => x[1] !== null))}</div>
      <div class="card"><h3>Bukti pembeli</h3>${App.evidenceHtml(r.evidences)}</div>
      <div class="card"><h3>Tanggapan penjual</h3>${r.seller_response ? `<p>${esc(r.seller_response)}</p><small>${dt(r.seller_responded_at)}</small>` : '<p class="muted">Belum ada tanggapan.</p>'}</div>
      ${r.admin_decision_note ? `<div class="card"><h3>Keputusan admin</h3><p>${esc(r.admin_decision_note)}</p></div>` : ''}
      <div class="card"><h3>Riwayat</h3>${App.logsHtml(r.logs)}</div>
      ${open ? `<div class="stickybar"><span class="muted">Bandingkan bukti pembeli dengan deskripsi produk dan tanggapan penjual.</span><div class="actions">
        ${r.status !== 'under_review' ? `<button class="btn outline" data-act="refund.review" data-id="${r.id}">Mulai tinjau</button>` : ''}
        <button class="btn danger outline" data-act="refund.reject" data-id="${r.id}">Tolak</button><button class="btn" data-act="refund.approve" data-id="${r.id}" data-total="${r.transaction.total_amount}">Setujui</button></div></div>` : ''}
      ${r.status === 'approved' ? `<div class="stickybar"><span class="muted">Transfer <b>${rupiah(r.refund_amount)}</b> ke rekening pembeli di atas, lalu catat nomor referensinya.</span><button class="btn" data-act="refund.complete" data-id="${r.id}">Tandai sudah ditransfer</button></div>` : ''}`;
  });
  App.actions['refund.review'] = async el => { await App.post(`/admin/refunds/${el.dataset.id}/review`); toast('Pengajuan mulai ditinjau.', 'ok'); App.navigate(); };
  App.actions['refund.reject'] = el => modal('Tolak refund', noteForm({ form: 'refund.reject', data: { id: el.dataset.id }, label: 'Alasan penolakan', btn: 'Tolak refund', danger: true, ph: 'Jelaskan alasannya; pembeli dan penjual akan melihat catatan ini' }));
  App.forms['refund.reject'] = async f => { await App.post(`/admin/refunds/${f.dataset.id}/reject`, { body: { admin_decision_note: vals(f).note } }); done(f, 'Refund ditolak. Transaksi dilanjutkan ke penyelesaian.'); };
  App.actions['refund.approve'] = el => modal('Setujui refund', noteForm({ form: 'refund.approve', data: { id: el.dataset.id }, label: 'Catatan keputusan (opsional)', required: false, btn: 'Setujui refund',
    extra: `<div class="field"><label>Nominal refund (Rp)</label><input type="number" name="amount" min="1" max="${esc(el.dataset.total)}" placeholder="Kosongkan = refund penuh ${rupiah(el.dataset.total)}"><div class="hint">Isi lebih kecil dari total untuk refund sebagian.</div></div>` }));
  App.forms['refund.approve'] = async f => {
    const d = vals(f), body = { admin_decision_note: d.note || null }; if (d.amount) body.refund_amount = +d.amount;
    await App.post(`/admin/refunds/${f.dataset.id}/approve`, { body }); done(f, 'Refund disetujui.');
  };
  App.actions['refund.complete'] = el => modal('Tandai refund selesai', `<form data-form="refund.complete" data-id="${el.dataset.id}">
    <div class="field"><label>Nomor referensi transfer</label><input type="text" name="reference" required maxlength="100" placeholder="Nomor bukti transfer"></div>
    <label><input type="checkbox" name="restock"> Kembalikan barang ke stok (hanya berlaku untuk refund penuh)</label>
    <div class="form-error mt-s"></div><div class="modal-foot"><button type="button" class="btn outline" data-close>Batal</button><button class="btn">Tandai selesai</button></div></form>`);
  App.forms['refund.complete'] = async f => { const d = vals(f); await App.post(`/admin/refunds/${f.dataset.id}/complete`, { body: { reference: d.reference, restock: !!d.restock } }); done(f, 'Refund selesai.'); };

  /* ---------- pencairan dana ---------- */
  R('/admin/pencairan', App.tablePage({
    title: 'Pencairan dana', sub: 'Transfer dilakukan di luar sistem (internet banking / dashboard Xendit), lalu dicatat di sini.',
    filters: [{ name: 'status', label: 'Status', options: Object.entries(App.L.payout).map(([k, m]) => [k, m[0]]) }, { name: 'seller', label: 'Slug toko', ph: 'toko-abc' }],
    load: q => App.get('/admin/payouts', { query: { status: q.status, seller: q.seller, page: q.page } }),
    empty: 'Tidak ada pencairan',
    cols: [
      { h: 'Toko', c: r => `<b>${esc(r.seller ? r.seller.store_name : '-')}</b><span class="sub">${esc(r.transaction ? r.transaction.invoice_number : '')}</span>` },
      { h: 'Rekening tujuan', c: r => r.bank_account ? `${esc(r.bank_account.bank_name)} <b>${esc(r.bank_account.account_number)}</b><span class="sub">a.n. ${esc(r.bank_account.account_holder)}</span>` : '<span class="muted">Belum ada rekening</span>' },
      { h: 'Dana diterima', c: r => `<b class="nowrap">${rupiah(r.net_amount)}</b>${+r.fee ? `<span class="sub">potongan ${rupiah(r.fee)}</span>` : ''}` },
      { h: 'Status', c: r => badge('payout', r.status) + (r.reference ? `<span class="sub">Ref. ${esc(r.reference)}</span>` : '') + (r.note ? `<span class="sub">${esc(r.note)}</span>` : '') },
      { h: '', cls: 'right', c: r => `<div class="actions" style="justify-content:flex-end">${['pending', 'failed'].includes(r.status) && r.bank_account ? `<button class="btn outline sm" data-act="po.process" data-id="${r.id}">Proses</button>` : ''}
        ${['pending', 'processing'].includes(r.status) ? `<button class="btn sm" data-act="po.paid" data-id="${r.id}">Tandai dibayar</button><button class="btn danger outline sm" data-act="po.failed" data-id="${r.id}">Gagal</button>` : ''}</div>` },
    ],
  }));
  App.actions['po.process'] = async el => { await App.post(`/admin/payouts/${el.dataset.id}/process`); toast('Pencairan diproses.', 'ok'); App.navigate(); };
  App.actions['po.paid'] = el => modal('Tandai sudah dibayar', `<form data-form="po.paid" data-id="${el.dataset.id}"><div class="field"><label>Nomor referensi transfer</label><input type="text" name="reference" required maxlength="100"></div>
    <div class="form-error"></div><div class="modal-foot"><button type="button" class="btn outline" data-close>Batal</button><button class="btn">Simpan</button></div></form>`);
  App.forms['po.paid'] = async f => { await App.post(`/admin/payouts/${f.dataset.id}/mark-paid`, { body: { reference: vals(f).reference } }); done(f, 'Pencairan ditandai dibayar. Penjual diberi tahu.'); };
  App.actions['po.failed'] = el => modal('Tandai pencairan gagal', noteForm({ form: 'po.failed', data: { id: el.dataset.id }, label: 'Alasan', btn: 'Tandai gagal', danger: true, ph: 'Contoh: nomor rekening tidak valid' }));
  App.forms['po.failed'] = async f => { await App.post(`/admin/payouts/${f.dataset.id}/mark-failed`, { body: { note: vals(f).note } }); done(f, 'Pencairan ditandai gagal.'); };

  /* ---------- pengguna ---------- */
  R('/admin/pengguna', App.tablePage({
    title: 'Pengguna', sub: 'Menonaktifkan akun memutus semua sesi login dan menyembunyikan toko dari etalase.',
    filters: [{ name: 'q', label: 'Nama / email', ph: 'Cari pengguna' }, { name: 'role', label: 'Peran', options: [['buyer', 'Pembeli'], ['seller', 'Penjual'], ['admin', 'Admin']] }, { name: 'active', label: 'Status akun', options: [['1', 'Aktif'], ['0', 'Nonaktif']] }],
    load: q => App.get('/admin/users', { query: { q: q.q, role: q.role, active: q.active, page: q.page } }),
    empty: 'Pengguna tidak ditemukan',
    cols: [
      { h: 'Nama', c: r => `<b>${esc(r.name)}</b><span class="sub">${esc(r.email)}</span>` }, { h: 'Peran', c: r => ({ admin: 'Admin', seller: 'Penjual', buyer: 'Pembeli' }[r.role] || r.role) + (r.store_name ? `<span class="sub">${esc(r.store_name)}</span>` : '') },
      { h: 'HP', c: r => esc(r.phone || '-') }, { h: 'Bergabung', c: r => dd(r.created_at) }, { h: 'Status', c: r => r.is_active ? '<span class="badge ok">Aktif</span>' : '<span class="badge danger">Nonaktif</span>' },
      { h: '', cls: 'right', c: r => r.role === 'admin' ? '' : r.is_active ? `<button class="btn danger outline sm" data-act="user.off" data-id="${r.id}">Nonaktifkan</button>` : `<button class="btn outline sm" data-act="user.on" data-id="${r.id}">Aktifkan</button>` },
    ],
  }));
  App.actions['user.off'] = async el => { if (await App.confirm('Nonaktifkan akun ini? Pengguna langsung keluar dari semua perangkat.', { danger: true, ok: 'Nonaktifkan' })) { await App.post(`/admin/users/${el.dataset.id}/deactivate`); toast('Akun dinonaktifkan.', 'ok'); App.navigate(); } };
  App.actions['user.on'] = async el => { await App.post(`/admin/users/${el.dataset.id}/activate`); toast('Akun diaktifkan.', 'ok'); App.navigate(); };

  /* ---------- laporan ---------- */
  let reportCache = {};
  R('/admin/laporan', App.tablePage({
    title: 'Laporan pengguna', sub: 'Laporan produk atau pengguna dari pembeli dan penjual.',
    filters: [{ name: 'status', label: 'Status', options: Object.entries(App.L.report).map(([k, m]) => [k, m[0]]) }],
    load: async q => { const r = await App.get('/admin/reports', { query: { status: q.status, page: q.page } }); reportCache = Object.fromEntries(r.data.map(x => [x.id, x])); return r; },
    empty: 'Tidak ada laporan',
    cols: [
      { h: 'Laporan', c: r => `<b>${esc(App.REPORT_REASON[r.reason] || r.reason)}</b><span class="sub">${dt(r.created_at)} · oleh ${esc(r.reporter ? r.reporter.name : '-')}</span>` },
      { h: 'Terlapor', c: r => (r.reported_user ? esc(r.reported_user.name) + `<span class="sub">${esc(r.reported_user.role)}</span>` : '-') + (r.product ? `<span class="sub">Produk: <a href="#/produk/${esc(r.product.slug)}">${esc(r.product.name)}</a></span>` : '') },
      { h: 'Penjelasan', c: r => `<span style="display:block;max-width:340px">${esc(r.description)}</span>${r.admin_note ? `<span class="sub">Catatan admin: ${esc(r.admin_note)}</span>` : ''}` },
      { h: 'Status', c: r => badge('report', r.status) },
      { h: '', cls: 'right', c: r => ['resolved', 'dismissed'].includes(r.status) ? '' : `<button class="btn outline sm" data-act="report.handle" data-id="${r.id}">Tangani</button>` },
    ],
  }));
  App.actions['report.handle'] = el => {
    const r = reportCache[el.dataset.id];
    modal('Tangani laporan', `<form data-form="report.handle" data-id="${el.dataset.id}"><p class="muted">${esc(r ? r.description : '')}</p>
      <div class="field"><label>Status</label><select name="status">${opts([['reviewed', 'Sedang ditinjau'], ['resolved', 'Selesai (laporan benar)'], ['dismissed', 'Ditolak (laporan tidak terbukti)']])}</select></div>
      <div class="field"><label>Catatan <span class="muted">(wajib untuk selesai / ditolak, dikirim ke pelapor)</span></label><textarea name="note" placeholder="Tindakan yang diambil"></textarea></div>
      <p class="hint muted">Untuk memblokir produk atau menonaktifkan akun, gunakan menu Produk atau Pengguna.</p>
      <div class="form-error"></div><div class="modal-foot"><button type="button" class="btn outline" data-close>Batal</button><button class="btn">Simpan</button></div></form>`);
  };
  App.forms['report.handle'] = async f => { const d = vals(f); await App.patch('/admin/reports/' + f.dataset.id, { body: { status: d.status, admin_note: d.note || null } }); done(f, 'Laporan diperbarui.'); };

  /* ---------- ulasan ---------- */
  R('/admin/ulasan', App.tablePage({
    title: 'Ulasan', sub: 'Hapus ulasan yang melanggar aturan; rating toko dihitung ulang otomatis.',
    load: q => App.get('/admin/reviews', { query: { page: q.page } }), empty: 'Belum ada ulasan',
    cols: [
      { h: 'Toko', c: r => esc(r.store ? r.store.store_name : '-') }, { h: 'Pembeli', c: r => esc(r.buyer_name || '-') }, { h: 'Rating', c: r => App.stars(r.rating) },
      { h: 'Komentar', c: r => `<span style="display:block;max-width:380px">${r.comment ? esc(r.comment) : '<span class="muted">-</span>'}</span>` }, { h: 'Tanggal', c: r => dd(r.created_at) },
      { h: '', cls: 'right', c: r => `<button class="btn danger outline sm" data-act="rev.del" data-id="${r.id}">Hapus</button>` },
    ],
  }));
  App.actions['rev.del'] = async el => { if (await App.confirm('Hapus ulasan ini?', { danger: true, ok: 'Hapus' })) { await App.delete('/admin/reviews/' + el.dataset.id); toast('Ulasan dihapus.', 'ok'); App.navigate(); } };

  R('/admin/notifikasi', App.notificationsPage);
})();
