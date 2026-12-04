<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

@php
    $showSearch = $showSearch ?? true;

    $conditionMap = [
        'like_new'     => ['Seperti Baru',    'ok'],
        'good'         => ['Kondisi Baik',    'good'],
        'fair'         => ['Cukup Baik',      'warn'],
        'needs_repair' => ['Perlu Perbaikan', 'bad'],
    ];

    $icons = [
        'tag'      => 'M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3zM6 6h.008v.008H6V6z',
        'desktop'  => 'M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25',
        'phone'    => 'M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3',
        'bag'      => 'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z',
        'truck'    => 'M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12',
        'home'     => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25',
        'sparkles' => 'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z',
        'box'      => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
        'grid'     => 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z',
        'shield'   => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z',
        'check'    => 'M4.5 12.75l6 6 9-13.5',
        'search'   => 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z',
        'chat'     => 'M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.076-4.076a1.526 1.526 0 011.037-.443 48.282 48.282 0 005.68-.494c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z',
    ];

    $iconFor = function ($name) use ($icons) {
        $n = strtolower((string) $name);
        $map = [
            'elektronik' => 'desktop', 'laptop' => 'desktop', 'komputer' => 'desktop',
            'gadget' => 'phone', 'ponsel' => 'phone', 'handphone' => 'phone',
            'pakaian' => 'bag', 'fashion' => 'bag', 'sepatu' => 'bag',
            'otomotif' => 'truck', 'motor' => 'truck', 'mobil' => 'truck', 'sepeda' => 'truck',
            'rumah' => 'home', 'perabot' => 'home', 'furnitur' => 'home', 'dapur' => 'home',
            'hobi' => 'sparkles', 'olahraga' => 'sparkles', 'musik' => 'sparkles', 'game' => 'sparkles',
        ];
        foreach ($map as $keyword => $key) {
            if (str_contains($n, $keyword)) {
                return $icons[$key];
            }
        }
        return $icons['tag'];
    };

    $slides = [
        [
            'kicker' => 'Marketplace barang bekas',
            'title'  => 'Barang bekas pilihan, harga bersahabat',
            'text'   => 'Temukan barang berkualitas dari penjual yang identitasnya sudah diperiksa Admin.',
            'cta'    => 'Belanja Sekarang',
            'href'   => '#produk',
            'icon'   => 'bag',
            'points' => ['Beragam kategori pilihan', 'Harga lebih hemat', 'Stok tampil jelas'],
        ],
        [
            'kicker' => 'Penjual terverifikasi',
            'title'  => 'Belanja lebih tenang bersama penjual terverifikasi',
            'text'   => 'Setiap toko melewati pemeriksaan identitas oleh Admin sebelum boleh berjualan.',
            'cta'    => 'Lihat Kategori',
            'href'   => '#kategori',
            'icon'   => 'shield',
            'points' => ['Identitas diperiksa Admin', 'Toko aktif setelah disetujui', 'Transaksi tercatat di sistem'],
        ],
        [
            'kicker' => 'Kondisi barang jelas',
            'title'  => 'Cek kondisi barang sebelum kamu membeli',
            'text'   => 'Status kondisi ditampilkan di setiap produk, dari seperti baru sampai perlu perbaikan.',
            'cta'    => 'Cara Belanja',
            'href'   => '#cara',
            'icon'   => 'check',
            'points' => ['Label kondisi di tiap produk', 'Informasi stok real time', 'Pantau pesanan dari akunmu'],
        ],
    ];

    $productItems  = collect(method_exists($products, 'items') ? $products->items() : $products);
    $productCount  = method_exists($products, 'total') ? $products->total() : $productItems->count();
    $totalProducts = (int) $categories->sum('products_count');
    $activeCat     = request('category');
    $activeSearch  = trim((string) request('search'));
    $activeCatName = $activeCat ? optional($categories->firstWhere('slug', $activeCat))->name : null;
@endphp

