
@extends('layouts.seller')

@section('title', 'Rekening Bank')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Lora:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .tm-bank-page {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
    }

    .tm-bank-title {
        font-family: 'Lora', Georgia, serif;
    }
</style>

<div class="tm-bank-page mx-auto max-w-7xl space-y-6">

    {{-- HEADER --}}
    <div class="rounded-2xl border border-rose-100 bg-gradient-to-r from-[#fff5f6] via-[#fff9fa] to-white p-6 shadow-xs">
        <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200/70 bg-white px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#be405b]">
            <span class="h-1.5 w-1.5 rounded-full bg-[#be405b]"></span>
            Pengelolaan Toko
        </span>

        <h1 class="tm-bank-title mt-2.5 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
            Rekening Bank
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Kelola rekening bank untuk menerima pencairan dana hasil penjualan.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">
            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500 text-white">✓</span>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-800">
            <p class="font-bold">Periksa kembali data yang dimasukkan:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI --}}
    <div class="rounded-2xl border border-rose-100 bg-[#fff5f6] p-5">
        <div class="flex gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-rose-100 bg-white text-[#be405b]">
                <i class="fa-solid fa-circle-info"></i>
            </div>

            <div>
                <h3 class="font-bold text-slate-800">
                    Informasi Rekening Pencairan
                </h3>

                <p class="mt-1 text-sm leading-6 text-slate-600">
                    Dana pencairan akan dikirim ke rekening utama yang kamu pilih.
                    Pastikan nama pemilik dan nomor rekening sudah benar sebelum mengajukan pencairan.
                </p>
            </div>
        </div>
    </div>

    {{-- TAMBAH REKENING --}}
    <div class="rounded-2xl border border-rose-100 bg-white p-6 shadow-xs">
        <div class="mb-5">
            <h2 class="text-lg font-extrabold text-slate-800">
                Tambah Rekening Bank
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Masukkan informasi rekening bank milikmu.
            </p>
        </div>

        <form action="{{ route('seller.bank-accounts.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Nama Bank
                    </label>

                    <input
                        type="text"
                        name="bank_name"
                        value="{{ old('bank_name') }}"
                        placeholder="Contoh: BRI, BCA, BNI, Mandiri"
                        required
                        class="w-full rounded-xl border border-rose-100 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-[#be405b] focus:ring-2 focus:ring-rose-100"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Nomor Rekening
                    </label>

                    <input
                        type="text"
                        name="account_number"
                        value="{{ old('account_number') }}"
                        inputmode="numeric"
                        pattern="[0-9]{6,20}"
                        maxlength="20"
                        placeholder="Masukkan nomor rekening"
                        required
                        class="w-full rounded-xl border border-rose-100 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-[#be405b] focus:ring-2 focus:ring-rose-100"
                    >
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Nama Pemilik Rekening
                    </label>

                    <input
                        type="text"
                        name="account_holder"
                        value="{{ old('account_holder') }}"
                        placeholder="Nama sesuai buku rekening atau rekening bank"
                        required
                        class="w-full rounded-xl border border-rose-100 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-[#be405b] focus:ring-2 focus:ring-rose-100"
                    >
                </div>

            </div>

            <div class="mt-6 flex justify-end">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-[#be405b] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#a8324c] active:scale-95"
                >
                    <i class="fa-solid fa-plus"></i>
                    Tambahkan Rekening
                </button>
            </div>
        </form>
    </div>

    {{-- DAFTAR REKENING --}}
    <div class="rounded-2xl border border-rose-100 bg-white p-6 shadow-xs">

        <div class="mb-5">
            <h2 class="text-lg font-extrabold text-slate-800">
                Daftar Rekening Saya
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Rekening yang tersimpan pada akun penjual.
            </p>
        </div>

        @forelse($accounts as $account)
            <div class="mb-4 rounded-2xl border p-5 transition last:mb-0
                {{ $account->is_primary
                    ? 'border-[#f3b7c3] bg-gradient-to-r from-[#fff5f6] to-white'
                    : 'border-rose-100 bg-white hover:border-rose-200' }}">

                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-start">

                    <div class="flex gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-rose-100 bg-[#fff1f2] text-[#be405b]">
                            <i class="fa-solid fa-building-columns text-lg"></i>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-extrabold text-slate-800">
                                    {{ $account->bank_name }}
                                </h3>

                                @if($account->is_primary)
                                    <span class="rounded-full border border-rose-200 bg-[#fff1f2] px-3 py-1 text-xs font-bold text-[#be405b]">
                                        <i class="fa-solid fa-check-circle mr-1"></i>
                                        Rekening Utama
                                    </span>
                                @endif
                            </div>

                            <p class="mt-2 text-sm text-slate-500">
                                Nomor rekening:
                                <span class="font-bold text-slate-800">
                                    {{ $account->account_number }}
                                </span>
                            </p>

                            <p class="mt-1 text-sm text-slate-500">
                                Pemilik:
                                <span class="font-bold text-slate-800">
                                    {{ $account->account_holder }}
                                </span>
                            </p>
                        </div>
                    </div>

                    {{-- AKSI REKENING --}}
                    <div class="flex flex-wrap gap-2">

                        @unless($account->is_primary)
                            <form
                                action="{{ route('seller.bank-accounts.primary', $account->id) }}"
                                method="POST"
                                onsubmit="return confirm('Jadikan rekening ini sebagai rekening utama?')"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="rounded-xl border border-rose-200 bg-[#fff5f6] px-3 py-2 text-xs font-bold text-[#be405b] transition hover:bg-[#be405b] hover:text-white"
                                >
                                    Jadikan Utama
                                </button>
                            </form>
                        @endunless

                        <button
                            type="button"
                            onclick="document.getElementById('edit-account-{{ $account->id }}').classList.toggle('hidden')"
                            class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 transition hover:border-rose-200 hover:bg-[#fff5f6] hover:text-[#be405b]"
                        >
                            <i class="fa-solid fa-pen mr-1"></i>
                            Ubah
                        </button>

                        <form
                            action="{{ route('seller.bank-accounts.destroy', $account->id) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus rekening ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="rounded-xl border border-red-200 bg-white px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-50"
                            >
                                <i class="fa-solid fa-trash mr-1"></i>
                                Hapus
                            </button>
                        </form>

                    </div>
                </div>

                {{-- FORM UBAH REKENING --}}
                <div id="edit-account-{{ $account->id }}" class="mt-5 hidden border-t border-rose-100 pt-5">
                    <h4 class="mb-4 font-bold text-slate-800">
                        Ubah Informasi Rekening
                    </h4>

                    <form action="{{ route('seller.bank-accounts.update', $account->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    Nama Bank
                                </label>

                                <input
                                    type="text"
                                    name="bank_name"
                                    value="{{ $account->bank_name }}"
                                    required
                                    class="w-full rounded-xl border border-rose-100 px-4 py-3 text-sm text-slate-800 outline-none focus:border-[#be405b] focus:ring-2 focus:ring-rose-100"
                                >
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    Nomor Rekening
                                </label>

                                <input
                                    type="text"
                                    name="account_number"
                                    value="{{ $account->account_number }}"
                                    inputmode="numeric"
                                    pattern="[0-9]{6,20}"
                                    maxlength="20"
                                    required
                                    class="w-full rounded-xl border border-rose-100 px-4 py-3 text-sm text-slate-800 outline-none focus:border-[#be405b] focus:ring-2 focus:ring-rose-100"
                                >
                            </div>

                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    Nama Pemilik Rekening
                                </label>

                                <input
                                    type="text"
                                    name="account_holder"
                                    value="{{ $account->account_holder }}"
                                    required
                                    class="w-full rounded-xl border border-rose-100 px-4 py-3 text-sm text-slate-800 outline-none focus:border-[#be405b] focus:ring-2 focus:ring-rose-100"
                                >
                            </div>

                        </div>

                        <div class="mt-5 flex justify-end gap-2">
                            <button
                                type="button"
                                onclick="document.getElementById('edit-account-{{ $account->id }}').classList.add('hidden')"
                                class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-50"
                            >
                                Batal
                            </button>

                            <button
                                type="submit"
                                class="rounded-xl bg-[#be405b] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#a8324c]"
                            >
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        @empty

            <div class="rounded-2xl border border-dashed border-rose-200 bg-[#fff9fa] py-12 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-rose-100 bg-[#fff1f2] text-[#be405b]">
                    <i class="fa-solid fa-building-columns text-xl"></i>
                </div>

                <h3 class="mt-4 font-bold text-slate-800">
                    Belum Ada Rekening Bank
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Tambahkan rekening bank agar pencairan dana dapat diproses.
                </p>
            </div>

        @endforelse
    </div>

</div>
@endsection