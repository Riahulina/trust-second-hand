@extends('layouts.base')

@section('title', 'Beranda')

@section('body')

<script>document.documentElement.classList.add('lp-js');</script>

@php
    $user = auth()->user();

    $accountRoute = match ($user?->role) {
        'admin' => 'admin.dashboard',
        'buyer' => 'buyer.home',
        'seller' => 'dashboard',
        default => 'login',
    };

    $i = [
        'shield' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z',
        'search' => 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z',
        'trend'  => 'M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941',
        'check'  => 'M4.5 12.75l6 6 9-13.5',
        'arrow'  => 'M5 12h14m-6-6l6 6-6 6',
        'menu'   => 'M4 6h16M4 12h16M4 18h16',
        'bag'    => 'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z',
        'card'   => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z',
    ];

    /* ------------------------------------------------------------
       Ilustrasi produk (SVG bawaan, tanpa file gambar).
       Jika ada foto asli di public/images/landing/, foto dipakai otomatis.
       ------------------------------------------------------------ */
    $art = [];

    $art['laptop'] = <<<'SVG'
<svg class="art" viewBox="0 0 200 150" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Laptop">
<defs>
<linearGradient id="lid__ID__" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#EEF0F5"/><stop offset="1" stop-color="#C5CAD5"/></linearGradient>
<linearGradient id="scr__ID__" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#4F6BFF"/><stop offset=".55" stop-color="#9B5CF6"/><stop offset="1" stop-color="#F472B6"/></linearGradient>
<linearGradient id="bas__ID__" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#E4E7EE"/><stop offset="1" stop-color="#B4BAC7"/></linearGradient>
<radialGradient id="sh__ID__" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#000" stop-opacity=".30"/><stop offset="1" stop-color="#000" stop-opacity="0"/></radialGradient>
<pattern id="kp__ID__" width="5" height="3.2" patternUnits="userSpaceOnUse"><rect x=".4" y=".4" width="4.2" height="2.4" rx=".6" fill="#8D93A2"/></pattern>
</defs>
<ellipse cx="100" cy="129" rx="94" ry="9" fill="url(#sh__ID__)"/>
<rect x="30" y="12" width="140" height="92" rx="8" fill="url(#lid__ID__)"/>
<rect x="30.4" y="12.4" width="139.2" height="91.2" rx="7.6" fill="none" stroke="#fff" stroke-opacity=".75" stroke-width=".8"/>
<rect x="35" y="17" width="130" height="82" rx="4.5" fill="#0A0C11"/>
<rect x="38" y="20" width="124" height="76" rx="2.5" fill="url(#scr__ID__)"/>
<path d="M38 74 C62 58 82 86 108 70 S146 60 162 68 V96 H38 Z" fill="#fff" opacity=".14"/>
<path d="M38 84 C60 74 86 96 112 82 S148 76 162 82 V96 H38 Z" fill="#fff" opacity=".12"/>
<rect x="38" y="20" width="124" height="5" fill="#000" opacity=".22"/>
<circle cx="43" cy="22.5" r="1.2" fill="#fff" opacity=".85"/>
<rect x="64" y="34" width="52" height="34" rx="3" fill="#fff" opacity=".9"/>
<rect x="64" y="34" width="52" height="6" rx="3" fill="#E7E9F0"/>
<circle cx="68" cy="37" r="1.1" fill="#F87171"/><circle cx="72" cy="37" r="1.1" fill="#FBBF24"/><circle cx="76" cy="37" r="1.1" fill="#34D399"/>
<rect x="68" y="45" width="30" height="2.6" rx="1.3" fill="#C9CEDA"/>
<rect x="68" y="51" width="42" height="2.6" rx="1.3" fill="#DADDE6"/>
<rect x="68" y="57" width="24" height="2.6" rx="1.3" fill="#DADDE6"/>
<rect x="120" y="42" width="28" height="22" rx="3" fill="#fff" opacity=".28"/>
<rect x="72" y="85" width="56" height="9" rx="4.5" fill="#fff" opacity=".38"/>
<rect x="76" y="87" width="5" height="5" rx="1.4" fill="#F87171"/><rect x="84" y="87" width="5" height="5" rx="1.4" fill="#FBBF24"/><rect x="92" y="87" width="5" height="5" rx="1.4" fill="#34D399"/><rect x="100" y="87" width="5" height="5" rx="1.4" fill="#60A5FA"/><rect x="108" y="87" width="5" height="5" rx="1.4" fill="#C084FC"/><rect x="116" y="87" width="5" height="5" rx="1.4" fill="#F9FAFB"/>
<path d="M38 20 H112 L84 96 H38 Z" fill="#fff" opacity=".07"/>
<circle cx="100" cy="18.4" r=".9" fill="#3A3F4D"/>
<rect x="26" y="103" width="148" height="3.5" rx="1.7" fill="#9FA5B3"/>
<path d="M18 106.5 H182 L188 119 Q189 122 185 122 H15 Q11 122 12 119 Z" fill="url(#bas__ID__)"/>
<path d="M26 108 H174 L178.5 116 H21.5 Z" fill="#CFD3DC"/>
<path d="M31 109.2 H169 L172.2 113.6 H27.8 Z" fill="url(#kp__ID__)"/>
<rect x="88" y="114.4" width="24" height="2.4" rx="1" fill="#B5BAC6"/>
<rect x="85" y="106.5" width="30" height="2" rx="1" fill="#AEB3C0"/>
</svg>
SVG;

    $art['sneaker'] = <<<'SVG'
<svg class="art" viewBox="0 0 200 150" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Sepatu sneakers">
<defs>
<linearGradient id="up__ID__" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#F2585D"/><stop offset="1" stop-color="#C23038"/></linearGradient>
<linearGradient id="so__ID__" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FFFFFF"/><stop offset="1" stop-color="#D3D7E2"/></linearGradient>
<radialGradient id="sh__ID__" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#000" stop-opacity=".30"/><stop offset="1" stop-color="#000" stop-opacity="0"/></radialGradient>
</defs>
<ellipse cx="100" cy="128" rx="86" ry="8" fill="url(#sh__ID__)"/>
<path d="M18 104 H184 V112 Q184 119 175 119 H28 Q18 119 18 108 Z" fill="url(#so__ID__)"/>
<path d="M18 104 H184" stroke="#C9CDD9" stroke-width="2"/>
<path d="M30 113 H172" stroke="#E1E4EC" stroke-width="1.6" stroke-dasharray="3 3"/>
<path d="M22 104 L26 58 Q27 48 38 48 H60 Q68 48 74 56 L86 72 Q94 80 108 82 L152 88 Q184 92 184 104 Z" fill="url(#up__ID__)"/>
<path d="M22 104 L24 78 Q40 86 58 84 L78 80 L86 72 L74 56 Q68 48 60 48 L38 48 Q27 48 26 58 Z" fill="#000" opacity=".12"/>
<path d="M40 50 Q52 46 62 52 L74 62" stroke="#fff" stroke-opacity=".5" stroke-width="1.6" fill="none" stroke-linecap="round"/>
<path d="M62 62 L78 74 M72 55 L88 69 M82 51 L98 66" stroke="#fff" stroke-width="3.2" stroke-linecap="round"/>
<path d="M120 86 Q158 88 182 100" stroke="#fff" stroke-width="4" fill="none" stroke-linecap="round"/>
<path d="M152 88 Q184 90 184 104 H152 Z" fill="#fff" opacity=".94"/>
<path d="M104 82 Q118 90 150 96" stroke="#fff" stroke-opacity=".35" stroke-width="2" fill="none" stroke-linecap="round"/>
</svg>
SVG;

    $art['phone'] = <<<'SVG'
