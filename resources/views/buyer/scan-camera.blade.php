@extends('layouts.app')
@section('title', 'Scan QR Meja')
@section('shell-class', 'text-white')
@section('nav', 'full')

@section('content')
<div class="relative min-h-screen flex flex-col"
     style="background:linear-gradient(180deg,#2a2a2e,#161618 60%,#0e0e10);">
    <div class="relative z-10">
        <x-statusbar tone="light" />
        <div class="flex items-center justify-between px-5 pt-1 pb-3">
            <a href="{{ route('scan') }}" class="h-10 w-10 grid place-items-center rounded-full bg-white/10 active:scale-95 transition">
                <i class="mdi mdi-chevron-left text-2xl"></i>
            </a>
            <span class="font-bold">Scan QR Meja</span>
            <button type="button" id="torchBtn" class="h-10 w-10 grid place-items-center rounded-full bg-white/10 active:scale-95 transition">
                <i class="mdi mdi-flash text-xl"></i>
            </button>
        </div>
    </div>

    <div class="flex-1 flex flex-col items-center justify-center px-10">
        <div class="relative h-72 w-72">
            <div class="absolute inset-0 rounded-3xl bg-black/40 grid place-items-center overflow-hidden">
                <video id="cam" autoplay muted playsinline class="absolute inset-0 w-full h-full object-cover hidden"></video>
                <i id="camIcon" class="mdi mdi-qrcode-scan text-white/50" style="font-size:120px;"></i>
                <div id="scanline" class="absolute left-4 right-4 h-0.5 bg-brand shadow-[0_0_14px_4px_rgba(225,28,42,0.7)] hidden" style="top:18px;"></div>
            </div>
            @foreach (['top-0 left-0 border-t-4 border-l-4 rounded-tl-3xl','top-0 right-0 border-t-4 border-r-4 rounded-tr-3xl','bottom-0 left-0 border-b-4 border-l-4 rounded-bl-3xl','bottom-0 right-0 border-b-4 border-r-4 rounded-br-3xl'] as $c)
                <span class="absolute {{ $c }} h-10 w-10 border-white"></span>
            @endforeach
        </div>

        <p id="camHint" class="mt-8 text-white/80 text-[14px] text-center max-w-[17rem]">
            Ketuk tombol di bawah untuk menyalakan kamera, lalu izinkan akses saat diminta.
        </p>

        <button type="button" id="startBtn"
                class="mt-5 flex items-center gap-2 bg-white text-brand font-bold text-[15px] rounded-2xl px-6 py-3.5 shadow-[0_10px_30px_rgba(0,0,0,0.18)] active:scale-[0.97] transition">
            <i class="mdi mdi-camera text-xl"></i> Aktifkan Kamera
        </button>

        <div id="scanStatus" class="mt-4 hidden items-center gap-2 text-white/70 text-[13px]">
            <i class="mdi mdi-loading mdi-spin"></i> Memindai QR...
        </div>
    </div>

    <div class="px-6 pb-[calc(2rem+env(safe-area-inset-bottom))] text-center">
        <p class="text-white/70 text-[14px]">
            Scan gagal?
            <a href="{{ route('table.input') }}" class="font-bold text-white underline underline-offset-2">Input nomor meja manual</a>
        </p>
    </div>

    <form id="detectForm" action="{{ route('table.set') }}" method="POST" class="hidden">
        @csrf
        <input type="hidden" name="table_number" id="detTable" value="">
    </form>
    <canvas id="cvs" class="hidden"></canvas>
</div>

@push('head')
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>
@endpush

