@extends('layouts.base')

@section('title', 'Daftar Penjual')

@section('body')
<div class="au">

    {{-- ================= KIRI: FORM ================= --}}
    <div class="au-left">
        <div class="au-container">

            <a href="{{ route('landing') }}" class="au-brand au-in" style="--d:.05s">
                <span class="au-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                </span>
                <span class="au-name">Trust<b>Market</b></span>
            </a>

            <div class="au-card au-in" style="--d:.15s">

                <a href="{{ route('register') }}" class="au-back">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                    Kembali memilih akun
                </a>

                <div class="au-heading">
                    <span class="au-kicker">Akun penjual</span>
                    <h1>Buat Akun Penjual</h1>
                    <p>Daftarkan akun dan informasi toko untuk mulai berjualan di TRUSTMARKET.</p>
                </div>

                <form method="POST" action="{{ route('register.seller.store') }}" class="au-form" id="regForm">
                    @csrf

                    <div class="au-section"><span>1</span> Informasi Pemilik Akun</div>

                    <div class="au-group">
                        <label for="name">Nama Lengkap</label>
                        <div class="au-field">
                            <svg class="au-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Nama pemilik akun" autocomplete="name" required autofocus class="@error('name') au-invalid @enderror">
                        </div>
                        @error('name') <span class="au-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="au-group">
                        <label for="email">Alamat Email</label>
                        <div class="au-field">
                            <svg class="au-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required class="@error('email') au-invalid @enderror">
                        </div>
                        @error('email') <span class="au-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="au-group">
                        <label for="password">Password</label>
                        <div class="au-field">
                            <svg class="au-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                            <input id="password" type="password" name="password" placeholder="Buat password" autocomplete="new-password" required class="au-pw @error('password') au-invalid @enderror">
                            <button type="button" class="au-eye" data-toggle="password" aria-label="Tampilkan password">
                                <svg class="eye-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <svg class="eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                            </button>
                        </div>
                        <div class="au-meter" id="pwMeter" aria-hidden="true">
                            <span></span><span></span><span></span><span></span>
                            <em id="pwLabel"></em>
                        </div>
                        @error('password') <span class="au-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="au-group">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <div class="au-field">
                            <svg class="au-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                            <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password" autocomplete="new-password" required class="au-pw">
                            <button type="button" class="au-eye" data-toggle="password_confirmation" aria-label="Tampilkan password">
                                <svg class="eye-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <svg class="eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                            </button>
                        </div>
                        <span class="au-match" id="pwMatch"></span>
                    </div>

                    <div class="au-section au-section-2"><span>2</span> Informasi Toko</div>

                    <div class="au-group">
                        <label for="store_name">Nama Toko</label>
                        <div class="au-field">
                            <svg class="au-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z"/></svg>
                            <input id="store_name" type="text" name="store_name" value="{{ old('store_name') }}" placeholder="Contoh: Toko Barang Second" required class="@error('store_name') au-invalid @enderror">
                        </div>
                        @error('store_name') <span class="au-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="au-group">
                        <label for="store_description">Deskripsi Toko <em class="au-opt">(Opsional)</em></label>
                        <textarea id="store_description" name="store_description" rows="3" placeholder="Ceritakan secara singkat tentang toko kamu" class="au-textarea @error('store_description') au-invalid @enderror">{{ old('store_description') }}</textarea>
                        @error('store_description') <span class="au-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="au-row">
                        <div class="au-group">
                            <label for="store_phone">Telepon Toko <em class="au-opt">(Opsional)</em></label>
                            <div class="au-field">
                                <svg class="au-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                                <input id="store_phone" type="text" name="store_phone" value="{{ old('store_phone') }}" placeholder="081234567890" class="@error('store_phone') au-invalid @enderror">
                            </div>
                            @error('store_phone') <span class="au-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="au-group">
                            <label for="province">Provinsi</label>
                            <div class="au-field">
                                <select id="province" name="province" required class="@error('province') au-invalid @enderror" style="width:100%;padding:12px 14px;border:0;background:transparent;">
                                    <option value="">Pilih provinsi</option>
                                    @foreach (array_keys(config('provinces')) as $prov)
                                        <option value="{{ $prov }}" @selected(old('province') === $prov)>{{ $prov }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('province') <span class="au-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="au-group">
                            <label for="city">Kota Asal Pengiriman</label>
                            <div class="au-field">
                                <svg class="au-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                <input id="city" type="text" name="city" required value="{{ old('city') }}" placeholder="Contoh: Medan" class="@error('city') au-invalid @enderror">
                            </div>
                            @error('city') <span class="au-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="au-note">
                        <span class="au-note-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                        </span>
                        <div>
                            <strong>Informasi Verifikasi Penjual</strong>
                            <p>Setelah akun dibuat, kamu dapat melanjutkan pengajuan verifikasi identitas. Toko belum dapat diaktifkan sebelum proses verifikasi disetujui oleh Admin.</p>
                        </div>
                    </div>

                    <button type="submit" class="au-submit" id="regBtn">
                        <span class="au-submit-text">Buat Akun Penjual</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-6-6l6 6-6 6"/></svg>
                    </button>
                </form>

                <div class="au-switch">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}">Masuk di sini</a>
                </div>
            </div>

            <p class="au-footer au-in" style="--d:.3s">
                &copy; {{ date('Y') }} TRUSTMARKET. Marketplace Barang Bekas.
            </p>
        </div>
    </div>

    {{-- ================= KANAN: DEKORASI ================= --}}
    <aside class="au-side">
        <div class="au-side-in">
            <span class="au-pill au-in" style="--d:.2s">
                <i></i> Mulai berjualan
            </span>

            <h2 class="au-in" style="--d:.3s">Buka tokomu dan jangkau pembeli barang bekas.</h2>

            <p class="au-in" style="--d:.4s">
                Daftarkan akun penjual, lengkapi informasi tokomu, lalu kelola produk,
                pesanan, dan pencairan dana dari satu tempat.
            </p>

            <ul class="au-points">
                <li class="au-in" style="--d:.5s"><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 12.75l6 6 9-13.5"/></svg></i>Mendaftar tanpa biaya</li>
                <li class="au-in" style="--d:.58s"><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 12.75l6 6 9-13.5"/></svg></i>Identitas toko diverifikasi oleh Admin</li>
                <li class="au-in" style="--d:.66s"><i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 12.75l6 6 9-13.5"/></svg></i>Kelola produk dan pesanan dari Seller Center</li>
            </ul>

            <div class="au-cards au-in" style="--d:.75s" aria-hidden="true">
                <div class="au-mini" style="--bob:5s">
                    <span class="au-mini-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/></svg>
                    </span>
                    <div><strong>Tambah Produk</strong><small>Foto, kondisi, harga</small><em>Mudah diatur</em></div>
                </div>
                <div class="au-mini au-mini-b" style="--bob:6s">
                    <span class="au-mini-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/></svg>
                    </span>
                    <div><strong>Pesanan Masuk</strong><small>Proses dan kirim</small><em>Terpantau</em></div>
                </div>
            </div>
        </div>
    </aside>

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
        if (!confirmPw.value) { match.textContent = ''; match.className = 'au-match'; return; }
        var ok = confirmPw.value === pw.value;
        match.textContent = ok ? 'Password cocok' : 'Password belum sama';
        match.className = 'au-match ' + (ok ? 'ok' : 'no');
    }
    pw.addEventListener('input', function () { updateMeter(); updateMatch(); });
    confirmPw.addEventListener('input', updateMatch);
    updateMeter();

    /* Status tombol saat dikirim */
    var form = document.getElementById('regForm');
    var submit = document.getElementById('regBtn');
    form.addEventListener('submit', function () {
        submit.classList.add('loading');
        submit.querySelector('.au-submit-text').textContent = 'Memproses...';
    });
})();
</script>
@endsection

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
.au {
    --red: #D9484E; --red-d: #C93A40; --red-soft: #FFF1F1; --red-line: #F8D4D5;
    --ink: #1F2530; --mut: #6B7280; --line: #E8E9ED; --lav: #F0ECFB;
    display: grid; grid-template-columns: 1fr 1fr; min-height: 100vh;
    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
    color: var(--ink); background: #FFFAFA; -webkit-font-smoothing: antialiased;
}
.au, .au *, .au *::before, .au *::after { box-sizing: border-box; }
.au a { text-decoration: none; }
.au h1, .au h2, .au p, .au ul { margin: 0; }
.au svg { display: block; }

