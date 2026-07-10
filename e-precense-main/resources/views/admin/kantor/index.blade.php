@extends('layouts.admin')
@section('title', 'Manajemen Kantor')
@section('page_heading', 'Pengaturan Kantor')

@section('content')


<div class="card shadow mb-4 border-0">
    <div class="card-header py-3 d-flex justify-content-between align-items-center bg-white">
        <h6 class="m-0 fw-bold" style="color: #667eea;">Daftar Lokasi Kantor Berizin</h6>
        <a href="{{ route('kantor.create') }}" class="btn btn-sm text-white" style="background:#667eea; border-radius:10px;">
            <i class="fa-solid fa-plus me-1"></i> Tambah Lokasi
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" width="100%" cellspacing="0">
                <thead class="table-light">
                    <tr>
                        <th width="5%" class="ps-4">No</th>
                        <th>Nama Kantor</th>
                        <th>Kordinat (Lat / Lng)</th>
                        <th>Radius</th>
                        <th>Jam Operasional</th>
                        <th>Alamat Lengkap</th>
                        <th class="text-center pe-4" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kantors as $kantor)
                    <tr>
                        <td class="ps-4">{{ $loop->iteration }}</td>
                        <td class="fw-bold text-dark">{{ $kantor->nama_kantor }}</td>
                        <td>
                            <small class="text-muted d-block"><i class="fa-solid fa-location-dot me-1 text-danger"></i> {{ $kantor->latitude }}</small>
                            <small class="text-muted"><i class="fa-solid fa-location-crosshairs me-1 text-primary"></i> {{ $kantor->longitude }}</small>
                        </td>
                        <td>
                            <span class="badge bg-info text-dark rounded-pill px-3">{{ $kantor->radius }} Meter</span>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                <span class="badge bg-success rounded-pill px-2"><i class="fa-regular fa-clock me-1"></i> Masuk: {{ \Carbon\Carbon::parse($kantor->jam_masuk)->format('H:i') }}</span>
                                <span class="badge bg-danger rounded-pill px-2"><i class="fa-solid fa-door-open me-1"></i> Keluar: {{ \Carbon\Carbon::parse($kantor->jam_keluar)->format('H:i') }}</span>
                            </div>
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($kantor->alamat, 30) }}</td>
                        <td class="text-center pe-4">
                            <form action="{{ route('kantor.destroy', $kantor->id) }}" method="POST" class="d-inline form-delete">
                                <a href="{{ route('kantor.edit', $kantor->id) }}" class="btn btn-warning btn-sm rounded-circle me-1 text-white shadow-sm" title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm rounded-circle shadow-sm btn-delete" title="Hapus" data-nama="{{ $kantor->nama_kantor }}">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted p-5">
                            <i class="fa-solid fa-building-circle-xmark fa-3x mb-3" style="color: #e2e8f0;"></i>
                            <br>Belum ada data lokasi kantor yang diatur.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.btn-delete').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var form = this.closest('form');
            var nama = this.getAttribute('data-nama') || 'lokasi ini';
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Lokasi "' + nama + '" akan dihapus permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e74a3b',
                cancelButtonColor: '#858796',
                confirmButtonText: '<i class="fas fa-trash me-1"></i> Ya, Hapus!',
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
