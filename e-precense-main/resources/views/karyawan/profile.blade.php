@extends('layouts.karyawan')
@section('title', 'Edit Profil')

@push('styles')
<style>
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
    .form-control { border-radius: 12px; padding: 12px 15px; border: 1px solid #e2e8f0; font-size: 0.9rem; }
    .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,0.1); }
    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white; border-radius: 16px; font-weight: bold; border: none; padding: 15px; font-size: 1.05rem;
        box-shadow: 0 10px 25px rgba(102,126,234,0.4); transition: 0.3s;
    }
    .btn-submit:active { transform: translateY(3px); box-shadow: 0 5px 15px rgba(102,126,234,0.3); }
    .photo-preview {
        width: 100px; height: 100px; border-radius: 50%; object-fit: cover;
        border: 3px solid #667eea; box-shadow: 0 5px 20px rgba(102,126,234,0.2);
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center pb-4">
    <div class="col-md-6 col-12 px-3">

        <div class="header-pwa">
            <a href="{{ route('karyawan.dashboard') }}" class="btn-back"><i class="fas fa-chevron-left"></i></a>
            <h5 class="fw-bold mb-0 ms-3" style="color: #2d3748;">Edit Profil</h5>
        </div>

        <div class="card card-custom p-4 mb-4 bg-white border-0">
            <form action="{{ route('karyawan.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Preview Foto --}}
                <div class="text-center mb-4">
                    @if($karyawan && $karyawan->photo)
                        <img src="{{ asset('storage/' . $karyawan->photo) }}" class="photo-preview mb-2" id="photoPreview">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=667eea&color=fff&size=100" class="photo-preview mb-2" id="photoPreview">
                    @endif
                    <br>
                    <label for="photo" class="btn btn-sm btn-outline-primary mt-2" style="border-radius: 10px; cursor: pointer;">
                        <i class="fas fa-camera me-1"></i> Ganti Foto
                    </label>
                    <input type="file" name="photo" id="photo" class="d-none" accept="image/*" onchange="previewImage(this)">
                    <p class="text-muted mt-1" style="font-size: 0.72rem;">JPG/PNG, Maks 2MB</p>
                </div>

                {{-- Nama --}}
                <div class="mb-3">
                    <label class="form-label small text-muted fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>

                {{-- Email (readonly) --}}
                <div class="mb-3">
                    <label class="form-label small text-muted fw-bold">Email</label>
                    <input type="email" class="form-control" value="{{ $user->email }}" disabled style="background: #f7fafc;">
                    <small class="text-muted" style="font-size: 0.72rem;">Email tidak bisa diubah.</small>
                </div>

                {{-- NIK (readonly) --}}
                <div class="mb-3">
                    <label class="form-label small text-muted fw-bold">NIK</label>
                    <input type="text" class="form-control" value="{{ $karyawan ? $karyawan->nik : '-' }}" disabled style="background: #f7fafc;">
                </div>

                {{-- No HP --}}
                <div class="mb-3">
                    <label class="form-label small text-muted fw-bold">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $karyawan ? $karyawan->no_hp : '') }}" placeholder="08xxxxxxxxxx">
                </div>

                {{-- Jabatan (readonly) --}}
                <div class="mb-4">
                    <label class="form-label small text-muted fw-bold">Jabatan</label>
                    <input type="text" class="form-control" value="{{ $karyawan ? $karyawan->jabatan : '-' }}" disabled style="background: #f7fafc;">
                </div>

                <button type="submit" class="btn btn-submit w-100">
                    <i class="fa-solid fa-floppy-disk me-2"></i> SIMPAN PERUBAHAN
                </button>
            </form>
        </div>

    </div>
</div>

@push('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('photoPreview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
@endsection
