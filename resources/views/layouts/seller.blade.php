@extends('layouts.base')

@section('title', trim($__env->yieldContent('title', 'Seller Center')))

@section('body')

<div x-data="{ sidebarOpen: false }" class="min-h-screen bg-slate-50">

    {{-- OVERLAY SIDEBAR MOBILE --}}
    <div
        x-cloak
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden"
    ></div>

    {{-- SIDEBAR --}}
    @include('layouts.partials.seller-sidebar')

    {{-- AREA UTAMA --}}
    <div class="flex min-h-screen flex-col lg:pl-72">

        @include('layouts.partials.seller-navbar')

        <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
            <div class="mx-auto w-full max-w-7xl">
                @yield('content')
            </div>
        </main>

        <footer class="border-t border-slate-200 bg-white px-4 py-4 sm:px-6 lg:px-8">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-1 text-xs text-slate-400 sm:flex-row">
                <p>&copy; {{ date('Y') }} TrustMarket. All rights reserved.</p>
                <p>Seller Center &middot; Marketplace Barang Bekas</p>
            </div>
        </footer>

    </div>

</div>

@endsection