<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Karyawan - E-Presensi</title>
    <!-- Modern Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
            margin: 0;
        }
        .register-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 24px;
            box-shadow: 0 20px 45px rgba(0,0,0,0.25);
            backdrop-filter: blur(15px);
            padding: 2.5rem;
            width: 100%;
            max-width: 500px;
        }
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.85rem;
            font-weight: 700;
            border-radius: 14px;
            color: white;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(102,126,234,0.3);
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(102,126,234,0.4);
            color: white;
        }
        .form-label {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #4a5568;
            margin-bottom: 0.5rem;
        }
        .form-control {
            border-radius: 12px;
            padding: 0.85rem;
            border: 1.5px solid #edf2f7;
            background: #f8fafc;
        }
        .form-control:focus {
            background: white;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102,126,234,0.1);
        }
        .input-group-text {
            background: #f8fafc;
            border: 1.5px solid #edf2f7;
            border-right: none;
            border-radius: 12px 0 0 12px;
            color: #a0aec0;
        }
        .input-group .form-control {
            border-left: none;
            border-radius: 0 12px 12px 0;
        }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="text-center mb-4">
            <h3 class="fw-bold mb-1" style="color: #2d3748;">Daftar Karyawan</h3>
            <p class="text-muted small">Silakan lengkapi data diri Anda</p>
        </div>
        
        @if ($errors->any())
            <div class="alert alert-danger px-3 py-2 mb-3 border-0 shadow-sm" style="border-radius: 14px; background: #fff5f5; color: #c53030;">
                <ul class="mb-0 ps-3" style="font-size: 0.8rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div class="row g-3 mb-3">
                <div class="col-md-12">
                    <label class="form-label">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                        <input type="text" class="form-control" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap sesuai KTP">
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nomor Induk Karyawan (NIK)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-id-card"></i></span>
                        <input type="text" class="form-control" name="nik" value="{{ old('nik') }}" required placeholder="NIK 16 digit">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jabatan</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-briefcase"></i></span>
                        <input type="text" class="form-control" name="jabatan" value="{{ old('jabatan') }}" required placeholder="Contoh: Staff IT">
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Instansi</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                    <input type="email" class="form-control" name="email" value="{{ old('email') }}" required placeholder="email@perusahaan.com">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor WhatsApp</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                    <input type="text" class="form-control" name="no_hp" value="{{ old('no_hp') }}" required placeholder="08xxxxxxxxxx">
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" class="form-control" name="password" required placeholder="Minimal 8 karakter">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-shield-halved"></i></span>
                        <input type="password" class="form-control" name="password_confirmation" required placeholder="Ulangi password">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn w-100 btn-custom mb-3">Daftar Akun Karyawan</button>
            <div class="text-center">
                <small class="text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: #667eea;">Masuk Sekarang</a></small>
            </div>
        </form>
    </div>
</body>
</html>
