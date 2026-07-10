<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - E-Presensi Admin</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fc; }
        .sidebar { min-height: 100vh; background: #667eea; color: #fff; transition: all 0.3s; }
        .sidebar .nav-link { color: rgba(255,255,255,0.8); padding: 12px 20px; border-radius: 8px; margin: 4px 15px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,0.1); color: #fff; font-weight: 600; }
        .sidebar .nav-link i { width: 20px; text-align: center; margin-right: 10px; }
        .topbar { background: #fff; box-shadow: 0 .15rem 1.75rem 0 rgba(58,59,69,.15); }
        .content { width: 100%; transition: all 0.3s; }
        .card { border: none; box-shadow: 0 .15rem 1.75rem 0 rgba(58,59,69,.05); border-radius: .5rem; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar d-flex flex-column py-4" style="width: 260px;">
            <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none px-4 mb-4 fs-4 fw-bold">
                <i class="fa-solid fa-fingerprint me-2"></i> E-Presensi
            </a>
            <ul class="nav flex-column mb-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-house"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item mt-3 mb-1 px-4 text-uppercase text-white-50" style="font-size: 0.75rem; font-weight:700;">Master Data</li>
                <li class="nav-item">
                    <a href="{{ route('karyawan.index') }}" class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-users"></i> Data Karyawan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('kantor.index') }}" class="nav-link {{ request()->routeIs('kantor.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-building"></i> Lokasi Kantor
                    </a>
                </li>
                <li class="nav-item mt-3 mb-1 px-4 text-uppercase text-white-50" style="font-size: 0.75rem; font-weight:700;">Monitoring</li>
                <li class="nav-item">
                    <a href="{{ route('admin.absensi') }}" class="nav-link {{ request()->routeIs('admin.absensi') ? 'active' : '' }}">
                        <i class="fa-solid fa-calendar-check"></i> Riwayat Absensi
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.izin.index') }}" class="nav-link {{ request()->routeIs('admin.izin.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-clipboard-list"></i> Pengajuan Izin
                    </a>
                </li>
               </li>
                <li class="nav-item mt-3 mb-1 px-4 text-uppercase text-white-50" style="font-size: 0.75rem; font-weight:700;">Reporting</li>
                <li class="nav-item">
                    <a href="{{ route('admin.laporan.index') }}" class="nav-link {{ request()->routeIs('admin.laporan') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-excel"></i> Laporan
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="content flex-grow-1">
            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light topbar mb-4 static-top px-4 py-3">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-dark fw-bold" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="me-2 d-none d-lg-inline">{{ Auth::user()->name }}</span>
                            <img class="img-profile rounded-circle" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=667eea&color=fff" width="35">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow animated--grow-in border-0" aria-labelledby="userDropdown">
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i> Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <!-- Page Content -->
            <div class="container-fluid px-4 py-2">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800 fw-bold">@yield('page_heading')</h1>
                </div>
                @yield('content')
            </div>
            
            <footer class="text-center py-4 text-muted mt-5 font-size-sm">
                <small>&copy; {{ date('Y') }} E-Presensi System. All rights reserved.</small>
            </footer>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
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

            @if(session('import_errors'))
                Swal.fire({
                    icon: 'warning',
                    title: 'Beberapa Data Dilewati',
                    html: '<ul style="text-align:left">@foreach(session('import_errors') as $ie)<li>{{ $ie }}</li>@endforeach</ul>',
                    confirmButtonColor: '#667eea',
                });
            @endif
        });
    </script>
    @stack('scripts')
</body>
</html>
