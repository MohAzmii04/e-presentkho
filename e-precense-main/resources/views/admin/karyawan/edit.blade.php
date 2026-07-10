@extends('layouts.admin')
@section('title', 'Edit Karyawan')
@section('page_heading', 'Edit Data Karyawan')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4 border-0">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 fw-bold" style="color: #667eea;">Form Edit Karyawan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('karyawan.update', $karyawan->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <h5 class="fw-bold mb-3 border-bottom pb-2">Data Login</h5>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $karyawan->user->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Email <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $karyawan->user->email) }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4 row">
                        <label class="col-sm-3 col-form-label">Password Baru</label>
                        <div class="col-sm-9">
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" minlength="6">
                            <small class="text-muted">Abaikan jika tidak ingin mengubah password.</small>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <h5 class="fw-bold mb-3 border-bottom pb-2">Profil Karyawan</h5>
                    
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">NIK <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik', $karyawan->nik) }}" required>
                            @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Jabatan <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="jabatan" class="form-control @error('jabatan') is-invalid @enderror" value="{{ old('jabatan', $karyawan->jabatan) }}" required>
                            @error('jabatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">No Handphone <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $karyawan->no_hp) }}" required>
                            @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4 row align-items-center">
                        <label class="col-sm-3 col-form-label">Foto Profil</label>
                        <div class="col-sm-7">
                            <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*">
                            <small class="text-muted">Format: JPG/PNG, Max: 2MB. Abaikan jika tidak diubah.</small>
                            @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-sm-2 text-center">
                            @if($karyawan->photo)
                                <img src="{{ asset('storage/' . $karyawan->photo) }}" width="50" class="rounded-circle border" style="height:50px; object-fit:cover;">
                            @endif
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('karyawan.index') }}" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-primary" style="background: #667eea; border:none;">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
