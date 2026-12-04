<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - TRUSTMARKET</title>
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
    <main class="w-full max-w-md rounded-3xl border border-[#fecdd3] bg-white p-7 shadow-xl sm:p-9">
        <div class="mb-6 text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#fff1f2] text-2xl">
                🔑
            </div>
            <h1 class="text-2xl font-extrabold">Verifikasi Dua Langkah</h1>
            <p class="mt-2 text-sm leading-6 text-gray-500">
                Masukkan kode enam digit dari Google Authenticator untuk melanjutkan login.
            </p>
        </div>

        <div class="mb-6 rounded-2xl border border-[#fecdd3] bg-[#fff9fa] p-4 text-center">
            <p class="text-xs text-gray-500">Administrator</p>
            <p class="mt-1 font-bold">{{ $admin->name }}</p>
        </div>

        <form method="POST" action="{{ route('admin.otp.verify') }}">
            @csrf

            <label for="code" class="mb-2 block text-sm font-bold">
                Kode OTP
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
                Verifikasi dan Masuk
            </button>
        </form>

        <p class="mt-5 text-center text-xs text-gray-400">
            Kode OTP berubah secara otomatis setiap 30 detik.
        </p>
    </main>
</body>
</html>