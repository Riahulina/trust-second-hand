
@extends('layouts.buyer')

@section('title', 'Profil Saya')

@section('buyer-content')

<style>
.bp-page {
    max-width: 1050px;
    margin: 0 auto;
    padding: 32px 22px 55px;
    color: #3f2630;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

.bp-heading { margin-bottom: 24px; }
.bp-heading h1 { font-size: 25px; font-weight: 800; color: #9f334d; }
.bp-heading p { margin-top: 6px; color: #98717b; font-size: 13px; }

.bp-card {
    padding: 25px;
    margin-bottom: 20px;
    border: 1px solid #f5d3da;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 5px 20px rgba(190,70,90,.045);
}

.bp-card h2 {
    margin: 0;
    color: #9f334d;
    font-size: 16px;
    font-weight: 800;
}

.bp-card-desc {
    margin: 6px 0 22px;
    color: #98717b;
    font-size: 12px;
}

.bp-avatar-wrap {
    display: flex;
    align-items: center;
    gap: 17px;
    margin-bottom: 25px;
}

.bp-avatar {
    width: 76px;
    height: 76px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #ffe4e9;
}

.bp-avatar-fallback {
    display: grid;
    place-items: center;
    background: linear-gradient(135deg,#fda4af,#e85d78);
    color: white;
    font-size: 27px;
    font-weight: 800;
}

.bp-avatar-info strong { display:block; font-size:13px; }
.bp-avatar-info small { display:block; margin-top:5px; color:#98717b; font-size:11px; }

.bp-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 18px;
}

.bp-field { margin-bottom: 18px; }
.bp-field label {
    display: block;
    margin-bottom: 7px;
    color: #69404a;
    font-size: 12px;
    font-weight: 700;
}

.bp-field input {
    width: 100%;
    height: 43px;
    padding: 0 13px;
    border: 1px solid #f1cbd3;
    border-radius: 9px;
    outline: none;
    background: #fffdfd;
    color: #4b2833;
    font: inherit;
    font-size: 12px;
}

.bp-field input:focus {
    border-color: #e85d78;
    box-shadow: 0 0 0 3px #fff1f2;
}

.bp-error { margin-top:5px; color:#dc2626; font-size:11px; }

.bp-button {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    padding: 11px 22px;
    border: 0;
    border-radius: 9px;
    background: linear-gradient(135deg,#fb9aaa,#e85d78);
    color: white;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
}

.bp-button:hover { background: linear-gradient(135deg,#f47f94,#d94364); }

.bp-alert {
    padding: 12px 15px;
    margin-bottom: 18px;
    border: 1px solid #bbebcb;
    border-radius: 9px;
    background: #f0fdf4;
    color: #166534;
    font-size: 12px;
}

.bp-back {
    display: inline-block;
    margin-bottom: 18px;
    color: #be405b;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}

@media(max-width:650px) {
    .bp-grid { grid-template-columns: 1fr; gap: 0; }
    .bp-card { padding: 19px; }
    .bp-heading h1 { font-size: 21px; }
}
</style>

<div class="bp-page">

    <a href="{{ route('buyer.home') }}" class="bp-back">
        ← Kembali ke Beranda
    </a>

    <div class="bp-heading">
        <h1>Profil Saya</h1>
        <p>Kelola informasi akun dan keamanan akun TRUSTMARKET kamu.</p>
    </div>

    @if(session('success'))
        <div class="bp-alert">{{ session('success') }}</div>
    @endif

    {{-- INFORMASI PROFIL --}}
    <div class="bp-card">
        <h2>Informasi Pribadi</h2>
        <p class="bp-card-desc">
            Pastikan informasi akun kamu selalu benar dan terbaru.
        </p>

        <form method="POST"
              action="{{ route('buyer.profile.update') }}"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="bp-avatar-wrap">
                @if($user->avatar)
                    <img
                        src="{{ asset('storage/' . $user->avatar) }}"
                        alt="Foto profil"
                        class="bp-avatar"
                    >
                @else
                    <div class="bp-avatar bp-avatar-fallback">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif

                <div class="bp-avatar-info">
                    <strong>Foto Profil</strong>
                    <small>JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                    <input
                        type="file"
                        name="avatar"
                        accept=".jpg,.jpeg,.png,.webp"
                        style="margin-top:9px;font-size:11px;max-width:230px"
                    >
                    @error('avatar')
                        <div class="bp-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="bp-grid">
                <div class="bp-field">
                    <label for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                    >
                    @error('name')
                        <div class="bp-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="bp-field">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                    >
                    @error('email')
                        <div class="bp-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="bp-field">
                    <label for="phone">Nomor Telepon</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $user->phone) }}"
                        placeholder="Masukkan nomor telepon"
                    >
                    @error('phone')
                        <div class="bp-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <button type="submit" class="bp-button">
                Simpan Perubahan
            </button>
        </form>
    </div>

    {{-- KEAMANAN AKUN --}}
    <div class="bp-card">
        <h2>Keamanan Akun</h2>
        <p class="bp-card-desc">
            Ganti kata sandi secara berkala untuk menjaga keamanan akun.
        </p>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')

            <div class="bp-field">
                <label for="current_password">Kata Sandi Saat Ini</label>
                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    autocomplete="current-password"
                    required
                >
                @foreach($errors->updatePassword->get('current_password') as $message)
                    <div class="bp-error">{{ $message }}</div>
                @endforeach
            </div>

            <div class="bp-grid">
                <div class="bp-field">
                    <label for="password">Kata Sandi Baru</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="new-password"
                        required
                    >
                    @foreach($errors->updatePassword->get('password') as $message)
                        <div class="bp-error">{{ $message }}</div>
                    @endforeach
                </div>

                <div class="bp-field">
                    <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        autocomplete="new-password"
                        required
                    >
                </div>
            </div>

            <button type="submit" class="bp-button">
                Perbarui Kata Sandi
            </button>
        </form>
    </div>

</div>

@endsection