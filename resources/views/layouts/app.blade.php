<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Kehadiran Karyawan - AAS PBO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .card { border: none; border-radius: 14px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        .page-title { font-weight: 600; }
        .table thead { background: #eef1f7; }
        .btn { border-radius: 8px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ session('auth_type') === 'karyawan' ? route('dashboard') : route('divisi.index') }}">
                <i class="bi bi-clock-history me-1"></i> Kehadiran Karyawan
            </a>
            <div class="navbar-nav me-auto">
                @if(session('auth_type') === 'admin')
                    <a class="nav-link" href="{{ route('divisi.index') }}">Divisi</a>
                    <a class="nav-link" href="{{ route('karyawan.index') }}">Karyawan</a>
                    <a class="nav-link" href="{{ route('kehadiran.index') }}">Kehadiran</a>
                    <a class="nav-link" href="{{ route('rekap.index') }}">Rekap</a>
                @elseif(session('auth_type') === 'karyawan')
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard Saya</a>
                @endif
            </div>
            @if(session('auth_type'))
                <div class="d-flex align-items-center">
                    <span class="text-light me-3"><i class="bi bi-person-circle me-1"></i>{{ session('auth_nama') }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-outline-light">Logout</button>
                    </form>
                </div>
            @endif
        </div>
    </nav>

    <div class="container pb-5">
        @if(session('success'))
            <div class="alert alert-success"><i class="bi bi-check-circle me-1"></i>{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>