@extends('layouts.admin')
@section('title', 'Data Karyawan')
@section('page_heading', 'Manajemen Data Karyawan')

@section('content')



<div class="card shadow mb-4 border-0">
    <div class="card-header py-3 bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <h6 class="m-0 fw-bold" style="color: #667eea;">Daftar Karyawan</h6>
        <div class="d-flex flex-wrap gap-2">
            {{-- Tombol Download Template --}}
            <a href="{{ route('karyawan.download-template') }}"
               class="btn btn-sm btn-outline-success d-flex align-items-center gap-1"
               title="Download template Excel untuk import">
                <i class="fas fa-file-excel"></i> Template Excel
            </a>
            {{-- Tombol Import --}}
            <button type="button" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1"
                    data-bs-toggle="modal" data-bs-target="#importModal" title="Import data dari Excel">
                <i class="fas fa-file-upload"></i> Import Excel
            </button>
            {{-- Tombol Tambah Manual --}}
            <a href="{{ route('karyawan.create') }}"
               class="btn btn-sm d-flex align-items-center gap-1"
               style="background: #667eea; border:none; color:#fff;">
                <i class="fas fa-plus fa-sm"></i> Tambah Karyawan
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>No HP</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($karyawans as $karyawan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($karyawan->photo)
                                <img src="{{ asset('storage/' . $karyawan->photo) }}" width="50" class="rounded-circle" style="height:50px; object-fit:cover;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($karyawan->user->name) }}&background=random" width="50" class="rounded-circle">
                            @endif
                        </td>
                        <td>{{ $karyawan->nik }}</td>
                        <td>{{ $karyawan->user->name }}</td>
                        <td>{{ $karyawan->jabatan }}</td>
                        <td>{{ $karyawan->no_hp }}</td>
                        <td>
                            @if($karyawan->user->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                            <br>
                            @if($karyawan->face_embedding)
                                <small class="text-success fw-bold"><i class="fas fa-check-circle me-1"></i> Wajah Terdaftar</small>
                            @else
                                <small class="text-danger fw-bold"><i class="fas fa-times-circle me-1"></i> Wajah Belum Ada</small>
                            @endif
                        </td>
                        <td class="text-center">
                            <form action="{{ route('karyawan.toggle-status', $karyawan->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-{{ $karyawan->user->is_active ? 'secondary' : 'success' }} btn-sm" title="{{ $karyawan->user->is_active ? 'Non-aktifkan' : 'Aktifkan/Verifikasi' }}">
                                    <i class="fas fa-{{ $karyawan->user->is_active ? 'user-slash' : 'user-check' }}"></i>
                                </button>
                            </form>
                            <a href="{{ route('karyawan.edit', $karyawan->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('karyawan.destroy', $karyawan->id) }}" method="POST" class="d-inline form-delete">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm btn-delete" title="Hapus" data-nama="{{ $karyawan->user->name }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada data karyawan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ===== MODAL IMPORT EXCEL ===== --}}
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0 pb-0" style="background: linear-gradient(135deg, #667eea, #764ba2); border-radius: .5rem .5rem 0 0;">
                <h5 class="modal-title text-white fw-bold" id="importModalLabel">
                    <i class="fas fa-file-upload me-2"></i> Import Data Karyawan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                {{-- Info panduan --}}
                <div class="alert alert-info d-flex gap-2 align-items-start py-2 mb-3" style="font-size:.875rem;">
                    <i class="fas fa-info-circle mt-1 flex-shrink-0"></i>
                    <div>
                        Pastikan file sesuai format template. Kolom wajib: <strong>nik, nama, email</strong>.
                        Kolom opsional: <strong>password</strong> (default: <code>karyawan123</code>), <strong>jabatan</strong>, <strong>no_hp</strong>.
                        <br>
                        <a href="{{ route('karyawan.download-template') }}" class="fw-bold text-primary">
                            <i class="fas fa-download me-1"></i>Download Template Excel
                        </a>
                    </div>
                </div>

                <form action="{{ route('karyawan.import') }}" method="POST" enctype="multipart/form-data" id="importForm">
                    @csrf

                    {{-- Drop zone --}}
                    <div id="dropZone" class="border border-2 border-dashed rounded-3 p-4 text-center mb-3"
                         style="border-color:#667eea !important; background:#f8f9ff; cursor:pointer; transition:.2s;"
                         onclick="document.getElementById('file_excel').click()"
                         ondragover="handleDragOver(event)"
                         ondragleave="handleDragLeave(event)"
                         ondrop="handleDrop(event)">
                        <i class="fas fa-cloud-upload-alt fa-3x mb-2" style="color:#667eea;"></i>
                        <p class="mb-1 fw-semibold" style="color:#667eea;">Klik atau seret file ke sini</p>
                        <p class="text-muted mb-0" style="font-size:.8rem;">Format: .xlsx, .xls, .csv — Maks. 5 MB</p>
                    </div>

                    {{-- File info --}}
                    <div id="fileInfo" class="d-none alert alert-success d-flex align-items-center gap-2 py-2 mb-3">
                        <i class="fas fa-file-excel text-success fa-lg flex-shrink-0"></i>
                        <span id="fileName" class="fw-semibold"></span>
                        <button type="button" class="btn btn-sm btn-outline-danger ms-auto py-0" onclick="clearFile()" title="Hapus file">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <input type="file" id="file_excel" name="file_excel"
                           accept=".xlsx,.xls,.csv" class="d-none"
                           onchange="handleFileSelect(this)">
                </form>
            </div>

            <div class="modal-footer border-0 pt-0 px-4 pb-4">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                <button type="button" class="btn text-white fw-semibold px-4" id="btnImport"
                        style="background: linear-gradient(135deg, #667eea, #764ba2); border:none;"
                        onclick="submitImport()">
                    <i class="fas fa-upload me-1"></i> Import Sekarang
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // SweetAlert2 konfirmasi hapus
    document.querySelectorAll('.btn-delete').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var form = this.closest('form');
            var nama = this.getAttribute('data-nama') || 'data ini';
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: 'Data "' + nama + '" akan dihapus permanen!',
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

    function handleFileSelect(input) {
        if (input.files.length > 0) showFile(input.files[0]);
    }

    function showFile(file) {
        document.getElementById('fileName').textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
        document.getElementById('fileInfo').classList.remove('d-none');
        document.getElementById('dropZone').classList.add('d-none');
    }

    function clearFile() {
        document.getElementById('file_excel').value = '';
        document.getElementById('fileInfo').classList.add('d-none');
        document.getElementById('dropZone').classList.remove('d-none');
    }

    function handleDragOver(e) {
        e.preventDefault();
        document.getElementById('dropZone').style.background = '#e9ecff';
    }

    function handleDragLeave(e) {
        document.getElementById('dropZone').style.background = '#f8f9ff';
    }

    function handleDrop(e) {
        e.preventDefault();
        handleDragLeave(e);
        const file = e.dataTransfer.files[0];
        if (file) {
            const dt = new DataTransfer();
            dt.items.add(file);
            document.getElementById('file_excel').files = dt.files;
            showFile(file);
        }
    }

    function submitImport() {
        const fileInput = document.getElementById('file_excel');
        if (!fileInput.files.length) {
            Swal.fire({
                icon: 'warning',
                title: 'File Belum Dipilih',
                text: 'Pilih file Excel/CSV terlebih dahulu!',
                confirmButtonColor: '#667eea',
            });
            return;
        }
        const btn = document.getElementById('btnImport');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memproses...';
        document.getElementById('importForm').submit();
    }
</script>
@endpush

@endsection
