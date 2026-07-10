@extends('layouts.karyawan')
@section('title', 'Ganti Password')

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
    .input-group-text {
        background: transparent; border-left: none; cursor: pointer;
        border-radius: 0 12px 12px 0 !important; border: 1px solid #e2e8f0; border-left: none;
    }
    .input-group .form-control { border-right: none; }
</style>
@endpush

@section('content')
<div class="row justify-content-center pb-4">
    <div class="col-md-6 col-12 px-3">

        <div class="header-pwa">
            <a href="{{ route('karyawan.dashboard') }}" class="btn-back"><i class="fas fa-chevron-left"></i></a>
            <h5 class="fw-bold mb-0 ms-3" style="color: #2d3748;">Ganti Password</h5>
        </div>

        <div class="card card-custom p-4 mb-4 bg-white border-0">
            {{-- Icon Header --}}
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 80px; height: 80px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="fa-solid fa-shield-halved fa-2x text-white"></i>
                </div>
                <h6 class="fw-bold text-dark mb-1">Keamanan Akun</h6>
                <p class="text-muted mb-0" style="font-size: 0.8rem;">Ubah password untuk menjaga keamanan akun Anda</p>
            </div>

            <form action="{{ route('karyawan.password.update') }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Password Lama --}}
                <div class="mb-3">
                    <label class="form-label small text-muted fw-bold">Password Lama <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" name="current_password" class="form-control" id="currentPw" placeholder="Masukkan password lama" required>
                        <span class="input-group-text" onclick="togglePw('currentPw', this)">
                            <i class="fa-solid fa-eye-slash text-muted"></i>
                        </span>
                    </div>
                </div>

                {{-- Password Baru --}}
                <div class="mb-3">
                    <label class="form-label small text-muted fw-bold">Password Baru <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" name="password" class="form-control" id="newPw" placeholder="Minimal 6 karakter" required minlength="6">
                        <span class="input-group-text" onclick="togglePw('newPw', this)">
                            <i class="fa-solid fa-eye-slash text-muted"></i>
                        </span>
                    </div>
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mb-4">
                    <label class="form-label small text-muted fw-bold">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" name="password_confirmation" class="form-control" id="confirmPw" placeholder="Ulangi password baru" required>
                        <span class="input-group-text" onclick="togglePw('confirmPw', this)">
                            <i class="fa-solid fa-eye-slash text-muted"></i>
                        </span>
                    </div>
                </div>

                <button type="submit" class="btn btn-submit w-100">
                    <i class="fa-solid fa-lock me-2"></i> UBAH PASSWORD
                </button>
            </form>
        </div>

    </div>
</div>

@push('scripts')
<script>
    function togglePw(id, el) {
        var input = document.getElementById(id);
        var icon = el.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    }
</script>
@endpush
@endsection