<svg class="art" viewBox="0 0 200 150" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Smartphone">
<defs>
<linearGradient id="bd__ID__" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#6A6E7B"/><stop offset=".5" stop-color="#2A2D36"/><stop offset="1" stop-color="#4E5260"/></linearGradient>
<linearGradient id="sc__ID__" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FDBA74"/><stop offset=".45" stop-color="#F472B6"/><stop offset="1" stop-color="#6366F1"/></linearGradient>
<radialGradient id="sh__ID__" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#000" stop-opacity=".30"/><stop offset="1" stop-color="#000" stop-opacity="0"/></radialGradient>
</defs>
<ellipse cx="100" cy="141" rx="50" ry="6" fill="url(#sh__ID__)"/>
<rect x="65.5" y="34" width="2" height="10" rx="1" fill="#3A3E4A"/><rect x="65.5" y="48" width="2" height="14" rx="1" fill="#3A3E4A"/><rect x="132.5" y="44" width="2" height="18" rx="1" fill="#3A3E4A"/>
<rect x="67" y="6" width="66" height="128" rx="14" fill="url(#bd__ID__)"/>
<rect x="69" y="8" width="62" height="124" rx="12" fill="#0A0C11"/>
<rect x="72" y="11" width="56" height="118" rx="10" fill="url(#sc__ID__)"/>
<path d="M72 96 C86 84 100 108 128 90 V129 H72 Z" fill="#fff" opacity=".16"/>
<rect x="90" y="15" width="20" height="5.5" rx="2.75" fill="#0A0C11"/>
<rect x="84" y="30" width="32" height="9" rx="3" fill="#fff" opacity=".92"/>
<rect x="77" y="47" width="21" height="21" rx="5" fill="#fff" opacity=".36"/><rect x="102" y="47" width="21" height="21" rx="5" fill="#fff" opacity=".36"/>
<circle cx="84" cy="82" r="5.5" fill="#fff" opacity=".9"/><circle cx="100" cy="82" r="5.5" fill="#34D399"/><circle cx="116" cy="82" r="5.5" fill="#FBBF24"/>
<circle cx="84" cy="97" r="5.5" fill="#60A5FA"/><circle cx="100" cy="97" r="5.5" fill="#F87171"/><circle cx="116" cy="97" r="5.5" fill="#fff" opacity=".9"/>
<rect x="77" y="111" width="46" height="14" rx="7" fill="#fff" opacity=".32"/>
<path d="M72 11 H102 L78 129 H72 Z" fill="#fff" opacity=".09"/>
</svg>
SVG;

    $art['bike'] = <<<'SVG'
<svg class="art" viewBox="0 0 200 150" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Sepeda lipat">
<ellipse cx="100" cy="130" rx="82" ry="5" fill="#000" opacity=".10"/>
<circle cx="48" cy="100" r="26" fill="none" stroke="#2B3040" stroke-width="5"/>
<circle cx="152" cy="100" r="26" fill="none" stroke="#2B3040" stroke-width="5"/>
<circle cx="48" cy="100" r="3" fill="#2B3040"/><circle cx="152" cy="100" r="3" fill="#2B3040"/>
<path d="M48 100 L94 102 L82 62 Z" fill="none" stroke="#E5484D" stroke-width="5" stroke-linejoin="round"/>
<path d="M82 68 L132 72" stroke="#E5484D" stroke-width="5" stroke-linecap="round"/>
<path d="M152 100 L136 50" stroke="#E5484D" stroke-width="5" stroke-linecap="round"/>
<path d="M126 46 H146" stroke="#2B3040" stroke-width="5" stroke-linecap="round"/>
<path d="M72 56 H92" stroke="#2B3040" stroke-width="7" stroke-linecap="round"/>
<circle cx="94" cy="102" r="6" fill="#C7CCD8" stroke="#2B3040" stroke-width="3"/>
</svg>
SVG;

    $art['headphone'] = <<<'SVG'
<svg class="art" viewBox="0 0 200 150" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Headphone">
<ellipse cx="100" cy="134" rx="62" ry="5" fill="#000" opacity=".10"/>
<path d="M54 92 V78 A46 46 0 0 1 146 78 V92" fill="none" stroke="#2B3040" stroke-width="9" stroke-linecap="round"/>
<rect x="40" y="82" width="26" height="46" rx="12" fill="#E5484D"/>
<rect x="134" y="82" width="26" height="46" rx="12" fill="#E5484D"/>
<rect x="46" y="92" width="14" height="26" rx="7" fill="#B8353A"/>
<rect x="140" y="92" width="14" height="26" rx="7" fill="#B8353A"/>
</svg>
SVG;

    $art['camera'] = <<<'SVG'
