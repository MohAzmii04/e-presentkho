@extends('layouts.karyawan')
@section('title', 'Hak Izin & Sakit')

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

    .card-custom { border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
    .form-control, .form-select { border-radius: 12px; padding: 12px 15px; border: 1px solid #e2e8f0; font-size: 0.9rem;}
    .form-control:focus, .form-select:focus { border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,0.1); }
    
    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white; border-radius: 16px; font-weight: bold; border: none; padding: 15px; font-size: 1.05rem;
        box-shadow: 0 10px 25px rgba(102,126,234,0.4); transition: 0.3s;
    }
    .btn-submit:active { transform: translateY(3px); box-shadow: 0 5px 15px rgba(102,126,234,0.3); }

    .status-badge { font-size: 0.75rem; padding: 6px 12px; border-radius: 20px; font-weight: 600; letter-spacing: 0.5px; }
    .status-pending { background: rgba(246, 194, 62, 0.2); color: #f6c23e; }
    .status-approved { background: rgba(28, 200, 138, 0.2); color: #1cc88a; }
    .status-rejected { background: rgba(231, 74, 59, 0.2); color: #e74a3b; }
</style>
@endpush

@section('content')
<div class="row justify-content-center pb-4">
    <div class="col-md-6 col-12 px-3">
        
        <div class="header-pwa">
            <a href="{{ route('karyawan.dashboard') }}" class="btn-back"><i class="fas fa-chevron-left"></i></a>
            <h5 class="fw-bold mb-0 ms-3" style="color: #2d3748;">Pengajuan Izin / Sakit</h5>
        </div>



        <!-- Form Pengajuan -->
        <div class="card card-custom p-4 mb-4 bg-white border-0">
            <h6 class="fw-bold mb-3 text-dark d-flex align-items-center">
                <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-2" style="width: 30px; height: 30px;">
                    <i class="fa-solid fa-pen-nib fs-6"></i>
                </div>
                Buat Pengajuan Baru
            </h6>
            
            <form action="{{ route('karyawan.izin.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small text-muted fw-bold">Tanggal Mulai <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_mulai" class="form-control" required min="{{ date('Y-m-d') }}" value="{{ old('tgl_mulai') }}">
                    </div>
                    <div class="col-6">
                        <label class="form-label small text-muted fw-bold">Tanggal Selesai <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_selesai" class="form-control" required min="{{ date('Y-m-d') }}" value="{{ old('tgl_selesai') }}">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small text-muted fw-bold">Jenis Ketidakhadiran <span class="text-danger">*</span></label>
                    <div class="d-flex gap-3 mt-1">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis" id="jenisSakit" value="sakit" required>
                            <label class="form-check-label" for="jenisSakit">Sakit</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="jenis" id="jenisIzin" value="izin" required>
                            <label class="form-check-label" for="jenisIzin">Izin Terencana</label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small text-muted fw-bold">Keterangan / Alasan <span class="text-danger">*</span></label>
                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Jelaskan detail pengajuan Anda di sini..." required>{{ old('keterangan') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label small text-muted fw-bold">Lampiran Bukti (Opsional)</label>
                    <input type="file" name="file_bukti" class="form-control form-control-sm" accept="image/*,.pdf">
                    <small class="text-secondary d-block mt-1" style="font-size: 0.72rem;">* Surat Dokter / Bukti terkait. JPG/PNG/PDF (Maks 2MB)</small>
                </div>

                <button type="submit" class="btn btn-submit w-100"><i class="fa-solid fa-paper-plane me-2"></i> KIRIM PENGAJUAN</button>
            </form>
        </div>

        <!-- Riwayat -->
        <h6 class="fw-bold mb-3 mt-4 text-secondary ps-2">Histori Pengajuan Terakhir</h6>
        
        @forelse($riwayatIzin as $izin)
            <div class="card card-custom p-3 mb-3 bg-white border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="fw-bold text-dark text-uppercase" style="font-size: 0.85rem;">
                        @if($izin->jenis == 'sakit')
                            <i class="fa-solid fa-briefcase-medical text-danger me-1"></i> SAKIT
                        @else
                            <i class="fa-solid fa-person-walking-arrow-right text-info me-1"></i> IZIN
                        @endif
                    </div>
                    <div>
                        @if($izin->status == 'pending')
                            <span class="status-badge status-pending"><i class="fa-solid fa-clock me-1"></i> Menunggu</span>
                        @elseif($izin->status == 'disetujui')
                            <span class="status-badge status-approved"><i class="fa-solid fa-check me-1"></i> Disetujui</span>
                        @else
                            <span class="status-badge status-rejected"><i class="fa-solid fa-xmark me-1"></i> Ditolak</span>
                        @endif
                    </div>
                </div>
                <div class="text-secondary mb-2" style="font-size: 0.8rem;">
                    <strong><i class="fa-regular fa-calendar me-1"></i> Periode:</strong> 
                    @if($izin->tgl_mulai == $izin->tgl_selesai)
                        {{ \Carbon\Carbon::parse($izin->tgl_mulai)->format('d M Y') }}
                    @else
                        {{ \Carbon\Carbon::parse($izin->tgl_mulai)->format('d M') }} s/d {{ \Carbon\Carbon::parse($izin->tgl_selesai)->format('d M Y') }}
                    @endif
                </div>
                <p class="mb-0 text-dark" style="font-size: 0.85rem; background: #f8f9fe; padding: 12px; border-radius: 12px;">{{ $izin->keterangan }}</p>
                
                @if($izin->file_bukti)
                    <div class="mt-2 text-end">
                        <a href="{{ asset('storage/' . $izin->file_bukti) }}" target="_blank" class="text-decoration-none text-primary" style="font-size: 0.75rem; font-weight: 600;"><i class="fa-solid fa-paperclip me-1"></i> Lihat Lampiran</a>
                    </div>
                @endif
            </div>
        @empty
            <div class="text-center p-5 text-muted bg-white" style="border-radius: 20px;">
                <i class="fa-solid fa-folder-open fa-3x mb-3" style="opacity: 0.2;"></i>
                <p class="mb-0 small fw-bold">Belum ada riwayat pengajuan izin.</p>
            </div>
        @endforelse

    </div>
</div>
@endsection
