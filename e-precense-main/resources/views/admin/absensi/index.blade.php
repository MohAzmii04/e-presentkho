@extends('layouts.admin')
@section('title', 'Monitoring Absensi')
@section('page_heading', 'Monitoring Kehadiran Harian')

@section('content')
<div class="row mb-4">
    <div class="col-lg-6">
        <div class="card shadow border-0 p-3 bg-white text-dark">
            <h6 class="fw-bold mb-3"><i class="fa-solid fa-calendar-day text-primary me-2"></i> Filter Tanggal</h6>
            <form action="{{ route('admin.absensi') }}" method="GET" class="d-flex align-items-center">
                <input type="date" name="tanggal" class="form-control me-2" value="{{ $tanggal }}" required>
                <button type="submit" class="btn btn-primary" style="background:#667eea; border:none;"><i class="fa-solid fa-magnifying-glass shadow-sm"></i> Tampilkan</button>
            </form>
        </div>
    </div>
</div>

<div class="card shadow mb-4 border-0">
    <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold" style="color: #667eea;">Data Kehadiran - {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</h6>
        <a href="{{ route('admin.absensi.export', ['tanggal' => $tanggal]) }}" class="btn btn-success btn-sm shadow-sm" style="border-radius:10px;"><i class="fa-solid fa-file-excel me-1"></i> Export Excel</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle" width="100%" cellspacing="0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Karyawan</th>
                        <th>Jam Masuk</th>
                        <th>Foto Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Foto Keluar</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absensis as $absen)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <span class="fw-bold d-block text-dark">{{ $absen->user->name }}</span>
                            <small class="text-muted">{{ $absen->user->karyawan ? $absen->user->karyawan->nik : '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-success rounded-pill px-3 py-2"><i class="fa-regular fa-clock me-1"></i> {{ $absen->jam_masuk }}</span>
                        </td>
                        <td>
                            @if($absen->foto_masuk)
                                <a href="{{ asset('storage/' . $absen->foto_masuk) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $absen->foto_masuk) }}" width="45" class="rounded shadow-sm" style="height:45px; object-fit:cover;">
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($absen->jam_keluar)
                                <span class="badge bg-danger rounded-pill px-3 py-2"><i class="fa-regular fa-clock me-1"></i> {{ $absen->jam_keluar }}</span>
                            @else
                                <span class="badge bg-secondary rounded-pill px-3 py-2 text-white">Belum Keluar</span>
                            @endif
                        </td>
                        <td>
                            @if($absen->foto_keluar)
                                <a href="{{ asset('storage/' . $absen->foto_keluar) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $absen->foto_keluar) }}" width="45" class="rounded shadow-sm" style="height:45px; object-fit:cover;">
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($absen->status == 'hadir')
                                <span class="text-success fw-bold"><i class="fa-solid fa-check"></i> Hadir</span>
                            @elseif($absen->status == 'telat')
                                <span class="text-warning fw-bold"><i class="fa-solid fa-triangle-exclamation"></i> Terlambat</span>
                            @else
                                <span class="text-secondary fw-bold">{{ ucfirst($absen->status) }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted p-5">
                            <i class="fa-solid fa-calendar-xmark fa-3x mb-3" style="color:#e2e8f0;"></i><br>
                            Belum ada karyawan yang absen pada tanggal ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
