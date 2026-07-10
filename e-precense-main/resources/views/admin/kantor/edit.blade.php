@extends('layouts.admin')
@section('title', 'Edit Lokasi Kantor')
@section('page_heading', 'Edit Lokasi')

@section('content')
<div class="row">
    <div class="col-xl-8 col-lg-10">
        <div class="card shadow mb-4 border-0">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 fw-bold" style="color: #667eea;">Form Edit Data Kantor</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('kantor.update', $kantor->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Kantor / Cabang</label>
                        <input type="text" name="nama_kantor" class="form-control @error('nama_kantor') is-invalid @enderror" value="{{ old('nama_kantor', $kantor->nama_kantor) }}" required>
                        @error('nama_kantor')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Latitude (Garis Lintang)</label>
                            <input type="text" name="latitude" class="form-control @error('latitude') is-invalid @enderror" value="{{ old('latitude', $kantor->latitude) }}" required>
                            @error('latitude')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Longitude (Garis Bujur)</label>
                            <input type="text" name="longitude" class="form-control @error('longitude') is-invalid @enderror" value="{{ old('longitude', $kantor->longitude) }}" required>
                            @error('longitude')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Radius Absen (Meter)</label>
                            <input type="number" name="radius" class="form-control @error('radius') is-invalid @enderror" value="{{ old('radius', $kantor->radius) }}" required>
                            @error('radius')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Jam Masuk (Batas Telat)</label>
                            <input type="time" name="jam_masuk" class="form-control @error('jam_masuk') is-invalid @enderror" value="{{ old('jam_masuk', \Carbon\Carbon::parse($kantor->jam_masuk)->format('H:i')) }}" required>
                            @error('jam_masuk')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Jam Keluar (Batas Akhir)</label>
                            <input type="time" name="jam_keluar" class="form-control @error('jam_keluar') is-invalid @enderror" value="{{ old('jam_keluar', \Carbon\Carbon::parse($kantor->jam_keluar)->format('H:i')) }}" required>
                            @error('jam_keluar')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3">{{ old('alamat', $kantor->alamat) }}</textarea>
                        @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary px-4 shadow-sm" style="background:#667eea; border:none;">Update Lokasi</button>
                    <a href="{{ route('kantor.index') }}" class="btn btn-light px-4 ms-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