<svg class="art" viewBox="0 0 200 150" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Kamera">
<ellipse cx="100" cy="132" rx="70" ry="5" fill="#000" opacity=".10"/>
<path d="M76 40 L84 28 H116 L124 40 Z" fill="#2B3040"/>
<rect x="34" y="38" width="132" height="84" rx="12" fill="#3A4157"/>
<rect x="34" y="38" width="132" height="22" rx="12" fill="#2B3040"/>
<circle cx="100" cy="86" r="31" fill="#C7CCD8"/>
<circle cx="100" cy="86" r="24" fill="#2B3040"/>
<circle cx="100" cy="86" r="14" fill="#4F5BD5"/>
<circle cx="93" cy="79" r="4" fill="#fff" opacity=".7"/>
<rect x="46" y="46" width="14" height="8" rx="3" fill="#E5484D"/>
<circle cx="148" cy="50" r="4" fill="#FFD27A"/>
</svg>
SVG;

    /* Mengembalikan SVG dengan ID gradient unik (aman dipakai berkali-kali di halaman). */
    $svgCounter = 0;
    $svg = function (string $key) use ($art, &$svgCounter) {
        $svgCounter++;
        return str_replace('__ID__', 'a' . $svgCounter, $art[$key]);
    };

    /* Contoh produk (dipakai jika belum ada produk dari database).
       'photo' = lokasi foto asli di folder public; jika file ada, foto dipakai. */
    $demo = [
        ['name' => 'Laptop Bekas',    'art' => 'laptop',    'cond' => 'Seperti Baru', 'tone' => 'ok',   'price' => 'Rp4.500.000', 'bg' => '#FDECEC', 'cat' => 'Elektronik', 'photo' => 'https://down-id.img.susercontent.com/file/id-11134207-7r98t-llnjqhfkmu988d'],
        ['name' => 'Sepatu Sneakers', 'art' => 'sneaker',   'cond' => 'Kondisi Baik', 'tone' => 'good', 'price' => 'Rp350.000',   'bg' => '#EFEAFB', 'cat' => 'Sepatu',     'photo' => 'https://img.lazcdn.com/g/p/63dba6de0f2561e94b22c4f87a5c5362.jpg_720x720q80.jpg'],
        ['name' => 'Smartphone',      'art' => 'phone',     'cond' => 'Seperti Baru', 'tone' => 'ok',   'price' => 'Rp2.800.000', 'bg' => '#EAF3FF', 'cat' => 'Gadget',     'photo' => 'https://media.dinomarket.com/docs/imgTD/2024-12/DM_B4F18EB0-98E8-71CA-FF57DBDAC42F2154_ll.jpg'],
        ['name' => 'Sepeda Lipat',    'art' => 'bike',      'cond' => 'Cukup Baik',   'tone' => 'warn', 'price' => 'Rp1.900.000', 'bg' => '#FFF3E0', 'cat' => 'Otomotif',   'photo' => 'https://img.lazcdn.com/g/p/ddd722fcff9a89799231af6db59dd6d1.jpg_720x720q80.jpg'],
        ['name' => 'Headphone',       'art' => 'headphone', 'cond' => 'Kondisi Baik', 'tone' => 'good', 'price' => 'Rp450.000',   'bg' => '#FDECEC', 'cat' => 'Gadget',     'photo' => 'https://new-edifier-us-oss.edifier.com/images/20250703/f518e8f63e600f463518572b3bf3f19a.png'],
        ['name' => 'Kamera Mirrorless', 'art' => 'camera',  'cond' => 'Seperti Baru', 'tone' => 'ok',   'price' => 'Rp5.200.000', 'bg' => '#EFEAFB', 'cat' => 'Hobi & Olahraga', 'photo' => 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full//94/MTA-2041797/sony_sony-alpha-a7-iii-kit-28-70mm-kamera-mirrorless---black_full05.jpg'],
    ];

    foreach ($demo as $k => $m) {
        $photo = $m['photo'] ?? null;

        if ($photo && preg_match('#^https?://#i', $photo)) {
            $demo[$k]['photo'] = $photo;                       // URL gambar penuh
        } elseif ($photo && file_exists(public_path($photo))) {
            $demo[$k]['photo'] = asset($photo);                // file di folder public
        } else {
            $demo[$k]['photo'] = null;                         // pakai ilustrasi
        }

        $demo[$k]['url'] = $user ? route($accountRoute) : route('login');
        $demo[$k]['store'] = null;
    }

    /* Produk asli dari database (opsional, dikirim dari route) */
    $realProducts = isset($featuredProducts) ? collect($featuredProducts) : collect();
    $useReal = $realProducts->isNotEmpty();

    $toneColors = ['#FDECEC', '#EFEAFB', '#EAF3FF', '#FFF3E0'];

    if ($useReal) {
        $cards = $realProducts->values()->map(function ($p, $idx) use ($toneColors, $user, $accountRoute) {
            $path = data_get($p, 'primaryImage.image_path');
            $cond = trim(ucwords(str_replace('_', ' ', (string) data_get($p, 'condition', data_get($p, 'condition_status', '')))));

            return [
                'name'  => data_get($p, 'name', data_get($p, 'title', 'Produk')),
                'cat'   => data_get($p, 'category.name'),
                'price' => 'Rp' . number_format((float) data_get($p, 'price', 0), 0, ',', '.'),
                'cond'  => $cond ?: null,
                'tone'  => 'good',
                'bg'    => $toneColors[$idx % 4],
                'photo' => $path ? \Illuminate\Support\Facades\Storage::disk('public')->url($path) : null,
                'art'   => null,
                'store' => data_get($p, 'sellerProfile.store_name'),
                'url'   => ($user?->role === 'buyer' && \Illuminate\Support\Facades\Route::has('buyer.products.show'))
                    ? route('buyer.products.show', data_get($p, 'id'))
                    : ($user ? route($accountRoute) : route('login')),
            ];
        })->all();
    } else {
        $cards = $demo;
    }

    $heroCards = array_slice($demo, 0, 4);

    $cats = ['Elektronik', 'Pakaian', 'Sepatu', 'Gadget', 'Otomotif', 'Hobi & Olahraga', 'Perabotan Rumah', 'Buku & Alat Tulis'];

    $trust = [
        ['shield', 'Penjual Terverifikasi', 'Identitas diperiksa Admin'],
        ['search', 'Info Produk Jelas', 'Kondisi & deskripsi transparan'],
        ['card',   'Pembayaran via Sistem', 'Transaksi tercatat rapi'],
        ['trend',  'Transaksi Terpantau', 'Status & riwayat mudah dilihat'],
    ];
@endphp

<div class="lp">

    {{-- ================= HEADER ================= --}}
    <header class="lp-header" id="lpHeader">
        <div class="lp-wrap lp-header-in">

            <a href="{{ url('/') }}" class="lp-brand">
                <span class="lp-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $i['shield'] }}"/></svg>
                </span>
                <span class="lp-name">Trust<b>Market</b></span>
            </a>

            <nav class="lp-nav" id="lpNav">
                <a href="#beranda" data-link="beranda">Beranda</a>
                <a href="#produk" data-link="produk">Produk</a>
                <a href="#keunggulan" data-link="keunggulan">Keunggulan</a>
                <a href="#cara" data-link="cara">Cara Kerja</a>
                <a href="#tentang" data-link="tentang">Tentang Kami</a>

                <div class="lp-nav-cta">
                    @auth
                        <a href="{{ route($accountRoute) }}" class="lp-btn lp-btn-line">
                            {{ $user->name }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="lp-btn">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="lp-btn lp-btn-line">Masuk</a>
                        <a href="{{ route('register') }}" class="lp-btn">Daftar Sekarang</a>
                    @endauth
                </div>
            </nav>

            <div class="lp-actions">
                @auth
                    <a href="{{ route($accountRoute) }}" class="lp-account">
                        <span>{{ $user->name }}</span>
                        <small>{{ ucfirst($user->role) }}</small>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="lp-btn">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="lp-login">Masuk</a>
                    <a href="{{ route('register') }}" class="lp-btn">Daftar Sekarang</a>
                @endauth
            </div>

            <button type="button" class="lp-burger" id="lpBurger" aria-label="Buka menu" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $i['menu'] }}"/></svg>
            </button>
        </div>
    </header>

    <main>

        {{-- ================= HERO ================= --}}
        <section class="lp-hero" id="beranda">
            <span class="lp-blob lp-blob-a"></span>
            <span class="lp-blob lp-blob-b"></span>

            <div class="lp-wrap lp-hero-in">

                <div class="lp-hero-copy">
                    <span class="lp-badge" data-reveal style="--d:.05s">
                        <i></i> Marketplace Barang Bekas
                    </span>

                    <h1 data-reveal style="--d:.15s">
                        Temukan Barang Favoritmu,
                        <span>Dengan Transaksi Lebih Aman.</span>
                    </h1>

                    <p data-reveal style="--d:.25s">
                        Jual dan beli barang bekas berkualitas dengan lebih percaya diri.
                        TRUSTMARKET menghadirkan informasi produk yang jelas, verifikasi
                        penjual, dan pemantauan transaksi untuk pengalaman belanja yang lebih nyaman.
                    </p>

                    <div class="lp-hero-btns" data-reveal style="--d:.35s">
                        @auth
                            <a href="{{ route($accountRoute) }}" class="lp-btn lp-btn-lg">
                                Masuk ke Akun
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $i['arrow'] }}"/></svg>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="lp-btn lp-btn-lg">
                                Mulai Belanja
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $i['arrow'] }}"/></svg>
                            </a>
                            <a href="{{ route('login') }}" class="lp-btn lp-btn-lg lp-btn-line">Masuk ke Akun</a>
                        @endauth
                    </div>

                    <div class="lp-note" data-reveal style="--d:.45s">
                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $i['check'] }}"/></svg></span>
                        Belanja lebih nyaman dengan informasi yang transparan
                    </div>
                </div>

                <div class="lp-vis" id="lpVis" data-reveal style="--d:.3s">
                    <div class="lp-vis-grid">
                        @foreach($heroCards as $n => $m)
                            <div class="lp-float {{ $n % 2 ? 'lp-down' : '' }}" data-depth="{{ $n % 2 ? 14 : 22 }}">
                                <div class="lp-mock" style="--bob: {{ 4 + $n }}s; --delay: -{{ $n * 1.1 }}s">
                                    <div class="lp-mock-img" style="background: {{ $m['bg'] }}">
                                        {!! $svg($m['art']) !!}
                                        @if($m['photo'])
                                            <img src="{{ $m['photo'] }}" alt="{{ $m['name'] }}" loading="lazy" referrerpolicy="no-referrer" class="fit-contain" onload="this.parentNode.classList.add('has-photo')" onerror="this.remove()">
                                        @endif
                                        <span class="lp-tag lp-tag-{{ $m['tone'] }}">{{ $m['cond'] }}</span>
                                    </div>
                                    <div class="lp-mock-body">
                                        <strong>{{ $m['name'] }}</strong>
                                        <em>{{ $m['price'] }}</em>
                                        <span class="lp-mock-btn">Lihat Detail</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="lp-vis-chips">
                    <div class="lp-chip lp-chip-a">
                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $i['shield'] }}"/></svg></span>
                        <div><strong>Penjual Terverifikasi</strong><small>Diperiksa oleh Admin</small></div>
                    </div>

                    <div class="lp-chip lp-chip-b">
                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $i['check'] }}"/></svg></span>
                        <div><strong>Transaksi Terpantau</strong><small>Status selalu jelas</small></div>
                    </div>
            </div>
        </section>

        {{-- ================= STRIP KEPERCAYAAN ================= --}}
        <section class="lp-wrap lp-trust-wrap">
            <div class="lp-trust" data-reveal>
                @foreach($trust as [$ico, $title, $text])
                    <div class="lp-trust-item">
                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $i[$ico] }}"/></svg></span>
                        <div><strong>{{ $title }}</strong><small>{{ $text }}</small></div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ================= MARQUEE KATEGORI ================= --}}
        <div class="lp-marquee" aria-hidden="true">
            <div class="lp-track">
                @for($r = 0; $r < 2; $r++)
                    <div class="lp-set">
                        @foreach($cats as $c)
                            <span>{{ $c }}</span>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>

        {{-- ================= PRODUK PILIHAN ================= --}}
        <section class="lp-sec" id="produk">
            <div class="lp-wrap">
                <div class="lp-title" data-reveal>
                    <span class="lp-kicker">Produk Pilihan</span>
                    <h2>Barang Bekas Berkualitas, Siap Dibawa Pulang</h2>
                    <i class="lp-bar"></i>
                    <p>
                        @if($useReal)
                            Produk terbaru dari penjual TrustMarket.
                        @else
                            Contoh produk yang bisa kamu temukan di TrustMarket.
                        @endif
                    </p>
                </div>

                <div class="lp-products">
                    @foreach($cards as $n => $c)
                        <a href="{{ $c['url'] }}" class="lp-pcard" data-reveal style="--d: {{ ($n % 3) * 0.08 }}s">
                            <div class="lp-pimg" style="background: {{ $c['bg'] }}">
                                @if($c['art'])
                                    {!! $svg($c['art']) !!}
                                @elseif(!$c['photo'])
                                    <svg class="lp-pfallback" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $i['bag'] }}"/></svg>
                                @endif

                                @if($c['photo'])
                                    <img src="{{ $c['photo'] }}" alt="{{ $c['name'] }}" loading="lazy" referrerpolicy="no-referrer" class="{{ $c['art'] ? 'fit-contain' : '' }}" onload="this.parentNode.classList.add('has-photo')" onerror="this.remove()">
                                @endif

                                @if($c['cond'])
                                    <span class="lp-tag lp-tag-{{ $c['tone'] }}">{{ $c['cond'] }}</span>
                                @endif
                            </div>

                            <div class="lp-pbody">
                                @if($c['cat'])<small>{{ $c['cat'] }}</small>@endif
                                <strong>{{ $c['name'] }}</strong>
                                <em>{{ $c['price'] }}</em>

                                <div class="lp-pfoot">
                                    <span class="lp-pstore">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $i['check'] }}"/></svg>
                                        {{ $c['store'] ?? 'Penjual terverifikasi' }}
                                    </span>
                                    <span class="lp-pgo">Lihat Detail</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="lp-more" data-reveal>
                    @auth
                        <a href="{{ route($accountRoute) }}" class="lp-btn lp-btn-lg lp-btn-line">Buka Akun Saya</a>
                    @else
                        <a href="{{ route('register') }}" class="lp-btn lp-btn-lg">
                            Daftar untuk Melihat Semua Produk
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $i['arrow'] }}"/></svg>
                        </a>
                    @endauth
                </div>
            </div>
        </section>

        {{-- ================= KEUNGGULAN ================= --}}
        <section class="lp-sec lp-sec-soft" id="keunggulan">
            <div class="lp-wrap">
                <div class="lp-title" data-reveal>
                    <span class="lp-kicker">Mengapa TrustMarket?</span>
                    <h2>Belanja Barang Bekas Lebih Meyakinkan</h2>
                    <i class="lp-bar"></i>
                    <p>Kami membantu menghadirkan pengalaman jual beli yang lebih transparan.</p>
                </div>

                <div class="lp-benefits">
                    <article class="lp-bcard" data-reveal style="--d:.05s">
                        <div class="lp-bico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $i['shield'] }}"/></svg></div>
                        <h3>Verifikasi Penjual</h3>
                        <p>Informasi dan status verifikasi penjual membantu pembeli mengenali penjual.</p>
                    </article>

                    <article class="lp-bcard" data-reveal style="--d:.15s">
                        <div class="lp-bico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $i['search'] }}"/></svg></div>
                        <h3>Informasi Produk Jelas</h3>
                        <p>Kondisi barang dan deskripsi produk disajikan agar pembeli dapat mempertimbangkan pilihannya.</p>
                    </article>

                    <article class="lp-bcard" data-reveal style="--d:.25s">
                        <div class="lp-bico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $i['trend'] }}"/></svg></div>
                        <h3>Monitoring Transaksi</h3>
                        <p>Transaksi dapat dipantau melalui informasi status dan riwayat yang tersedia.</p>
                    </article>
                </div>
            </div>
        </section>

        {{-- ================= CARA KERJA ================= --}}
        <section class="lp-sec" id="cara">
            <div class="lp-wrap">
                <div class="lp-title" data-reveal>
                    <span class="lp-kicker">Cara Kerja</span>
                    <h2>Mulai dalam 4 Langkah Mudah</h2>
                    <i class="lp-bar"></i>
                    <p>Pilih peranmu, lalu ikuti langkahnya.</p>
                </div>

                <div class="lp-tabs" role="tablist" data-reveal style="--d:.1s">
                    <button type="button" role="tab" class="on" data-tab="buyer">Untuk Pembeli</button>
                    <button type="button" role="tab" data-tab="seller">Untuk Penjual</button>
                </div>

                <ol class="lp-steps" data-panel="buyer">
                    <li><span>1</span><strong>Daftar atau masuk</strong><p>Buat akun pembeli, lalu masuk ke TrustMarket.</p></li>
                    <li><span>2</span><strong>Cari dan cek kondisi</strong><p>Pilih kategori, lalu baca kondisi, stok, dan harga produk.</p></li>
                    <li><span>3</span><strong>Pesan dan bayar</strong><p>Selesaikan pesanan melalui sistem TrustMarket.</p></li>
                    <li><span>4</span><strong>Pantau pesanan</strong><p>Lihat status dan riwayat transaksi dari akunmu.</p></li>
                </ol>

                <ol class="lp-steps" data-panel="seller" hidden>
                    <li><span>1</span><strong>Daftar sebagai penjual</strong><p>Buat akun dan lengkapi profil tokomu.</p></li>
                    <li><span>2</span><strong>Ajukan verifikasi</strong><p>Kirim data identitas untuk diperiksa oleh Admin.</p></li>
                    <li><span>3</span><strong>Tambah produk</strong><p>Unggah barang lengkap dengan foto, kondisi, dan harga.</p></li>
                    <li><span>4</span><strong>Kelola pesanan</strong><p>Proses pesanan, pengiriman, dan pencairan dari dashboard.</p></li>
                </ol>
            </div>
        </section>

        {{-- ================= TENTANG ================= --}}
        <section class="lp-sec lp-sec-soft" id="tentang">
            <div class="lp-wrap">
                <div class="lp-about" data-reveal>
                    <div>
                        <span class="lp-kicker">Tentang Kami</span>
                        <h2>Tempat Jual Beli Barang Bekas dengan Lebih Percaya Diri.</h2>
                    </div>
                    <div>
                        <p>
                            TRUSTMARKET merupakan marketplace barang bekas yang dirancang
                            untuk membantu penjual dan pembeli melakukan transaksi dengan
                            informasi yang lebih terstruktur, transparan, dan mudah dipantau.
                        </p>
                        <div class="lp-pills">
                            <span>Terstruktur</span><span>Transparan</span><span>Mudah dipantau</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ================= CTA ================= --}}
        @guest
            <section class="lp-wrap lp-cta-wrap">
                <div class="lp-cta" data-reveal>
                    <div class="lp-cta-text">
                        <h2>Siap menemukan barang incaranmu?</h2>
                        <p>Daftar gratis dan mulai belanja atau berjualan hari ini.</p>
                    </div>

                    <div class="lp-cta-btns">
                        <a href="{{ route('register') }}" class="lp-btn lp-btn-white lp-btn-lg">
                            Daftar Sekarang
                        </a>
                        <a href="{{ route('login') }}" class="lp-btn lp-btn-ghost lp-btn-lg">
                            Masuk
                        </a>
                    </div>
                </div>
            </section>
        @endguest

        {{-- ================= FOOTER ================= --}}
        <footer class="lp-footer">
            <div class="lp-wrap lp-footer-top">
                <div class="lp-footer-brand">
                    <a href="{{ url('/') }}" class="lp-brand">
                        <span class="lp-mark">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $i['shield'] }}"/></svg>
                        </span>
                        <span class="lp-name">Trust<b>Market</b></span>
                    </a>
                    <p>Marketplace barang bekas dengan informasi produk yang jelas, penjual terverifikasi, dan transaksi yang terpantau.</p>
                </div>

                <div class="lp-footer-col">
                    <strong>Jelajahi</strong>
                    <a href="#produk">Produk</a>
                    <a href="#keunggulan">Keunggulan</a>
                    <a href="#cara">Cara Kerja</a>
                    <a href="#tentang">Tentang Kami</a>
                </div>

                <div class="lp-footer-col">
                    <strong>Akun</strong>
                    @auth
                        <a href="{{ route($accountRoute) }}">Akun Saya</a>
                    @else
                        <a href="{{ route('login') }}">Masuk</a>
                        <a href="{{ route('register') }}">Daftar</a>
                    @endauth
                </div>
            </div>

            <div class="lp-footer-bottom">
                <div class="lp-wrap">
                    <p>&copy; {{ date('Y') }} TRUSTMARKET. Marketplace Barang Bekas.</p>
                </div>
            </div>
        </footer>

    </main>