@@keyframes auUp { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: none; } }
.au-in { opacity: 0; animation: auUp .7s cubic-bezier(.2,.7,.2,1) forwards; animation-delay: var(--d, 0s); }

/* ---------- KIRI ---------- */
.au-left { display: flex; align-items: flex-start; justify-content: center; padding: 36px 24px 40px; }
.au-container { width: 100%; max-width: 520px; }

.au-brand { display: inline-flex; align-items: center; gap: 10px; margin-bottom: 26px; color: var(--ink); }
.au-mark { width: 40px; height: 40px; display: grid; place-items: center; border-radius: 12px; color: #fff; background: var(--red); }
.au-mark svg { width: 21px; height: 21px; }
.au-name { font-family: 'Lora', Georgia, serif; font-size: 1.45rem; font-weight: 700; letter-spacing: -0.01em; }
.au-name b { color: var(--red); font-weight: 700; }

.au-card { padding: 30px 34px 32px; border: 1px solid #F3E6E7; border-radius: 22px; background: #fff; box-shadow: 0 24px 48px -32px rgba(217,72,78,.35); }

.au-back { display: inline-flex; align-items: center; gap: 7px; font-size: .78rem; font-weight: 600; color: var(--mut); transition: color .15s; }
.au-back svg { width: 15px; height: 15px; transition: transform .15s; }
.au-back:hover { color: var(--red); }
.au-back:hover svg { transform: translateX(-3px); }

.au-heading { margin-top: 18px; }
.au-kicker { display: inline-block; font-size: .72rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; color: var(--red); }
.au-heading h1 { margin-top: 10px; font-family: 'Lora', Georgia, serif; font-size: 1.75rem; font-weight: 700; line-height: 1.25; letter-spacing: -0.01em; }
.au-heading p { margin-top: 10px; font-size: .86rem; line-height: 1.75; color: var(--mut); }

.au-form { margin-top: 20px; }
.au-section { display: flex; align-items: center; gap: 10px; margin: 8px 0 18px; padding-bottom: 12px; border-bottom: 1px solid #F1F2F5; font-size: .86rem; font-weight: 800; color: var(--ink); }
.au-section span { width: 24px; height: 24px; display: grid; place-items: center; border-radius: 50%; font-size: .74rem; font-weight: 800; color: #fff; background: var(--red); }
.au-section-2 { margin-top: 28px; }

.au-group { margin-bottom: 18px; }
.au-group label { display: block; margin-bottom: 8px; font-size: .8rem; font-weight: 700; color: #374151; }
.au-opt { font-style: normal; font-weight: 500; color: #9CA3AF; }
.au-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

.au-field { position: relative; }
.au-ico { position: absolute; left: 15px; top: 50%; width: 19px; height: 19px; margin-top: -9.5px; color: #9CA3AF; pointer-events: none; transition: color .15s; }
.au-field input { width: 100%; height: 52px; padding: 0 16px 0 46px; border: 1.5px solid var(--line); border-radius: 12px; outline: 0; font: inherit; font-size: .92rem; color: var(--ink); background: #FCFCFD; transition: border-color .15s, box-shadow .15s, background .15s; }
.au-textarea { width: 100%; min-height: 96px; padding: 14px 16px; border: 1.5px solid var(--line); border-radius: 12px; outline: 0; resize: vertical; font: inherit; font-size: .92rem; line-height: 1.6; color: var(--ink); background: #FCFCFD; transition: border-color .15s, box-shadow .15s, background .15s; }
.au-field input::placeholder, .au-textarea::placeholder { color: #B0B4BD; }
.au-field input:focus, .au-textarea:focus { border-color: var(--red); background: #fff; box-shadow: 0 0 0 4px var(--red-soft); }
.au-field:focus-within .au-ico { color: var(--red); }
.au-field input.au-invalid, .au-textarea.au-invalid { border-color: #E5484D; background: #FFF8F8; }
.au-field input.au-pw { padding-right: 50px; }
.au-eye { position: absolute; right: 8px; top: 50%; width: 38px; height: 38px; margin-top: -19px; display: grid; place-items: center; border: 0; border-radius: 9px; cursor: pointer; color: #9CA3AF; background: transparent; transition: all .15s; }
.au-eye:hover { color: var(--red); background: var(--red-soft); }
.au-eye svg { width: 20px; height: 20px; }
.au-error { display: block; margin-top: 7px; font-size: .78rem; font-weight: 500; color: #D43F44; }

.au-meter { display: flex; align-items: center; gap: 5px; margin-top: 10px; }
.au-meter span { flex: 1; height: 4px; border-radius: 4px; background: #ECEDF1; transition: background .2s; }
.au-meter em { min-width: 44px; margin-left: 6px; font-style: normal; font-size: .72rem; font-weight: 700; text-align: right; color: var(--mut); }
.au-meter[data-s="1"] span:nth-child(-n+1) { background: #E5484D; }
.au-meter[data-s="2"] span:nth-child(-n+2) { background: #F59E0B; }
.au-meter[data-s="3"] span:nth-child(-n+3) { background: #84CC16; }
.au-meter[data-s="4"] span:nth-child(-n+4) { background: #16A34A; }
.au-meter[data-s="1"] em { color: #D43F44; } .au-meter[data-s="2"] em { color: #B45309; }
.au-meter[data-s="3"] em { color: #4D7C0F; } .au-meter[data-s="4"] em { color: #15803D; }

.au-match { display: block; margin-top: 7px; font-size: .76rem; font-weight: 600; }
.au-match.ok { color: #15803D; } .au-match.no { color: #D43F44; }

.au-note { display: flex; gap: 14px; margin: 6px 0 22px; padding: 16px; border-radius: 14px; background: #F6F2FD; border: 1px solid #E5DCF7; }
.au-note-ico { width: 38px; height: 38px; flex-shrink: 0; display: grid; place-items: center; border-radius: 11px; color: #7C5CE0; background: #fff; }
.au-note-ico svg { width: 20px; height: 20px; }
.au-note strong { display: block; font-size: .84rem; color: #3E2E78; }
.au-note p { margin-top: 5px; font-size: .78rem; line-height: 1.7; color: #5B5164; }

.au-submit { width: 100%; height: 54px; display: flex; align-items: center; justify-content: center; gap: 10px; border: 0; border-radius: 12px; cursor: pointer; font: inherit; font-size: .95rem; font-weight: 700; color: #fff; background: var(--red); transition: background .15s, transform .15s, box-shadow .15s; }
.au-submit:hover { background: var(--red-d); transform: translateY(-2px); box-shadow: 0 16px 26px -16px rgba(217,72,78,.95); }
.au-submit:focus-visible { outline: 3px solid var(--red-line); outline-offset: 2px; }
.au-submit svg { width: 19px; height: 19px; transition: transform .15s; }
.au-submit:hover svg { transform: translateX(4px); }
.au-submit.loading { pointer-events: none; opacity: .85; }
.au-submit.loading svg { display: none; }

.au-switch { margin-top: 22px; padding-top: 20px; border-top: 1px solid #F1F2F5; text-align: center; font-size: .85rem; color: var(--mut); }
.au-switch a { margin-left: 4px; font-weight: 700; color: var(--red); }
.au-switch a:hover { text-decoration: underline; }
.au-footer { margin-top: 22px; text-align: center; font-size: .74rem; color: #9CA3AF; }

/* ---------- KANAN (tetap terlihat saat scroll) ---------- */
.au-side { position: sticky; top: 0; align-self: start; height: 100vh; display: flex; align-items: center; padding: 64px; overflow: hidden; background: linear-gradient(135deg, #FFEFEE 0%, #FBE9F0 50%, #EFEAFB 100%); border-left: 1px solid #F3E4EA; }
.au-side-in { width: 100%; max-width: 500px; margin: 0 auto; }

.au-pill { display: inline-flex; align-items: center; gap: 9px; padding: 8px 16px; border-radius: 999px; font-size: .76rem; font-weight: 700; color: var(--red); background: #fff; border: 1px solid var(--red-line); }
.au-pill i { width: 8px; height: 8px; border-radius: 50%; background: var(--red); animation: auPulse 2s ease-in-out infinite; }
@@keyframes auPulse { 0%,100% { box-shadow: 0 0 0 0 rgba(217,72,78,.5); } 50% { box-shadow: 0 0 0 7px rgba(217,72,78,0); } }

.au-side h2 { margin-top: 22px; font-family: 'Lora', Georgia, serif; font-size: clamp(1.8rem, 3vw, 2.5rem); font-weight: 700; line-height: 1.25; letter-spacing: -0.02em; color: #2A1B2E; }
.au-side-in > p { margin-top: 16px; font-size: .94rem; line-height: 1.85; color: #5B5164; }

.au-points { margin-top: 28px !important; padding: 0; list-style: none; display: grid; gap: 14px; }
.au-points li { display: flex; align-items: center; gap: 12px; font-size: .92rem; font-weight: 600; color: #3B3344; }
.au-points i { width: 24px; height: 24px; flex-shrink: 0; display: grid; place-items: center; border-radius: 50%; color: #fff; background: #1F9D55; }
.au-points i svg { width: 12px; height: 12px; }

.au-cards { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; margin-top: 36px; }
.au-mini { display: flex; align-items: center; gap: 12px; padding: 14px; border-radius: 16px; background: #fff; border: 1px solid #F0E6EC; box-shadow: 0 20px 34px -26px rgba(80,40,90,.5); animation: auBob var(--bob, 5s) ease-in-out infinite; }
.au-mini-b { margin-top: 22px; animation-delay: -2s; }
@@keyframes auBob { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
.au-mini-ico { width: 44px; height: 44px; flex-shrink: 0; display: grid; place-items: center; border-radius: 12px; color: var(--red); background: var(--red-soft); }
.au-mini-ico svg { width: 22px; height: 22px; }
.au-mini strong { display: block; font-size: .82rem; }
.au-mini small { display: block; margin-top: 1px; font-size: .68rem; color: var(--mut); }
.au-mini em { display: block; margin-top: 3px; font-style: normal; font-size: .8rem; font-weight: 800; color: var(--red); }

/* ---------- RESPONSIF ---------- */
@@media (max-width: 960px) {
    .au { grid-template-columns: 1fr; }
    .au-side { display: none; }
    .au-left { padding: 28px 18px; background: linear-gradient(180deg, #FFF3F2 0%, #FFFAFA 40%); }
}
@@media (max-width: 520px) {
    .au-card { padding: 26px 20px; border-radius: 18px; }
    .au-heading h1 { font-size: 1.5rem; }
    .au-brand { margin-bottom: 22px; }
    .au-row { grid-template-columns: 1fr; gap: 0; }
}
@@media (prefers-reduced-motion: reduce) {
    .au-in { opacity: 1; animation: none; }
    .au-mini, .au-pill i { animation: none; }
}
</style>
@endpush