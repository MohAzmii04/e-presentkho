<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title') - E-Presensi</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6fc; padding-bottom: 70px; }
        .mobile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: white;
            box-shadow: 0 -2px 15px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-around;
            padding: 12px 0;
            z-index: 1000;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }
        .nav-item {
            text-align: center;
            color: #ccc;
            text-decoration: none;
            flex: 1;
            font-size: 0.75rem;
            transition: all 0.3s;
        }
        .nav-item i { font-size: 1.3rem; display: block; margin-bottom: 3px; }
        .nav-item.active { color: #667eea; font-weight: 600; transform: translateY(-2px); }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
    </style>
    @stack('styles')
</head>
<body>
    <div class="mobile-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-0 fw-bold">E-Presensi</h5>
            <small class="text-white-50">App Karyawan</small>
        </div>
        <div class="dropdown">
            @if(Auth::user()->karyawan && Auth::user()->karyawan->photo)
                <img src="{{ asset('storage/' . Auth::user()->karyawan->photo) }}" width="45" class="rounded-circle border border-2 shadow-sm dropdown-toggle" style="height:45px; object-fit:cover; cursor:pointer;" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random" width="45" class="rounded-circle border border-2 shadow-sm dropdown-toggle" style="cursor:pointer;" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            @endif
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2" aria-labelledby="profileDropdown" style="border-radius: 14px; overflow: hidden; min-width: 220px;">
                <li class="px-3 py-2 border-bottom" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <span class="text-white fw-bold d-block" style="font-size: 0.9rem;">{{ Auth::user()->name }}</span>
                    <small class="text-white-50">{{ Auth::user()->email }}</small>
                </li>
                <li>
                    <a class="dropdown-item py-2 px-3" href="{{ route('karyawan.profile') }}">
                        <i class="fa-solid fa-user-pen me-2 text-primary"></i> Edit Profil
                    </a>
                </li>
                <li>
                    <a class="dropdown-item py-2 px-3" href="{{ route('karyawan.password') }}">
                        <i class="fa-solid fa-key me-2 text-warning"></i> Ganti Password
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 px-3 text-danger">
                            <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <div class="container pb-5">
        @yield('content')
    </div>

    <!-- Bottom Navigation -->
    <div class="bottom-nav">
        <a href="{{ route('karyawan.dashboard') }}" class="nav-item {{ request()->routeIs('karyawan.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i>
            Home
        </a>
        <a href="{{ route('absen.create') }}" class="nav-item {{ request()->routeIs('absen.create') ? 'active' : '' }}">
            <i class="fa-solid fa-camera"></i>
            Absen
        </a>
        <a href="{{ route('karyawan.izin') }}" class="nav-item {{ request()->routeIs('karyawan.izin') ? 'active' : '' }}">
            <i class="fa-solid fa-calendar-check"></i>
            Izin
        </a>
        <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        <a href="#" class="nav-item text-danger" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            Logout
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: {!! json_encode(session('success')) !!},
                    confirmButtonColor: '#667eea',
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: {!! json_encode(session('error')) !!},
                    confirmButtonColor: '#667eea',
                });
            @endif

            @if($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan!',
                    html: '<ul style="text-align:left">{!! implode('', array_map(fn($e) => '<li>'.$e.'</li>', $errors->all())) !!}</ul>',
                    confirmButtonColor: '#667eea',
                });
            @endif

            @if(session('warning'))
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan!',
                    text: {!! json_encode(session('warning')) !!},
                    confirmButtonColor: '#667eea',
                });
            @endif
        });
    </script>
    @stack('scripts')
</body>
</html>