</div>

<script>
(function () {
    var d = document;
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* Header: bayangan saat scroll */
    var header = d.getElementById('lpHeader');
    function onScroll() { header.classList.toggle('scrolled', window.scrollY > 8); }
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    /* Menu mobile */
    var burger = d.getElementById('lpBurger');
    var nav = d.getElementById('lpNav');
    burger.addEventListener('click', function () {
        var open = nav.classList.toggle('open');
        burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    nav.querySelectorAll('a').forEach(function (a) {
        a.addEventListener('click', function () {
            nav.classList.remove('open');
            burger.setAttribute('aria-expanded', 'false');
        });
    });

    /* Muncul saat di-scroll */
    var items = d.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && !reduce) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        items.forEach(function (el) { io.observe(el); });
    } else {
        items.forEach(function (el) { el.classList.add('in'); });
    }

    /* Menu aktif mengikuti posisi halaman */
    var links = {};
    nav.querySelectorAll('[data-link]').forEach(function (a) { links[a.getAttribute('data-link')] = a; });
    if ('IntersectionObserver' in window) {
        var so = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) {
                    Object.keys(links).forEach(function (k) { links[k].classList.toggle('on', k === e.target.id); });
                }
            });
        }, { rootMargin: '-45% 0px -50% 0px' });
        Object.keys(links).forEach(function (id) {
            var s = d.getElementById(id);
            if (s) so.observe(s);
        });
    }

    /* Tab cara kerja */
    var tabs = d.querySelectorAll('.lp-tabs button');
    var panels = d.querySelectorAll('.lp-steps');
    tabs.forEach(function (t) {
        t.addEventListener('click', function () {
            var key = t.getAttribute('data-tab');
            tabs.forEach(function (x) { x.classList.toggle('on', x === t); });
            panels.forEach(function (p) {
                var show = p.getAttribute('data-panel') === key;
                p.hidden = !show;
                if (show) { p.classList.remove('swap'); void p.offsetWidth; p.classList.add('swap'); }
            });
        });
    });

    /* Parallax halus pada kartu hero */
    var vis = d.getElementById('lpVis');
    var fine = window.matchMedia('(pointer: fine)').matches;
    if (vis && fine && !reduce) {
        var floats = vis.querySelectorAll('.lp-float');
        var hero = d.getElementById('beranda');
        hero.addEventListener('mousemove', function (e) {
            var r = hero.getBoundingClientRect();
            var x = (e.clientX - r.left) / r.width - 0.5;
            var y = (e.clientY - r.top) / r.height - 0.5;
            floats.forEach(function (f) {
                var depth = parseFloat(f.getAttribute('data-depth')) || 10;
                f.style.transform = 'translate(' + (x * depth).toFixed(1) + 'px,' + (y * depth).toFixed(1) + 'px)';
            });
        });
        hero.addEventListener('mouseleave', function () {
            floats.forEach(function (f) { f.style.transform = ''; });
        });
    }
})();
</script>

