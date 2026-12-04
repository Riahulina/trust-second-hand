@extends('layouts.base')

@section('title', 'Admin')

@section('body')
<style>
    /* ==========================================================================
       TEMA ELEGAN TRUSTMARKET ADMIN (SENADA DENGAN HALAMAN BUYER - ROSE / CRIMSON)
       Catatan: gaya item sidebar (menu, profil, avatar, logo) SEKARANG dikelola
       di partial admin-sidebar. Di sini hanya wadah sidebar, navbar, konten, footer.
       ========================================================================== */
    :root {
        --tm-rose-primary: #d92638;
        --tm-rose-dark: #b91c2c;
        --tm-rose-soft: #fff1f2;
        --tm-rose-blush: #fff8f8;
        --tm-rose-border: #ffe4e6;
        --tm-text-dark: #1f2937;
        --tm-text-muted: #6b7280;
    }

    /* 1. Latar Belakang Utama */
    body, .tm-admin-shell {
        background-color: var(--tm-rose-blush) !important;
        color: var(--tm-text-dark);
        font-family: 'Manrope', 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    }

    /* 2. Wadah Sidebar (hanya latar & garis tepi luar) */
    .tm-admin-sidebar {
        background: #ffffff !important;
        border-right: 1px solid var(--tm-rose-border) !important;
        box-shadow: 4px 0 24px rgba(217, 38, 56, 0.04) !important;
    }

    /* 3. Navbar Atas Efek Kaca */
    .tm-admin-navbar,
    header[class*="navbar"] {
        background: rgba(255, 255, 255, 0.88) !important;
        backdrop-filter: blur(12px) !important;
        -webkit-backdrop-filter: blur(12px) !important;
        border-bottom: 1px solid var(--tm-rose-border) !important;
        box-shadow: 0 2px 15px rgba(217, 38, 56, 0.03) !important;
    }

    .tm-admin-navbar [class*="avatar"] {
        background: var(--tm-rose-primary) !important;
        color: #ffffff !important;
        box-shadow: none !important;
    }

    /* 4. Area Konten Utama & Kartu */
    .tm-admin-content {
        padding: 28px 32px !important;
    }

    .tm-admin-content .card,
    .tm-admin-content [class*="card"],
    .tm-admin-content [class*="stat"],
    .tm-admin-content [class*="box"] {
        background-color: #ffffff !important;
        border: 1px solid var(--tm-rose-border) !important;
        border-radius: 16px !important;
        box-shadow: 0 4px 20px rgba(217, 38, 56, 0.04) !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease !important;
    }

    /* PENTING: cegah "garis dalam garis" -> elemen di DALAM kartu tidak ikut diberi border/bayangan */
    .tm-admin-content [class*="card"] [class*="card"],
    .tm-admin-content [class*="card"] [class*="stat"],
    .tm-admin-content [class*="card"] [class*="box"],
    .tm-admin-content [class*="stat"] [class*="stat"],
    .tm-admin-content [class*="stat"] [class*="card"],
    .tm-admin-content [class*="stat"] [class*="box"],
    .tm-admin-content [class*="box"] [class*="box"],
    .tm-admin-content [class*="box"] [class*="card"],
    .tm-admin-content [class*="box"] [class*="stat"] {
        border: 0 !important;
        box-shadow: none !important;
        border-radius: 0 !important;
        background-color: transparent !important;
        transform: none !important;
    }

    .tm-admin-content .card:hover,
    .tm-admin-content [class*="stat"]:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(217, 38, 56, 0.08) !important;
    }

    /* Tombol Aksen Utama */
    .tm-admin-content .btn-primary,
    .tm-admin-content button[type="submit"],
    .tm-admin-content a[class*="btn-primary"] {
        background: var(--tm-rose-primary) !important;
        border: none !important;
        color: #ffffff !important;
        border-radius: 10px !important;
        box-shadow: none !important;
        transition: background-color 0.2s ease, transform 0.2s ease !important;
    }

    .tm-admin-content .btn-primary:hover,
    .tm-admin-content button[type="submit"]:hover {
        background: var(--tm-rose-dark) !important;
        transform: translateY(-1px);
    }

    /* Link Aksi seperti "Kelola pengguna" */
    .tm-admin-content a:not([class*="btn"]) {
        color: var(--tm-rose-primary);
    }

    /* 5. Footer Elegan */
    .tm-admin-footer {
        background-color: #ffffff !important;
        border-top: 1px solid var(--tm-rose-border) !important;
        padding: 16px 32px !important;
        color: var(--tm-text-muted) !important;
        font-size: 0.85rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .tm-admin-footer span:first-child {
        font-weight: 600;
        color: var(--tm-rose-primary);
    }

    /* Custom Scrollbar Halus */
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: var(--tm-rose-blush); }
    ::-webkit-scrollbar-thumb { background: #fecdd3; border-radius: 99px; }
    ::-webkit-scrollbar-thumb:hover { background: #fda4af; }
</style>

<div class="tm-admin-shell" x-data="{ sidebarOpen: false }">

    @include('layouts.partials.admin-sidebar')

    <div class="tm-admin-main">

        @include('layouts.partials.admin-navbar')

        <main class="tm-admin-content">
            @yield('content')
        </main>

        <footer class="tm-admin-footer">
            <span>© {{ date('Y') }} TRUSTMARKET</span>
            <span>Marketplace Barang Bekas • Panel Administrasi</span>
        </footer>

    </div>

    <div
        class="tm-sidebar-overlay"
        :class="{ 'is-visible': sidebarOpen }"
        @click="sidebarOpen = false"
    ></div>

</div>

<script>
(function () {
    const storageKey = 'trustmarket_admin_sidebar_scroll';

    // .adm-nav adalah elemen yang benar-benar di-scroll di sidebar baru
    const selectors = [
        '.tm-admin-sidebar',
        '.tm-sidebar-nav',
        '.adm-nav'
    ];

    function getScrollPositions() {
        const positions = {};

        selectors.forEach(function (selector) {
            const element = document.querySelector(selector);

            if (element) {
                positions[selector] = element.scrollTop;
            }
        });

        return positions;
    }

    function saveScrollPositions() {
        try {
            sessionStorage.setItem(
                storageKey,
                JSON.stringify(getScrollPositions())
            );
        } catch (error) {
            console.warn('Gagal menyimpan posisi sidebar:', error);
        }
    }

    function restoreScrollPositions() {
        try {
            const saved = sessionStorage.getItem(storageKey);

            if (!saved) return;

            const positions = JSON.parse(saved);

            requestAnimationFrame(function () {
                selectors.forEach(function (selector) {
                    const element = document.querySelector(selector);

                    if (element && positions[selector] !== undefined) {
                        element.scrollTop = positions[selector];
                    }
                });
            });

        } catch (error) {
            console.warn('Gagal mengembalikan posisi sidebar:', error);
        }
    }

    // Kembalikan posisi sidebar ketika halaman selesai dimuat.
    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            restoreScrollPositions
        );
    } else {
        restoreScrollPositions();
    }

    // Simpan posisi sebelum pengguna berpindah menu.
    document.addEventListener('click', function (event) {
        const link = event.target.closest('.tm-admin-sidebar a');

        if (!link) return;

        const href = link.getAttribute('href');

        if (
            !href ||
            href === '#' ||
            href.startsWith('javascript:') ||
            link.target === '_blank'
        ) {
            return;
        }

        saveScrollPositions();
    });

    // Simpan juga ketika halaman akan ditinggalkan.
    window.addEventListener('beforeunload', saveScrollPositions);

})();
</script>
@endsection