<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold mb-1 text-ink">Pemindai Kamera QR Code Fisik</h2>
            <p class="text-ink-muted text-xs sm:text-sm mb-0">Arahkan kamera ke QR kardus lot/batch atau ketik kode barcode secara manual.</p>
        </div>
        <span class="badge-soft badge-soft-danger px-3 py-1.5 text-xs shrink-0">
            <i class="bi bi-camera-video"></i> Live Scanner
        </span>
    </div>

    <div class="mb-card p-6 mb-6">
        <!-- Manual input bar for handheld scanner or manual typing -->
        <div class="mb-input-group mb-4">
            <span class="mb-input-addon"><i class="bi bi-upc-scan"></i></span>
            <input type="text" id="manual-code-input" class="mb-input" placeholder="Tempel / ketik kode Batch atau SKU lalu tekan Enter..." autofocus>
            <button type="button" class="mb-btn mb-btn-primary px-4" onclick="submitManualCode()">
                <i class="bi bi-search mr-1"></i> Cari
            </button>
        </div>

        <!-- Video Camera Viewport -->
        <div class="relative bg-slate-900 rounded-xl overflow-hidden text-center" style="min-height: 280px; max-height: 400px;">
            <div id="qr-reader" class="w-full"></div>
            <div id="camera-placeholder" class="py-12 text-slate-400">
                <i class="bi bi-camera text-5xl block mb-2"></i>
                <p class="mb-3 text-sm">Kamera siap diaktifkan</p>
                <button type="button" id="btn-start-camera" class="mb-btn mb-btn-sm bg-white text-slate-900 hover:bg-slate-100 border-0 px-4 py-2 font-semibold" onclick="startCamera()">
                    <i class="bi bi-play-circle mr-1"></i> Aktifkan Kamera
                </button>
            </div>
        </div>
    </div>

    <!-- Scan Result Card -->
    <div class="mb-card p-6 hidden" id="scan-result-card">
        <div class="flex items-center justify-between border-b border-line pb-3 mb-4">
            <div class="flex items-center gap-2.5">
                <div class="p-2 rounded-lg text-emerald-500" style="background-color: var(--mb-success-subtle);">
                    <i class="bi bi-check2-circle text-2xl"></i>
                </div>
                <div>
                    <h5 class="font-bold text-base text-ink mb-0" id="result-title">Item Ditemukan</h5>
                    <small class="text-ink-muted text-xs" id="result-subtitle">Data sinkron dari basis data</small>
                </div>
            </div>
            <span class="badge-soft badge-soft-success" id="result-type-badge">BATCH</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
            <div>
                <div class="text-ink-muted text-xs">Nama Barang:</div>
                <div class="font-bold text-base text-ink" id="result-nama-produk">-</div>
            </div>
            <div>
                <div class="text-ink-muted text-xs">Nomor Lot / Batch / SKU:</div>
                <div class="font-bold font-mono text-blue-500" id="result-code">-</div>
            </div>
            <div>
                <div class="text-ink-muted text-xs">Sisa Stok Fisik:</div>
                <div class="font-bold text-xl text-emerald-500 tabular-nums" id="result-stock">-</div>
            </div>
            <div>
                <div class="text-ink-muted text-xs">Tanggal Masuk Gudang (FIFO):</div>
                <div class="font-semibold text-ink" id="result-exp">-</div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-2 justify-end">
            <a href="#" id="btn-action-masuk" class="mb-btn mb-btn-outline-success py-2 px-4 flex-1 sm:flex-none">
                <i class="bi bi-arrow-down-left mr-1"></i> Catat Stok Masuk
            </a>
            <a href="#" id="btn-action-keluar" class="mb-btn mb-btn-brand py-2 px-4 flex-1 sm:flex-none">
                <i class="bi bi-arrow-up-right mr-1"></i> Catat Stok Keluar
            </a>
        </div>
    </div>
</div>

<!-- html5-qrcode CDN -->
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
let html5QrCode = null;
const soundEffectsEnabled = <?= $sound_effects ? 'true' : 'false'; ?>;

function playBeep() {
    if (!soundEffectsEnabled) return;
    try {
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.type = 'sine';
        osc.frequency.setValueAtTime(880, audioCtx.currentTime);
        gain.gain.setValueAtTime(0.1, audioCtx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.15);
        osc.connect(gain);
        gain.connect(audioCtx.destination);
        osc.start();
        osc.stop(audioCtx.currentTime + 0.15);
    } catch (e) {
        console.warn('Audio Context not available', e);
    }
}

document.getElementById('manual-code-input').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        submitManualCode();
    }
});

function submitManualCode() {
    const code = document.getElementById('manual-code-input').value.trim();
    if (!code) return;
    processScannedCode(code);
}

function startCamera() {
    document.getElementById('camera-placeholder').classList.add('hidden');
    html5QrCode = new Html5Qrcode("qr-reader");

    html5QrCode.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: { width: 250, height: 250 } },
        (decodedText) => {
            playBeep();
            processScannedCode(decodedText);
            html5QrCode.stop().then(() => {
                document.getElementById('camera-placeholder').classList.remove('hidden');
            }).catch(() => {});
        },
        (errorMessage) => {}
    ).catch(err => {
        alert("Gagal mengakses kamera: " + err);
        document.getElementById('camera-placeholder').classList.remove('hidden');
    });
}

function processScannedCode(code) {
    fetch(window.BASE_URL + 'api/batch/scan/' + encodeURIComponent(code))
        .then(res => res.json())
        .then(res => {
            if (!res.status || !res.data) {
                alert(res.message || 'Kode tidak ditemukan dalam katalog.');
                return;
            }

            playBeep();
            const card = document.getElementById('scan-result-card');
            card.classList.remove('hidden');

            if (res.type === 'batch') {
                document.getElementById('result-type-badge').textContent = 'BATCH KARDUS';
                document.getElementById('result-nama-produk').textContent = res.data.nama_produk || '-';
                document.getElementById('result-code').textContent = res.data.nomor_batch;
                document.getElementById('result-stock').textContent = Number(res.data.stok_saat_ini).toLocaleString() + ' unit';
                document.getElementById('result-exp').textContent = (res.data.tanggal_masuk || '-') + (res.data.lokasi_rak ? ' · Rak: ' + res.data.lokasi_rak : '');

                document.getElementById('btn-action-masuk').href = window.BASE_URL + 'stok/masuk?batch_id=' + res.data.id;
                document.getElementById('btn-action-keluar').href = window.BASE_URL + 'stok/keluar?batch_id=' + res.data.id;
            } else {
                document.getElementById('result-type-badge').textContent = 'MASTER BARANG';
                document.getElementById('result-nama-produk').textContent = res.data.nama_produk;
                document.getElementById('result-code').textContent = res.data.sku;
                document.getElementById('result-stock').textContent = Number(res.data.stok).toLocaleString() + ' unit';
                document.getElementById('result-exp').textContent = '-';

                document.getElementById('btn-action-masuk').href = window.BASE_URL + 'stok/masuk?produk_id=' + res.data.id;
                document.getElementById('btn-action-keluar').href = window.BASE_URL + 'stok/keluar?produk_id=' + res.data.id;
            }

            card.scrollIntoView({ behavior: 'smooth' });
        })
        .catch(err => {
            alert('Terjadi kesalahan menghubungi server.');
        });
}
</script>
