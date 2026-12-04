
@extends('layouts.base')

@section('title', 'Beranda Pembeli')

@section('body')

{{-- Font yang sama dengan beranda pembeli. Hapus tiga baris ini kalau layouts.base sudah memuatnya. --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<div class="buyer-layout">

    <style>
        /* ==========================================================
           TOKEN DESAIN PEMBELI
           ========================================================== */
        .buyer-layout {
            --tm-red: #d6232a;
            --tm-red-dark: #b31b21;
            --tm-red-soft: #fdecec;
            --tm-red-line: #f5c6c8;
            --tm-ink: #1f2530;
            --tm-muted: #6b7280;
            --tm-line: #e8e9ed;
            --tm-bg: #ffffff;
            --tm-bg-soft: #f7f7f8;
            --tm-font: 'Plus Jakarta Sans', system-ui, sans-serif;
            --tm-serif: 'Lora', Georgia, serif;

            min-height: 100vh;
            background: var(--tm-bg);
            color: var(--tm-ink);
            font-family: var(--tm-font);
            -webkit-font-smoothing: antialiased;
        }

        .buyer-layout *,
        .buyer-layout *::before,
        .buyer-layout *::after {
            box-sizing: border-box;
        }

        .buyer-layout a:focus-visible,
        .buyer-layout button:focus-visible,
        .buyer-layout summary:focus-visible,
        .buyer-layout input:focus-visible {
            outline: 2px solid var(--tm-red);
            outline-offset: 2px;
        }

        /* ================= HEADER ================= */

        .buyer-header {
            position: sticky;
            top: 0;
            z-index: 50;
            border-top: 3px solid var(--tm-red);
            border-bottom: 1px solid var(--tm-line);
            background: #fff;
        }

        .buyer-header-inner {
            display: flex;
            align-items: center;
            gap: 24px;
            max-width: 1280px;
            min-height: 68px;
            margin: 0 auto;
            padding: 10px 24px;
        }

        /* ---------- logo ---------- */

        .buyer-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
            color: var(--tm-ink);
            text-decoration: none;
        }

        .buyer-brand-mark {
            display: grid;
            width: 34px;
            height: 34px;
            place-items: center;
            border-radius: 9px;
            background: var(--tm-red);
            color: #fff;
        }

        .buyer-brand-mark svg {
            width: 19px;
            height: 19px;
        }

        .buyer-brand-text {
            color: var(--tm-ink);
            font-family: var(--tm-serif);
            font-size: 21px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .buyer-brand-text span {
            color: var(--tm-red);
        }

        /* ---------- pencarian ---------- */

        .buyer-search {
            display: flex;
            flex: 1 1 auto;
            max-width: 560px;
            margin-left: auto;
            margin-right: auto;
            height: 42px;
            overflow: hidden;
            border: 1.5px solid var(--tm-line);
            border-radius: 10px;
            background: #fff;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .buyer-search:focus-within {
            border-color: var(--tm-red);
            box-shadow: 0 0 0 3px var(--tm-red-soft);
        }

        .buyer-search input {
            flex: 1;
            min-width: 0;
            padding: 0 14px;
            border: 0;
            outline: 0 !important;
            background: transparent;
            color: var(--tm-ink);
            font: inherit;
            font-size: 13.5px;
        }

        .buyer-search input::placeholder {
            color: #9aa0aa;
        }

        .buyer-search button {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 0 20px;
            border: 0;
            background: var(--tm-red);
            color: #fff;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s ease;
        }

        .buyer-search button:hover {
            background: var(--tm-red-dark);
        }

        .buyer-search button svg {
            width: 16px;
            height: 16px;
        }

        /* ---------- kanan header ---------- */

        .buyer-header-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
            margin-left: auto;
        }

        .buyer-cart-link {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            border: 1.5px solid var(--tm-line);
            border-radius: 10px;
            background: #fff;
            color: var(--tm-ink);
            transition: border-color .2s ease, background .2s ease, color .2s ease;
        }

        .buyer-cart-link svg {
            width: 21px;
            height: 21px;
        }

        .buyer-cart-link:hover,
        .buyer-cart-link.is-active {
            border-color: var(--tm-red);
            background: var(--tm-red-soft);
            color: var(--tm-red);
        }

        /* ---------- menu pengguna ---------- */

        .buyer-user-menu {
            position: relative;
        }

        .buyer-user-menu summary {
            display: flex;
            align-items: center;
            gap: 9px;
            height: 42px;
            padding: 0 12px 0 6px;
            border: 1.5px solid var(--tm-line);
            border-radius: 10px;
            background: #fff;
            color: var(--tm-ink);
            font-size: 13px;
            font-weight: 600;
            list-style: none;
            cursor: pointer;
            transition: border-color .2s ease, background .2s ease;
        }

        .buyer-user-menu summary::-webkit-details-marker {
            display: none;
        }

        .buyer-user-menu summary:hover,
        .buyer-user-menu[open] summary {
            border-color: var(--tm-red-line);
            background: var(--tm-bg-soft);
        }

        .buyer-avatar {
            display: grid;
            width: 30px;
            height: 30px;
            place-items: center;
            border-radius: 50%;
            background: var(--tm-red-soft);
            color: var(--tm-red);
            font-size: 13px;
            font-weight: 800;
        }

        .buyer-chevron {
            width: 14px;
            height: 14px;
            color: var(--tm-muted);
            transition: transform .2s ease;
        }

        .buyer-user-menu[open] .buyer-chevron {
            transform: rotate(180deg);
        }

        .buyer-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 200px;
            padding: 6px;
            border: 1px solid var(--tm-line);
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 12px 30px rgba(31, 37, 48, .12);
        }

        .buyer-dropdown form {
            margin: 0;
        }

        .buyer-dropdown a,
        .buyer-dropdown button {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 10px 11px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: var(--tm-ink);
            font: inherit;
            font-size: 13px;
            font-weight: 600;
            text-align: left;
            text-decoration: none;
            cursor: pointer;
        }

        .buyer-dropdown a svg,
        .buyer-dropdown button svg {
            width: 17px;
            height: 17px;
            color: var(--tm-muted);
            flex-shrink: 0;
        }

        .buyer-dropdown a:hover,
        .buyer-dropdown button:hover {
            background: var(--tm-red-soft);
            color: var(--tm-red);
        }

        .buyer-dropdown a:hover svg,
        .buyer-dropdown button:hover svg {
            color: var(--tm-red);
        }

        /* ================= ISI & FOOTER ================= */

        .buyer-main {
            min-height: 70vh;
        }

        .buyer-footer {
            margin-top: 40px;
            padding: 24px 20px;
            border-top: 1px solid var(--tm-line);
            background: var(--tm-bg-soft);
            color: var(--tm-muted);
            font-size: 12.5px;
            text-align: center;
        }

        .buyer-footer strong {
            color: var(--tm-ink);
        }

        /* ================= RESPONSIF ================= */

        @media (max-width: 760px) {
            .buyer-header-inner {
                flex-wrap: wrap;
                gap: 10px 12px;
                padding: 10px 15px;
            }

            .buyer-brand-text {
                font-size: 19px;
            }

            .buyer-search {
                order: 3;
                flex: 1 1 100%;
                max-width: none;
            }

            .buyer-header-right {
                gap: 8px;
            }

            .buyer-user-menu summary > span:nth-child(2) {
                display: none;
            }

            .buyer-user-menu summary {
                padding: 0 9px 0 6px;
            }
        }

        @media (max-width: 380px) {
            .buyer-header-inner {
                padding-left: 10px;
                padding-right: 10px;
            }

            .buyer-search button span {
                display: none;
            }
        }
    </style>

    <header class="buyer-header">
        <div class="buyer-header-inner">

            {{-- LOGO --}}
            <a href="{{ route('buyer.home') }}"
               class="buyer-brand"
               aria-label="TRUSTMARKET, kembali ke beranda">

                <span class="buyer-brand-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3z"/>
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                </span>

                <span class="buyer-brand-text">TRUST<span>MARKET</span></span>
            </a>

            @unless (request()->routeIs('buyer.cart.index', 'buyer.checkout.index', 'buyer.payment.show', 'buyer.orders.index'))
                {{-- PENCARIAN --}}
                <form action="{{ route('buyer.home') }}"
                      method="GET"
                      class="buyer-search"
                      role="search">

                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari barang yang kamu inginkan..."
                        aria-label="Cari barang"
                    >

                    <button type="submit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="M20 20l-3.5-3.5"/>
                        </svg>
                        <span>Cari</span>
                    </button>
                </form>
            @endunless

            <div class="buyer-header-right">

                {{-- IKON KERANJANG --}}
                <a href="{{ route('buyer.cart.index') }}"
                   class="buyer-cart-link {{ request()->routeIs('buyer.cart.index') ? 'is-active' : '' }}"
                   title="Keranjang Belanja"
                   aria-label="Keranjang Belanja">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <circle cx="9" cy="21" r="1"/>
                        <circle cx="20" cy="21" r="1"/>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                    </svg>
                </a>

                {{-- DROPDOWN PENGGUNA --}}
                <details class="buyer-user-menu">

                    <summary>
                        <span class="buyer-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>

                        <span>
                            {{ \Illuminate\Support\Str::limit(auth()->user()->name, 14) }}
                        </span>

                        <svg class="buyer-chevron"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2.2"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </summary>

                    <div class="buyer-dropdown">

                        {{-- PROFIL SAYA --}}
                        <a href="{{ route('buyer.profile.edit') }}">
                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 aria-hidden="true">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 21a8 8 0 0 1 16 0"/>
                            </svg>
                            Profil Saya
                        </a>

                        {{-- PESAN / CHAT --}}
                        <a href="{{ route('buyer.chats.index') }}">
                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 8.4 8.4 0 0 1-4-.9L3 21l1.9-5.5a8.4 8.4 0 0 1-.9-4A8.5 8.5 0 0 1 12.5 3h.5a8.5 8.5 0 0 1 8 8v.5z"/>
                                <path d="M8 12h8M8 9h5"/>
                            </svg>
                            Pesan
                        </a>

                        {{-- KELUAR --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit">
                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                    <path d="m16 17 5-5-5-5M21 12H9"/>
                                </svg>
                                Keluar
                            </button>
                        </form>

                    </div>
                </details>

            </div>
        </div>
    </header>

    <main class="buyer-main">
        @yield('buyer-content')
    </main>

    <footer class="buyer-footer">
        © {{ date('Y') }} <strong>TRUSTMARKET</strong>. Marketplace Barang Bekas.
    </footer>

</div>

{{-- Menu pengguna menutup sendiri saat klik di luar --}}
<script>
    document.addEventListener('click', function (e) {
        document.querySelectorAll('.buyer-user-menu[open]').forEach(function (menu) {
            if (!menu.contains(e.target)) {
                menu.removeAttribute('open');
            }
        });
    });
</script>

@endsection
