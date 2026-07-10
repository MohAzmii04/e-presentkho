@extends('layouts.karyawan')
@section('title', 'Absensi Kamera & GPS')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    body { background-color: #f7fafc; }
    
    .header-pwa {
        background: white;
        padding: 20px;
        border-bottom-left-radius: 30px;
        border-bottom-right-radius: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        display: flex;
        align-items: center;
        margin-bottom: 25px;
        margin-top: -20px;
        margin-left: -15px;
        margin-right: -15px;
    }
    
    .btn-back {
        width: 42px; height: 42px; border-radius: 50%;
        background: #f8f9fe; display: flex; justify-content: center; align-items: center;
        color: #667eea; text-decoration: none; box-shadow: 0 4px 10px rgba(102,126,234,0.1);
    }

    #webcam-wrapper {
        position: relative; width: 100%; max-width: 340px;
        margin: 0 auto 25px auto; border-radius: 32px; padding: 6px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 15px 35px rgba(102,126,234,0.3);
    }

    #webcam-container {
        position: relative; width: 100%; aspect-ratio: 3/4;
        background: #000; border-radius: 26px; overflow: hidden;
    }

    #webcam, #webcam video {
        width: 100% !important; height: 100% !important;
        object-fit: cover !important; position: absolute;
        top: 0; left: 0; border-radius: 26px;
    }
    
    .scanner-overlay {
        position: absolute; top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(to bottom, rgba(102,126,234,0.2) 0%, rgba(102,126,234,0) 100%);
        z-index: 5; border-radius: 26px; pointer-events: none;
    }
    .scanner-line {
        position: absolute; top: 10%; left: 0; right: 0; height: 2px;
        background: rgba(255,255,255,0.7); box-shadow: 0 0 15px rgba(255,255,255,0.9);
        border-radius: 50%; animation: scan 2s infinite linear alternate;
        z-index: 6; pointer-events: none;
    }

    @keyframes scan {
        0% { top: 5%; opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { top: 95%; opacity: 0; }
    }

    .locator-card {
        background: white; border-radius: 24px;
        overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        margin-bottom: 25px;
    }
    
    .locator-info {
        padding: 18px 20px; display: flex; align-items: center; background: white;
    }
    
    .icon-wrapper {
        width: 48px; height: 48px; min-width: 48px; border-radius: 14px;
        background: rgba(231, 74, 59, 0.1); color: #e74a3b;
        display: flex; justify-content: center; align-items: center;
        font-size: 1.3rem; margin-right: 15px; animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(231, 74, 59, 0.4); }
        70% { box-shadow: 0 0 0 12px rgba(231, 74, 59, 0); }
        100% { box-shadow: 0 0 0 0 rgba(231, 74, 59, 0); }
    }

    #map { height: 180px; z-index: 1; }

    .btn-absen-action {
        width: 100%; border-radius: 20px; padding: 18px;
        font-size: 1.15rem; font-weight: 700;
        background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        border: none; color: white;
        box-shadow: 0 10px 25px rgba(28,200,138,0.4);
        transition: 0.3s;
        display: flex; justify-content: center; align-items: center;
    }
    .btn-absen-action.out {
        background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);
        box-shadow: 0 10px 25px rgba(231, 74, 59, 0.4);
    }
    .btn-absen-action:disabled {
        background: #cbd5e0; box-shadow: none; color: #718096;
    }

    .loading-overlay {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.7); z-index: 20; border-radius: 26px;
        display: none; flex-direction: column; justify-content: center; align-items: center;
    }
    
    .face-status {
        position: absolute; top: 15px; left: 15px; z-index: 30;
        padding: 8px 15px; border-radius: 30px; font-weight: 800; font-size: 0.72rem;
        text-transform: uppercase; letter-spacing: 1px;
        backdrop-filter: blur(5px);
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-12 px-3">
        
        <div class="header-pwa">
            <a href="{{ route('karyawan.dashboard') }}" class="btn-back"><i class="fas fa-chevron-left"></i></a>
            <h5 class="fw-bold mb-0 ms-3" style="color: #2d3748;">Otentikasi Kehadiran</h5>
        </div>

        @if(!$karyawan->face_embedding)
            <div class="alert alert-warning border-0 shadow-sm p-4 text-center mb-4" style="border-radius: 24px;">
                <i class="fa-solid fa-face-viewfinder fa-3x mb-3 text-warning"></i>
                <h6 class="fw-bold text-dark">Wajah Belum Terdaftar</h6>
                <p class="small text-muted mb-3">Anda belum mendaftarkan data wajah biometrik ke sistem.</p>
                <a href="{{ route('karyawan.register-face') }}" class="btn btn-warning w-100 fw-bold rounded-3">
                    <i class="fa-solid fa-plus-circle me-2"></i> Daftar Wajah Sekarang
                </a>
            </div>
        @else
            <!-- Camera Section -->
            <div id="webcam-wrapper">
                <div id="webcam-container">
                    <div id="webcam"></div>
                    
                    <div id="face-badge" class="face-status bg-danger text-white">
                        <i class="fa-solid fa-user-slash me-1"></i> Wajah Tidak Cocok
                    </div>

                    <!-- Scanner Animation -->
                    <div class="scanner-overlay"></div>
                    <div class="scanner-line"></div>
                    
                    <!-- Loading -->
                    <div class="loading-overlay" id="loader">
                        <div class="spinner-grow text-primary mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
                        <span class="text-white fw-bold" id="loader-text" style="letter-spacing: 1px;">MEMPROSES GPS...</span>
                    </div>
                </div>
            </div>

            <!-- GPS Section -->
            <div class="locator-card">
                <div class="locator-info">
                    <div class="icon-wrapper">
                        <i class="fa-solid fa-map-pin"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 text-dark" style="font-size: 0.95rem;">Lokasi Saat Ini</h6>
                        <small id="location-text" class="text-muted d-block" style="font-size: 0.75rem; line-height: 1.4;">Mencari sinyal satelit, mohon tunggu beberapa saat...</small>
                    </div>
                </div>
                <div id="map"></div>
            </div>

            <!-- Action Button -->
            <div class="mb-5 pb-2">
                @if(!$absenHariIni)
                    <button id="btn-absen" class="btn-absen-action" disabled>
                        <i class="fa-solid fa-user-lock me-2 text-white"></i> VERIFIKASI WAJAH...
                    </button>
                @elseif(!$absenHariIni->jam_keluar)
                    <button id="btn-absen" class="btn-absen-action out" disabled>
                        <i class="fa-solid fa-user-lock me-2 text-white"></i> VERIFIKASI WAJAH...
                    </button>
                @else
                    <button class="btn btn-secondary w-100 p-3 rounded-4 fw-bold shadow-sm border-0" disabled style="background:#a0aec0;">
                        <i class="fa-solid fa-check-circle me-2"></i> HARIAN SELESAI
                    </button>
                @endif
                <div id="alert-response" class="mt-3"></div>
            </div>
        @endif
        
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>
<script src="https://unpkg.com/face-api.js@0.22.2/dist/face-api.min.js"></script>

<script>
    let userLat = null;
    let userLng = null;
    let map = null;
    let marker = null;
    let circle = null;
    
    // Face Recognition Variables
    let faceVerified = false;
    let modelsLoaded = false;
    const storedEmbedding = @json($karyawan->face_embedding ? json_decode($karyawan->face_embedding) : null);
    
    // Kantor Config Data
    const kantorList = @json($kantorList ?? []);

    function initMap(lat, lng) {
        if (!map) {
            map = L.map('map', {zoomControl: false}).setView([lat, lng], 17);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap',
                maxZoom: 19
            }).addTo(map);

            kantorList.forEach(k => {
                if(k.lat !== 0 && k.lng !== 0) {
                    L.circle([k.lat, k.lng], {
                        color: '#667eea', weight: 2, fillColor: '#667eea', fillOpacity: 0.15, radius: k.radius
                    }).addTo(map);
                }
            });
        }
        
        if (marker) map.removeLayer(marker);
        let userIcon = L.divIcon({
            className: 'custom-div-icon',
            html: "<div style='background-color:#e74a3b; width:15px; height:15px; border-radius:50%; border:3px solid white; box-shadow:0 0 10px rgba(0,0,0,0.5);'></div>",
            iconSize: [15, 15], iconAnchor: [7, 7]
        });
        marker = L.marker([lat, lng], {icon: userIcon}).addTo(map);
    }

    // Load AI Face Models
    async function loadFaceModels() {
        if (typeof faceapi === 'undefined') {
            $('#loader-text').text('GAGAL MEMUAT LIBRARY');
            return;
        }
        $('#loader-text').text('MEMUAT AI WAJAH...');
        $('#loader').css('display', 'flex').css('background', 'rgba(0,0,0,0.85)');
        
        const MODEL_URL = 'https://raw.githubusercontent.com/justadudewhohacks/face-api.js/master/weights';
        try {
            await Promise.all([
                faceapi.nets.ssdMobilenetv1.loadFromUri(MODEL_URL),
                faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
                faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL)
            ]);
            modelsLoaded = true;
            $('#loader').hide();
            startFaceVerification();
        } catch (e) {
            console.error("Gagal memuat Face API Model:", e);
            $('#loader-text').text('GAGAL MEMUAT AI');
        }
    }

    let blinkCount = 0;
    let isBlinking = false;
    let hasBlinked = false;
    let currentDescriptor = null;

    function calculateEAR(eye) {
        const p1_p5 = Math.hypot(eye[1].x - eye[5].x, eye[1].y - eye[5].y);
        const p2_p4 = Math.hypot(eye[2].x - eye[4].x, eye[2].y - eye[4].y);
        const p0_p3 = Math.hypot(eye[0].x - eye[3].x, eye[0].y - eye[3].y);
        return (p1_p5 + p2_p4) / (2.0 * p0_p3);
    }

    async function startFaceVerification() {
        const video = document.querySelector('#webcam video');
        if (!video) return setTimeout(startFaceVerification, 500);

        setInterval(async () => {
            if (!modelsLoaded || faceVerified) return;

            const detections = await faceapi.detectSingleFace(video)
                .withFaceLandmarks()
                .withFaceDescriptor();

            if (detections && storedEmbedding) {
                // Blink Detection
                const landmarks = detections.landmarks;
                const leftEye = landmarks.getLeftEye();
                const rightEye = landmarks.getRightEye();
                
                const leftEAR = calculateEAR(leftEye);
                const rightEAR = calculateEAR(rightEye);
                const avgEAR = (leftEAR + rightEAR) / 2.0;

                const BLINK_THRESHOLD = 0.25;

                if (avgEAR < BLINK_THRESHOLD) {
                    isBlinking = true;
                } else {
                    if (isBlinking) {
                        blinkCount++;
                        isBlinking = false;
                        if (blinkCount >= 1) {
                            hasBlinked = true;
                        }
                    }
                }

                currentDescriptor = Array.from(detections.descriptor);

                if (!hasBlinked) {
                    $('#face-badge').removeClass('bg-danger bg-success').addClass('bg-warning text-dark').html('<i class="fa-solid fa-eye me-1"></i> Silakan Kedipkan Mata');
                    return; // Wait for blink before verifying
                }

                const distance = faceapi.euclideanDistance(detections.descriptor, new Float32Array(storedEmbedding));
                
                if (distance < 0.6) { // Threshold for matching
                    faceVerified = true;
                    $('#face-badge').removeClass('bg-danger bg-warning text-dark').addClass('bg-success text-white').html('<i class="fa-solid fa-user-check me-1"></i> Wajah Terverifikasi');
                    updateButtonState();
                } else {
                    $('#face-badge').removeClass('bg-success bg-warning text-dark').addClass('bg-danger text-white').html('<i class="fa-solid fa-user-slash me-1"></i> Wajah Tidak Cocok');
                    hasBlinked = false; // Reset blink if wrong face
                }
            } else {
                hasBlinked = false;
                blinkCount = 0;
                $('#face-badge').removeClass('bg-success bg-warning text-dark').addClass('bg-danger text-white').html('<i class="fa-solid fa-face-meh me-1"></i> Wajah Tidak Terdeteksi');
            }
        }, 100); // 100ms interval for catching blinks
    }

    function updateButtonState() {
        if (userLat && userLng && faceVerified) {
            let btn = $('#btn-absen');
            const typeStr = {!! !$absenHariIni ? "'<i class=\"fa-solid fa-fingerprint me-2 fs-5\"></i> ABSEN MASUK'" : "'<i class=\"fa-solid fa-door-open me-2 fs-5\"></i> ABSEN KELUAR'" !!};
            btn.prop('disabled', false).html(typeStr);
        }
    }

    @if($karyawan->face_embedding)
        // Configure Webcam
        Webcam.set({
            width: 480, height: 640, dest_width: 480, dest_height: 640,
            image_format: 'jpeg', jpeg_quality: 90, flip_horiz: true, fps: 45
        });
        Webcam.attach('#webcam');
        loadFaceModels();

        // Watch Geolocation
        if (navigator.geolocation) {
            navigator.geolocation.watchPosition(
                function(position) {
                    userLat = position.coords.latitude;
                    userLng = position.coords.longitude;
                    $('#location-text').html(`<strong>Lat:</strong> ${userLat.toFixed(5)} &bull; <strong>Lng:</strong> ${userLng.toFixed(5)}<br><span class="text-success"><i class="fa-solid fa-satellite-dish me-1"></i>GPS Aktif</span>`);
                    initMap(userLat, userLng);
                    updateButtonState();
                },
                function(error) {
                    $('#location-text').html("<span class='text-danger'>Izin GPS ditolak atau GPS mati.</span>");
                },
                { enableHighAccuracy: true, maximumAge: 0, timeout: 5000 }
            );
        }
    @endif

    $('#btn-absen').click(function() {
        if (!userLat || !userLng || !faceVerified) return;

        let btn = $(this);
        let oriHtml = btn.html();
        btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-2"></i> MEMPROSES...');
        
        $('#loader-text').text('MENGIRIM DATA...');
        $('#loader').css('display', 'flex');

        Webcam.snap(function(data_uri) {
            $.ajax({
                url: "{{ route('absen.store') }}",
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    image: data_uri,
                    latitude: userLat,
                    longitude: userLng,
                    face_descriptor: JSON.stringify(currentDescriptor)
                },
                success: function(response) {
                    if(response.status == 'success') {
                        $('#loader').html('<i class="fa-solid fa-check-circle text-success mb-2" style="font-size:4rem;"></i><h5 class="text-white fw-bold">BERHASIL!</h5>');
                        setTimeout(() => { window.location.href = "{{ route('karyawan.dashboard') }}"; }, 1500);
                    } else {
                        $('#loader').hide();
                        $('#alert-response').html('<div class="alert alert-danger fs-6 border-0 shadow-sm" style="border-radius:15px;">'+response.message+'</div>');
                        btn.prop('disabled', false).html(oriHtml);
                    }
                },
                error: function(xhr) {
                    $('#loader').hide();
                    $('#alert-response').html('<div class="alert alert-danger fs-6 border-0 shadow-sm" style="border-radius:15px;">Kesalahan jaringan atau server.</div>');
                    btn.prop('disabled', false).html(oriHtml);
                }
            });
        });
    });
</script>
@endpush
