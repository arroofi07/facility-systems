@extends('layouts.app')

@section('title', 'Scanner')

@push('styles')
<style>
    #reader {
        width: 100%;
        max-width: 500px;
        margin: 0 auto;
    }
    #reader video {
        border-radius: 12px;
    }
    #reader__scan_region {
        background: transparent !important;
    }
    #reader__dashboard {
        padding: 10px 0;
    }
    #reader__dashboard button {
        background: linear-gradient(to right, #10b981, #14b8a6) !important;
        color: white !important;
        border: none !important;
        padding: 8px 16px !important;
        border-radius: 8px !important;
        cursor: pointer !important;
    }
    #reader__dashboard select {
        background: #374151 !important;
        color: white !important;
        border: 1px solid #4b5563 !important;
        padding: 8px !important;
        border-radius: 8px !important;
    }
</style>
@endpush

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="text-center">
        <h1 class="text-2xl font-bold text-white">Scanner Fasilitas</h1>
        <p class="text-gray-400 mt-1">Scan barcode atau QR Code fasilitas</p>
    </div>

    <!-- Scan Mode Toggle -->
    <div class="flex justify-center gap-4">
        <button id="btn-camera" class="px-6 py-3 bg-gradient-to-r from-emerald-500 to-teal-500 text-white font-medium rounded-lg transition-all">
            <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Kamera
        </button>
        <button id="btn-manual" class="px-6 py-3 bg-dark-700 text-gray-300 font-medium rounded-lg border border-gray-700 hover:bg-dark-600 transition-all">
            <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Input Manual
        </button>
    </div>

    <!-- Camera Scanner -->
    <div id="camera-mode" class="glass-card rounded-xl p-6">
        <div id="reader"></div>
        <p class="text-center text-gray-500 text-sm mt-4">
            Arahkan kamera ke barcode atau QR Code fasilitas
        </p>
    </div>

    <!-- Manual Input -->
    <div id="manual-mode" class="glass-card rounded-xl p-6 hidden">
        <form id="manual-form" class="space-y-4">
            <div>
                <label for="code-input" class="block text-sm font-medium text-gray-300 mb-2">Kode Fasilitas</label>
                <input type="text" id="code-input"
                       class="w-full px-4 py-3 bg-dark-700 border border-gray-700 rounded-lg text-white text-lg placeholder-gray-500 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500"
                       placeholder="Scan atau ketik kode..."
                       autofocus>
                <p class="text-gray-500 text-sm mt-2">
                    Gunakan barcode scanner USB atau ketik kode secara manual
                </p>
            </div>
            <button type="submit" class="w-full px-4 py-3 bg-gradient-to-r from-emerald-500 to-teal-500 text-white font-medium rounded-lg hover:from-emerald-600 hover:to-teal-600 transition-all">
                Cari Fasilitas
            </button>
        </form>
    </div>

    <!-- Result -->
    <div id="scan-result" class="hidden">
        <div id="result-found" class="glass-card rounded-xl p-6 hidden">
            <div class="flex items-start gap-4">
                <div class="w-16 h-16 rounded-xl bg-emerald-500/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-8 h-8 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 id="result-name" class="text-xl font-bold text-white"></h3>
                    <p id="result-code" class="text-emerald-400 font-mono text-sm mt-1"></p>
                    <div class="flex items-center gap-4 mt-3">
                        <span id="result-category" class="text-gray-400"></span>
                        <span id="result-location" class="text-gray-400"></span>
                    </div>
                    <div class="mt-3">
                        <span id="result-condition" class="px-2 py-1 text-xs rounded-full border"></span>
                    </div>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <a id="result-link" href="#" class="flex-1 text-center px-4 py-2 bg-emerald-500/20 text-emerald-400 rounded-lg hover:bg-emerald-500/30 transition-colors border border-emerald-500/30">
                    Lihat Detail
                </a>
                <button id="scan-again" class="px-4 py-2 bg-dark-700 text-gray-300 rounded-lg hover:bg-dark-600 transition-colors border border-gray-700">
                    Scan Lagi
                </button>
            </div>
        </div>

        <div id="result-not-found" class="glass-card rounded-xl p-6 hidden">
            <div class="flex items-start gap-4">
                <div class="w-16 h-16 rounded-xl bg-yellow-500/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-8 h-8 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-bold text-white">Fasilitas Tidak Ditemukan</h3>
                    <p id="not-found-code" class="text-gray-400 mt-1">Kode: <span class="font-mono text-yellow-400"></span></p>
                    <p class="text-gray-500 text-sm mt-2">Fasilitas dengan kode ini belum terdaftar dalam sistem.</p>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                @if(auth()->user()->isAdmin())
                <a id="create-link" href="#" class="flex-1 text-center px-4 py-2 bg-emerald-500/20 text-emerald-400 rounded-lg hover:bg-emerald-500/30 transition-colors border border-emerald-500/30">
                    Daftarkan Fasilitas
                </a>
                @endif
                <button id="scan-again-2" class="flex-1 px-4 py-2 bg-dark-700 text-gray-300 rounded-lg hover:bg-dark-600 transition-colors border border-gray-700">
                    Scan Lagi
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnCamera = document.getElementById('btn-camera');
    const btnManual = document.getElementById('btn-manual');
    const cameraMode = document.getElementById('camera-mode');
    const manualMode = document.getElementById('manual-mode');
    const scanResult = document.getElementById('scan-result');
    const resultFound = document.getElementById('result-found');
    const resultNotFound = document.getElementById('result-not-found');
    const codeInput = document.getElementById('code-input');

    let html5QrCode = null;

    // Toggle modes
    btnCamera.addEventListener('click', function() {
        btnCamera.className = 'px-6 py-3 bg-gradient-to-r from-emerald-500 to-teal-500 text-white font-medium rounded-lg transition-all';
        btnManual.className = 'px-6 py-3 bg-dark-700 text-gray-300 font-medium rounded-lg border border-gray-700 hover:bg-dark-600 transition-all';
        cameraMode.classList.remove('hidden');
        manualMode.classList.add('hidden');
        startScanner();
    });

    btnManual.addEventListener('click', function() {
        btnManual.className = 'px-6 py-3 bg-gradient-to-r from-emerald-500 to-teal-500 text-white font-medium rounded-lg transition-all';
        btnCamera.className = 'px-6 py-3 bg-dark-700 text-gray-300 font-medium rounded-lg border border-gray-700 hover:bg-dark-600 transition-all';
        manualMode.classList.remove('hidden');
        cameraMode.classList.add('hidden');
        stopScanner();
        codeInput.focus();
    });

    // Scanner functions
    function startScanner() {
        if (html5QrCode) return;

        html5QrCode = new Html5QrcodeScanner("reader", {
            fps: 10,
            qrbox: { width: 250, height: 250 },
            supportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA]
        }, false);

        html5QrCode.render(onScanSuccess, onScanError);
    }

    function stopScanner() {
        if (html5QrCode) {
            html5QrCode.clear();
            html5QrCode = null;
        }
    }

    function onScanSuccess(decodedText) {
        stopScanner();
        lookupCode(decodedText);
    }

    function onScanError(error) {
        // Ignore errors
    }

    // Manual form
    document.getElementById('manual-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const code = codeInput.value.trim();
        if (code) {
            lookupCode(code);
        }
    });

    // USB Scanner support (keyboard wedge)
    let scanBuffer = '';
    let scanTimeout = null;

    document.addEventListener('keypress', function(e) {
        if (document.activeElement !== codeInput) {
            if (e.key === 'Enter' && scanBuffer.length > 0) {
                lookupCode(scanBuffer.trim());
                scanBuffer = '';
                return;
            }

            scanBuffer += e.key;

            clearTimeout(scanTimeout);
            scanTimeout = setTimeout(() => {
                scanBuffer = '';
            }, 100);
        }
    });

    // Lookup API
    async function lookupCode(code) {
        try {
            const response = await fetch(`/facilities/scan/${encodeURIComponent(code)}`);

            if (response.redirected) {
                window.location.href = response.url;
                return;
            }

            // If API endpoint
            const data = await response.json();
            showResult(data, code);
        } catch (error) {
            // Redirect approach
            window.location.href = `/facilities/scan/${encodeURIComponent(code)}`;
        }
    }

    function showResult(data, code) {
        scanResult.classList.remove('hidden');
        cameraMode.classList.add('hidden');
        manualMode.classList.add('hidden');

        if (data.found) {
            resultFound.classList.remove('hidden');
            resultNotFound.classList.add('hidden');

            document.getElementById('result-name').textContent = data.facility.name;
            document.getElementById('result-code').textContent = data.facility.asset_code;
            document.getElementById('result-category').textContent = data.facility.category;
            document.getElementById('result-location').textContent = data.facility.location || 'Lokasi belum ditentukan';

            const conditionEl = document.getElementById('result-condition');
            conditionEl.textContent = data.facility.condition_label;
            conditionEl.className = 'px-2 py-1 text-xs rounded-full border ' + data.facility.condition_class;

            document.getElementById('result-link').href = data.facility.url;
        } else {
            resultFound.classList.add('hidden');
            resultNotFound.classList.remove('hidden');

            document.querySelector('#not-found-code span').textContent = code;

            const createLink = document.getElementById('create-link');
            if (createLink && data.create_url) {
                createLink.href = data.create_url;
            }
        }
    }

    // Scan again buttons
    document.getElementById('scan-again')?.addEventListener('click', resetScanner);
    document.getElementById('scan-again-2')?.addEventListener('click', resetScanner);

    function resetScanner() {
        scanResult.classList.add('hidden');
        resultFound.classList.add('hidden');
        resultNotFound.classList.add('hidden');

        if (btnCamera.classList.contains('from-emerald-500')) {
            cameraMode.classList.remove('hidden');
            startScanner();
        } else {
            manualMode.classList.remove('hidden');
            codeInput.value = '';
            codeInput.focus();
        }
    }

    // Start camera by default
    startScanner();
});
</script>
@endpush
