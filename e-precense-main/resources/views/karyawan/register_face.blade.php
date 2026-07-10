@extends('layouts.karyawan')
@section('title', 'Daftar Wajah')

@push('styles')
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
        position: relative;
        width: 100%;
        max-width: 320px;
        margin: 0 auto 30px auto;
        border-radius: 50%;
        padding: 10px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 15px 35px rgba(102,126,234,0.3);
    }

    #webcam-container {
        position: relative;
        width: 100%;
        aspect-ratio: 1/1;
        background: #000;
        border-radius: 50%;
        overflow: hidden;
    }

    #webcam, #webcam video {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        position: absolute;
        top: 0; left: 0;
    }

    canvas {
        position: absolute;
        top: 0; left: 0;
        z-index: 10;
    }

    .instruction-card {
        background: white;
        border-radius: 24px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        text-align: center;
    }

    .step-badge {
        width: 30px; height: 30px;
        background: #667eea; color: white;
        border-radius: 50%; display: inline-flex;
        justify-content: center; align-items: center;
        font-weight: bold; margin-bottom: 10px;
    }

    .progress-bar-custom {
        height: 8px; border-radius: 4px;
        background: #edf2f7; overflow: hidden;
        margin: 20px 0;
    }
    #progress-fill {
        height: 100%; width: 0%;
        background: linear-gradient(to right, #667eea, #764ba2);
        transition: 0.3s;
    }

    .loading-overlay {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(255,255,255,0.9); z-index: 100;
        display: flex; flex-direction: column; justify-content: center; align-items: center;
        border-radius: 24px;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center pb-5">
    <div class="col-md-6 col-12 px-3">
        
        <div class="header-pwa">
            <a href="{{ route('karyawan.dashboard') }}" class="btn-back"><i class="fas fa-chevron-left"></i></a>
            <h5 class="fw-bold mb-0 ms-3" style="color: #2d3748;">Registrasi Wajah</h5>
        </div>

        <div class="instruction-card mb-4">
            <div id="loader-models" class="loading-overlay">
                <div class="spinner-border text-primary mb-3" role="status"></div>
                <span class="fw-bold text-muted">Memuat AI Model...</span>
            </div>

            <div id="webcam-wrapper">
                <div id="webcam-container">
                    <div id="webcam"></div>
                </div>
            </div>

            <div id="instructions">
                <span class="step-badge">1</span>
                <h6 class="fw-bold">Posisikan Wajah di Lingkaran</h6>
                <p class="text-muted small">Pastikan pencahayaan terang dan wajah Anda terlihat jelas tanpa masker/kacamata hitam.</p>
                
                <div class="progress-bar-custom">
                    <div id="progress-fill"></div>
                </div>
                <p id="status-text" class="text-primary fw-bold small">Menunggu Kamera...</p>
            </div>

            <button id="btn-capture" class="btn btn-primary w-100 rounded-4 p-3 fw-bold shadow-sm d-none" style="background: #667eea; border:none;">
                <i class="fa-solid fa-camera me-2"></i> DAFTARKAN WAJAH
            </button>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>
<!-- Face API JS -->
<script src="https://unpkg.com/face-api.js@0.22.2/dist/face-api.min.js"></script>

<script>
    let faceMatcher = null;
    let labeledFaceDescriptors = null;
    let isCaptureMode = false;
    let currentDescriptor = null;

    // Configure Webcam
    Webcam.set({
        width: 480, height: 480,
        dest_width: 480, dest_height: 480,
        image_format: 'jpeg', jpeg_quality: 90,
        flip_horiz: true
    });
    Webcam.attach('#webcam');

    async function loadModels() {
        if (typeof faceapi === 'undefined') {
            $('#loader-models').html('<div class="text-danger p-3 fw-bold"><i class="fas fa-exclamation-triangle mb-2"></i><br>Gagal memuat Library AI.<br><small>Mohon muat ulang halaman atau periksa koneksi internet.</small></div>');
            return;
        }
        const MODEL_URL = 'https://raw.githubusercontent.com/justadudewhohacks/face-api.js/master/weights';
        
        try {
            await Promise.all([
                faceapi.nets.ssdMobilenetv1.loadFromUri(MODEL_URL),
                faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
                faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL)
            ]);
            
            $('#loader-models').fadeOut();
            startFaceDetection();
        } catch (e) {
            alert("Gagal memuat model AI. Pastikan koneksi internet stabil.");
            console.error(e);
        }
    }

    let blinkCount = 0;
    let isBlinking = false;
    let hasBlinked = false;

    function calculateEAR(eye) {
        const p1_p5 = Math.hypot(eye[1].x - eye[5].x, eye[1].y - eye[5].y);
        const p2_p4 = Math.hypot(eye[2].x - eye[4].x, eye[2].y - eye[4].y);
        const p0_p3 = Math.hypot(eye[0].x - eye[3].x, eye[0].y - eye[3].y);
        return (p1_p5 + p2_p4) / (2.0 * p0_p3);
    }

    async function startFaceDetection() {
        const video = document.querySelector('#webcam video');
        if (!video) return setTimeout(startFaceDetection, 500);

        setInterval(async () => {
            const detections = await faceapi.detectSingleFace(video)
                .withFaceLandmarks()
                .withFaceDescriptor();

            if (detections) {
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
                    $('#status-text').text("Wajah Terdeteksi! Silakan KEDIPKAN MATA Anda.").removeClass('text-success text-primary').addClass('text-warning');
                    $('#progress-fill').css('width', '50%');
                    $('#btn-capture').addClass('d-none');
                } else {
                    $('#status-text').text("Verifikasi Liveness Berhasil! Silakan Klik Tombol.").removeClass('text-primary text-warning').addClass('text-success');
                    $('#progress-fill').css('width', '100%');
                    $('#btn-capture').removeClass('d-none');
                }
            } else {
                currentDescriptor = null;
                hasBlinked = false;
                blinkCount = 0;
                $('#status-text').text("Mencari Wajah...").removeClass('text-success text-warning').addClass('text-primary');
                $('#progress-fill').css('width', '20%');
                $('#btn-capture').addClass('d-none');
            }
        }, 100); // Reduce interval to 100ms to catch fast blinks
    }

    $('#btn-capture').click(function() {
        if (!currentDescriptor) return;

        const btn = $(this);
        btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-2"></i> MENYIMPAN...');

        $.ajax({
            url: "{{ route('karyawan.store-face') }}",
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                face_embedding: JSON.stringify(currentDescriptor)
            },
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message || 'Data wajah berhasil disimpan!',
                        confirmButtonColor: '#667eea',
                    }).then(() => {
                        window.location.href = "{{ route('karyawan.dashboard') }}";
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menyimpan!',
                        text: response.message || 'Gagal menyimpan data wajah.',
                        confirmButtonColor: '#667eea',
                    });
                    btn.prop('disabled', false).html('<i class="fa-solid fa-camera me-2"></i> DAFTARKAN WAJAH');
                }
            },
            error: function() {
                Swal.fire({
                        icon: 'error',
                        title: 'Server Error!',
                        text: 'Terjadi kesalahan server.',
                        confirmButtonColor: '#667eea',
                });
                btn.prop('disabled', false).html('<i class="fa-solid fa-camera me-2"></i> DAFTARKAN WAJAH');
            }
        });
    });

    $(document).ready(function() {
        loadModels();
    });
</script>
@endpush
