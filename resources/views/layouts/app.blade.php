<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Klinik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #0d6efd;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
            color: white;
        }

        .sidebar-brand {
            display: block;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            color: white;
            text-decoration: none;
            margin-bottom: 30px;
        }

        .sidebar .nav-link {
            color: white;
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .sidebar .nav-link.active {
            background-color: white;
            color: #0d6efd !important;
            font-weight: bold;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px;
            min-height: calc(100vh - 60px); 
        }

        .user-section {
            position: absolute;
            bottom: 20px;
            width: 100%;
            padding: 0 15px;
        }

        .user-name {
            text-align: center;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .logout-btn {
            width: 100%;
        }

        .footer {
            margin-left: 250px;
            background-color: #fff;
            border-top: 1px solid #e1e1e1;
            color: #888;
            text-align: center;
            padding: 15px 0;
            font-size: 15px;
        }
    </style>
</head>

<body>
    <div class="sidebar">

        <a href="{{ route('pasien.index') }}" class="sidebar-brand">
            <i class="bi bi-heart-pulse"></i> qb Klinik
        </a>

        <nav class="nav flex-column">

            <a href="{{ route('pasien.index') }}"
                class="nav-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> Pasien
            </a>

            <a href="{{ route('dokter.index') }}"
                class="nav-link {{ request()->routeIs('dokter.*') ? 'active' : '' }}">
                <i class="bi bi-person-heart"></i> Dokter
            </a>

            <a href="{{ route('obat.index') }}"
                class="nav-link {{ request()->routeIs('obat.*') ? 'active' : '' }}">
                <i class="bi bi-capsule"></i> Obat
            </a>

            <a href="{{ route('pemeriksaan.index') }}"
                class="nav-link {{ request()->routeIs('pemeriksaan.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-data"></i> Pemeriksaan
            </a>

        </nav>

        <div class="user-section">

            <div class="user-name">
                {{ auth()->user()->name }}
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger logout-btn">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>

        </div>

    </div>

    <div class="main-content">

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')

    </div>

    <footer class="footer">
        &copy;2026  qb Klinik. Semua hak dilindungi undang-undang.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>