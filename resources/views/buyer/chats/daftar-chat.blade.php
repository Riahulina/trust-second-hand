@extends('layouts.buyer')

@section('title', 'Pesan')

@section('buyer-content')
<div class="mx-auto max-w-5xl space-y-5">
    <div>
        <a href="{{ route('buyer.home') }}"
           class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-full border border-pink-100 bg-white text-[#be405b] shadow-sm transition hover:bg-pink-50"
           title="Kembali"
           aria-label="Kembali">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5"/>
                <path d="m12 19-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-[#3f2630]">Pesan</h1>
        <p class="mt-1 text-sm text-gray-500">Percakapan kamu dengan penjual produk.</p>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-pink-100 bg-white shadow-sm">
        @forelse($chats as $chat)
            @php($lastMessage = $chat->messages->first())
            <a href="{{ route('buyer.chats.show', $chat) }}" class="flex items-center gap-4 border-b border-gray-100 p-4 transition hover:bg-pink-50/50 sm:p-5">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-pink-100 text-lg font-bold text-[#be405b]">
                    {{ strtoupper(substr($chat->sellerProfile->user->name ?? 'P', 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="truncate font-semibold text-[#3f2630]">{{ $chat->sellerProfile->user->name ?? 'Penjual' }}</h2>
                        <span class="text-xs text-gray-400">{{ $lastMessage?->created_at?->format('d M Y, H:i') ?? $chat->created_at->format('d M Y') }}</span>
                    </div>
                    <p class="mt-0.5 truncate text-sm text-gray-500">{{ $chat->product->name ?? 'Produk' }}</p>
                    <p class="mt-1 truncate text-sm text-gray-600">{{ $lastMessage?->message ?? 'Mulai percakapan dengan penjual' }}</p>
                </div>
                <span class="text-[#be405b]">›</span>
            </a>
        @empty
            <div class="px-5 py-16 text-center">
                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-pink-50 text-2xl">💬</div>
                <h2 class="font-semibold text-[#3f2630]">Belum ada percakapan</h2>
                <p class="mt-1 text-sm text-gray-500">Kamu bisa menghubungi penjual melalui halaman detail produk.</p>
                <a href="{{ route('buyer.home') }}" class="mt-4 inline-flex rounded-xl bg-[#be405b] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#a93650]">Jelajahi produk</a>
            </div>
        @endforelse
    </div>

    <div>{{ $chats->links() }}</div>
</div>
@endsection
