@php
    $user       = auth()->user();
    $userName   = trim((string) ($user?->name ?? '')) ?: 'Administrator';
    $userEmail  = trim((string) ($user?->email ?? ''));
    $userInitial = strtoupper(mb_substr($userName, 0, 1));

    // Jumlah notifikasi belum dibaca (aman: kalau model tidak memakai Notifiable, hasilnya 0)
    $unread = 0;
    try {
        if ($user && method_exists($user, 'unreadNotifications')) {
            $unread = (int) $user->unreadNotifications()->count();
        }
    } catch (\Throwable $e) {
        $unread = 0;
    }
@endphp

<style>
[x-cloak] { display: none !important; }

/* ==========================================================================
   NAVBAR ADMIN - tinggi 72px (sejajar dengan brand sidebar), tanpa border bertumpuk
   ========================================================================== */
.tm-admin-navbar.adm-nb {
    --adm: #d92638;
    --adm-d: #b91c2c;
    --adm-soft: #fff1f2;
    --adm-hover: #fff6f7;
    --line: #f3e6e8;
    --ink: #1f2937;
    --mut: #6b7280;

    position: sticky; top: 0; z-index: 30;
    height: 72px; padding: 0 32px;
    display: flex; align-items: center; justify-content: space-between; gap: 16px;
    font-family: 'Manrope', system-ui, sans-serif; -webkit-font-smoothing: antialiased;
    color: var(--ink);
}
.adm-nb, .adm-nb *, .adm-nb *::before, .adm-nb *::after { box-sizing: border-box; }
.adm-nb a { text-decoration: none; color: inherit; }
.adm-nb svg { display: block; width: 20px; height: 20px; flex-shrink: 0; }
.adm-nb button { font-family: inherit; }

/* ---------- KIRI ---------- */
.adm-nb-left { display: flex; align-items: center; gap: 14px; min-width: 0; }

.adm-nb-btn {
    position: relative; width: 40px; height: 40px; flex-shrink: 0;
    display: grid; place-items: center;
    border: 0; border-radius: 10px; background: transparent; color: #4b5563; cursor: pointer;
    transition: background-color .15s ease, color .15s ease;
}
.adm-nb-btn:hover { background: var(--adm-soft); color: var(--adm-d); }
.adm-nb-btn:focus-visible { outline: 2px solid var(--adm); outline-offset: 2px; }

.adm-nb-toggle { display: none; }

