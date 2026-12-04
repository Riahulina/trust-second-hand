<header
    style="font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;"
    class="sticky top-0 z-30 flex h-[72px] items-center justify-between border-b border-rose-100 bg-white/90 px-4 shadow-[0_2px_15px_rgba(217,38,56,0.03)] backdrop-blur-md sm:px-6 lg:px-8"
>
    {{-- KIRI: Tombol Menu (Mobile) + Breadcrumb --}}
    <div class="flex items-center gap-3">
        <button
            type="button"
            @click="sidebarOpen = true"
            class="inline-flex items-center justify-center rounded-xl border border-rose-100 bg-[#fff9fa] p-2.5 text-slate-600 transition-all duration-200 hover:border-rose-200 hover:bg-[#fff1f2] hover:text-[#d92638] active:scale-95 lg:hidden"
            aria-label="Buka menu"
        >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <nav class="flex items-center gap-2 text-sm" aria-label="Breadcrumb">
            <span class="hidden font-medium text-rose-400 sm:inline">Seller Center</span>
            <svg class="hidden h-4 w-4 text-rose-200 sm:inline" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="rounded-lg border border-rose-100/80 bg-[#fff5f6] px-2.5 py-1 font-bold tracking-tight text-slate-800">
                @yield('title', 'Dashboard')
            </span>
        </nav>
    </div>

    {{-- KANAN: Notifikasi + Profil User + Tombol Keluar --}}
    <div class="flex items-center gap-2.5 sm:gap-3.5">

        {{-- NOTIFIKASI CHAT --}}
        <div
            x-data="{ notificationsOpen: false }"
            @keydown.escape.window="notificationsOpen = false"
            class="relative"
        >
            <button
                type="button"
                @click="notificationsOpen = !notificationsOpen"
                :aria-expanded="notificationsOpen.toString()"
                aria-label="Notifikasi pesan masuk"
                title="Notifikasi pesan masuk"
                class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl border border-rose-100 bg-[#fff9fa] text-slate-500 transition-all duration-200 hover:border-rose-200 hover:bg-[#fff1f2] hover:text-[#d92638] active:scale-95"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-5-5.9V4a1 1 0 00-2 0v1.1A6 6 0 006 11v3.2a2 2 0 01-.61.4L4 17h5m6 0a3 3 0 01-6 0m6 0H9"/>
                </svg>

                @if (($unreadChatCount ?? 0) > 0)
                    <span class="absolute -right-1 -top-1 inline-flex min-h-5 min-w-5 items-center justify-center rounded-full bg-[#d92638] px-1 text-[10px] font-extrabold text-white ring-2 ring-white">
                        {{ $unreadChatCount > 99 ? '99+' : $unreadChatCount }}
                    </span>
                @endif
            </button>

            {{-- DROPDOWN NOTIFIKASI --}}
            <div
                x-cloak
                x-show="notificationsOpen"
                x-transition.origin.top.right
                @click.outside="notificationsOpen = false"
                class="absolute right-0 z-50 mt-3 w-[min( calc(100vw-2rem), 380px)] overflow-hidden rounded-2xl border border-rose-100 bg-white shadow-xl shadow-rose-950/10 sm:w-[380px]"
            >
                <div class="flex items-center justify-between border-b border-rose-100 bg-[#fff9fa] px-4 py-3.5">
                    <div>
                        <p class="text-sm font-extrabold text-slate-800">Pesan Masuk</p>
                        <p class="mt-0.5 text-xs text-slate-500">
                            {{ $unreadChatCount ?? 0 }} pesan belum dibaca
                        </p>
                    </div>
                    <a
                        href="{{ route('seller.chats.index') }}"
                        class="text-xs font-bold text-[#d92638] hover:underline"
                    >
                        Lihat semua chat
                    </a>
                </div>

                @if (($unreadChatMessages ?? collect())->isNotEmpty())
                    <div class="max-h-[360px] overflow-y-auto">
                        @foreach ($unreadChatMessages as $unreadMessage)
                            <a
                                href="{{ route('seller.chats.show', $unreadMessage->chat) }}"
                                class="flex gap-3 border-b border-rose-50 px-4 py-3.5 transition hover:bg-[#fff9fa] last:border-b-0"
                            >
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-rose-100 text-sm font-extrabold text-[#be405b]">
                                    {{ strtoupper(substr($unreadMessage->sender?->name ?? 'P', 0, 1)) }}
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="truncate text-sm font-bold text-slate-800">
                                            {{ $unreadMessage->sender?->name ?? 'Pembeli' }}
                                        </p>
                                        <span class="shrink-0 text-[10px] text-slate-400">
                                            {{ $unreadMessage->created_at?->diffForHumans() }}
                                        </span>
                                    </div>

                                    <p class="mt-0.5 truncate text-xs text-slate-600">
                                        {{ $unreadMessage->message }}
                                    </p>

                                    <p class="mt-1 truncate text-[11px] font-semibold text-rose-500">
                                        {{ $unreadMessage->chat?->product?->name ?? 'Produk tidak tersedia' }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="px-5 py-8 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-rose-50 text-rose-400">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-9 6l-1-4a8 8 0 1114 0l-1 4-4-2H8l-4 2z"/>
                            </svg>
                        </div>
                        <p class="mt-3 text-sm font-bold text-slate-700">Belum ada pesan baru</p>
                        <p class="mt-1 text-xs text-slate-400">Pesan dari pembeli akan muncul di sini.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- PROFIL USER --}}
        <div class="flex items-center gap-3 border-l border-rose-100 pl-3 sm:pl-4">
            <div class="hidden text-right leading-tight sm:block">
                <p class="text-sm font-bold text-slate-800">{{ auth()->user()->name }}</p>
                <p class="text-[11px] font-semibold text-rose-500">Penjual</p>
            </div>

            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#e11d48] to-[#be123c] text-sm font-extrabold text-white shadow-sm shadow-rose-500/25">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            {{-- TOMBOL KELUAR --}}
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button
                    type="submit"
                    title="Keluar dari akun"
                    aria-label="Keluar"
                    class="group inline-flex items-center gap-1.5 rounded-xl border border-rose-100 bg-[#fff5f6] px-3 py-2 text-xs font-bold text-[#d92638] transition-all duration-200 hover:border-[#d92638] hover:bg-[#d92638] hover:text-white hover:shadow-sm hover:shadow-rose-500/20 active:scale-95"
                >
                    <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17l5-5-5-5m5 5H9m3 5v1a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h4a2 2 0 012 2v1"/>
                    </svg>
                    <span class="hidden md:inline">Keluar</span>
                </button>
            </form>
        </div>
    </div>
</header>