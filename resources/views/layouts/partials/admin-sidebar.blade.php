@php
    $adminName = trim((string) (auth()->user()?->name ?? '')) ?: 'Administrator';

    $menu = [
        'Menu Utama' => [
            ['label' => 'Dashboard', 'href' => url('/admin/dashboard'), 'active' => request()->is('admin/dashboard'),
             'icon' => 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z'],
        ],
        'Manajemen' => [
            ['label' => 'Pengguna', 'href' => route('admin.users.index'), 'active' => request()->is('admin/users*'),
             'icon' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
            ['label' => 'Verifikasi Penjual', 'href' => route('admin.seller-verifications.index'), 'active' => request()->is('admin/seller-verifications*'),
             'icon' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z'],
            ['label' => 'Kategori', 'href' => route('admin.categories.index'), 'active' => request()->is('admin/categories*'),
             'icon' => 'M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z'],
            ['label' => 'Produk', 'href' => route('admin.products.index'), 'active' => request()->is('admin/products*'),
             'icon' => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9'],
        ],
        'Transaksi' => [
            ['label' => 'Transaksi', 'href' => route('admin.transactions.index'), 'active' => request()->routeIs('admin.transactions.*'),
             'icon' => 'M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5'],
            ['label' => 'Pembayaran', 'href' => route('admin.payments.index'), 'active' => request()->routeIs('admin.payments.*'),
             'icon' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z'],
            ['label' => 'Pencairan Dana', 'href' => route('admin.payouts.index'), 'active' => request()->routeIs('admin.payouts.*'),
             'icon' => 'M3 10h18M7 15h2m4 0h2m-12 4h18a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
            ['label' => 'Pengiriman', 'href' => route('admin.shipments.index'), 'active' => request()->routeIs('admin.shipments.*'),
             'icon' => 'M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12'],
            ['label' => 'Refund', 'href' => route('admin.refunds.index'), 'active' => request()->routeIs('admin.refunds.*'),
             'icon' => 'M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3'],
        ],
        'Pengelolaan' => [
            ['label' => 'Laporan', 'href' => route('admin.reports.index'), 'active' => request()->routeIs('admin.reports.*'),
             'icon' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z'],
            ['label' => 'Notifikasi', 'href' => route('admin.notifications.index'), 'active' => request()->routeIs('admin.notifications.*'),
             'icon' => 'M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0'],
            ['label' => 'Activity Log', 'href' => route('admin.activity-logs.index'), 'active' => request()->routeIs('admin.activity-logs.*'),
             'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
        ],
            'Akun' => [
        [
            'label' => 'Pengaturan Akun',
            'href' => route('admin.account.edit'),
            'active' => request()->routeIs('admin.account.*'),
            'icon' => 'M12 15.5a3.5 3.5 0 100-7 3.5 3.5 0 000 7z M19.4 15a1.7 1.7 0 00.34 1.88l.06.06-1.7 2.94-.08-.02a1.7 1.7 0 00-1.77.44l-.06.06h-3.4l-.02-.08a1.7 1.7 0 00-1.35-1.23 1.7 1.7 0 00-1.35.39l-.07.06-2.94-1.7.02-.08a1.7 1.7 0 00-.44-1.77l-.06-.06v-3.4l.08-.02a1.7 1.7 0 001.23-1.35 1.7 1.7 0 00-.39-1.35l-.06-.07 1.7-2.94.08.02a1.7 1.7 0 001.77-.44l.06-.06h3.4l.02.08a1.7 1.7 0 001.35 1.23 1.7 1.7 0 001.35-.39l.07-.06 2.94 1.7-.02.08a1.7 1.7 0 00.44 1.77l.06.06v3.4z',
        ],
    ],
    ];
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">

<style>
/* ==========================================================================
   SIDEBAR ADMIN - flat style: satu lapis saja, tanpa border/ring bertumpuk
   ========================================================================== */
.tm-admin-sidebar.adm-side {
    --adm: #d92638;
    --adm-d: #b91c2c;
    --adm-soft: #fff1f2;
    --adm-hover: #fff6f7;
    --line: #f3e6e8;
    --ink: #1f2937;
    --mut: #6b7280;

    display: flex; flex-direction: column; padding: 0; overflow: hidden;
    color: var(--ink);
    font-family: 'Manrope', system-ui, sans-serif; -webkit-font-smoothing: antialiased;
}
.adm-side, .adm-side *, .adm-side *::before, .adm-side *::after { box-sizing: border-box; }
.adm-side a { text-decoration: none; color: inherit; }
.adm-side svg { display: block; }

/* ---------- BRAND ---------- */
.adm-brand-row {
    height: 72px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 20px; border-bottom: 1px solid var(--line);
}
.adm-brand { display: flex; align-items: center; gap: 12px; }
.adm-mark { width: 36px; height: 36px; display: grid; place-items: center; border-radius: 10px; color: #fff; background: var(--adm); }
.adm-mark svg { width: 20px; height: 20px; }
.adm-name { font-family: 'Sora', system-ui, sans-serif; font-size: 1.15rem; font-weight: 700; letter-spacing: -0.02em; color: var(--ink); }
.adm-name b { color: var(--adm); font-weight: 700; }
.adm-close { display: none; width: 36px; height: 36px; place-items: center; border: 0; border-radius: 10px; cursor: pointer; color: #9ca3af; background: transparent; transition: color .15s, background .15s; }
.adm-close:hover { color: var(--adm); background: var(--adm-soft); }
.adm-close svg { width: 20px; height: 20px; }

/* ---------- PROFIL (satu kotak, tanpa garis tepi) ---------- */
.adm-profile {
    flex-shrink: 0; display: flex; align-items: center; gap: 12px;
    margin: 16px 16px 4px; padding: 12px;
    border-radius: 12px; background: var(--adm-soft);
}
.adm-avatar {
    width: 40px; height: 40px; flex-shrink: 0; display: grid; place-items: center;
    border-radius: 10px; font-family: 'Sora', sans-serif; font-weight: 700; font-size: .95rem;
    color: #fff; background: var(--adm);
}
.adm-info { min-width: 0; flex: 1; }
.adm-info strong { display: block; font-size: .875rem; font-weight: 700; line-height: 1.3; letter-spacing: -0.01em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.adm-role { display: flex; align-items: center; gap: 6px; margin-top: 3px; font-size: .72rem; font-weight: 500; line-height: 1; color: var(--mut); }
.adm-dot { width: 6px; height: 6px; flex-shrink: 0; border-radius: 50%; background: #22c55e; }

/* ---------- MENU ---------- */
.adm-nav { flex: 1; min-height: 0; overflow-y: auto; padding: 8px 12px 16px; scrollbar-width: thin; scrollbar-color: #eadde0 transparent; }
.adm-nav::-webkit-scrollbar { width: 6px; }
.adm-nav::-webkit-scrollbar-thumb { background: #eadde0; border-radius: 6px; }

.adm-label { margin: 20px 0 6px; padding: 0 12px; font-size: .65rem; font-weight: 700; letter-spacing: .14em; line-height: 1; text-transform: uppercase; color: #a8a0a3; }
.adm-label:first-child { margin-top: 10px; }
.adm-links { display: grid; gap: 2px; }

.adm-link {
    position: relative; display: flex; align-items: center; gap: 12px;
    min-height: 42px; padding: 10px 12px; margin: 0;
    border: 0; border-radius: 10px; box-shadow: none;
    font-size: .875rem; font-weight: 600; line-height: 1.25; letter-spacing: -0.005em;
    color: #4b5563; background: transparent;
    transition: color .15s ease, background-color .15s ease;
}
.adm-link svg { width: 20px; height: 20px; flex-shrink: 0; color: #a39ba0; transition: color .15s ease; }
.adm-link:hover { color: var(--adm-d); background: var(--adm-hover); }
.adm-link:hover svg { color: var(--adm); }

/* aktif: cukup satu warna latar, tanpa garis / bar / bayangan */
.adm-link.active { color: var(--adm-d); font-weight: 700; background: var(--adm-soft); }
.adm-link.active svg { color: var(--adm); }

.adm-link:focus-visible { outline: 2px solid var(--adm); outline-offset: 2px; }

/* ---------- FOOTER (teks polos, tanpa kotak dalam kotak) ---------- */
.adm-foot { flex-shrink: 0; padding: 14px 20px 16px; border-top: 1px solid var(--line); }
.adm-foot strong { display: block; font-family: 'Sora', sans-serif; font-size: .75rem; font-weight: 700; letter-spacing: .06em; color: var(--ink); }
.adm-foot span { display: block; margin-top: 3px; font-size: .7rem; font-weight: 500; color: var(--mut); }

@@media (max-width: 1024px) {
    .adm-close { display: grid; }
}
</style>

<aside class="tm-admin-sidebar adm-side" :class="{ 'is-open': sidebarOpen }">

    {{-- BRAND --}}
    <div class="adm-brand-row">
        <a href="{{ url('/admin/dashboard') }}" class="adm-brand">
            <span class="adm-mark">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
            </span>
            <span class="adm-name">Trust<b>Market</b></span>
        </a>

        <button type="button" class="adm-close" @click="sidebarOpen = false" aria-label="Tutup menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- PROFIL --}}
    <div class="adm-profile">
        <div class="adm-avatar">{{ strtoupper(mb_substr($adminName, 0, 1)) }}</div>
        <div class="adm-info">
            <strong>{{ $adminName }}</strong>
            <span class="adm-role"><i class="adm-dot"></i>Admin Panel</span>
        </div>
    </div>

    {{-- NAVIGASI --}}
    <nav class="adm-nav" aria-label="Menu admin">
        @foreach ($menu as $group => $items)
            <div class="adm-label">{{ $group }}</div>

            <div class="adm-links">
                @foreach ($items as $item)
                    <a href="{{ $item['href'] }}"
                       @click="sidebarOpen = false"
                       @if ($item['active']) aria-current="page" @endif
                       class="adm-link {{ $item['active'] ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $item['icon'] }}"/></svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>

    {{-- FOOTER --}}
    <div class="adm-foot">
        <strong>TRUSTMARKET</strong>
        <span>Admin Panel v1.0</span>
    </div>

</aside>

{{-- Motion (motion.dev): animasi halus. Kalau gagal dimuat, sidebar tetap tampil normal. --}}
<script type="module">
    try {
        const { animate, stagger } = await import('https://cdn.jsdelivr.net/npm/motion@11.18.2/+esm');

        const side = document.querySelector('.adm-side');
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (side && !reduce) {
            // 1) Animasi masuk, hanya sekali per sesi (bukan di setiap pindah halaman)
            if (!sessionStorage.getItem('tm_admin_sidebar_intro')) {
                sessionStorage.setItem('tm_admin_sidebar_intro', '1');

                animate('.adm-profile', { opacity: [0, 1], y: [-8, 0] }, { duration: 0.4, ease: 'easeOut' });
                animate('.adm-link', { opacity: [0, 1], x: [-10, 0] }, { delay: stagger(0.03, { startDelay: 0.1 }), duration: 0.35, ease: 'easeOut' });
            }

            // 2) Efek tekan pada menu (membal halus)
            side.querySelectorAll('.adm-link').forEach(function (el) {
                el.addEventListener('pointerdown', function () {
                    animate(el, { scale: 0.97 }, { duration: 0.12 });
                });
                ['pointerup', 'pointerleave', 'pointercancel'].forEach(function (evt) {
                    el.addEventListener(evt, function () {
                        animate(el, { scale: 1 }, { type: 'spring', stiffness: 420, damping: 26 });
                    });
                });
            });
        }
    } catch (e) {
        console.warn('Motion tidak dimuat:', e);
    }
</script>
