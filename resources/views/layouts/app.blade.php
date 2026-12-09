<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kehadiran Siswa')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
        }
        .sidebar {
            min-height: 100vh;
            background: #1e3a8a;
        }
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
        }
        .sidebar a:hover {
            background: #2563eb;
        }
        .content {
            padding: 25px;
        }
        .menu-title {
            color: #bfdbfe;
            font-size: 13px;
            margin: 20px 10px 8px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <aside class="col-md-2 sidebar p-3">
            <h5 class="text-white mb-4">Kehadiran Siswa</h5>

            <div class="menu-title">MENU UTAMA</div>

            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('kelas.index') }}">Data Kelas</a>
            <a href="{{ route('siswa.index') }}">Data Siswa</a>
            <a href="{{ route('kehadiran.index') }}">Data Kehadiran</a>
            <a href="{{ route('laporan.index') }}">Rekap & Laporan</a>

            <div class="menu-title">AKUN</div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger w-100 mt-2">
                    Logout
                </button>
            </form>
        </aside>

        <main class="col-md-10 content">

            <div class="bg-white rounded shadow-sm p-3 mb-4">
                <h5 class="mb-0">Sistem Informasi Kehadiran Siswa</h5>
                <small class="text-muted">
                    Selamat datang, {{ Auth::user()->name }}
                </small>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')

        </main>

    </div>
</div>

</body>
</html>