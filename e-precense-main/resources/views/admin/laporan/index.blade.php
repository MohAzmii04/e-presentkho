@extends('layouts.admin')
@section('title', 'Laporan')
@section('page_heading', 'Laporan Absensi')

@section('content')
<div class="row">
    <div class="col-lg-6">
        <div class="card shadow border-0 p-4 bg-white text-dark mb-4" style="border-radius: 15px;">
            <h6 class="fw-bold mb-3" style="color: #667eea;"><i class="fa-solid fa-file-excel me-2"></i> Download Laporan Absensi</h6>
            <p class="text-muted small mb-4">Pilih rentang tanggal untuk mengunduh rekap data absensi dalam format Excel.</p>
            
            <form action="{{ route('admin.absensi.export') }}" method="GET">
                <div class="row mb-3">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label fw-bold">Tanggal Awal</label>
                        <input type="date" name="tanggal_awal" class="form-control form-control-lg" value="{{ date('Y-m-01') }}" required style="border-radius:10px;">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" class="form-control form-control-lg" value="{{ date('Y-m-d') }}" required style="border-radius:10px;">
                    </div>
                </div>
                <button type="submit" class="btn btn-success w-100 p-3 fw-bold" style="border-radius:10px;">
                    <i class="fa-solid fa-download me-2"></i> Download Laporan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
