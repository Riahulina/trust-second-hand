<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktivasi Google Authenticator - TRUSTMARKET</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #fff1f2, #fff9fa, #ffe4e6);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4 py-10 text-[#3f2630]">
    <main class="w-full max-w-lg rounded-3xl border border-[#fecdd3] bg-white p-7 shadow-xl sm:p-9">
        <div class="mb-6 text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#fff1f2] text-2xl">
                🔐
            </div>
            <h1 class="text-2xl font-extrabold">Aktivasi Google Authenticator</h1>
            <p class="mt-2 text-sm leading-6 text-gray-500">
                Amankan akun administrator dengan verifikasi dua langkah.
            </p>
        </div>

        <div class="rounded-2xl border border-[#fecdd3] bg-[#fff9fa] p-4 text-sm leading-6">
            <p class="font-bold text-[#be405b]">Halo, {{ $admin->name }}!</p>
            <p class="mt-1 text-gray-600">
                Pindai QR Code berikut menggunakan aplikasi Google Authenticator di ponsel.
            </p>
        </div>

        <div class="my-6 flex justify-center rounded-2xl border border-gray-100 bg-white p-4">
            <img
                src="{{ $qrCode }}"
                alt="QR Code Google Authenticator"
                class="h-auto w-64 max-w-full"
            >
        </div>

        <ol class="mb-6 space-y-2 text-sm leading-6 text-gray-600">
            <li>1. Buka aplikasi Google Authenticator.</li>
            <li>2. Tekan tombol tambah akun (+).</li>
            <li>3. Pilih pindai kode QR.</li>
            <li>4. Masukkan kode enam digit yang muncul di aplikasi.</li>
        </ol>

        <form method="POST" action="{{ route('admin.otp.setup.confirm') }}">
            @csrf

            <label for="code" class="mb-2 block text-sm font-bold">
                Kode verifikasi
            </label>

            <input
                id="code"
                name="code"
                type="text"
                inputmode="numeric"
                autocomplete="one-time-code"
                maxlength="6"
                pattern="[0-9]{6}"
                placeholder="000000"
                required
                autofocus
                class="w-full rounded-xl border border-[#fecdd3] px-4 py-3 text-center text-2xl font-bold tracking-[0.5em] outline-none transition focus:border-[#be405b] focus:ring-2 focus:ring-[#be405b]/20"
            >

            @error('code')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror

            @if ($errors->has('email'))
                <p class="mt-2 text-sm text-red-600">{{ $errors->first('email') }}</p>
            @endif

            <button
                type="submit"
                class="mt-5 w-full rounded-xl bg-[#be405b] px-5 py-3 font-bold text-white transition hover:bg-[#a8324c]"
            >
                Aktifkan dan Lanjutkan
            </button>
        </form>

        <p class="mt-5 text-center text-xs text-gray-400">
            TRUSTMARKET · Keamanan akun administrator
        </p>
    </main>
</body>
</html>