@extends('layouts.karyawan')
@section('title', 'Dashboard Karyawan')

@section('content')
<!-- Profil Singkat -->
<div class="card card-custom mb-4 p-3 d-flex flex-row align-items-center bg-white">
    <div class="me-3">
        @if($karyawan && $karyawan->photo)
            <img src="{{ asset('storage/' . $karyawan->photo) }}" width="60" class="rounded-circle border shadow-sm" style="height:60px; object-fit:cover;">
        @else
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random" width="60" class="rounded-circle border shadow-sm">
        @endif
    </div>
    <div>
        <h5 class="mb-0 fw-bold text-dark">{{ Auth::user()->name }}</h5>
        <p class="mb-0 text-muted small">{{ $karyawan ? $karyawan->jabatan : 'Karyawan' }} | {{ $karyawan ? $karyawan->nik : '-' }}</p>
    </div>
</div>

@if($karyawan && !$karyawan->face_embedding)
    <div class="alert alert-warning border-0 shadow-sm p-3 d-flex align-items-center mb-4" style="border-radius: 18px; background: #fff5f5; color: #c53030;">
        <i class="fa-solid fa-face-viewfinder fa-2x me-3"></i>
        <div>
            <h6 class="fw-bold mb-0" style="font-size: 0.9rem;">Wajah Belum Terdaftar!</h6>
            <small>Silakan <a href="{{ route('karyawan.register-face') }}" class="fw-bold text-decoration-none" style="color: #667eea;">Daftar Wajah</a> agar bisa melakukan absensi.</small>
        </div>
    </div>
@endif

<!-- Informasi Hari Ini -->
<h6 class="fw-bold mb-3 text-secondary ps-2">Aktivitas Hari Ini <span class="fw-normal" style="font-size: 0.8rem;">({{ \Carbon\Carbon::now()->translatedFormat('d F Y') }})</span></h6>

<div class="row g-3 mb-4">
    <div class="col-6">
        <div class="card card-custom text-center p-3 h-100 border-0" style="background-color: #e3fbec;">
            <div class="text-success mb-2"><i class="fa-solid fa-arrow-right-to-bracket fa-lg"></i></div>
            <p class="mb-1 text-dark" style="font-size: 0.8rem; font-weight:600;">Jam Masuk</p>
            <h5 class="mb-0 fw-bold text-success">
                {{ $absenHariIni && $absenHariIni->jam_masuk ? \Carbon\Carbon::parse($absenHariIni->jam_masuk)->format('H:i') : '--:--' }}
            </h5>
        </div>
    </div>
    <div class="col-6">
        <div class="card card-custom text-center p-3 h-100 border-0" style="background-color: #ffe6e6;">
            <div class="text-danger mb-2"><i class="fa-solid fa-arrow-right-from-bracket fa-lg"></i></div>
            <p class="mb-1 text-dark" style="font-size: 0.8rem; font-weight:600;">Jam Keluar</p>
            <h5 class="mb-0 fw-bold text-danger">
                {{ $absenHariIni && $absenHariIni->jam_keluar ? \Carbon\Carbon::parse($absenHariIni->jam_keluar)->format('H:i') : '--:--' }}
            </h5>
        </div>
    </div>
</div>

<!-- Tombol Absen Utama -->
@if(!$absenHariIni || ($absenHariIni && !$absenHariIni->jam_keluar))
    <div class="d-grid mb-4 px-2">
        <a href="{{ route('absen.create') }}" class="btn btn-primary btn-lg p-3 shadow" style="border-radius: 12px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border:none;">
            <i class="fa-solid fa-fingerprint fa-2x mb-2 d-block mx-auto text-white"></i>
            <span class="fw-bold fs-6">{{ (!$absenHariIni) ? 'ABSEN MASUK SEKARANG' : 'ABSEN KELUAR SEKARANG' }}</span>
        </a>
    </div>
@else
    <div class="alert alert-success card-custom text-center mb-4 border-0">
        <i class="fa-solid fa-circle-check fa-3x mb-2 shadow-sm text-success bg-white rounded-circle p-1"></i>
        <h6 class="fw-bold mb-0 mt-2 text-dark">Absensi Selesai</h6>
        <p class="small mb-0 text-muted">Terima kasih atas dedikasi Anda hari ini.</p>
    </div>
@endif

<!-- Riwayat Bulan Ini -->
<h6 class="fw-bold mb-3 text-secondary ps-2">Riwayat Bulan Ini</h6>
<div class="card card-custom border-0 bg-white">
    <ul class="list-group list-group-flush" style="border-radius: 15px; overflow:hidden;">
        @forelse($riwayatBulanIni as $riwayat)
        <li class="list-group-item d-flex justify-content-between align-items-center p-3 border-bottom-0 border-light border-1">
            <div>
                <p class="mb-0 fw-bold text-dark" style="font-size: 0.9rem;">{{ \Carbon\Carbon::parse($riwayat->tanggal)->format('d M Y') }}</p>
                <small class="text-muted" style="font-size: 0.75rem;">
                    Masuk: {{ $riwayat->jam_masuk ? \Carbon\Carbon::parse($riwayat->jam_masuk)->format('H:i') : '-' }} | 
                    Keluar: {{ $riwayat->jam_keluar ? \Carbon\Carbon::parse($riwayat->jam_keluar)->format('H:i') : '-' }}
                </small>
            </div>
            <div>
                @if($riwayat->status == 'hadir')
                    <span class="badge rounded-pill px-3 py-1" style="background: rgba(28, 200, 138, 0.2); color: #1cc88a;">Hadir</span>
                @elseif($riwayat->status == 'telat')
                    <span class="badge rounded-pill px-3 py-1" style="background: rgba(246, 194, 62, 0.2); color: #f6c23e;">Telat</span>
                @else
                    <span class="badge bg-secondary rounded-pill px-3 py-1">{{ ucfirst($riwayat->status) }}</span>
                @endif
            </div>
        </li>
        @if(!$loop->last) <hr class="m-0" style="opacity: 0.05"> @endif
        @empty
        <li class="list-group-item text-center p-4 py-5 text-muted border-0">
            <i class="fa-solid fa-calendar-xmark fa-2x mb-2 text-light"></i><br>
            Belum ada data absensi bulan ini.
        </li>
        @endforelse
    </ul>
</div>
@endsection
