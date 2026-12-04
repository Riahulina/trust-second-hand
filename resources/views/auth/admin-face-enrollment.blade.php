@extends('layouts.base')

@section('title', 'Pendaftaran Wajah Admin')

@section('body')
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
    .fe-page {
        min-height: calc(100vh - 80px);
        padding: 48px 24px;
        background: #fff9fa;
        color: #3f2630;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .fe-container { max-width: 1120px; margin: 0 auto; }

    .fe-brand {
        display: inline-flex;
        margin-bottom: 32px;
        color: #3f2630;
        font-size: 20px;
        font-weight: 700;
        text-decoration: none;
    }

    .fe-brand b { color: #be405b; }

    .fe-heading { margin-bottom: 28px; }

    .fe-kicker {
        color: #be405b;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .fe-heading h1 {
        margin: 8px 0;
        font-size: clamp(25px, 4vw, 34px);
        font-weight: 700;
    }

    .fe-heading p {
        margin: 0;
        color: #856c75;
        font-size: 14px;
        line-height: 1.7;
    }

    .fe-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.4fr) minmax(280px, .8fr);
        gap: 28px;
        align-items: start;
    }

    .fe-card {
        background: #fff;
        border: 1px solid #f3dce1;
        border-radius: 18px;
        box-shadow: 0 8px 30px rgba(63, 38, 48, .045);
    }

    .fe-camera-card { padding: 16px; }

    .fe-stage {
        position: relative;
        width: 100%;
        aspect-ratio: 4 / 3;
        overflow: hidden;
        border-radius: 13px;
        background: #241b20;
    }

    .fe-stage video, .fe-stage canvas {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
    }

    .fe-stage video {
        object-fit: cover;
        transform: scaleX(-1);
    }

    .fe-stage canvas { pointer-events: none; }

    .fe-notice {
        position: absolute;
        inset: 0;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 25px;
        color: white;
        text-align: center;
        line-height: 1.6;
        background: rgba(36, 27, 32, .9);
    }

    .fe-stage.error .fe-notice { display: flex; }

    .fe-camera-label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 15px 2px 2px;
        color: #856c75;
        font-size: 12px;
    }

    .fe-live-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #16a672;
        box-shadow: 0 0 0 4px #dcfce7;
    }

    .fe-info-card { padding: 25px; }

    .fe-status {
        display: inline-flex;
        padding: 6px 11px;
        border-radius: 30px;
        background: #fff1f3;
        color: #be405b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .fe-status[data-state="granted"] { background: #dcfce7; color: #15803d; }
    .fe-status[data-state="denied"]  { background: #fef2f2; color: #dc2626; }
    .fe-status[data-state="analyzing"] { background: #fef3c7; color: #b45309; }

    .fe-title {
        margin: 17px 0 9px;
        font-size: 25px;
        line-height: 1.25;
        font-weight: 700;
    }

    .fe-message {
        margin: 0;
        color: #856c75;
        font-size: 13px;
        line-height: 1.7;
    }

    .fe-instruction {
        margin-top: 22px;
        padding: 15px;
        border-left: 4px solid #be405b;
        border-radius: 0 10px 10px 0;
        background: #fff1f3;
        color: #94364c;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.5;
    }

    .fe-instruction[hidden] { display: none; }

    .fe-bar {
        display: none;
        height: 8px;
        margin-top: 12px;
        overflow: hidden;
        border-radius: 8px;
        background: #f3dce1;
    }

    .fe-bar.show { display: block; }

    .fe-bar > span {
        display: block;
        width: 0;
        height: 100%;
        border-radius: 8px;
        background: #be405b;
        transition: width .15s;
    }

    .fe-steps {
        margin: 24px 0 0;
        padding: 0;
        list-style: none;
        border-top: 1px solid #f3dce1;
    }

    .fe-steps li {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid #f3dce1;
        color: #a18b92;
        font-size: 12px;
    }

    .fe-step-dot {
        display: grid;
        flex: none;
        width: 23px;
        height: 23px;
        place-items: center;
        border: 2px solid #e5cbd2;
        border-radius: 50%;
        font-size: 11px;
    }

    .fe-steps li.active { color: #3f2630; font-weight: 700; }

    .fe-steps li.active .fe-step-dot {
        border-color: #be405b;
        background: #fff1f3;
    }

    .fe-steps li.done { color: #15803d; }

    .fe-steps li.done .fe-step-dot {
        border-color: #16a672;
        background: #16a672;
        color: white;
    }

    .fe-relogin {
        display: none;
        margin-top: 18px;
        padding: 12px 16px;
        border: 1px solid #f3dce1;
        border-radius: 10px;
        color: #be405b;
        font-size: 13px;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
    }

    .fe-relogin.show { display: block; }

    .fe-meta {
        margin-top: 14px;
        color: #a18b92;
        font-size: 11px;
        text-align: center;
    }

    @media (max-width: 800px) {
        .fe-page { padding: 28px 16px; }
        .fe-layout { grid-template-columns: 1fr; gap: 18px; }
        .fe-info-card { padding: 21px; }
    }
</style>

<main class="fe-page">
    <div class="fe-container">

        <a href="{{ url('/') }}" class="fe-brand">
            <span>TRUST<b>MARKET</b></span>
        </a>

        <div class="fe-heading">
            <span class="fe-kicker">Keamanan akun administrator</span>
            <h1>Pendaftaran Wajah Admin</h1>
            <p>
                Ikuti instruksi di layar. Sistem memastikan Anda orang sungguhan sebelum menyimpan wajah untuk verifikasi login berikutnya.
            </p>
        </div>

        <div class="fe-layout">
            <section class="fe-card fe-camera-card">
                <div class="fe-stage" id="feStage">
                    <video id="feVideo" autoplay muted playsinline></video>
                    <canvas id="feOverlay"></canvas>
                    <div class="fe-notice" id="feNotice"></div>
                </div>

                <div class="fe-camera-label">
                    <span class="fe-live-dot"></span>
                    Kamera pendaftaran
                </div>
            </section>

            <section class="fe-card fe-info-card" aria-live="polite">
                <span class="fe-status" id="feStatus" data-state="idle">MENYIAPKAN</span>

                <h2 class="fe-title" id="feTitle">Menyalakan kamera</h2>

                <p class="fe-message" id="feMessage">
                    Izinkan akses kamera melalui browser untuk memulai pendaftaran.
                </p>

                <div class="fe-instruction" id="feInstruction" hidden></div>

                <div class="fe-bar" id="feBar"><span id="feBarFill"></span></div>

                <ol class="fe-steps" id="feSteps"></ol>

                {{-- Sesuaikan URL login admin jika berbeda --}}
                <a href="{{ url('/login') }}" class="fe-relogin" id="feRelogin">
                    Login ulang sebagai admin
                </a>

                <div class="fe-meta" id="feMeta">Waktu respons: -</div>
            </section>
        </div>
    </div>
</main>

<script>
(() => {
    const $ = id => document.getElementById(id);

    const stage = $('feStage');
    const video = $('feVideo');
    const overlay = $('feOverlay');
    const ctx = overlay.getContext('2d');

    const capture = document.createElement('canvas');
    const captureCtx = capture.getContext('2d');

    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const detectUrl = @json(route('admin.face.enrollment.detect'));

    const SEND_INTERVAL = 180;
    const SEND_WIDTH = 400;

    // Daftar langkah sebenarnya dikirim server; ini hanya tampilan awal
    const DEFAULT_STEPS = [
        'Posisikan wajah lurus ke kamera',
        'Selesaikan instruksi gerakan',
        'Pengambilan data wajah'
    ];

    const COLORS = {
        processing: '#F0A400',
        waiting: '#F0A400',
        granted: '#16A672',
        denied: '#E5484D'
    };

    let stream = null;
    let running = true;
    let busy = false;
    let firstRequest = true;
    let target = null;
    let shown = null;

    function stopCamera() {
        running = false;

        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }

        video.srcObject = null;
    }

    function setStatus(state) {
        const display = (state === 'processing' || state === 'waiting')
            ? 'analyzing'
            : (state || 'idle');

        $('feStatus').dataset.state = display;
        $('feStatus').textContent = display.toUpperCase();
    }

    function showError(message, title = 'Kamera tidak aktif') {
        stage.classList.add('error');
        $('feNotice').textContent = message;
        $('feTitle').textContent = title;
        $('feMessage').textContent = message;
        setStatus('denied');
    }

    function sessionExpired() {
        stopCamera();
        $('feRelogin').classList.add('show');
        showError(
            'Sesi pendaftaran wajah tidak ditemukan atau sudah habis. Silakan login ulang sebagai admin.',
            'Sesi pendaftaran berakhir'
        );
    }

    async function startCamera() {
        try {
            if (!navigator.mediaDevices?.getUserMedia) {
                throw new Error('Browser tidak mendukung akses kamera.');
            }

            stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    width: { ideal: 1280 },
                    height: { ideal: 720 },
                    facingMode: 'user'
                },
                audio: false
            });

            if (!running) {
                stream.getTracks().forEach(track => track.stop());
                return;
            }

            video.srcObject = stream;
            await video.play();

            stage.style.aspectRatio = `${video.videoWidth} / ${video.videoHeight}`;

            capture.width = SEND_WIDTH;
            capture.height = Math.round(
                SEND_WIDTH * video.videoHeight / video.videoWidth
            );

            resizeOverlay();

            if ('ResizeObserver' in window) {
                new ResizeObserver(resizeOverlay).observe(stage);
            } else {
                window.addEventListener('resize', resizeOverlay);
            }

            requestAnimationFrame(draw);
            tick();

        } catch (error) {
            showError(
                'Kamera tidak dapat dibuka. Izinkan akses kamera melalui browser, kemudian muat ulang halaman.'
            );
        }
    }

    function resizeOverlay() {
        const dpr = window.devicePixelRatio || 1;
        overlay.width = Math.round(stage.clientWidth * dpr);
        overlay.height = Math.round(stage.clientHeight * dpr);
    }

    async function tick() {
        if (!running || busy) return;

        const started = performance.now();
        busy = true;

        try {
            if (!video.videoWidth || !video.videoHeight) {
                throw new Error('Kamera belum siap.');
            }

            captureCtx.drawImage(video, 0, 0, capture.width, capture.height);

            const blob = await new Promise(resolve =>
                capture.toBlob(resolve, 'image/jpeg', 0.7)
            );

            if (!blob) {
                throw new Error('Gagal mengambil gambar kamera.');
            }

            // Permintaan pertama meminta server memulai sesi pendaftaran baru
            const url = firstRequest ? `${detectUrl}?restart=1` : detectUrl;
            firstRequest = false;

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/octet-stream',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                },
                body: blob
            });

            if ([401, 403, 419].includes(response.status)) {
                sessionExpired();
                return;
            }

            const raw = await response.text();

            let data;
            try {
                // Buang BOM (\uFEFF) bila ada di awal respons
                data = JSON.parse(raw.replace(/^\uFEFF+/, '').trim());
            } catch (e) {
                console.error('Respons bukan JSON:', raw);
                throw new Error('Respons server tidak valid. Periksa terminal Laravel.');
            }

            if (!response.ok) {
                throw new Error(
                    data.message || data.error || 'Pendaftaran tidak dapat diproses.'
                );
            }

            applyResult(data);

            $('feMeta').textContent =
                `Waktu respons: ${Math.round(performance.now() - started)} ms`;

            if (data.state === 'granted') {
                stopCamera();

                if (data.redirect) {
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 900);
                }

                return;
            }

        } catch (error) {
            $('feTitle').textContent = 'Pendaftaran terganggu';
            $('feMessage').textContent =
                error.message || 'Server tidak merespons.';

        } finally {
            busy = false;
        }

        if (running) {
            setTimeout(tick, Math.max(
                0,
                SEND_INTERVAL - (performance.now() - started)
            ));
        }
    }

    function applyResult(data) {
        stage.classList.remove('error');

        setStatus(data.state || 'processing');

        $('feTitle').textContent =
            data.state === 'granted'
                ? 'Wajah berhasil didaftarkan'
                : (data.state === 'denied'
                    ? 'Pendaftaran dibatalkan'
                    : 'Pendaftaran wajah admin');

        $('feMessage').textContent = data.message || '';

        const instruction = $('feInstruction');
        instruction.hidden = !data.instruction;
        instruction.textContent = data.instruction || '';

        renderSteps(
            Array.isArray(data.steps) && data.steps.length
                ? data.steps.map(step => step.label)
                : DEFAULT_STEPS,
            data.progress ?? 0
        );

        // Bar progres saat challenge (mis. seberapa lebar mulut terbuka)
        const bar = $('feBar');
        if (data.stage === 'challenge' && typeof data.challenge_progress === 'number') {
            bar.classList.add('show');
            $('feBarFill').style.width = `${Math.round(data.challenge_progress * 100)}%`;
        } else {
            bar.classList.remove('show');
        }

        if (data.face) {
            const f = data.face;
            const left = f.left / 1000;
            const right = f.right / 1000;
            const top = f.top / 1000;
            const bottom = f.bottom / 1000;

            target = {
                // video ditampilkan mirror, jadi sumbu X dibalik
                x: 1 - right,
                y: top,
                w: right - left,
                h: bottom - top,
                state: data.state === 'granted'
                    ? 'granted'
                    : (data.state === 'denied' ? 'denied' : 'processing'),
                label: data.state === 'granted' ? 'Tersimpan' : 'Wajah terdeteksi'
            };

            if (!shown) shown = { ...target };
        } else {
            target = null;
            shown = null;
        }
    }

    function renderSteps(labels, progress) {
        const list = $('feSteps');
        list.replaceChildren();

        labels.forEach((label, index) => {
            const li = document.createElement('li');

            if (index < progress) {
                li.className = 'done';
            } else if (index === progress && progress < labels.length) {
                li.className = 'active';
            }

            const dot = document.createElement('span');
            dot.className = 'fe-step-dot';
            dot.textContent = index < progress ? '✓' : index + 1;

            const text = document.createElement('span');
            text.textContent = label;

            li.append(dot, text);
            list.appendChild(li);
        });
    }

    function draw() {
        if (!running) return;

        const width = overlay.width;
        const height = overlay.height;

        ctx.clearRect(0, 0, width, height);

        if (shown && target) {
            for (const key of ['x', 'y', 'w', 'h']) {
                shown[key] += (target[key] - shown[key]) * 0.4;
            }

            shown.state = target.state;
            shown.label = target.label;

            drawFace(shown, width, height);
        }

        requestAnimationFrame(draw);
    }

    function drawFace(face, width, height) {
        const color = COLORS[face.state] || '#be405b';
        const pad = 0.012 * width;

        const x = face.x * width - pad;
        const y = face.y * height - pad;
        const w = face.w * width + pad * 2;
        const h = face.h * height + pad * 2;

        const len = Math.min(w, h) * 0.24;

        ctx.strokeStyle = color;
        ctx.lineWidth = Math.max(3, width * 0.005);
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        ctx.beginPath();

        ctx.moveTo(x, y + len);
        ctx.lineTo(x, y);
        ctx.lineTo(x + len, y);

        ctx.moveTo(x + w - len, y);
        ctx.lineTo(x + w, y);
        ctx.lineTo(x + w, y + len);

        ctx.moveTo(x + w, y + h - len);
        ctx.lineTo(x + w, y + h);
        ctx.lineTo(x + w - len, y + h);

        ctx.moveTo(x + len, y + h);
        ctx.lineTo(x, y + h);
        ctx.lineTo(x, y + h - len);

        ctx.stroke();

        const fontSize = Math.max(14, width * 0.022);
        ctx.font = `600 ${fontSize}px system-ui, sans-serif`;

        const textWidth = ctx.measureText(face.label).width;
        const pillHeight = fontSize * 1.9;
        const pillWidth = textWidth + fontSize * 1.6;

        let pillX = x + w / 2 - pillWidth / 2;
        let pillY = y + h + fontSize * 0.6;

        if (pillY + pillHeight > height) {
            pillY = y - pillHeight - fontSize * 0.6;
        }

        pillX = Math.max(4, Math.min(width - pillWidth - 4, pillX));

        ctx.fillStyle = color;
        ctx.beginPath();
        ctx.roundRect(pillX, pillY, pillWidth, pillHeight, pillHeight / 2);
        ctx.fill();

        ctx.fillStyle = '#fff';
        ctx.textBaseline = 'middle';
        ctx.fillText(
            face.label,
            pillX + fontSize * 0.8,
            pillY + pillHeight / 2 + 1
        );
    }

    window.addEventListener('pagehide', stopCamera);

    renderSteps(DEFAULT_STEPS, 0);
    startCamera();
})();
</script>
@endsection