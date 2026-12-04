@extends('layouts.admin')

@section('title', 'Pengaturan Akun')
@section('page_title', 'Pengaturan Akun')
@section('page_subtitle', 'Kelola informasi profil dan keamanan akun administrator')

@section('content')

@php
    $ic = [
        'user'   => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z',
        'mail'   => 'M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75',
        'lock'   => 'M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z',
        'shield' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z',
        'check'  => 'M4.5 12.75l6 6 9-13.5',
        'x'      => 'M6 18L18 6M6 6l12 12',
        'cal'    => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5',
        'face'   => 'M7.5 3.75H6A2.25 2.25 0 003.75 6v1.5M16.5 3.75H18A2.25 2.25 0 0120.25 6v1.5m0 9V18A2.25 2.25 0 0118 20.25h-1.5m-9 0H6A2.25 2.25 0 013.75 18v-1.5M15 12a3 3 0 11-6 0 3 3 0 016 0z',
        'refresh'=> 'M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99',
        'info'   => 'M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z',
    ];

    $eyeOn  = 'M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z';
    $eyeOff = 'M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88';

    $displayName = trim((string) $user->name) ?: 'Administrator';

    // Status data wajah admin
    $faceProfile = \App\Models\AdminFaceProfile::where('user_id', $user->id)->first();
    $faceEnrolled = (bool) $faceProfile;
    $faceEnrolledAt = $faceProfile?->enrolled_at
        ? \Illuminate\Support\Carbon::parse($faceProfile->enrolled_at)->format('d M Y, H:i')
        : null;
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
.ac {
    --rw: #B84A62; --rw-d: #A03C53; --rw-soft: #FBEFF2; --rw-line: #F1D3DA;
    --ink: #1F2530; --mut: #6B7280; --line: #EDE6E8; --bg: #FAF7F8;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    color: var(--ink); -webkit-font-smoothing: antialiased;
}
.ac, .ac *, .ac *::before, .ac *::after { box-sizing: border-box; }
.ac h2, .ac h3, .ac p { margin: 0; }
.ac svg { display: block; }