.adm-nb-heading { min-width: 0; }
.adm-nb-heading h2 {
    margin: 0; font-family: 'Sora', system-ui, sans-serif;
    font-size: 1.1rem; font-weight: 700; line-height: 1.25; letter-spacing: -0.02em;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.adm-nb-heading p {
    margin: 3px 0 0; font-size: .78rem; font-weight: 500; line-height: 1.2; color: var(--mut);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}

/* ---------- KANAN ---------- */
.adm-nb-right { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }

.adm-nb-date {
    display: flex; align-items: center; gap: 8px; height: 40px; padding: 0 14px; margin-right: 4px;
    border-radius: 10px; background: var(--adm-soft);
    font-size: .8rem; font-weight: 600; color: var(--adm-d); white-space: nowrap;
}
.adm-nb-date svg { width: 17px; height: 17px; }

/* titik notifikasi: solid, tanpa ring */
.adm-nb-dot { position: absolute; top: 9px; right: 10px; width: 8px; height: 8px; border-radius: 50%; background: var(--adm); }

/* ---------- USER ---------- */
.adm-nb-user { position: relative; margin-left: 4px; }
.adm-nb-user-btn {
    display: flex; align-items: center; gap: 10px; height: 44px; padding: 0 10px 0 6px;
    border: 0; border-radius: 12px; background: transparent; cursor: pointer; text-align: left;
    transition: background-color .15s ease;
}
.adm-nb-user-btn:hover, .adm-nb-user-btn[aria-expanded="true"] { background: var(--adm-soft); }
.adm-nb-user-btn:focus-visible { outline: 2px solid var(--adm); outline-offset: 2px; }

.adm-nb-ava {
    width: 34px; height: 34px; flex-shrink: 0; display: grid; place-items: center;
    border-radius: 10px; background: var(--adm); color: #fff;
    font-family: 'Sora', sans-serif; font-size: .85rem; font-weight: 700;
}
.adm-nb-who { min-width: 0; max-width: 150px; }
.adm-nb-who strong { display: block; font-size: .83rem; font-weight: 700; line-height: 1.25; letter-spacing: -0.01em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.adm-nb-who span { display: block; margin-top: 2px; font-size: .7rem; font-weight: 500; line-height: 1.1; color: var(--mut); }
.adm-nb-caret { width: 16px !important; height: 16px !important; color: #9ca3af; transition: transform .2s ease; }
.adm-nb-user-btn[aria-expanded="true"] .adm-nb-caret { transform: rotate(180deg); }

/* ---------- DROPDOWN ---------- */
.adm-nb-menu {
    position: absolute; right: 0; top: calc(100% + 8px); z-index: 40; width: 244px; padding: 6px;
    background: #fff; border: 1px solid var(--line); border-radius: 14px;
    box-shadow: 0 12px 32px rgba(31, 37, 48, .10);
    transform-origin: top right;
}
.adm-nb-menu-head { padding: 10px 12px 12px; margin-bottom: 6px; border-bottom: 1px solid var(--line); }
.adm-nb-menu-head strong { display: block; font-size: .85rem; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.adm-nb-menu-head span { display: block; margin-top: 2px; font-size: .72rem; font-weight: 500; color: var(--mut); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

.adm-nb-item {
    display: flex; align-items: center; gap: 10px; width: 100%; min-height: 40px; padding: 9px 12px;
    border: 0; border-radius: 9px; background: transparent; cursor: pointer; text-align: left;
    font-size: .85rem; font-weight: 600; color: #374151;
    transition: background-color .15s ease, color .15s ease;
}
.adm-nb-item svg { width: 18px; height: 18px; color: #9ca3af; transition: color .15s ease; }
.adm-nb-item:hover { background: var(--adm-hover); color: var(--adm-d); }
.adm-nb-item:hover svg { color: var(--adm); }
.adm-nb-item.danger { color: var(--adm-d); }
.adm-nb-item.danger svg { color: var(--adm); }
.adm-nb-item.danger:hover { background: var(--adm-soft); }
.adm-nb-menu form { margin: 0; }

/* ---------- RESPONSIF ---------- */
@@media (max-width: 1024px) {
    .tm-admin-navbar.adm-nb { padding: 0 20px; }
    .adm-nb-toggle { display: grid; }
}
@@media (max-width: 900px) {
    .adm-nb-date { display: none; }
}
@@media (max-width: 640px) {
    .tm-admin-navbar.adm-nb { padding: 0 14px; gap: 8px; }
    .adm-nb-heading p, .adm-nb-who, .adm-nb-caret { display: none; }
    .adm-nb-user-btn { padding: 0 4px; }
}
</style>

<header class="tm-admin-navbar adm-nb">

    {{-- KIRI --}}
    <div class="adm-nb-left">
        <button type="button" class="adm-nb-btn adm-nb-toggle" @click="sidebarOpen = !sidebarOpen" aria-label="Buka menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
        </button>

        <div class="adm-nb-heading">
            {{-- Judul bisa diganti per halaman: @section('page_title', 'Pengguna') --}}
            <h2>@yield('page_title', 'Admin Dashboard')</h2>
            <p>@yield('page_subtitle', 'Selamat datang kembali di TRUSTMARKET')</p>
        </div>
    </div>

    {{-- KANAN --}}
    <div class="adm-nb-right">

        <div class="adm-nb-date">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
            <span>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
        </div>

        <a href="{{ route('admin.notifications.index') }}" class="adm-nb-btn" aria-label="Notifikasi" title="Notifikasi">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
            @if ($unread > 0)
                <span class="adm-nb-dot"></span>
            @endif
        </a>

        <div class="adm-nb-user" x-data="{ open: false }" @keydown.escape.window="open = false">

            <button type="button" class="adm-nb-user-btn" @click="open = !open" :aria-expanded="open.toString()" aria-haspopup="true">
                <span class="adm-nb-ava">{{ $userInitial }}</span>
                <span class="adm-nb-who">
                    <strong>{{ $userName }}</strong>
                    <span>Admin</span>
                </span>
                <svg class="adm-nb-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
            </button>

            <div
                class="adm-nb-menu"
                x-show="open"
                x-cloak
                @click.outside="open = false"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                style="transition-property: opacity, transform;"
            >
                <div class="adm-nb-menu-head">
                    <strong>{{ $userName }}</strong>
                    @if ($userEmail !== '')
                        <span>{{ $userEmail }}</span>
                    @endif
                </div>

                <a href="{{ route('profile.edit') }}" class="adm-nb-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                    Pengaturan Profil
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="adm-nb-item danger">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                        Keluar
                    </button>
                </form>
            </div>

        </div>
    </div>

</header>