@push('scripts')
<script>
    const video    = document.getElementById('cam');
    const canvas   = document.getElementById('cvs');
    const ctx      = canvas.getContext('2d', { willReadFrequently: true });
    const camIcon  = document.getElementById('camIcon');
    const scanline = document.getElementById('scanline');
    const startBtn = document.getElementById('startBtn');
    const statusEl = document.getElementById('scanStatus');
    const hintEl   = document.getElementById('camHint');
    let stream = null, track = null, scanning = false, torchOn = false, lineAnim = null;

    function animateLine() {
        let dir = 1, top = 18;
        scanline.classList.remove('hidden');
        lineAnim = setInterval(() => {
            top += dir * 4;
            if (top > 250) dir = -1;
            if (top < 18) dir = 1;
            scanline.style.top = top + 'px';
        }, 24);
    }

    function parseTable(text) {
        if (!text) return null;
        text = String(text).trim();
        try {
            const u = new URL(text);
            const q = u.searchParams.get('meja') || u.searchParams.get('table');
            if (q && /\d/.test(q)) return q.match(/\d{1,3}/)[0];
            const mp = u.pathname.match(/\d{1,3}/);
            if (mp) return mp[0];
        } catch (e) { }
        const m = text.match(/\d{1,3}/);
        return m ? m[0] : null;
    }

    function finish(tableNo) {
        if (!scanning) return;
        scanning = false;
        if (lineAnim) clearInterval(lineAnim);
        if (stream) stream.getTracks().forEach(t => t.stop());
        document.getElementById('detTable').value = tableNo;
        Swal.fire({
            icon: 'success', title: 'QR terdeteksi', text: 'Meja ' + tableNo,
            timer: 1400, showConfirmButton: false, customClass: { popup: '!rounded-3xl' }
        }).then(() => document.getElementById('detectForm').submit());
    }

    function tick() {
        if (!scanning) return;
        if (video.readyState === video.HAVE_ENOUGH_DATA) {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            const img = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const code = (typeof jsQR !== 'undefined')
                ? jsQR(img.data, img.width, img.height, { inversionAttempts: 'dontInvert' })
                : null;
            if (code && code.data) {
                const t = parseTable(code.data);
                if (t) { finish(t); return; }
            }
        }
        requestAnimationFrame(tick);
    }

    function showError(title, text) {
        startBtn.classList.remove('hidden');
        startBtn.innerHTML = '<i class="mdi mdi-refresh text-xl"></i> Coba Lagi';
        statusEl.classList.add('hidden');
        Swal.fire({
            icon: 'warning', title: title, text: text,
            confirmButtonColor: '#E11C2A', confirmButtonText: 'Oke',
            customClass: { popup: '!rounded-3xl' }
        });
    }

    async function startCamera() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            showError('Kamera tidak didukung', 'Browser ini tidak mendukung akses kamera. Gunakan input nomor meja manual.');
            return;
        }
        startBtn.classList.add('hidden');
        hintEl.textContent = 'Mengaktifkan kamera...';
        try {
            stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: 'environment' } }, audio: false
            });
            video.srcObject = stream;
            track = stream.getVideoTracks()[0];
            await video.play();
            camIcon.classList.add('hidden');
            video.classList.remove('hidden');
            hintEl.textContent = 'Arahkan kamera ke QR yang ada di meja';
            statusEl.classList.remove('hidden');
            statusEl.classList.add('flex');
            scanning = true;
            animateLine();
            requestAnimationFrame(tick);
        } catch (e) {
            const n = e && e.name ? e.name : '';
            if (n === 'NotAllowedError' || n === 'SecurityError') {
                showError('Akses kamera ditolak', 'Izin kamera diblokir. Klik ikon gembok di address bar lalu izinkan kamera, atau pakai input nomor meja manual.');
            } else if (n === 'NotFoundError' || n === 'OverconstrainedError') {
                showError('Kamera tidak ditemukan', 'Tidak ada kamera pada perangkat ini. Silakan pakai input nomor meja manual.');
            } else if (n === 'NotReadableError') {
                showError('Kamera sedang dipakai', 'Kamera sedang digunakan aplikasi lain. Tutup aplikasi itu lalu coba lagi.');
            } else {
                showError('Tidak bisa membuka kamera', 'Pastikan situs dibuka lewat https dan izin kamera diberikan, atau pakai input nomor meja manual.');
            }
        }
    }

    startBtn.addEventListener('click', startCamera);

    document.getElementById('torchBtn').addEventListener('click', () => {
        if (track && track.getCapabilities && track.getCapabilities().torch) {
            torchOn = !torchOn;
            track.applyConstraints({ advanced: [{ torch: torchOn }] });
            SK.toast('info', torchOn ? 'Senter menyala' : 'Senter mati');
        } else {
            SK.toast('info', 'Senter tidak didukung perangkat ini');
        }
    });
</script>
@endpush
@endsection
