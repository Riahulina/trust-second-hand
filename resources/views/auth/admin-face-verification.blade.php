@extends('layouts.base')

@section('title', 'Verifikasi Wajah Admin')

@section('body')
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
    .fv-page {
        min-height: calc(100vh - 80px);
        padding: 48px 24px;
        background: #fff9fa;
        color: #3f2630;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .fv-container { max-width: 1120px; margin: 0 auto; }

    .fv-brand {
        display: inline-flex;
        margin-bottom: 32px;
        color: #3f2630;
        font-size: 20px;
        font-weight: 700;
        text-decoration: none;
    }

    .fv-brand b { color: #be405b; }

    .fv-heading { margin-bottom: 28px; }

    .fv-kicker {
        color: #be405b;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .fv-heading h1 {
        margin: 8px 0;
        font-size: clamp(25px, 4vw, 34px);
        font-weight: 700;
    }

    .fv-heading p {
        margin: 0;
        color: #856c75;
        font-size: 14px;
        line-height: 1.7;
    }

    .fv-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.4fr) minmax(280px, .8fr);
        gap: 28px;
        align-items: start;
    }

    .fv-camera-card, .fv-info-card {
        background: #fff;
        border: 1px solid #f3dce1;
        border-radius: 18px;
        box-shadow: 0 8px 30px rgba(63, 38, 48, .045);
    }

    .fv-camera-card { padding: 16px; }

    .fv-stage {
        position: relative;
        width: 100%;
        aspect-ratio: 4 / 3;
        overflow: hidden;
        border-radius: 13px;
        background: #241b20;
    }

    .fv-stage video, .fv-stage canvas {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
    }

    .fv-stage video {
        object-fit: cover;
        transform: scaleX(-1);
    }

    .fv-stage canvas { pointer-events: none; }

    .fv-camera-notice {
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

    .fv-stage.error .fv-camera-notice { display: flex; }

    .fv-camera-label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 15px 2px 2px;
        color: #856c75;
        font-size: 12px;
    }

    .fv-live-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #16a672;
        box-shadow: 0 0 0 4px #dcfce7;
    }

    .fv-info-card { padding: 25px; }

    .fv-status {
        display: inline-flex;
        padding: 6px 11px;
        border-radius: 30px;
        background: #fff1f3;
        color: #be405b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .fv-status[data-state="denied"] {
        background: #fef2f2;
        color: #dc2626;
    }

    .fv-status[data-state="granted"] {
        background: #dcfce7;
        color: #15803d;
    }

    .fv-status[data-state="analyzing"] {
        background: #fef3c7;
        color: #b45309;
    }

    .fv-title {
        margin: 17px 0 9px;
        font-size: 25px;
        line-height: 1.25;
        font-weight: 700;
    }

    .fv-message {
        margin: 0;
        color: #856c75;
        font-size: 13px;
        line-height: 1.7;
    }

    .fv-instruction {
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

    .fv-instruction[data-state="denied"] {
        border-left-color: #dc2626;
        background: #fef2f2;
        color: #b91c1c;
    }

    .fv-instruction[hidden] { display: none; }

    .fv-bar {
        display: none;
        height: 8px;
        margin-top: 12px;
        overflow: hidden;
        border-radius: 8px;
        background: #f3dce1;
    }

    .fv-bar.show { display: block; }

    .fv-bar > span {
        display: block;
        width: 0;
        height: 100%;
        border-radius: 8px;
        background: #be405b;
        transition: width .15s;
    }

    .fv-steps {
        margin: 24px 0 0;
        padding: 0;
        list-style: none;
        border-top: 1px solid #f3dce1;
    }

    .fv-steps li {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid #f3dce1;
        color: #a18b92;
        font-size: 12px;
    }

    .fv-step-dot {
        display: grid;
        flex: none;
        width: 23px;
        height: 23px;
        place-items: center;
        border: 2px solid #e5cbd2;
        border-radius: 50%;
        font-size: 11px;
    }

    .fv-steps li.active {
        color: #3f2630;
        font-weight: 700;
    }

    .fv-steps li.active .fv-step-dot {
        border-color: #be405b;
        background: #fff1f3;
    }

    .fv-steps li.done { color: #15803d; }

    .fv-steps li.done .fv-step-dot {
        border-color: #16a672;
        background: #16a672;
        color: white;
    }

    .fv-actions { margin-top: 23px; }

    .fv-cancel {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #f3dce1;
        border-radius: 10px;
        background: white;
        color: #856c75;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .fv-cancel:hover {
        border-color: #be405b;
        background: #fff1f3;
        color: #be405b;
    }

    .fv-meta {
        margin-top: 14px;
        color: #a18b92;
        font-size: 11px;
        text-align: center;
    }

    @media (max-width: 800px) {
        .fv-page { padding: 28px 16px; }
        .fv-layout { grid-template-columns: 1fr; gap: 18px; }
        .fv-info-card { padding: 21px; }
    }
</style>

<main class="fv-page">
    <div class="fv-container">

        <a href="{{ url('/') }}" class="fv-brand">
            <span>TRUST<b>MARKET</b></span>
        </a>

        <div class="fv-heading">
            <span class="fv-kicker">Keamanan akun administrator</span>
            <h1>Verifikasi Identitas Wajah</h1>
            <p>
                Selesaikan verifikasi wajah untuk melanjutkan masuk ke halaman administrator TRUSTMARKET.
                Pastikan seluruh wajah terlihat di tengah kamera.
            </p>
        </div>

        <div class="fv-layout">
            <section class="fv-camera-card">
                <div class="fv-stage" id="fvStage">
                    <video id="fvVideo" autoplay muted playsinline></video>
                    <canvas id="fvOverlay"></canvas>
                    <div class="fv-camera-notice" id="fvNotice"></div>
                </div>

                <div class="fv-camera-label">
                    <span class="fv-live-dot"></span>
                    Kamera verifikasi
                </div>
            </section>

            <section class="fv-info-card" aria-live="polite">
                <span class="fv-status" id="fvStatus" data-state="idle">
                    MENYIAPKAN
                </span>

                <h2 class="fv-title" id="fvTitle">Menyalakan kamera</h2>

                <p class="fv-message" id="fvMessage">
                    Izinkan akses kamera melalui browser untuk memulai verifikasi.
                </p>

                <div class="fv-instruction" id="fvInstruction" hidden></div>

                <div class="fv-bar" id="fvBar"><span id="fvBarFill"></span></div>

                <ol class="fv-steps" id="fvSteps"></ol>

                <div class="fv-actions">
                    <form method="POST" action="{{ route('admin.face.cancel') }}" id="fvCancelForm">
                        @csrf
                        <button type="submit" class="fv-cancel">
                            Batalkan Verifikasi
                        </button>
                    </form>
                </div>

                <div class="fv-meta" id="fvMeta">Waktu respons: -</div>
            </section>
        </div>
    </div>
</main>

<script>
(() => {
    const $ = id => document.getElementById(id);

    const stage = $('fvStage');
    const video = $('fvVideo');
    const overlay = $('fvOverlay');
    const ctx = overlay.getContext('2d');

    const capture = document.createElement('canvas');
    const captureCtx = capture.getContext('2d');

    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const detectUrl = @json(route('admin.face.detect'));

    const SEND_INTERVAL = 150;
    const SEND_WIDTH = 400;

    // Daftar langkah sebenarnya dikirim server; ini hanya tampilan awal
    const DEFAULT_STEPS = [
        'Posisikan satu wajah di depan kamera',
        'Wajah Admin dikenali',
        'Selesaikan instruksi'
    ];

    const COLORS = {
        processing: '#F0A400',
        waiting: '#F0A400',
        granted: '#16A672',
        denied: '#E5484D'
    };

    let stream = null;
    let running = true;
    let processing = false;
    let targets = [];
    let shown = [];

    function stopCamera() {
        running = false;

        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            stream = null;
        }

        video.srcObject = null;
    }

    function setStatus(state) {
        let displayState = state;

        if (state === 'processing' || state === 'waiting') {
            displayState = 'analyzing';
        }

        displayState = displayState || 'idle';

        $('fvStatus').dataset.state = displayState;
        $('fvStatus').textContent = displayState.toUpperCase();
    }

    function showError(message) {
        stage.classList.add('error');
        $('fvNotice').textContent = message;
        $('fvTitle').textContent = 'Kamera tidak aktif';
        $('fvMessage').textContent = message;
        setStatus('denied');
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

            stage.style.aspectRatio =
                `${video.videoWidth} / ${video.videoHeight}`;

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
        if (!running || processing) return;

        const started = performance.now();
        processing = true;

        try {
            if (!video.videoWidth || !video.videoHeight) {
                throw new Error('Kamera belum siap.');
            }

            captureCtx.drawImage(
                video,
                0,
                0,
                capture.width,
                capture.height
            );

            const blob = await new Promise(resolve =>
                capture.toBlob(resolve, 'image/jpeg', 0.65)
            );

            if (!blob) {
                throw new Error('Gagal mengambil gambar kamera.');
            }

            const response = await fetch(detectUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/octet-stream',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                },
                body: blob
            });

            const raw = await response.text();
            const data = JSON.parse(
                raw.replace(/^\uFEFF+/, '').trim()
            );

            if (!response.ok) {
                throw new Error(
                    data.error || data.message || 'Verifikasi tidak dapat diproses.'
                );
            }

            if (data.error) {
                throw new Error(data.error);
            }

            applyResult(data);

            $('fvMeta').textContent =
                `Waktu respons: ${Math.round(performance.now() - started)} ms`;

            if (data.redirect) {
                stopCamera();
                window.location.href = data.redirect;
                return;
            }

        } catch (error) {
            $('fvTitle').textContent = 'Verifikasi terganggu';
            $('fvMessage').textContent =
                error.message || 'Server tidak merespons.';

            if (
                error.message.includes('Sesi login') ||
                error.message.includes('login kembali')
            ) {
                stopCamera();
                return;
            }

        } finally {
            processing = false;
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

        $('fvTitle').textContent =
            data.state === 'granted'
                ? 'Verifikasi berhasil'
                : (data.state === 'denied'
                    ? 'Verifikasi ditolak'
                    : 'Verifikasi wajah admin');

        $('fvMessage').textContent = data.message || '';

        const instruction = $('fvInstruction');
        instruction.hidden = !data.instruction;
        instruction.textContent = data.instruction || '';
        instruction.dataset.state = data.state || '';

        renderSteps(
            Array.isArray(data.steps) && data.steps.length
                ? data.steps.map(step => step.label)
                : DEFAULT_STEPS,
            data.progress ?? 0
        );

        // Bar progres challenge (mis. seberapa lebar mulut terbuka)
        const bar = $('fvBar');

        if (
            data.stage === 'challenge' &&
            typeof data.challenge_progress === 'number'
        ) {
            bar.classList.add('show');
            $('fvBarFill').style.width =
                `${Math.round(data.challenge_progress * 100)}%`;
        } else {
            bar.classList.remove('show');
        }

        // Flask mengirim satu objek face dengan koordinat 0-1000.
        // Konversi koordinat tersebut ke ukuran canvas.
        if (data.face) {
            const face = data.face;

            const left = face.left / 1000;
            const right = face.right / 1000;
            const top = face.top / 1000;
            const bottom = face.bottom / 1000;

            let boxState = 'processing';
            let label = 'Mengenali wajah';

            if (data.state === 'granted') {
                boxState = 'granted';
                label = 'Terverifikasi';
            } else if (data.state === 'denied') {
                boxState = 'denied';
                label = 'Tidak dikenali';
            } else if (data.name && data.name !== 'unknown') {
                label = 'Admin dikenali';
            }

            targets = [{
                // video ditampilkan mirror, jadi sumbu X dibalik
                x: 1 - right,
                y: top,
                w: right - left,
                h: bottom - top,
                state: boxState,
                label
            }];
        } else {
            targets = [];
        }

        if (shown.length !== targets.length) {
            shown = targets.map(face => ({ ...face }));
        }
    }

    function renderSteps(labels, progress) {
        const steps = $('fvSteps');
        steps.replaceChildren();

        labels.forEach((label, index) => {
            const li = document.createElement('li');

            if (index < progress) {
                li.className = 'done';
            } else if (index === progress && progress < labels.length) {
                li.className = 'active';
            }

            const dot = document.createElement('span');
            dot.className = 'fv-step-dot';
            dot.textContent = index < progress ? '✓' : index + 1;

            const text = document.createElement('span');
            text.textContent = label;

            li.append(dot, text);
            steps.appendChild(li);
        });
    }

    function draw() {
        if (!running) return;

        const width = overlay.width;
        const height = overlay.height;

        ctx.clearRect(0, 0, width, height);

        shown.forEach((face, index) => {
            const target = targets[index];

            if (!target) return;

            for (const key of ['x', 'y', 'w', 'h']) {
                face[key] += (target[key] - face[key]) * 0.4;
            }

            face.state = target.state;
            face.label = target.label;

            drawFace(face, width, height);
        });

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

    $('fvCancelForm').addEventListener('submit', stopCamera);
    window.addEventListener('pagehide', stopCamera);

    renderSteps(DEFAULT_STEPS, 0);
    startCamera();
})();
</script>
@endsection