@endsection

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
html { scroll-behavior: smooth; }

.lp {
    --red: #D6232A; --red-d: #B31B21; --red-soft: #FDECEC; --red-line: #F5C6C8;
    --ink: #1F2530; --mut: #6B7280; --line: #E8E9ED; --bg: #F7F7F9; --lav: #EFEAFB;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    color: var(--ink); background: #fff; min-height: 100vh;
    -webkit-font-smoothing: antialiased; overflow-x: clip;
}
.lp, .lp *, .lp *::before, .lp *::after { box-sizing: border-box; }
.lp a { text-decoration: none; color: inherit; }
.lp h1, .lp h2, .lp h3, .lp p { margin: 0; }
.lp svg { display: block; }
.lp-wrap { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

/* ---------- ANIMASI MUNCUL ---------- */
.lp-js .lp [data-reveal] { opacity: 0; transform: translateY(26px); transition: opacity .75s ease, transform .75s cubic-bezier(.2,.7,.2,1); transition-delay: var(--d, 0s); }
.lp-js .lp [data-reveal].in { opacity: 1; transform: none; }

/* ---------- TOMBOL ---------- */
.lp-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 22px; border: 1.5px solid var(--red); border-radius: 10px; cursor: pointer; font: inherit; font-size: .88rem; font-weight: 700; color: #fff !important; background: var(--red); transition: background .15s, color .15s, transform .15s, box-shadow .15s; }
.lp-btn:hover { background: var(--red-d); border-color: var(--red-d); transform: translateY(-2px); box-shadow: 0 12px 22px -12px rgba(214,35,42,.9); }
.lp-btn:focus-visible { outline: 3px solid var(--red-line); outline-offset: 2px; }
.lp-btn svg { width: 18px; height: 18px; transition: transform .15s; }
.lp-btn:hover svg { transform: translateX(3px); }
.lp-btn-lg { padding: 15px 28px; font-size: .95rem; border-radius: 12px; }
.lp-btn-line { color: var(--red) !important; background: #fff; }
.lp-btn-line:hover { color: #fff !important; background: var(--red); border-color: var(--red); }
.lp-btn-white { color: var(--red) !important; background: #fff; border-color: #fff; }
.lp-btn-white:hover { color: var(--red-d) !important; background: #FFF4F4; border-color: #FFF4F4; }
.lp-btn-ghost { color: #fff !important; background: transparent; border-color: rgba(255,255,255,.7); }
.lp-btn-ghost:hover { color: var(--red) !important; background: #fff; border-color: #fff; }

/* ---------- HEADER ---------- */
.lp-header { position: sticky; top: 0; z-index: 50; background: rgba(255,255,255,.92); backdrop-filter: blur(10px); border-bottom: 1px solid transparent; transition: border-color .2s, box-shadow .2s; }
.lp-header.scrolled { border-bottom-color: var(--line); box-shadow: 0 8px 20px -16px rgba(0,0,0,.35); }
.lp-header-in { height: 76px; display: flex; align-items: center; gap: 24px; }
.lp-brand { display: inline-flex; align-items: center; gap: 10px; flex-shrink: 0; }
.lp-mark { width: 38px; height: 38px; display: grid; place-items: center; border-radius: 10px; color: #fff; background: var(--red); }
.lp-mark svg { width: 20px; height: 20px; }
.lp-name { font-family: 'Lora', Georgia, serif; font-size: 1.35rem; font-weight: 700; letter-spacing: -0.01em; }
.lp-name b { color: var(--red); font-weight: 700; }

.lp-nav { display: flex; align-items: center; gap: 4px; margin: 0 auto; }
.lp-nav > a { position: relative; padding: 9px 15px; border-radius: 8px; font-size: .88rem; font-weight: 600; color: #4B5563; transition: color .15s, background .15s; }
.lp-nav > a:hover { color: var(--red); background: var(--red-soft); }
.lp-nav > a.on { color: var(--red); }
.lp-nav > a.on::after { content: ""; position: absolute; left: 15px; right: 15px; bottom: 2px; height: 2px; border-radius: 2px; background: var(--red); }
.lp-nav-cta { display: none; }

.lp-actions { display: flex; align-items: center; gap: 18px; }
.lp-login { font-size: .88rem; font-weight: 700; color: #4B5563; }
.lp-login:hover { color: var(--red); }
.lp-account { display: flex; flex-direction: column; align-items: flex-end; gap: 2px; font-size: .88rem; font-weight: 700; color: #374151; }
.lp-account small { font-size: .72rem; font-weight: 500; color: var(--red); }
.lp-account:hover span { color: var(--red); }
.lp-actions form, .lp-nav-cta form { margin: 0; }
.lp-nav-cta form { display: flex; }
.lp-nav-cta form .lp-btn { width: 100%; }

.lp-burger { display: none; width: 42px; height: 42px; place-items: center; border: 1.5px solid var(--line); border-radius: 10px; cursor: pointer; color: #4B5563; background: #fff; }
.lp-burger svg { width: 21px; height: 21px; }

/* ---------- HERO ---------- */
.lp-hero { position: relative; padding: 72px 0 110px; overflow: hidden; background: linear-gradient(115deg, #FFF1F0 0%, #FBEAF1 48%, #EFEAFB 100%); }
.lp-blob { position: absolute; border-radius: 50%; pointer-events: none; }
.lp-blob-a { right: -120px; top: -120px; width: 420px; height: 420px; background: radial-gradient(circle, rgba(214,35,42,.12), transparent 70%); }
.lp-blob-b { left: -140px; bottom: -160px; width: 440px; height: 440px; background: radial-gradient(circle, rgba(124,92,224,.14), transparent 70%); }
.lp-hero-in { position: relative; display: grid; grid-template-columns: 1.02fr .98fr; align-items: center; gap: 56px; }

.lp-badge { display: inline-flex; align-items: center; gap: 9px; padding: 8px 16px; border-radius: 999px; font-size: .78rem; font-weight: 700; color: var(--red); background: #fff; border: 1px solid var(--red-line); }
.lp-badge i { width: 8px; height: 8px; border-radius: 50%; background: var(--red); animation: lpPulse 2s ease-in-out infinite; }
@@keyframes lpPulse { 0%,100% { box-shadow: 0 0 0 0 rgba(214,35,42,.5); } 50% { box-shadow: 0 0 0 7px rgba(214,35,42,0); } }

.lp-hero h1 { margin-top: 22px; font-family: 'Lora', Georgia, serif; font-size: clamp(2.1rem, 4.4vw, 3.4rem); font-weight: 700; line-height: 1.16; letter-spacing: -0.02em; color: #2A1B2E; }
.lp-hero h1 span { display: block; color: var(--red); }
.lp-hero-copy > p { max-width: 540px; margin-top: 18px; font-size: 1rem; line-height: 1.8; color: #5B5164; }
.lp-hero-btns { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 30px; }
.lp-note { display: flex; align-items: center; gap: 10px; margin-top: 24px; font-size: .84rem; font-weight: 500; color: #5B5164; }
.lp-note span { width: 22px; height: 22px; flex-shrink: 0; display: grid; place-items: center; border-radius: 50%; color: #fff; background: #1F9D55; }
.lp-note svg { width: 12px; height: 12px; }

/* ---------- VISUAL HERO ---------- */
.lp-vis { position: relative; }
.lp-vis-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; max-width: 470px; margin: 0 auto; }
.lp-down { margin-top: 36px; }
.lp-float { transition: transform .25s ease-out; will-change: transform; }
.lp-mock { overflow: hidden; border-radius: 18px; background: #fff; border: 1px solid #F0E6EC; box-shadow: 0 24px 40px -28px rgba(80,40,90,.5); animation: lpBob var(--bob, 5s) ease-in-out infinite; animation-delay: var(--delay, 0s); }
@@keyframes lpBob { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-9px); } }
.lp-mock-img { position: relative; height: 150px; display: grid; place-items: center; overflow: hidden; }
.lp-mock-img img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
.lp-mock-img svg.art { width: 94%; height: auto; max-height: 100%; }
.lp-mock-img.has-photo, .lp-pimg.has-photo { background: #fff !important; }
.lp-mock-img.has-photo svg.art, .lp-pimg.has-photo svg.art { visibility: hidden; }
.lp-mock-img img.fit-contain, .lp-pimg img.fit-contain { object-fit: contain; padding: 8px; }
.lp-tag { position: absolute; top: 10px; left: 10px; z-index: 1; padding: 3px 9px; border-radius: 6px; font-size: .62rem; font-weight: 700; }
.lp-tag-ok { color: #15703A; background: #DDF5E6; } .lp-tag-good { color: #1D4ED8; background: #DCE8FF; } .lp-tag-warn { color: #8A5A00; background: #FFF1C2; }
.lp-mock-body { display: flex; flex-direction: column; gap: 4px; padding: 13px 14px 14px; }
.lp-mock-body strong { font-size: .84rem; }
.lp-mock-body em { font-style: normal; font-size: .95rem; font-weight: 800; color: var(--red); }
.lp-mock-btn { margin-top: 8px; padding: 8px 0; border-radius: 8px; text-align: center; font-size: .72rem; font-weight: 700; color: #fff; background: var(--red); }
.lp-vis-cap { margin-top: 16px; text-align: center; font-size: .74rem; color: #8A7F93; }

.lp-vis-chips { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-top: 28px; }
.lp-chip { display: flex; align-items: center; gap: 11px; padding: 11px 18px 11px 12px; border-radius: 14px; background: #fff; border: 1px solid #F0E6EC; box-shadow: 0 14px 26px -18px rgba(80,40,90,.5); }
.lp-chip span { width: 34px; height: 34px; flex-shrink: 0; display: grid; place-items: center; border-radius: 10px; color: #fff; background: #1F9D55; }
.lp-chip svg { width: 18px; height: 18px; }
.lp-chip strong { display: block; font-size: .78rem; font-weight: 800; }
.lp-chip small { display: block; margin-top: 2px; font-size: .68rem; color: var(--mut); }
.lp-chip-a span { background: var(--red); }

/* ---------- STRIP KEPERCAYAAN ---------- */
.lp-trust-wrap { position: relative; z-index: 3; margin-top: -54px; }
.lp-trust { display: grid; grid-template-columns: repeat(4, 1fr); border-radius: 20px; background: #fff; border: 1px solid var(--line); box-shadow: 0 30px 50px -34px rgba(31,37,48,.45); }
.lp-trust-item { display: flex; align-items: center; gap: 14px; padding: 22px 24px; border-right: 1px solid var(--line); }
.lp-trust-item:last-child { border-right: 0; }
.lp-trust-item span { width: 44px; height: 44px; flex-shrink: 0; display: grid; place-items: center; border-radius: 13px; color: var(--red); background: var(--red-soft); }
.lp-trust-item svg { width: 22px; height: 22px; }
.lp-trust-item strong { display: block; font-size: .88rem; font-weight: 800; }
.lp-trust-item small { display: block; margin-top: 3px; font-size: .74rem; line-height: 1.45; color: var(--mut); }

/* ---------- MARQUEE ---------- */
.lp-marquee { margin-top: 36px; overflow: hidden; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); background: #fff; -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent); mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent); }
.lp-track { display: flex; width: max-content; animation: lpScroll 38s linear infinite; }
.lp-marquee:hover .lp-track { animation-play-state: paused; }
.lp-set { display: flex; flex-shrink: 0; }
.lp-set span { display: inline-flex; align-items: center; gap: 28px; padding: 20px 0 20px 28px; font-size: .88rem; font-weight: 600; color: #6B7280; white-space: nowrap; }
.lp-set span::after { content: ""; width: 6px; height: 6px; border-radius: 50%; background: var(--red-line); }
@@keyframes lpScroll { to { transform: translateX(-50%); } }

/* ---------- SECTION ---------- */
.lp-sec { padding: 88px 0; scroll-margin-top: 70px; }
.lp-sec-soft { background: var(--bg); }
.lp-title { max-width: 620px; margin: 0 auto 44px; text-align: center; }
.lp-kicker { display: inline-block; font-size: .74rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; color: var(--red); }
.lp-title h2 { margin-top: 12px; font-family: 'Lora', Georgia, serif; font-size: clamp(1.6rem, 3vw, 2.2rem); font-weight: 700; line-height: 1.25; }
.lp-bar { display: block; width: 56px; height: 4px; margin: 16px auto 0; border-radius: 4px; background: var(--red); }
.lp-title p { margin-top: 14px; font-size: .95rem; color: var(--mut); }

/* ---------- PRODUK PILIHAN ---------- */
.lp-products { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
.lp-pcard { display: flex; flex-direction: column; overflow: hidden; border: 1.5px solid var(--line); border-radius: 20px; background: #fff; transition: transform .25s, border-color .25s, box-shadow .25s; }
.lp-pcard:hover { transform: translateY(-6px); border-color: var(--red-line); box-shadow: 0 28px 42px -30px rgba(214,35,42,.65); }
.lp-pimg { position: relative; height: 230px; display: grid; place-items: center; overflow: hidden; }
.lp-pimg img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .5s ease; }
.lp-pcard:hover .lp-pimg img { transform: scale(1.06); }
.lp-pimg svg.art { width: 86%; height: auto; max-height: 88%; transition: transform .4s ease; }
.lp-pcard:hover .lp-pimg svg.art { transform: scale(1.06) translateY(-3px); }
.lp-pimg .lp-pfallback { width: 64px; height: 64px; color: var(--red); opacity: .55; }
.lp-pimg .lp-tag { top: 14px; left: 14px; padding: 4px 11px; font-size: .68rem; border-radius: 8px; }
.lp-pbody { display: flex; flex-direction: column; gap: 5px; flex: 1; padding: 18px 20px 20px; }
.lp-pbody small { font-size: .7rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #9CA3AF; }
.lp-pbody strong { font-size: 1.02rem; font-weight: 700; line-height: 1.4; }
.lp-pbody em { font-style: normal; font-size: 1.12rem; font-weight: 800; color: var(--red); }
.lp-pfoot { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-top: auto; padding-top: 14px; border-top: 1px dashed var(--line); }
.lp-pstore { display: inline-flex; align-items: center; gap: 6px; font-size: .74rem; font-weight: 600; color: #15703A; }
.lp-pstore svg { width: 14px; height: 14px; padding: 2px; border-radius: 50%; color: #fff; background: #1F9D55; }
.lp-pgo { font-size: .76rem; font-weight: 700; color: var(--red); }
.lp-more { margin-top: 40px; text-align: center; }

/* ---------- KEUNGGULAN ---------- */
.lp-benefits { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
.lp-bcard { padding: 30px 28px; border: 1.5px solid var(--line); border-radius: 18px; background: #fff; transition: transform .25s, border-color .25s, box-shadow .25s; }
.lp-bcard:hover { transform: translateY(-6px); border-color: var(--red-line); box-shadow: 0 26px 40px -30px rgba(214,35,42,.7); }
.lp-bico { width: 54px; height: 54px; display: grid; place-items: center; border-radius: 16px; color: var(--red); background: var(--red-soft); transition: all .25s; }
.lp-bico svg { width: 27px; height: 27px; }
.lp-bcard:hover .lp-bico { color: #fff; background: var(--red); }
.lp-bcard h3 { margin-top: 20px; font-size: 1.05rem; font-weight: 700; }
.lp-bcard p { margin-top: 10px; font-size: .88rem; line-height: 1.75; color: var(--mut); }

/* ---------- CARA KERJA ---------- */
.lp-tabs { display: flex; width: fit-content; margin: 0 auto 32px; padding: 5px; border: 1.5px solid var(--line); border-radius: 14px; background: #fff; }
.lp-tabs button { padding: 11px 26px; border: 0; border-radius: 10px; cursor: pointer; font: inherit; font-size: .88rem; font-weight: 700; color: #6B7280; background: transparent; transition: all .2s; }
.lp-tabs button:hover { color: var(--red); }
.lp-tabs button.on { color: #fff; background: var(--red); box-shadow: 0 10px 18px -12px rgba(214,35,42,.9); }

.lp-steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin: 0; padding: 0; list-style: none; }
.lp-steps[hidden] { display: none; }
.lp-steps.swap li { animation: lpUp .5s ease both; }
.lp-steps.swap li:nth-child(2) { animation-delay: .08s; } .lp-steps.swap li:nth-child(3) { animation-delay: .16s; } .lp-steps.swap li:nth-child(4) { animation-delay: .24s; }
@@keyframes lpUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
.lp-steps li { position: relative; padding: 26px 22px; border-radius: 16px; background: #fff; border: 1px solid var(--line); }
.lp-steps li > span { width: 40px; height: 40px; display: grid; place-items: center; border-radius: 50%; font-weight: 800; color: #fff; background: var(--red); }
.lp-steps strong { display: block; margin-top: 16px; font-size: .98rem; }
.lp-steps p { margin-top: 8px; font-size: .84rem; line-height: 1.7; color: var(--mut); }

/* ---------- TENTANG ---------- */
.lp-about { display: grid; grid-template-columns: 1fr 1fr; gap: 56px; align-items: center; padding: 52px; border-radius: 24px; background: var(--red-soft); border: 1px solid #F8DADB; }
.lp-about h2 { margin-top: 12px; font-family: 'Lora', Georgia, serif; font-size: clamp(1.45rem, 2.6vw, 1.95rem); font-weight: 700; line-height: 1.35; }
.lp-about p { font-size: .95rem; line-height: 1.9; color: #5B5164; }
.lp-pills { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 22px; }
.lp-pills span { padding: 8px 16px; border-radius: 999px; font-size: .8rem; font-weight: 700; color: var(--red); background: #fff; border: 1px solid var(--red-line); }

/* ---------- CTA ---------- */
.lp-cta-wrap { padding-top: 88px; padding-bottom: 88px; }
.lp-cta { position: relative; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 28px; padding: 52px 56px; overflow: hidden; border-radius: 26px; color: #fff; background: linear-gradient(120deg, #B31B21 0%, #D6232A 55%, #E8566B 100%); box-shadow: 0 34px 50px -34px rgba(179,27,33,.8); }
.lp-cta::before { content: ""; position: absolute; right: -60px; top: -80px; width: 260px; height: 260px; border-radius: 50%; border: 34px solid rgba(255,255,255,.1); }
.lp-cta::after { content: ""; position: absolute; left: 38%; bottom: -110px; width: 220px; height: 220px; border-radius: 50%; background: rgba(255,255,255,.07); }
.lp-cta-text, .lp-cta-btns { position: relative; z-index: 1; }
.lp-cta h2 { font-family: 'Lora', Georgia, serif; font-size: clamp(1.5rem, 2.8vw, 2.05rem); font-weight: 700; line-height: 1.25; }
.lp-cta p { margin-top: 10px; font-size: .98rem; color: rgba(255,255,255,.88); }
.lp-cta-btns { display: flex; flex-wrap: wrap; gap: 12px; }

/* ---------- FOOTER ---------- */
.lp-footer { border-top: 1px solid var(--line); background: #fff; }
.lp-footer-top { display: grid; grid-template-columns: 1.6fr 1fr 1fr; gap: 40px; padding-top: 48px; padding-bottom: 40px; }
.lp-footer-brand p { max-width: 340px; margin-top: 16px; font-size: .84rem; line-height: 1.8; color: var(--mut); }
.lp-footer-col { display: flex; flex-direction: column; gap: 11px; }
.lp-footer-col strong { margin-bottom: 4px; font-size: .78rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; color: #9CA3AF; }
.lp-footer-col a { font-size: .88rem; font-weight: 500; color: #4B5563; transition: color .15s; }
.lp-footer-col a:hover { color: var(--red); }
.lp-footer-bottom { border-top: 1px solid var(--line); }
.lp-footer-bottom .lp-wrap { padding-top: 20px; padding-bottom: 20px; }
.lp-footer-bottom p { font-size: .8rem; color: var(--mut); }

/* ---------- RESPONSIF ---------- */
@@media (max-width: 1100px) {
    .lp-trust { grid-template-columns: repeat(2, 1fr); }
    .lp-trust-item:nth-child(2) { border-right: 0; }
    .lp-trust-item:nth-child(-n+2) { border-bottom: 1px solid var(--line); }
}
@@media (max-width: 960px) {
    .lp-hero { padding: 52px 0 96px; }
    .lp-hero-in { grid-template-columns: 1fr; gap: 44px; }
    .lp-products { grid-template-columns: repeat(2, 1fr); }
    .lp-benefits { grid-template-columns: 1fr; }
    .lp-steps { grid-template-columns: repeat(2, 1fr); }
    .lp-about { grid-template-columns: 1fr; gap: 20px; padding: 36px 28px; }
    .lp-sec { padding: 64px 0; }
    .lp-cta-wrap { padding-top: 64px; padding-bottom: 64px; }
    .lp-footer-top { grid-template-columns: 1fr 1fr; }
    .lp-footer-brand { grid-column: 1 / -1; }
}
@@media (max-width: 860px) {
    .lp-burger { display: grid; margin-left: auto; }
    .lp-actions { display: none; }
    .lp-nav { position: absolute; top: 100%; left: 0; right: 0; flex-direction: column; align-items: stretch; gap: 2px; margin: 0; padding: 12px 16px 18px; background: #fff; border-bottom: 1px solid var(--line); box-shadow: 0 18px 28px -20px rgba(0,0,0,.35); opacity: 0; visibility: hidden; transform: translateY(-8px); transition: all .2s; }
    .lp-nav.open { opacity: 1; visibility: visible; transform: none; }
    .lp-nav > a { padding: 13px 14px; }
    .lp-nav > a.on::after { display: none; }
    .lp-nav > a.on { background: var(--red-soft); }
    .lp-nav-cta { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 10px; }
}
@@media (max-width: 640px) {
    .lp-wrap { padding: 0 16px; }
    .lp-header-in { height: 68px; }
    .lp-hero-btns .lp-btn { width: 100%; }
    .lp-vis-grid { gap: 12px; }
    .lp-down { margin-top: 24px; }
    .lp-mock-img { height: 120px; }
    .lp-trust-wrap { margin-top: -44px; }
    .lp-trust { grid-template-columns: 1fr; }
    .lp-trust-item { border-right: 0; border-bottom: 1px solid var(--line); padding: 16px 18px; }
    .lp-trust-item:last-child { border-bottom: 0; }
    .lp-products { grid-template-columns: 1fr; }
    .lp-pimg { height: 190px; }
    .lp-steps { grid-template-columns: 1fr; }
    .lp-tabs { width: 100%; }
    .lp-tabs button { flex: 1; padding: 11px 10px; }
    .lp-cta { padding: 34px 24px; }
    .lp-cta-btns, .lp-cta-btns .lp-btn { width: 100%; }
    .lp-footer-top { grid-template-columns: 1fr 1fr; gap: 28px; padding-top: 36px; }
}
@@media (prefers-reduced-motion: reduce) {
    html { scroll-behavior: auto; }
    .lp-mock, .lp-chip, .lp-track, .lp-badge i { animation: none !important; }
    .lp-js .lp [data-reveal] { opacity: 1; transform: none; transition: none; }
}
</style>
@endpush