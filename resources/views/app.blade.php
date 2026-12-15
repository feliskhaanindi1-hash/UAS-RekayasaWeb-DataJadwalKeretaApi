<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Jadwal Kereta Api') | Rekayasa Web SI UNPAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root {
            --biru-tua: #0f2942;
            --biru-tua-hover: #1e3a8a;
            --biru-muda: #38bdf8;
            --biru-muda-bg: #e0f2fe;
            --biru-soft: #f0f9ff;
        }
        body {
            background-color: var(--biru-soft);
            color: var(--biru-tua);
        }
        body.admin-full-body {
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        .navbar-biru-tua {
            background-color: var(--biru-tua) !important;
            border-bottom: 2px solid var(--biru-muda);
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: .3px;
            color: #ffffff !important;
        }
        .navbar-biru-tua .nav-link {
            color: #bae6fd !important;
            font-weight: 500;
            border-radius: 6px;
            padding: 0.45rem 0.8rem !important;
            transition: all 0.15s ease;
        }
        .navbar-biru-tua .nav-link:hover,
        .navbar-biru-tua .nav-link.active {
            color: var(--biru-tua) !important;
            background-color: var(--biru-muda-bg);
        }
        .btn-biru-muda {
            background-color: var(--biru-muda-bg);
            color: var(--biru-tua);
            border: 1px solid #7dd3fc;
        }
        .btn-biru-muda:hover {
            background-color: var(--biru-muda);
            color: var(--biru-tua);
        }
        .btn-outline-biru-muda {
            color: #e0f2fe;
            border: 1px solid #7dd3fc;
            background-color: transparent;
        }
        .btn-outline-biru-muda:hover {
            background-color: var(--biru-muda-bg);
            color: var(--biru-tua);
        }
        .btn-biru-tua {
            background-color: var(--biru-tua);
            border-color: var(--biru-tua);
            color: #ffffff;
        }
        .btn-biru-tua:hover {
            background-color: var(--biru-tua-hover);
            border-color: var(--biru-tua-hover);
            color: #ffffff;
        }
        .btn-outline-biru-tua {
            border-color: var(--biru-tua);
            color: var(--biru-tua);
            background-color: transparent;
        }
        .btn-outline-biru-tua:hover {
            background-color: var(--biru-tua);
            color: #ffffff;
        }
        .table-img {
            width: 70px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
        }
    </style>
    @stack('styles')
</head>
@php $isAdminLayout = trim($__env->yieldContent('admin_mode')) === '1' || request()->routeIs('jadwal.*'); @endphp
<body class="d-flex flex-column min-vh-100 {{ $isAdminLayout ? 'admin-full-body' : '' }}">

    @unless($isAdminLayout)
    <nav class="navbar navbar-expand-lg navbar-dark navbar-biru-tua shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                🚆 KAI Schedule | SI UNPAM
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Jadwal Publik</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('stasiun.favorit') ? 'active' : '' }}" href="{{ route('stasiun.favorit') }}">Stasiun Favorit</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('rute.populer') ? 'active' : '' }}" href="{{ route('rute.populer') }}">Rute Populer</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('jalur.krl') ? 'active' : '' }}" href="{{ route('jalur.krl') }}">Jalur</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}" href="{{ route('jadwal.index') }}">Kelola Jadwal (Admin)</a>
                        </li>
                    @endauth
                </ul>
                <div class="d-flex align-items-center gap-2">
                    @auth
                        <span class="small me-2" style="color: #e0f2fe;">Halo, <strong>{{ Auth::user()->name }}</strong></span>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-biru-muda btn-sm">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-biru-muda btn-sm fw-semibold">Login Admin</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
    @endunless

    <main class="{{ $isAdminLayout ? 'container-fluid p-0 m-0 flex-grow-1' : 'container my-4 flex-grow-1' }}">
        @if(session('success'))
            <div class="alert alert-dismissible fade show border-0 shadow-sm {{ $isAdminLayout ? 'm-3 mb-0' : '' }}" style="background-color: #e0f2fe; color: #0f2942;" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    @unless($isAdminLayout)
    <footer class="bg-white py-3 mt-auto" style="border-top: 1px solid #bae6fd;">
        <div class="container d-flex flex-wrap justify-content-between small text-muted">
            <span>2026 &copy; Prodi Sistem Informasi - Feliskha Dwi Anindi (251011700445)</span>
            <span>Universitas Pamulang</span>
        </div>
    </footer>
    @endunless

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    @stack('scripts')
</body>
</html>