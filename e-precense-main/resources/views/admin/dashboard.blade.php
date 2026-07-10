@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page_heading', 'Dashboard Admin')

@section('content')
<div class="row">
    <!-- Total Karyawan Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow h-100 py-2 border-0" style="border-left: .25rem solid #4e73df !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-uppercase mb-1" style="color: #4e73df;">Total Karyawan</div>
                        <div class="h5 mb-0 fw-bold text-dark">{{ \App\Models\Karyawan::count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x" style="color:#dddfeb;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hadir Hari Ini Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow h-100 py-2 border-0" style="border-left: .25rem solid #1cc88a !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-uppercase mb-1" style="color: #1cc88a;">Hadir Hari Ini</div>
                        <div class="h5 mb-0 fw-bold text-dark">{{ \App\Models\Absensi::where('tanggal', date('Y-m-d'))->where('status', 'hadir')->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x" style="color:#dddfeb;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Izin Hari Ini Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow h-100 py-2 border-0" style="border-left: .25rem solid #f6c23e !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-uppercase mb-1" style="color: #f6c23e;">Izin/Sakit Hari Ini</div>
                        <div class="h5 mb-0 fw-bold text-dark">{{ \App\Models\Absensi::where('tanggal', date('Y-m-d'))->whereIn('status', ['izin', 'sakit'])->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-bed fa-2x" style="color:#dddfeb;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kantor Terdaftar Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow h-100 py-2 border-0" style="border-left: .25rem solid #36b9cc !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-uppercase mb-1" style="color: #36b9cc;">Lokasi Kantor</div>
                        <div class="h5 mb-0 fw-bold text-dark">{{ \App\Models\Kantor::count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-building fa-2x" style="color:#dddfeb;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-lg-12">
        <div class="card shadow mb-4 border-0">
            <div class="card-header py-3 bg-white border-bottom-0 pt-4">
                <h6 class="m-0 fw-bold" style="color: #667eea;">Informasi Penting</h6>
            </div>
            <div class="card-body">
                <p>Selamat datang di Admin Dashboard E-Presensi. Gunakan menu navigasi di sebelah kiri untuk:</p>
                <ul>
                    <li>Mengelola data master karyawan (Tambah, Edit, Hapus data identitas).</li>
                    <li>Mengatur lokasi kantor yang diizinkan untuk melakukan presensi beserta limit radius dari lokasi tersebut.</li>
                    <li>Memonitor aktivitas presensi masuk dan keluar karyawan setiap harinya.</li>
                    <li>Memverifikasi pengajuan izin/cuti dan mencetak laporan bulanan ke format Excel.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