/* notifikasi */
.ac-alert { position: relative; display: flex; gap: 12px; margin-bottom: 16px; padding: 14px 44px 14px 16px; border-radius: 13px; font-size: .86rem; line-height: 1.6; border: 1px solid; }
.ac-alert-ico { width: 22px; height: 22px; flex-shrink: 0; display: grid; place-items: center; border-radius: 50%; color: #fff; }
.ac-alert-ico svg { width: 12px; height: 12px; }
.ac-alert-ok { color: #15703A; background: #EEF9F2; border-color: #CDEBD8; } .ac-alert-ok .ac-alert-ico { background: #1F9D55; }
.ac-alert-err { color: #A32A30; background: #FEF1F1; border-color: #F6CFD1; } .ac-alert-err .ac-alert-ico { background: #D43F44; }
.ac-alert strong { display: block; font-weight: 700; }
.ac-alert ul { margin: 6px 0 0; padding: 0; list-style: none; display: grid; gap: 3px; }
.ac-alert ul li::before { content: "\2022\00a0"; }
.ac-alert-x { position: absolute; top: 10px; right: 10px; width: 28px; height: 28px; display: grid; place-items: center; border: 0; border-radius: 8px; cursor: pointer; color: inherit; background: transparent; opacity: .6; transition: all .15s; }
.ac-alert-x:hover { opacity: 1; background: rgba(0,0,0,.05); }
.ac-alert-x svg { width: 16px; height: 16px; }

/* kartu profil */
.ac-intro { position: relative; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 20px; margin-bottom: 22px; padding: 26px 28px; overflow: hidden; border: 1px solid var(--rw-line); border-radius: 20px; background: linear-gradient(120deg, var(--rw-soft), #FFF8FA 70%, #fff); }
.ac-intro::after { content: ""; position: absolute; right: -50px; top: -60px; width: 190px; height: 190px; border-radius: 50%; border: 26px solid rgba(184, 74, 98, .07); pointer-events: none; }
.ac-intro-l { position: relative; z-index: 1; display: flex; align-items: center; gap: 18px; min-width: 0; }
.ac-avatar { width: 72px; height: 72px; flex-shrink: 0; display: grid; place-items: center; border-radius: 22px; font-family: 'Lora', Georgia, serif; font-size: 2rem; font-weight: 700; color: #fff; background: var(--rw); box-shadow: 0 16px 26px -16px rgba(184,74,98,.9); }
.ac-intro h2 { font-family: 'Lora', Georgia, serif; font-size: 1.45rem; font-weight: 700; line-height: 1.25; letter-spacing: -0.01em; word-break: break-word; }
.ac-intro-mail { display: flex; align-items: center; gap: 7px; margin-top: 6px; font-size: .86rem; color: var(--mut); word-break: break-all; }
.ac-intro-mail svg { width: 16px; height: 16px; flex-shrink: 0; }
.ac-role { display: inline-flex; align-items: center; gap: 7px; margin-top: 10px; padding: 6px 13px; border-radius: 999px; font-size: .74rem; font-weight: 800; color: var(--rw-d); background: #fff; border: 1px solid var(--rw-line); }
.ac-role svg { width: 14px; height: 14px; }
.ac-metas { position: relative; z-index: 1; display: flex; flex-wrap: wrap; gap: 12px; }
.ac-meta { min-width: 150px; padding: 12px 18px; border-radius: 14px; background: #fff; border: 1px solid var(--rw-line); }
.ac-meta small { display: flex; align-items: center; gap: 7px; font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #9CA3AF; }
.ac-meta small svg { width: 15px; height: 15px; color: var(--rw); }
.ac-meta strong { display: flex; align-items: center; gap: 7px; margin-top: 5px; font-size: .92rem; font-weight: 700; }
.ac-meta strong i { width: 8px; height: 8px; border-radius: 50%; background: #1F9D55; box-shadow: 0 0 0 3px #DDF5E7; }
.ac-meta strong i.off { background: #F59E0B; box-shadow: 0 0 0 3px #FEF3C7; }

/* grid + kartu */
.ac-cols { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 22px; align-items: start; }
.ac-c-profile { grid-column: 1; grid-row: 1; }
.ac-c-password { grid-column: 2; grid-row: 1 / span 2; }
.ac-c-face { grid-column: 1; grid-row: 2; }
.ac-full { grid-column: 1 / -1; }

.ac-card { min-width: 0; border: 1px solid var(--line); border-radius: 18px; background: #fff; overflow: hidden; box-shadow: 0 1px 2px rgba(31, 37, 48, .03); }
.ac-card-head { display: flex; align-items: flex-start; gap: 14px; padding: 22px 26px; border-bottom: 1px solid var(--line); background: linear-gradient(180deg, #FFFCFD, #fff); }
.ac-card-ico { width: 44px; height: 44px; flex-shrink: 0; display: grid; place-items: center; border-radius: 13px; color: var(--rw); background: var(--rw-soft); border: 1px solid var(--rw-line); }
.ac-card-ico svg { width: 22px; height: 22px; }
.ac-card-head h3 { font-family: 'Lora', Georgia, serif; font-size: 1.12rem; font-weight: 700; }
.ac-card-head p { margin-top: 4px; font-size: .82rem; line-height: 1.55; color: var(--mut); }
.ac-card-body { padding: 26px; }

/* form */
.ac-field { margin-bottom: 18px; }
.ac-field label { display: block; margin-bottom: 8px; font-size: .8rem; font-weight: 700; color: #374151; }
.ac-wrap { position: relative; }
.ac-ico { position: absolute; left: 15px; top: 50%; width: 19px; height: 19px; margin-top: -9.5px; color: #9CA3AF; pointer-events: none; transition: color .15s; }
.ac-input { width: 100%; height: 50px; padding: 0 16px 0 46px; border: 1.5px solid var(--line); border-radius: 12px; outline: 0; font: inherit; font-size: .9rem; color: var(--ink); background: #FCFCFD; transition: border-color .15s, box-shadow .15s, background .15s; }
.ac-input::placeholder { color: #B0B4BD; }
.ac-input:focus { border-color: var(--rw); background: #fff; box-shadow: 0 0 0 4px var(--rw-soft); }
.ac-wrap:focus-within .ac-ico { color: var(--rw); }
.ac-input.invalid { border-color: #E5484D; background: #FFF8F8; }
.ac-input.pw { padding-right: 50px; }
.ac-eye { position: absolute; right: 8px; top: 50%; width: 38px; height: 38px; margin-top: -19px; display: grid; place-items: center; border: 0; border-radius: 9px; cursor: pointer; color: #9CA3AF; background: transparent; transition: all .15s; }
.ac-eye:hover { color: var(--rw); background: var(--rw-soft); }
.ac-eye svg { width: 20px; height: 20px; }
.ac-error { display: block; margin-top: 7px; font-size: .78rem; font-weight: 500; color: #D43F44; }
.ac-hint { margin-top: 8px; font-size: .76rem; line-height: 1.6; color: var(--mut); }

.ac-meter { display: flex; align-items: center; gap: 5px; margin-top: 10px; }
.ac-meter span { flex: 1; height: 4px; border-radius: 4px; background: #ECEDF1; transition: background .2s; }
.ac-meter em { min-width: 44px; margin-left: 6px; font-style: normal; font-size: .72rem; font-weight: 700; text-align: right; color: var(--mut); }
.ac-meter[data-s="1"] span:nth-child(-n+1) { background: #E5484D; }
.ac-meter[data-s="2"] span:nth-child(-n+2) { background: #F59E0B; }
.ac-meter[data-s="3"] span:nth-child(-n+3) { background: #84CC16; }
.ac-meter[data-s="4"] span:nth-child(-n+4) { background: #16A34A; }
.ac-meter[data-s="1"] em { color: #D43F44; } .ac-meter[data-s="2"] em { color: #B45309; }
.ac-meter[data-s="3"] em { color: #4D7C0F; } .ac-meter[data-s="4"] em { color: #15803D; }
.ac-match { display: block; margin-top: 7px; font-size: .76rem; font-weight: 600; }
.ac-match.ok { color: #15803D; } .ac-match.no { color: #D43F44; }

.ac-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 13px 24px; border: 0; border-radius: 12px; cursor: pointer; font: inherit; font-size: .88rem; font-weight: 700; color: #fff; background: var(--rw); transition: background .15s, transform .15s, box-shadow .15s; }
.ac-btn:hover { background: var(--rw-d); transform: translateY(-1px); box-shadow: 0 12px 20px -14px rgba(184,74,98,.95); }
.ac-btn:focus-visible { outline: 3px solid var(--rw-line); outline-offset: 2px; }
.ac-btn svg { width: 18px; height: 18px; }
.ac-btn.loading { pointer-events: none; opacity: .85; }
.ac-btn.loading svg { display: none; }
.ac-btn-ghost { color: var(--rw-d); background: #fff; border: 1.5px solid var(--rw-line); }
.ac-btn-ghost:hover { color: #fff; background: var(--rw); border-color: var(--rw); }

/* tips */
.ac-tips { margin-top: 22px; padding: 16px 18px; border-radius: 14px; background: #F6F2FD; border: 1px solid #E5DCF7; }
.ac-tips strong { display: flex; align-items: center; gap: 8px; font-size: .84rem; color: #3E2E78; }
.ac-tips strong svg { width: 18px; height: 18px; color: #7C5CE0; }
.ac-tips ul { margin: 10px 0 0; padding: 0; list-style: none; display: grid; gap: 8px; }
.ac-tips li { display: flex; align-items: flex-start; gap: 9px; font-size: .78rem; line-height: 1.6; color: #5B5164; }
.ac-tips li i { width: 18px; height: 18px; flex-shrink: 0; margin-top: 1px; display: grid; place-items: center; border-radius: 50%; color: #fff; background: #1F9D55; }
.ac-tips li i svg { width: 10px; height: 10px; }

/* face recognition */
.ac-face-status { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; padding: 16px 18px; border-radius: 14px; background: var(--bg); border: 1px solid var(--line); }
.ac-face-status small { display: block; font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #9CA3AF; }
.ac-face-status strong { display: block; margin-top: 4px; font-size: .9rem; font-weight: 700; }
.ac-badge { display: inline-flex; align-items: center; gap: 7px; padding: 6px 13px; border-radius: 999px; font-size: .76rem; font-weight: 700; }
.ac-badge::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
.ac-badge-ok { color: #15703A; background: #E3F6EA; }
.ac-badge-no { color: #92400E; background: #FEF3C7; }

.ac-note { display: flex; gap: 12px; margin-top: 18px; padding: 15px 16px; border-radius: 14px; background: #FFF7ED; border: 1px solid #FED7AA; color: #9A3412; font-size: .82rem; line-height: 1.7; }
.ac-note svg { width: 20px; height: 20px; flex-shrink: 0; margin-top: 2px; }
.ac-note strong { display: block; margin-bottom: 2px; }

.ac-steps { display: grid; gap: 12px; margin: 18px 0 22px; padding: 0; list-style: none; counter-reset: s; }
.ac-steps li { position: relative; padding-left: 38px; font-size: .82rem; line-height: 1.6; color: #4B5563; counter-increment: s; }
.ac-steps li::before { content: counter(s); position: absolute; left: 0; top: -1px; width: 26px; height: 26px; display: grid; place-items: center; border-radius: 50%; font-size: .75rem; font-weight: 800; color: var(--rw-d); background: var(--rw-soft); border: 1px solid var(--rw-line); }
.ac-steps b { color: var(--ink); font-weight: 700; }

@@media (max-width: 960px) {
    .ac-cols { grid-template-columns: 1fr; }
    .ac-c-profile, .ac-c-password, .ac-c-face, .ac-full { grid-column: 1; grid-row: auto; }
}
@@media (max-width: 560px) {
    .ac-intro { padding: 20px 18px; } .ac-metas, .ac-meta { width: 100%; }
    .ac-avatar { width: 60px; height: 60px; font-size: 1.6rem; border-radius: 18px; }
    .ac-intro h2 { font-size: 1.2rem; }
    .ac-card-head { padding: 18px; } .ac-card-body { padding: 20px 18px; }
    .ac-btn { width: 100%; }
}
@@media (prefers-reduced-motion: reduce) { .ac-btn { transition: none; } }
</style>

<div class="ac">

    {{-- ================= KARTU PROFIL ================= --}}
    <div class="ac-intro">
        <div class="ac-intro-l">
            <div class="ac-avatar">{{ strtoupper(mb_substr($displayName, 0, 1)) }}</div>

            <div>
                <h2>{{ $displayName }}</h2>
                <p class="ac-intro-mail">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['mail'] }}"/></svg>
                    {{ $user->email }}
                </p>
                <span class="ac-role">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['shield'] }}"/></svg>
                    Administrator
                </span>
            </div>
        </div>

        <div class="ac-metas">
            @if($user->created_at)
                <div class="ac-meta">
                    <small>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['cal'] }}"/></svg>
                        Bergabung sejak
                    </small>
                    <strong>{{ $user->created_at->format('d M Y') }}</strong>
                </div>
            @endif

            <div class="ac-meta">
                <small>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['face'] }}"/></svg>
                    Face Recognition
                </small>
                <strong><i class="{{ $faceEnrolled ? '' : 'off' }}"></i>{{ $faceEnrolled ? 'Aktif' : 'Belum terdaftar' }}</strong>
            </div>
        </div>
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    @foreach (['profile-status', 'password-status', 'bank-account-status', 'face-status'] as $flash)
        @if (session($flash))
            <div class="ac-alert ac-alert-ok" role="status">
                <span class="ac-alert-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['check'] }}"/></svg></span>
                <div>{{ session($flash) }}</div>
                <button type="button" class="ac-alert-x" onclick="this.parentElement.remove()" aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['x'] }}"/></svg></button>
            </div>
        @endif
    @endforeach

    @if ($errors->any())
        <div class="ac-alert ac-alert-err" role="alert">
            <span class="ac-alert-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 7v6m0 4h.01"/></svg></span>
            <div>
                <strong>Ada data yang belum sesuai. Silakan periksa kembali isian formulir.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="ac-alert-x" onclick="this.parentElement.remove()" aria-label="Tutup"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['x'] }}"/></svg></button>
        </div>
    @endif

    <div class="ac-cols">

        {{-- ================= INFORMASI PROFIL ================= --}}
        <section class="ac-card ac-c-profile">
            <div class="ac-card-head">
                <span class="ac-card-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['user'] }}"/></svg></span>
                <div>
                    <h3>Informasi Profil</h3>
                    <p>Perbarui nama dan alamat email akun administrator.</p>
                </div>
            </div>

            <div class="ac-card-body">
                <form method="POST" action="{{ route('admin.account.profile.update') }}" class="ac-form">
                    @csrf
                    @method('PATCH')

                    <div class="ac-field">
                        <label for="name">Nama Lengkap</label>
                        <div class="ac-wrap">
                            <svg class="ac-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['user'] }}"/></svg>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" placeholder="Masukkan nama lengkap" required maxlength="255" class="ac-input @error('name') invalid @enderror">
                        </div>
                        @error('name') <span class="ac-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="ac-field">
                        <label for="email">Alamat Email</label>
                        <div class="ac-wrap">
                            <svg class="ac-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['mail'] }}"/></svg>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Masukkan alamat email" required maxlength="255" class="ac-input @error('email') invalid @enderror">
                        </div>
                        @error('email') <span class="ac-error">{{ $message }}</span> @enderror
                        <p class="ac-hint">Jika alamat email diganti, kamu perlu melakukan verifikasi ulang.</p>
                    </div>

                    <button type="submit" class="ac-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['check'] }}"/></svg>
                        <span class="ac-btn-text">Simpan Perubahan</span>
                    </button>
                </form>
            </div>
        </section>

        {{-- ================= KEAMANAN AKUN (PASSWORD) ================= --}}
        <section class="ac-card ac-c-password">
            <div class="ac-card-head">
                <span class="ac-card-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['lock'] }}"/></svg></span>
                <div>
                    <h3>Keamanan Akun</h3>
                    <p>Ganti password untuk menjaga keamanan akun Admin.</p>
                </div>
            </div>

            <div class="ac-card-body">
                <form method="POST" action="{{ route('admin.account.password.update') }}" class="ac-form">
                    @csrf
                    @method('PUT')

                    <div class="ac-field">
                        <label for="current_password">Password Saat Ini</label>
                        <div class="ac-wrap">
                            <svg class="ac-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['lock'] }}"/></svg>
                            <input type="password" id="current_password" name="current_password" placeholder="Masukkan password saat ini" autocomplete="current-password" required class="ac-input pw @error('current_password') invalid @enderror">
                            <button type="button" class="ac-eye" data-toggle="current_password" aria-label="Tampilkan password">
                                <svg class="eye-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $eyeOn }}"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <svg class="eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="{{ $eyeOff }}"/></svg>
                            </button>
                        </div>
                        @error('current_password') <span class="ac-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="ac-field">
                        <label for="password">Password Baru</label>
                        <div class="ac-wrap">
                            <svg class="ac-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['lock'] }}"/></svg>
                            <input type="password" id="password" name="password" placeholder="Masukkan password baru" autocomplete="new-password" required class="ac-input pw @error('password') invalid @enderror">
                            <button type="button" class="ac-eye" data-toggle="password" aria-label="Tampilkan password">
                                <svg class="eye-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $eyeOn }}"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <svg class="eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="{{ $eyeOff }}"/></svg>
                            </button>
                        </div>
                        <div class="ac-meter" id="pwMeter" aria-hidden="true">
                            <span></span><span></span><span></span><span></span>
                            <em id="pwLabel"></em>
                        </div>
                        @error('password') <span class="ac-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="ac-field">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <div class="ac-wrap">
                            <svg class="ac-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['lock'] }}"/></svg>
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru" autocomplete="new-password" required class="ac-input pw">
                            <button type="button" class="ac-eye" data-toggle="password_confirmation" aria-label="Tampilkan password">
                                <svg class="eye-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $eyeOn }}"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <svg class="eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="{{ $eyeOff }}"/></svg>
                            </button>
                        </div>
                        <span class="ac-match" id="pwMatch"></span>
                    </div>

                    <button type="submit" class="ac-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['shield'] }}"/></svg>
                        <span class="ac-btn-text">Perbarui Password</span>
                    </button>
                </form>

                <div class="ac-tips">
                    <strong>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['shield'] }}"/></svg>
                        Tips keamanan
                    </strong>
                    <ul>
                        <li><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['check'] }}"/></svg></i>Gunakan password yang kuat dan jangan membagikannya kepada orang lain.</li>
                        <li><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['check'] }}"/></svg></i>Kombinasikan huruf besar, huruf kecil, angka, dan simbol.</li>
                        <li><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['check'] }}"/></svg></i>Jangan memakai password yang sama dengan akun lain.</li>
                    </ul>
                </div>
            </div>
        </section>

        {{-- ================= FACE RECOGNITION ================= --}}
        <section class="ac-card ac-c-face">
            <div class="ac-card-head">
                <span class="ac-card-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['face'] }}"/></svg></span>
                <div>
                    <h3>Keamanan Face Recognition</h3>
                    <p>Kelola data biometrik wajah untuk login administrator.</p>
                </div>
            </div>

            <div class="ac-card-body">

                <div class="ac-face-status">
                    <div>
                        <small>Status data wajah</small>
                        <strong>
                            @if($faceEnrolled)
                                {{ $faceEnrolledAt ? 'Didaftarkan ' . $faceEnrolledAt : 'Sudah terdaftar' }}
                            @else
                                Belum ada data wajah
                            @endif
                        </strong>
                    </div>

                    <span class="ac-badge {{ $faceEnrolled ? 'ac-badge-ok' : 'ac-badge-no' }}">
                        {{ $faceEnrolled ? 'Terdaftar' : 'Belum terdaftar' }}
                    </span>
                </div>

                <ol class="ac-steps">
                    <li><b>Data wajah lama dihapus</b> dari akun admin yang sedang login.</li>
                    <li><b>Kamu diarahkan ke halaman pendaftaran</b>, lalu mengikuti instruksi gerakan di kamera.</li>
                    <li><b>Wajah baru tersimpan</b> dan dipakai untuk verifikasi login berikutnya.</li>
                </ol>

                <form
                    method="POST"
                    action="{{ route('admin.account.face.reset') }}"
                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus data wajah lama dan melakukan pendaftaran ulang?');"
                >
                    @csrf

                    <button type="submit" class="ac-btn ac-btn-ghost">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['refresh'] }}"/></svg>
                        <span class="ac-btn-text">Reset &amp; Daftar Ulang Wajah</span>
                    </button>
                </form>

                <div class="ac-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['info'] }}"/></svg>
                    <div>
                        <strong>Perhatian</strong>
                        Reset hanya menghapus data wajah admin yang sedang login. Data akun, password, email, dan rekening tidak ikut terhapus.
                    </div>
                </div>

            </div>
        </section>

        {{-- ================= REKENING MARKETPLACE ================= --}}
        <div class="ac-full">
            @include('admin.account.partials.rekening-marketplace')
        </div>

    </div>
</div>

<script>
(function () {
    /* Tampilkan / sembunyikan password */
    document.querySelectorAll('[data-toggle]').forEach(function (btn) {
        var input = document.getElementById(btn.getAttribute('data-toggle'));
        if (!input) return;
        btn.addEventListener('click', function () {
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.querySelector('.eye-on').style.display  = show ? 'none' : '';
            btn.querySelector('.eye-off').style.display = show ? '' : 'none';
            btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });

    /* Indikator kekuatan password (hanya petunjuk) */
    var pw        = document.getElementById('password');
    var confirmPw = document.getElementById('password_confirmation');
    var meter     = document.getElementById('pwMeter');
    var label     = document.getElementById('pwLabel');
    var match     = document.getElementById('pwMatch');
    var names     = ['', 'Lemah', 'Cukup', 'Baik', 'Kuat'];

    function score(v) {
        var s = 0;
        if (v.length >= 8) s++;
        if (/[a-z]/.test(v) && /[A-Z]/.test(v)) s++;
        if (/\d/.test(v)) s++;
        if (/[^A-Za-z0-9]/.test(v) || v.length >= 12) s++;
        return v.length ? Math.max(1, s) : 0;
    }
    function updateMeter() {
        var s = score(pw.value);
        meter.setAttribute('data-s', s);
        label.textContent = names[s];
    }
    function updateMatch() {
        if (!confirmPw.value) { match.textContent = ''; match.className = 'ac-match'; return; }
        var ok = confirmPw.value === pw.value;
        match.textContent = ok ? 'Password cocok' : 'Password belum sama';
        match.className = 'ac-match ' + (ok ? 'ok' : 'no');
    }
    pw.addEventListener('input', function () { updateMeter(); updateMatch(); });
    confirmPw.addEventListener('input', updateMatch);
    updateMeter();

    /* Status tombol saat dikirim */
    document.querySelectorAll('.ac-form').forEach(function (form) {
        form.addEventListener('submit', function () {
            var btn = form.querySelector('.ac-btn');
            btn.classList.add('loading');
            btn.querySelector('.ac-btn-text').textContent = 'Menyimpan...';
        });
    });
})();
</script>

@endsection