<style>
html { scroll-behavior: smooth; }

.mk-page, .mk {
    --red: #D6232A; --red-d: #B31B21; --red-soft: #FDECEC; --red-line: #F5C6C8;
    --ink: #1F2530; --mut: #6B7280; --line: #E8E9ED; --bg: #F7F7F9;
    --lav: #EFEAFB;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    color: var(--ink); -webkit-font-smoothing: antialiased;
}
.mk, .mk *, .mk *::before, .mk *::after { box-sizing: border-box; }
.mk a { text-decoration: none; color: inherit; }
.mk h1, .mk h2, .mk h3 { margin: 0; }
.mk p { margin: 0; }
.mk svg { display: block; }
.mk { max-width: 1240px; margin: 0 auto; padding: 24px 24px 24px; }

/* ---------- TOMBOL ---------- */
.mk-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 24px; border: 0; border-radius: 10px; cursor: pointer; font: inherit; font-size: .9rem; font-weight: 700; color: #fff !important; background: var(--red); transition: background .15s, box-shadow .15s; }
.mk-btn:hover { background: var(--red-d); box-shadow: 0 8px 18px -10px rgba(214,35,42,.9); }
.mk-btn:focus-visible { outline: 3px solid var(--red-line); outline-offset: 2px; }
.mk-btn svg { width: 17px; height: 17px; }
.mk-btn-line { color: var(--red) !important; background: #fff; border: 1.5px solid var(--red); }
.mk-btn-line:hover { color: #fff !important; background: var(--red); }

/* ---------- PENCARIAN ---------- */
.mk-search { display: flex; max-width: 720px; margin: 0 auto 20px; border: 1.5px solid var(--line); border-radius: 12px; background: #fff; overflow: hidden; transition: border-color .15s, box-shadow .15s; }
.mk-search:focus-within { border-color: var(--red); box-shadow: 0 0 0 4px var(--red-soft); }
.mk-search input { flex: 1; min-width: 0; padding: 13px 16px; border: 0; outline: 0; background: transparent; font: inherit; font-size: .92rem; color: var(--ink); }
.mk-search button { display: flex; align-items: center; gap: 8px; padding: 0 24px; border: 0; cursor: pointer; font: inherit; font-size: .88rem; font-weight: 700; color: #fff; background: var(--red); }
.mk-search button:hover { background: var(--red-d); }
.mk-search button svg { width: 18px; height: 18px; }

/* ---------- BANNER ---------- */
.mk-banner { position: relative; border-radius: 20px; background: linear-gradient(115deg, #FFF1F0 0%, #FBEAF1 48%, #EFEAFB 100%); border: 1px solid #F1E4EA; overflow: hidden; }
.mk-slides { display: grid; }
.mk-slide { grid-area: 1 / 1; display: grid; grid-template-columns: 1.1fr .9fr; align-items: center; gap: 32px; min-height: 330px; padding: 44px 84px; opacity: 0; visibility: hidden; transition: opacity .5s ease, visibility .5s; }
.mk-slide.on { opacity: 1; visibility: visible; }
.mk-kicker { display: inline-block; padding: 6px 14px; border-radius: 999px; font-size: .74rem; font-weight: 700; color: var(--red); background: #fff; border: 1px solid var(--red-line); }
.mk-slide h2 { margin-top: 16px; font-family: 'Lora', Georgia, serif; font-size: clamp(1.6rem, 3.3vw, 2.5rem); font-weight: 700; line-height: 1.2; color: #2A1B2E; }
.mk-slide-copy > p { max-width: 460px; margin-top: 12px; font-size: .96rem; line-height: 1.7; color: #5B5164; }
.mk-slide-copy .mk-btn { margin-top: 24px; }

.mk-panel { padding: 24px; border-radius: 18px; background: #fff; border: 1px solid #F0E6EC; box-shadow: 0 18px 36px -26px rgba(80,40,90,.45); }
.mk-panel-ico { width: 54px; height: 54px; display: grid; place-items: center; border-radius: 16px; color: var(--red); background: var(--red-soft); }
.mk-panel-ico svg { width: 28px; height: 28px; }
.mk-panel ul { margin: 18px 0 0; padding: 0; list-style: none; display: grid; gap: 12px; }
.mk-panel li { display: flex; align-items: center; gap: 10px; font-size: .88rem; font-weight: 600; color: #3B3344; }
.mk-panel li i { width: 22px; height: 22px; flex-shrink: 0; display: grid; place-items: center; border-radius: 50%; color: #fff; background: #1F9D55; }
.mk-panel li i svg { width: 12px; height: 12px; }

.mk-arrow { position: absolute; top: 50%; z-index: 3; width: 44px; height: 44px; display: grid; place-items: center; margin-top: -22px; border: 0; border-radius: 50%; cursor: pointer; color: #3B3344; background: #fff; box-shadow: 0 8px 18px -8px rgba(40,20,50,.5); transition: all .15s; }
.mk-arrow:hover { color: #fff; background: var(--red); }
.mk-arrow svg { width: 19px; height: 19px; }
.mk-prev { left: 20px; } .mk-next { right: 20px; }
.mk-dots { position: absolute; bottom: 16px; left: 0; right: 0; z-index: 3; display: flex; justify-content: center; gap: 8px; }
.mk-dots button { width: 9px; height: 9px; padding: 0; border: 0; border-radius: 999px; cursor: pointer; background: #D9CFE0; transition: all .2s; }
.mk-dots button.on { width: 26px; background: var(--red); }

/* ---------- STRIP KEPERCAYAAN ---------- */
.mk-strip { display: grid; grid-template-columns: repeat(3, 1fr); margin-top: 20px; border: 1px solid var(--line); border-radius: 16px; background: #fff; }
.mk-strip > div { display: flex; align-items: center; gap: 14px; padding: 18px 22px; }
.mk-strip > div + div { border-left: 1px solid var(--line); }
.mk-strip-ico { width: 42px; height: 42px; flex-shrink: 0; display: grid; place-items: center; border-radius: 12px; color: var(--red); background: var(--red-soft); }
.mk-strip-ico svg { width: 21px; height: 21px; }
.mk-strip strong { font-size: .88rem; }
.mk-strip p { margin-top: 2px; font-size: .76rem; color: var(--mut); line-height: 1.5; }

/* ---------- JUDUL SECTION ---------- */
.mk-sec { padding-top: 52px; scroll-margin-top: 110px; }
.mk-title { text-align: center; margin-bottom: 26px; }
.mk-title h2 { font-family: 'Lora', Georgia, serif; font-size: clamp(1.4rem, 2.6vw, 1.9rem); font-weight: 700; }
.mk-bar { display: block; width: 56px; height: 4px; margin: 12px auto 0; border-radius: 4px; background: var(--red); }
.mk-title p { margin-top: 12px; font-size: .88rem; color: var(--mut); }

/* ---------- KATEGORI ---------- */
.mk-cats { display: flex; gap: 14px; padding: 4px 2px 10px; overflow-x: auto; scrollbar-width: thin; }
.mk-cats::-webkit-scrollbar { height: 6px; }
.mk-cats::-webkit-scrollbar-thumb { background: #E1E2E8; border-radius: 6px; }
.mk-cat { flex: 0 0 112px; display: flex; flex-direction: column; align-items: center; gap: 10px; padding: 16px 8px 14px; border: 1.5px solid var(--line); border-radius: 16px; text-align: center; background: #fff; transition: all .15s; }
.mk-cat-ico { width: 52px; height: 52px; display: grid; place-items: center; border-radius: 50%; color: var(--red); background: var(--red-soft); transition: all .15s; }
.mk-cat-ico svg { width: 25px; height: 25px; }
.mk-cat strong { font-size: .8rem; line-height: 1.25; }
.mk-cat small { margin-top: -6px; font-size: .7rem; color: var(--mut); }
.mk-cat:hover { border-color: var(--red); transform: translateY(-3px); box-shadow: 0 14px 24px -18px rgba(214,35,42,.8); }
.mk-cat.on { border-color: var(--red); background: var(--red); color: #fff; }
.mk-cat.on .mk-cat-ico { color: var(--red); background: #fff; }
.mk-cat.on small { color: rgba(255,255,255,.8); }

/* ---------- FILTER ---------- */
.mk-filters { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 8px; margin-bottom: 22px; }
.mk-chip { display: inline-flex; align-items: center; gap: 8px; padding: 7px 14px; border-radius: 999px; font-size: .78rem; font-weight: 600; color: var(--red); background: var(--red-soft); border: 1px solid var(--red-line); }
.mk-chip:hover { background: #FBDADB; }
.mk-reset { padding: 7px 6px; font-size: .78rem; font-weight: 700; color: var(--mut); text-decoration: underline !important; }

/* ---------- KARTU PRODUK ---------- */
.mk-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; }
.mk-card { display: flex; flex-direction: column; overflow: hidden; border: 1px solid var(--line); border-radius: 14px; background: #fff; transition: transform .2s, box-shadow .2s, border-color .2s; }
.mk-card:hover { transform: translateY(-4px); border-color: var(--red-line); box-shadow: 0 20px 34px -26px rgba(214,35,42,.7); }
.mk-media { position: relative; display: block; aspect-ratio: 1 / 1; overflow: hidden; background: #F0F0F4; }
.mk-media img { width: 100%; height: 100%; object-fit: cover; }
.mk-noimg { width: 100%; height: 100%; display: grid; place-items: center; color: #C3C4CE; }
.mk-noimg svg { width: 50px; height: 50px; }
.mk-tag { position: absolute; top: 10px; left: 10px; padding: 4px 10px; border-radius: 6px; font-size: .68rem; font-weight: 700; }
.mk-tag-ok { color: #15703A; background: #DDF5E6; } .mk-tag-good { color: #1D4ED8; background: #DCE8FF; }
.mk-tag-warn { color: #8A5A00; background: #FFF1C2; } .mk-tag-bad { color: #A32A1B; background: #FFE0DC; }
.mk-low { position: absolute; bottom: 10px; left: 10px; padding: 4px 10px; border-radius: 6px; font-size: .68rem; font-weight: 800; color: #fff; background: var(--red); }
.mk-sold { position: absolute; inset: 0; display: grid; place-items: center; font-weight: 800; color: #fff; background: rgba(31,37,48,.6); }

.mk-body { display: flex; flex-direction: column; flex: 1; padding: 14px; }
.mk-pcat { font-size: .68rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--mut); }
.mk-body h3 { margin-top: 6px; min-height: 2.7em; font-size: .92rem; font-weight: 600; line-height: 1.35; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.mk-body h3 a:hover { color: var(--red); }
.mk-price { margin-top: 10px; font-size: 1.15rem; font-weight: 800; color: var(--red); letter-spacing: -0.01em; }
.mk-stock { display: flex; align-items: center; gap: 6px; margin-top: 6px; font-size: .75rem; font-weight: 600; color: var(--mut); }
.mk-stock i { width: 7px; height: 7px; border-radius: 50%; }
.mk-stock i.ok { background: #16A34A; } .mk-stock i.low { background: #F59E0B; } .mk-stock i.out { background: #DC2626; }
.mk-body .mk-btn { width: 100%; margin-top: 14px; padding: 11px 14px; font-size: .85rem; }
.mk-btn-off { background: #C9CBD3; pointer-events: none; }

.mk-pager { display: flex; justify-content: center; margin-top: 30px; }
.mk-empty { padding: 56px 20px; text-align: center; color: var(--mut); background: #fff; border: 1.5px dashed #D9DBE3; border-radius: 16px; }
.mk-empty svg { width: 48px; height: 48px; margin: 0 auto; color: #C3C4CE; }
.mk-empty h3 { margin-top: 14px; font-size: 1.1rem; color: var(--ink); }
.mk-empty p { margin: 6px 0 20px; font-size: .9rem; }

/* ---------- CARA BELANJA ---------- */
.mk-how { padding: 40px 32px; border-radius: 20px; background: var(--red-soft); border: 1px solid #F8DADB; }
.mk-steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin: 0; padding: 0; list-style: none; }
.mk-steps li { padding: 22px 18px; border-radius: 14px; text-align: center; background: #fff; border: 1px solid #F1E3E4; }
.mk-steps li > span { width: 38px; height: 38px; display: grid; place-items: center; margin: 0 auto; border-radius: 50%; font-weight: 800; color: #fff; background: var(--red); }
.mk-steps strong { display: block; margin-top: 14px; font-size: .95rem; }
.mk-steps p { margin-top: 6px; font-size: .8rem; line-height: 1.6; color: var(--mut); }

/* ---------- RESPONSIF ---------- */
@@media (max-width: 1080px) {
    .mk-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .mk-steps { grid-template-columns: repeat(2, 1fr); }
}
@@media (max-width: 900px) {
    .mk-slide { grid-template-columns: 1fr; min-height: 0; padding: 34px 64px 52px; }
    .mk-panel { display: none; }
    .mk-strip { grid-template-columns: 1fr; }
    .mk-strip > div + div { border-left: 0; border-top: 1px solid var(--line); }
}
@@media (max-width: 760px) {
    .mk-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
}
@@media (max-width: 560px) {
    .mk { padding: 14px 14px 16px; }
    .mk-slide { padding: 28px 22px 50px; }
    .mk-arrow { display: none; }
    .mk-body { padding: 11px; }
    .mk-body h3 { font-size: .82rem; }
    .mk-price { font-size: 1rem; }
    .mk-how { padding: 26px 16px; }
    .mk-steps { grid-template-columns: 1fr; }
    .mk-sec { padding-top: 40px; }
    .mk-search button span { display: none; }
}
@@media (prefers-reduced-motion: reduce) {
    .mk-slide, .mk-card, .mk-cat { transition: none; }
    html { scroll-behavior: auto; }
}
</style>

<div class="mk">

    {{-- ================= PENCARIAN (hanya jika layout tidak punya) ================= --}}
    @if($showSearch)
        <form action="{{ route('buyer.home') }}#produk" method="GET" class="mk-search">
            <input type="text" name="search" value="{{ $activeSearch }}" placeholder="Cari laptop, HP, sepatu, sepeda...">
            @if($activeCat)
                <input type="hidden" name="category" value="{{ $activeCat }}">
            @endif
            <button type="submit">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['search'] }}"/></svg>
                <span>Cari</span>
            </button>
        </form>
    @endif

    {{-- ================= BANNER ================= --}}
    <section class="mk-banner" id="mkBanner" aria-roledescription="carousel">
        <div class="mk-slides">
            @foreach($slides as $s)
                <div class="mk-slide {{ $loop->first ? 'on' : '' }}">
                    <div class="mk-slide-copy">
                        <span class="mk-kicker">{{ $s['kicker'] }}</span>
                        <h2>{{ $s['title'] }}</h2>
                        <p>{{ $s['text'] }}</p>
                        <a href="{{ $s['href'] }}" class="mk-btn">
                            {{ $s['cta'] }}
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                        </a>
                    </div>

                    <div class="mk-panel" aria-hidden="true">
                        <span class="mk-panel-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons[$s['icon']] }}"/></svg>
                        </span>
                        <ul>
                            @foreach($s['points'] as $pt)
                                <li>
                                    <i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['check'] }}"/></svg></i>
                                    {{ $pt }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>

        <button type="button" class="mk-arrow mk-prev" id="mkPrev" aria-label="Sebelumnya">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button type="button" class="mk-arrow mk-next" id="mkNext" aria-label="Berikutnya">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7"/></svg>
        </button>

        <div class="mk-dots" id="mkDots">
            @foreach($slides as $s)
                <button type="button" class="{{ $loop->first ? 'on' : '' }}" aria-label="Slide {{ $loop->iteration }}"></button>
            @endforeach
        </div>
    </section>

    {{-- ================= STRIP KEPERCAYAAN ================= --}}
    <div class="mk-strip">
        <div>
            <span class="mk-strip-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['shield'] }}"/></svg></span>
            <div><strong>Penjual Terverifikasi</strong><p>Identitas diperiksa Admin.</p></div>
        </div>
        <div>
            <span class="mk-strip-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['box'] }}"/></svg></span>
            <div><strong>{{ number_format($totalProducts) }} Produk Tersedia</strong><p>Di {{ number_format($categories->count()) }} kategori pilihan.</p></div>
        </div>
        <div>
            <span class="mk-strip-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['chat'] }}"/></svg></span>
            <div><strong>Transaksi Terpantau</strong><p>Lacak pesanan dari akunmu.</p></div>
        </div>
    </div>

    {{-- ================= KATEGORI ================= --}}
    @if($categories->isNotEmpty())
        <section class="mk-sec" id="kategori">
            <div class="mk-title">
                <h2>Belanja Berdasarkan Kategori</h2>
                <span class="mk-bar"></span>
            </div>

            <div class="mk-cats">
                <a href="{{ route('buyer.home') }}#produk" class="mk-cat {{ !$activeCat ? 'on' : '' }}">
                    <span class="mk-cat-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['grid'] }}"/></svg></span>
                    <strong>Semua</strong>
                    <small>{{ number_format($totalProducts) }} produk</small>
                </a>

                @foreach($categories as $category)
                    <a href="{{ route('buyer.home', ['category' => $category->slug]) }}#produk"
                       class="mk-cat {{ $activeCat === $category->slug ? 'on' : '' }}">
                        <span class="mk-cat-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $iconFor($category->name) }}"/></svg></span>
                        <strong>{{ $category->name }}</strong>
                        <small>{{ number_format($category->products_count) }} produk</small>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ================= PRODUK ================= --}}
    <section class="mk-sec" id="produk">
        <div class="mk-title">
            <h2>
                @if($activeSearch)
                    Hasil untuk “{{ $activeSearch }}”
                @elseif($activeCatName)
                    {{ $activeCatName }}
                @else
                    Produk Terbaru
                @endif
            </h2>
            <span class="mk-bar"></span>
            <p>{{ number_format($productCount) }} produk ditemukan</p>
        </div>

        @if($activeSearch || $activeCat)
            <div class="mk-filters">
                @if($activeSearch)
                    <a href="{{ route('buyer.home', array_filter(['category' => $activeCat])) }}#produk" class="mk-chip">
                        “{{ \Illuminate\Support\Str::limit($activeSearch, 18) }}” <span>&times;</span>
                    </a>
                @endif
                @if($activeCat)
                    <a href="{{ route('buyer.home', array_filter(['search' => $activeSearch])) }}#produk" class="mk-chip">
                        {{ $activeCatName ?? $activeCat }} <span>&times;</span>
                    </a>
                @endif
                <a href="{{ route('buyer.home') }}#produk" class="mk-reset">Reset filter</a>
            </div>
        @endif

        @if($productItems->isNotEmpty())
            <div class="mk-grid">
                @foreach($productItems as $product)
                    @php
                        $cond      = $conditionMap[$product->item_condition] ?? ['Barang Bekas', 'good'];
                        $stock     = (int) $product->stock;
                        $detailUrl = Route::has('buyer.products.show') ? route('buyer.products.show', $product) : '#produk';
                    @endphp

                    <article class="mk-card">
                        <a href="{{ $detailUrl }}" class="mk-media" aria-label="{{ $product->name }}">
                            @if($product->primaryImage && $product->primaryImage->image_path)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($product->primaryImage->image_path) }}"
                                     alt="{{ $product->name }}" loading="lazy">
                            @else
                                <div class="mk-noimg"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['box'] }}"/></svg></div>
                            @endif

                            <span class="mk-tag mk-tag-{{ $cond[1] }}">{{ $cond[0] }}</span>

                            @if($stock <= 0)
                                <span class="mk-sold">Stok Habis</span>
                            @elseif($stock <= 3)
                                <span class="mk-low">Sisa {{ $stock }}</span>
                            @endif
                        </a>

                        <div class="mk-body">
                            <span class="mk-pcat">{{ $product->category?->name ?? 'Lainnya' }}</span>
                            <h3><a href="{{ $detailUrl }}">{{ $product->name }}</a></h3>
                            <div class="mk-price">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</div>

                            <div class="mk-stock">
                                <i class="{{ $stock > 3 ? 'ok' : ($stock > 0 ? 'low' : 'out') }}"></i>
                                {{ $stock > 0 ? 'Stok tersedia: '.$stock : 'Stok habis' }}
                            </div>

                            @if($stock > 0)
                                <a href="{{ $detailUrl }}" class="mk-btn">Lihat Detail</a>
                            @else
                                <span class="mk-btn mk-btn-off">Stok Habis</span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @if(is_object($products) && method_exists($products, 'hasPages') && $products->hasPages())
                <div class="mk-pager">{{ $products->withQueryString()->links() }}</div>
            @endif
        @else
            <div class="mk-empty">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icons['search'] }}"/></svg>
                <h3>Produk belum ditemukan</h3>
                <p>Coba kata kunci lain atau pilih kategori yang berbeda.</p>
                <a href="{{ route('buyer.home') }}#produk" class="mk-btn">Lihat Semua Produk</a>
            </div>
        @endif
    </section>

    {{-- ================= CARA BELANJA ================= --}}
    <section class="mk-sec" id="cara">
        <div class="mk-how">
            <div class="mk-title">
                <h2>Cara Belanja di TrustMarket</h2>
                <span class="mk-bar"></span>
                <p>Empat langkah mudah dari cari barang sampai pesanan sampai.</p>
            </div>

            <ol class="mk-steps">
                <li><span>1</span><strong>Cari barang</strong><p>Ketik nama barang atau pilih kategori.</p></li>
                <li><span>2</span><strong>Cek kondisinya</strong><p>Baca kondisi, stok, dan kategori produk.</p></li>
                <li><span>3</span><strong>Pesan dan bayar</strong><p>Selesaikan pesanan lewat sistem TrustMarket.</p></li>
                <li><span>4</span><strong>Pantau pesanan</strong><p>Lihat perkembangan transaksi dari akunmu.</p></li>
            </ol>
        </div>
    </section>

</div>

<script>
(function () {
    var root = document.getElementById('mkBanner');
    if (!root) return;

    var slides = root.querySelectorAll('.mk-slide');
    var dots   = root.querySelectorAll('#mkDots button');
    var index  = 0;
    var timer  = null;

    function show(i) {
        index = (i + slides.length) % slides.length;
        slides.forEach(function (s, n) { s.classList.toggle('on', n === index); });
        dots.forEach(function (d, n) { d.classList.toggle('on', n === index); });
    }
    function start() { stop(); timer = setInterval(function () { show(index + 1); }, 5500); }
    function stop()  { if (timer) { clearInterval(timer); timer = null; } }

    document.getElementById('mkPrev').addEventListener('click', function () { show(index - 1); start(); });
    document.getElementById('mkNext').addEventListener('click', function () { show(index + 1); start(); });
    dots.forEach(function (d, n) { d.addEventListener('click', function () { show(n); start(); }); });

    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);

    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) start();
})();
</script>