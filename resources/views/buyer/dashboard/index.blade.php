@extends('layouts.app')

@section('title', 'Katalog Barang Bekas Medan')
@section('page-title', 'Katalog Marketplace Kota Medan')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">

<style>
    .tm-wrap {
        --tm-navy: #0B1220;
        --tm-blue: #2563EB;
        --tm-blue-dark: #1D4ED8;
        --tm-amber: #F59E0B;
        --tm-ink: #0F172A;
        --tm-muted: #64748B;
        --tm-line: #E2E8F0;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        color: var(--tm-ink);
    }
    .tm-wrap h1, .tm-wrap h2, .tm-wrap h3, .tm-wrap h4, .tm-wrap h5, .tm-wrap .tm-display {
        font-family: 'Sora', 'Plus Jakarta Sans', sans-serif;
        letter-spacing: -0.02em;
    }

    /* ---------- HERO ---------- */
    .tm-hero {
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        padding: 56px 48px;
        color: #fff;
        background:
            radial-gradient(600px 300px at 90% -10%, rgba(59,130,246,.55), transparent 60%),
            radial-gradient(500px 300px at 0% 110%, rgba(245,158,11,.25), transparent 60%),
            linear-gradient(135deg, #0B1220 0%, #12234F 55%, #1E3A8A 100%);
    }
    .tm-hero::after {
        content: "";
        position: absolute; inset: 0;
        background-image: radial-gradient(rgba(255,255,255,.09) 1px, transparent 1px);
        background-size: 22px 22px;
        mask-image: linear-gradient(to left, #000, transparent 70%);
        -webkit-mask-image: linear-gradient(to left, #000, transparent 70%);
        pointer-events: none;
    }
    .tm-hero > * { position: relative; z-index: 1; }
    .tm-eyebrow {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 6px 14px; border-radius: 999px;
        background: rgba(255,255,255,.1);
        border: 1px solid rgba(255,255,255,.18);
        font-size: .78rem; font-weight: 600;
        backdrop-filter: blur(6px);
    }
    .tm-eyebrow i { color: var(--tm-amber); }
    .tm-hero h1 {
        font-size: clamp(1.9rem, 4vw, 3rem);
        font-weight: 800; line-height: 1.1;
        margin: 18px 0 12px;
    }
    .tm-hero h1 span {
        background: linear-gradient(90deg, #FCD34D, #F59E0B);
        -webkit-background-clip: text; background-clip: text;
        color: transparent;
    }
    .tm-hero p.lead-sm { color: rgba(255,255,255,.72); max-width: 560px; font-size: 1rem; }

    .tm-search {
        display: flex; gap: 8px; align-items: center;
        max-width: 640px; margin-top: 26px;
        padding: 8px; border-radius: 18px;
        background: #fff;
        box-shadow: 0 20px 40px -12px rgba(0,0,0,.45);
    }
    .tm-search i.bi-search { color: var(--tm-muted); margin-left: 14px; font-size: 1.05rem; }
    .tm-search input {
        flex: 1; border: 0; outline: 0; background: transparent;
        padding: 12px 6px; font-size: .98rem; color: var(--tm-ink); min-width: 0;
    }
    .tm-search button {
        border: 0; border-radius: 12px; padding: 12px 26px;
        font-weight: 700; color: #1a1200;
        background: linear-gradient(180deg, #FBBF24, #F59E0B);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .tm-search button:hover { transform: translateY(-1px); box-shadow: 0 8px 18px -6px rgba(245,158,11,.7); }

    .tm-trust { display: flex; flex-wrap: wrap; gap: 10px 26px; margin-top: 26px; }
    .tm-trust div { display: flex; align-items: center; gap: 8px; font-size: .85rem; color: rgba(255,255,255,.85); font-weight: 500; }
    .tm-trust i { color: #34D399; font-size: 1.05rem; }

    /* ---------- SECTION HEAD ---------- */
    .tm-head { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 12px; margin: 36px 0 16px; }
    .tm-head h2 { font-size: 1.35rem; font-weight: 700; margin: 0; }
    .tm-head small { color: var(--tm-muted); }

    /* ---------- KATEGORI ---------- */
    .tm-cats { display: flex; gap: 10px; overflow-x: auto; padding: 4px 2px 10px; scrollbar-width: none; }
    .tm-cats::-webkit-scrollbar { display: none; }
    .tm-cat {
        flex: 0 0 auto;
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 18px; border-radius: 14px;
        border: 1px solid var(--tm-line); background: #fff;
        font-size: .88rem; font-weight: 600; color: #334155;
        transition: all .18s ease; cursor: pointer;
    }
    .tm-cat i { font-size: 1.05rem; color: var(--tm-blue); }
    .tm-cat:hover { border-color: #BFDBFE; background: #EFF6FF; transform: translateY(-1px); }
    .tm-cat.active {
        background: var(--tm-navy); border-color: var(--tm-navy); color: #fff;
        box-shadow: 0 10px 20px -10px rgba(11,18,32,.7);
    }
    .tm-cat.active i { color: #FCD34D; }

    /* ---------- KARTU PRODUK ---------- */
    .tm-card {
        position: relative; height: 100%;
        display: flex; flex-direction: column;
        background: #fff; border: 1px solid var(--tm-line);
        border-radius: 20px; overflow: hidden;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }
    .tm-card:hover {
        transform: translateY(-6px);
        border-color: #BFDBFE;
        box-shadow: 0 24px 40px -22px rgba(30,64,175,.45);
    }
    .tm-media { position: relative; aspect-ratio: 4 / 3; overflow: hidden; background: linear-gradient(135deg,#E2E8F0,#F1F5F9); }
    .tm-media img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
    .tm-card:hover .tm-media img { transform: scale(1.07); }

    .tm-verified {
        position: absolute; top: 12px; left: 12px;
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 10px; border-radius: 999px;
        background: rgba(255,255,255,.95); color: #047857;
        font-size: .7rem; font-weight: 700;
        box-shadow: 0 6px 14px -6px rgba(0,0,0,.35);
    }
    .tm-wish {
        position: absolute; top: 10px; right: 10px;
        width: 36px; height: 36px; border-radius: 50%;
        display: grid; place-items: center; border: 0;
        background: rgba(255,255,255,.95); color: #475569;
        box-shadow: 0 6px 14px -6px rgba(0,0,0,.35);
        transition: transform .15s ease, color .15s ease;
    }
    .tm-wish:hover { transform: scale(1.1); color: #E11D48; }
    .tm-wish.on { color: #E11D48; }

    .tm-body { padding: 16px 16px 18px; display: flex; flex-direction: column; flex: 1; }
    .tm-loc { display: flex; align-items: center; gap: 5px; font-size: .75rem; color: var(--tm-muted); font-weight: 500; }
    .tm-title {
        margin: 6px 0 10px; font-size: .95rem; font-weight: 600; line-height: 1.35; color: var(--tm-ink);
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        min-height: 2.6em;
    }
    .tm-price { font-family: 'Sora', sans-serif; font-weight: 700; font-size: 1.15rem; color: var(--tm-blue-dark); letter-spacing: -0.02em; }

    .tm-cond { margin: 12px 0 14px; }
    .tm-cond-top { display: flex; justify-content: space-between; font-size: .72rem; font-weight: 600; color: var(--tm-muted); margin-bottom: 5px; }
    .tm-cond-bar { height: 6px; border-radius: 999px; background: #E2E8F0; overflow: hidden; }
    .tm-cond-bar span { display: block; height: 100%; border-radius: 999px; background: linear-gradient(90deg,#34D399,#10B981); }
    .tm-cond-bar span.mid { background: linear-gradient(90deg,#FBBF24,#F59E0B); }

    .tm-cta {
        margin-top: auto;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        padding: 11px 14px; border-radius: 12px;
        font-size: .85rem; font-weight: 700; text-decoration: none;
        color: var(--tm-blue-dark); background: #EFF6FF;
        transition: all .18s ease;
    }
    .tm-card:hover .tm-cta, .tm-cta:hover { background: var(--tm-blue); color: #fff; }

    /* ---------- KOSONG ---------- */
    .tm-empty { display: none; text-align: center; padding: 56px 16px; border: 2px dashed var(--tm-line); border-radius: 20px; color: var(--tm-muted); }
    .tm-empty i { font-size: 2.4rem; color: #CBD5E1; }

    /* ---------- KEUNGGULAN ---------- */
    .tm-feat { height: 100%; padding: 24px; border-radius: 20px; background: #fff; border: 1px solid var(--tm-line); }
    .tm-feat .ico {
        width: 48px; height: 48px; border-radius: 14px; display: grid; place-items: center;
        font-size: 1.3rem; margin-bottom: 14px;
    }
    .tm-feat h6 { font-family: 'Sora', sans-serif; font-weight: 700; margin-bottom: 6px; }
    .tm-feat p { color: var(--tm-muted); font-size: .88rem; margin: 0; }

    @@media (max-width: 767px) {
        .tm-hero { padding: 36px 22px; border-radius: 20px; }
        .tm-search button { padding: 12px 16px; }
    }
</style>

@php
    $categories = [
        ['key' => 'all',        'label' => 'Semua',            'icon' => 'bi-grid-fill'],
        ['key' => 'elektronik', 'label' => 'Elektronik',       'icon' => 'bi-laptop'],
        ['key' => 'pakaian',    'label' => 'Pakaian & Sepatu', 'icon' => 'bi-bag-heart'],
        ['key' => 'otomotif',   'label' => 'Otomotif',         'icon' => 'bi-bicycle'],
        ['key' => 'hobi',       'label' => 'Hobi & Olahraga',  'icon' => 'bi-headphones'],
        ['key' => 'rumah',      'label' => 'Perabotan Rumah',  'icon' => 'bi-house-heart'],
    ];

    // Data dummy. Nanti ganti dengan data dari controller.
    $products = [
        ['name' => 'MacBook Pro M1 2020 8/256GB Pemakaian Normal', 'price' => 11500000, 'loc' => 'Medan Helvetia', 'cond' => 95, 'cat' => 'elektronik', 'verified' => true,  'img' => 'photo-1517336714731-489689fd1ca8'],
        ['name' => 'Samsung Galaxy S21 Ultra 5G Mulus Fullset',     'price' => 7800000,  'loc' => 'Medan Amplas',   'cond' => 90, 'cat' => 'elektronik', 'verified' => true,  'img' => 'photo-1580910051074-3eb694886505'],
        ['name' => 'Headphone Wireless Noise Cancelling',           'price' => 950000,   'loc' => 'Medan Johor',    'cond' => 88, 'cat' => 'hobi',       'verified' => true,  'img' => 'photo-1505740420928-5e560c06d30e'],
        ['name' => 'Jam Tangan Analog Klasik Original',             'price' => 1250000,  'loc' => 'Medan Baru',     'cond' => 92, 'cat' => 'pakaian',    'verified' => false, 'img' => 'photo-1523275335684-37898b6baf30'],
        ['name' => 'Sepatu Sneakers Running Size 42',               'price' => 450000,   'loc' => 'Medan Selayang', 'cond' => 80, 'cat' => 'pakaian',    'verified' => true,  'img' => 'photo-1542291026-7eec264c27ff'],
        ['name' => 'Sepeda Lipat Aluminium Siap Pakai',             'price' => 2300000,  'loc' => 'Medan Sunggal',  'cond' => 85, 'cat' => 'otomotif',   'verified' => true,  'img' => 'photo-1485965120184-e220f721d03e'],
        ['name' => 'Sofa Minimalis 2 Seater Bahan Linen',           'price' => 1800000,  'loc' => 'Medan Tuntungan','cond' => 78, 'cat' => 'rumah',      'verified' => false, 'img' => 'photo-1555041469-a586c61ea9bc'],
        ['name' => 'Sneakers Casual Putih Hampir Baru',             'price' => 380000,   'loc' => 'Medan Petisah',  'cond' => 94, 'cat' => 'pakaian',    'verified' => true,  'img' => 'photo-1491553895911-0055eca6402d'],
    ];
@endphp

<div class="tm-wrap">

    {{-- ================= HERO ================= --}}
    <section class="tm-hero">
        <span class="tm-eyebrow"><i class="bi bi-shield-fill-check"></i> Marketplace barang bekas terpercaya di Medan</span>

        <h1>Temukan barang bekas <span>berkualitas</span>,<br class="d-none d-md-block"> dengan rasa aman.</h1>
        <p class="lead-sm mb-0">Setiap penjual diverifikasi, setiap transaksi terlindungi. Langsung antar di sekitar Kota Medan.</p>

        <div class="tm-search">
            <i class="bi bi-search"></i>
            <input id="tmSearch" type="text" placeholder="Cari laptop, HP, sepatu, sepeda...">
            <button type="button" id="tmSearchBtn">Cari</button>
        </div>

        <div class="tm-trust">
            <div><i class="bi bi-patch-check-fill"></i> Penjual terverifikasi</div>
            <div><i class="bi bi-lock-fill"></i> Pembayaran aman</div>
            <div><i class="bi bi-geo-alt-fill"></i> Antar area Medan</div>
        </div>
    </section>

    {{-- ================= KATEGORI ================= --}}
    <div class="tm-head">
        <div>
            <h2>Jelajahi Kategori</h2>
            <small>Pilih kategori untuk mempersempit pencarian</small>
        </div>
    </div>

    <div class="tm-cats" id="tmCats">
        @foreach($categories as $c)
            <button type="button" class="tm-cat {{ $loop->first ? 'active' : '' }}" data-cat="{{ $c['key'] }}">
                <i class="bi {{ $c['icon'] }}"></i> {{ $c['label'] }}
            </button>
        @endforeach
    </div>

    {{-- ================= PRODUK ================= --}}
    <div class="tm-head">
        <div>
            <h2>Rekomendasi Terbaru di Medan</h2>
            <small id="tmCount">{{ count($products) }} produk ditemukan</small>
        </div>
    </div>

    <div class="row g-3 g-lg-4" id="tmGrid">
        @foreach($products as $p)
            <div class="col-6 col-md-4 col-xl-3 tm-item" data-cat="{{ $p['cat'] }}" data-name="{{ strtolower($p['name']) }}">
                <article class="tm-card">
                    <div class="tm-media">
                        <img
                            src="https://images.unsplash.com/{{ $p['img'] }}?w=600&auto=format&fit=crop&q=70"
                            alt="{{ $p['name'] }}"
                            loading="lazy"
                            onerror="this.style.display='none'"
                        >

                        @if($p['verified'])
                            <span class="tm-verified"><i class="bi bi-patch-check-fill"></i> Verified</span>
                        @endif

                        <button type="button" class="tm-wish" aria-label="Simpan ke wishlist">
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>

                    <div class="tm-body">
                        <div class="tm-loc"><i class="bi bi-geo-alt-fill"></i> {{ $p['loc'] }}</div>
                        <h3 class="tm-title">{{ $p['name'] }}</h3>
                        <div class="tm-price">Rp{{ number_format($p['price'], 0, ',', '.') }}</div>

                        <div class="tm-cond">
                            <div class="tm-cond-top"><span>Kondisi barang</span><span>{{ $p['cond'] }}%</span></div>
                            <div class="tm-cond-bar"><span class="{{ $p['cond'] < 85 ? 'mid' : '' }}" style="width: {{ $p['cond'] }}%"></span></div>
                        </div>

                        <a href="{{ route('buyer.cart.index') }}" class="tm-cta">
                            <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                        </a>
                    </div>
                </article>
            </div>
        @endforeach
    </div>

    <div class="tm-empty" id="tmEmpty">
        <i class="bi bi-search"></i>
        <h5 class="mt-3 mb-1">Produk tidak ditemukan</h5>
        <p class="mb-0">Coba kata kunci lain atau pilih kategori yang berbeda.</p>
    </div>

    {{-- ================= KEUNGGULAN ================= --}}
    <div class="tm-head">
        <div>
            <h2>Kenapa belanja di TrustMarket?</h2>
        </div>
    </div>

    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-md-4">
            <div class="tm-feat">
                <div class="ico" style="background:#ECFDF5;color:#059669"><i class="bi bi-patch-check-fill"></i></div>
                <h6>Penjual Terverifikasi</h6>
                <p>Identitas penjual diperiksa Admin sebelum tokonya boleh berjualan.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="tm-feat">
                <div class="ico" style="background:#EFF6FF;color:#2563EB"><i class="bi bi-lock-fill"></i></div>
                <h6>Transaksi Terlindungi</h6>
                <p>Dana baru diteruskan ke penjual setelah barang kamu terima dengan baik.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="tm-feat">
                <div class="ico" style="background:#FFFBEB;color:#D97706"><i class="bi bi-geo-alt-fill"></i></div>
                <h6>Dekat dan Cepat</h6>
                <p>Fokus di Kota Medan, jadi barang sampai lebih cepat dan bisa dicek langsung.</p>
            </div>
        </div>
    </div>

</div>

<script>
    (function () {
        var cats   = document.querySelectorAll('#tmCats .tm-cat');
        var items  = document.querySelectorAll('#tmGrid .tm-item');
        var input  = document.getElementById('tmSearch');
        var btn    = document.getElementById('tmSearchBtn');
        var empty  = document.getElementById('tmEmpty');
        var count  = document.getElementById('tmCount');
        var active = 'all';

        function apply() {
            var q = (input.value || '').trim().toLowerCase();
            var shown = 0;

            items.forEach(function (el) {
                var okCat  = active === 'all' || el.dataset.cat === active;
                var okText = !q || el.dataset.name.indexOf(q) !== -1;
                var show   = okCat && okText;
                el.style.display = show ? '' : 'none';
                if (show) shown++;
            });

            empty.style.display = shown === 0 ? 'block' : 'none';
            count.textContent = shown + ' produk ditemukan';
        }

        cats.forEach(function (c) {
            c.addEventListener('click', function () {
                cats.forEach(function (x) { x.classList.remove('active'); });
                c.classList.add('active');
                active = c.dataset.cat;
                apply();
            });
        });

        input.addEventListener('input', apply);
        btn.addEventListener('click', apply);
        input.addEventListener('keydown', function (e) { if (e.key === 'Enter') apply(); });

        document.querySelectorAll('.tm-wish').forEach(function (w) {
            w.addEventListener('click', function () {
                w.classList.toggle('on');
                var i = w.querySelector('i');
                i.className = w.classList.contains('on') ? 'bi bi-heart-fill' : 'bi bi-heart';
            });
        });
    })();
</script>

@endsection