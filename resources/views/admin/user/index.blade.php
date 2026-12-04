@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Manajemen Pengguna</h1>
            <p class="mt-1 text-sm text-slate-500">
                Kelola akun Admin, Penjual, dan Pembeli TRUSTMARKET.
            </p>
        </div>
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <i data-lucide="users" class="h-5 w-5"></i>
            Data Pengguna
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            <i data-lucide="check-circle" class="h-5 w-5 shrink-0"></i>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500">Total Pengguna</span>
                <span class="rounded-xl bg-blue-50 p-2 text-blue-600">
                    <i data-lucide="users" class="h-5 w-5"></i>
                </span>
            </div>
            <p class="mt-4 text-3xl font-bold text-slate-800">{{ number_format($stats['total']) }}</p>
            <p class="mt-1 text-xs text-slate-400">Semua akun terdaftar</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500">Pengguna Aktif</span>
                <span class="rounded-xl bg-emerald-50 p-2 text-emerald-600">
                    <i data-lucide="user-check" class="h-5 w-5"></i>
                </span>
            </div>
            <p class="mt-4 text-3xl font-bold text-slate-800">{{ number_format($stats['active']) }}</p>
            <p class="mt-1 text-xs text-slate-400">Akun yang aktif</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500">Pengguna Nonaktif</span>
                <span class="rounded-xl bg-red-50 p-2 text-red-600">
                    <i data-lucide="user-x" class="h-5 w-5"></i>
                </span>
            </div>
            <p class="mt-4 text-3xl font-bold text-slate-800">{{ number_format($stats['inactive']) }}</p>
            <p class="mt-1 text-xs text-slate-400">Akun yang dinonaktifkan</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-slate-500">Penjual</span>
                <span class="rounded-xl bg-violet-50 p-2 text-violet-600">
                    <i data-lucide="store" class="h-5 w-5"></i>
                </span>
            </div>
            <p class="mt-4 text-3xl font-bold text-slate-800">{{ number_format($stats['sellers']) }}</p>
            <p class="mt-1 text-xs text-slate-400">Akun dengan peran penjual</p>
        </div>

    </div>

    {{-- FILTER DAN PENCARIAN --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <form action="{{ route('admin.users.index') }}" method="GET"
              class="grid grid-cols-1 gap-3 md:grid-cols-4">

            <div class="relative md:col-span-2">
                <i data-lucide="search"
                   class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input
                    type="text"
                    name="q"
                    value="{{ $filters['q'] ?? '' }}"
                    placeholder="Cari nama atau email pengguna..."
                    class="w-full rounded-xl border border-slate-200 py-3 pl-10 pr-4 text-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <select name="role"
                    class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">Semua Peran</option>
                <option value="admin" @selected(($filters['role'] ?? '') === 'admin')>Admin</option>
                <option value="seller" @selected(($filters['role'] ?? '') === 'seller')>Penjual</option>
                <option value="buyer" @selected(($filters['role'] ?? '') === 'buyer')>Pembeli</option>
            </select>

            <select name="active"
                    class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">Semua Status</option>
                <option value="1" @selected(($filters['active'] ?? '') === '1')>Aktif</option>
                <option value="0" @selected(($filters['active'] ?? '') === '0')>Nonaktif</option>
            </select>

            <div class="flex flex-wrap gap-2 md:col-span-4">
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                    <i data-lucide="filter" class="h-4 w-4"></i>
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.users.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    <i data-lucide="rotate-ccw" class="h-4 w-4"></i>
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- TABEL PENGGUNA --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-1 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-slate-800">Daftar Pengguna</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}
                    dari {{ $users->total() }} pengguna
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Pengguna</th>
                        <th class="px-5 py-4 font-semibold">Nomor Telepon</th>
                        <th class="px-5 py-4 font-semibold">Peran</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold">Tanggal Bergabung</th>
                        <th class="px-5 py-4 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 font-bold text-blue-600">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $user->name }}</p>
                                        <p class="mt-1 text-xs text-slate-500">{{ $user->email }}</p>
                                        @if ($user->sellerProfile)
                                            <p class="mt-1 text-xs text-slate-400">
                                                Toko: {{ $user->sellerProfile->store_name }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $user->phone ?: '—' }}
                            </td>

                            <td class="px-5 py-4">
                                @php
                                    $roleStyle = [
                                        'admin' => 'bg-violet-50 text-violet-700',
                                        'seller' => 'bg-blue-50 text-blue-700',
                                        'buyer' => 'bg-slate-100 text-slate-700',
                                    ];
                                    $roleLabel = [
                                        'admin' => 'Admin',
                                        'seller' => 'Penjual',
                                        'buyer' => 'Pembeli',
                                    ];
                                @endphp
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $roleStyle[$user->role] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $roleLabel[$user->role] ?? ucfirst($user->role) }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                @if ($user->is_active)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $user->created_at?->format('d M Y') ?? '—' }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.show', $user->id) }}"
                                       title="Lihat detail"
                                       class="rounded-lg border border-slate-200 p-2 text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600">
                                        <i data-lucide="eye" class="h-4 w-4"></i>
                                    </a>

                                    @if (!$user->isAdmin())
                                        @if ($user->is_active)
                                            <form action="{{ route('admin.users.deactivate', $user->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menonaktifkan akun ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" title="Nonaktifkan akun"
                                                        class="rounded-lg border border-red-100 p-2 text-red-600 transition hover:bg-red-50">
                                                    <i data-lucide="user-x" class="h-4 w-4"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.users.activate', $user->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Aktifkan kembali akun ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" title="Aktifkan akun"
                                                        class="rounded-lg border border-emerald-100 p-2 text-emerald-600 transition hover:bg-emerald-50">
                                                    <i data-lucide="user-check" class="h-4 w-4"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                    <i data-lucide="users" class="h-7 w-7"></i>
                                </div>
                                <p class="mt-4 font-semibold text-slate-700">Pengguna tidak ditemukan</p>
                                <p class="mt-1 text-sm text-slate-400">
                                    Coba ubah kata pencarian atau filter yang digunakan.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($users->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection