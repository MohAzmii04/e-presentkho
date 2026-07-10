@extends('layouts.admin')
@section('title', 'Persetujuan Izin & Sakit')
@section('page_heading', 'Pengajuan Izin & Sakit')

@section('content')


<div class="card shadow mb-4 border-0">
    <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
        <h6 class="m-0 fw-bold" style="color: #667eea;">Daftar Pengajuan Karyawan</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle" width="100%" cellspacing="0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Karyawan</th>
                        <th>Jenis</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Keterangan</th>
                        <th>Bukti</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($izins as $izin)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($izin->user->karyawan && $izin->user->karyawan->photo)
                                    <img src="{{ asset('storage/' . $izin->user->karyawan->photo) }}" width="40" class="rounded-circle me-3 border" style="height:40px; object-fit:cover;">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($izin->user->name) }}&background=667eea&color=fff" width="40" class="rounded-circle me-3">
                                @endif
                                <div>
                                    <span class="fw-bold d-block text-dark">{{ $izin->user->name }}</span>
                                    <small class="text-muted">{{ $izin->user->karyawan ? $izin->user->karyawan->nik : '-' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($izin->jenis == 'sakit')
                                <span class="badge bg-danger rounded-pill"><i class="fa-solid fa-briefcase-medical me-1"></i> Sakit</span>
                            @else
                                <span class="badge bg-info rounded-pill text-dark"><i class="fa-solid fa-person-walking-arrow-right me-1"></i> Izin</span>
                            @endif
                        </td>
                        <td>
                            @if($izin->tgl_mulai == $izin->tgl_selesai)
                                {{ \Carbon\Carbon::parse($izin->tgl_mulai)->format('d M Y') }}
                            @else
                                {{ \Carbon\Carbon::parse($izin->tgl_mulai)->format('d M') }} s/d {{ \Carbon\Carbon::parse($izin->tgl_selesai)->format('d M Y') }}
                            @endif
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($izin->keterangan, 30) }}</td>
                        <td>
                            @if($izin->file_bukti)
                                <a href="{{ asset('storage/' . $izin->file_bukti) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill"><i class="fa-solid fa-paperclip"></i> Lihat</a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($izin->status == 'pending')
                                <span class="badge bg-warning text-dark"><i class="fa-solid fa-clock me-1"></i> Menunggu</span>
                            @elseif($izin->status == 'disetujui')
                                <span class="badge bg-success text-white"><i class="fa-solid fa-check-circle me-1"></i> Disetujui</span>
                            @else
                                <span class="badge bg-dark text-white"><i class="fa-solid fa-xmark-circle me-1"></i> Ditolak</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($izin->status == 'pending')
                                <form action="{{ route('admin.izin.update', $izin->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="disetujui">
                                    <button type="button" class="btn btn-success btn-sm rounded-circle shadow-sm btn-approve" title="Setujui" data-nama="{{ $izin->user->name }}">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.izin.update', $izin->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="ditolak">
                                    <button type="button" class="btn btn-danger btn-sm rounded-circle shadow-sm btn-reject" title="Tolak" data-nama="{{ $izin->user->name }}">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small fst-italic">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted p-4">Belum ada data pengajuan izin/sakit.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Konfirmasi Setujui
    document.querySelectorAll('.btn-approve').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var form = this.closest('form');
            var nama = this.getAttribute('data-nama') || 'karyawan';
            Swal.fire({
                title: 'Setujui Pengajuan?',
                text: 'Pengajuan dari "' + nama + '" akan disetujui.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#1cc88a',
                cancelButtonColor: '#858796',
                confirmButtonText: '<i class="fas fa-check me-1"></i> Ya, Setujui!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then(function(result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // Konfirmasi Tolak
    document.querySelectorAll('.btn-reject').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var form = this.closest('form');
            var nama = this.getAttribute('data-nama') || 'karyawan';
            Swal.fire({
                title: 'Tolak Pengajuan?',
                text: 'Pengajuan dari "' + nama + '" akan ditolak.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74a3b',
                cancelButtonColor: '#858796',
                confirmButtonText: '<i class="fas fa-xmark me-1"></i> Ya, Tolak!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
            }).then(function(result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush

@endsection

