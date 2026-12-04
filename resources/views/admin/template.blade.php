<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - PO. 27 Trans')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <style>
        .admin-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #121212 !important;
            color: #e0e0e0 !important;
        }

        .admin-topbar {
            background-color: #ff6600 !important;
            color: #ffffff !important;
            min-height: 60px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.35);
            z-index: 1030;
        }

        .admin-body {
            display: flex;
            flex: 1;
        }

        .admin-sidebar {
            width: 250px;
            flex-shrink: 0;
            background-color: #181818 !important;
            border-right: 1px solid #2b2b2b;
        }

        .admin-sidebar .nav-link {
            color: #bdbdbd !important;
            border-radius: 8px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s ease;
        }

        .admin-sidebar .nav-link:hover {
            background-color: #252525 !important;
            color: #ffffff !important;
        }

        .admin-sidebar .nav-link.active {
            background-color: #ff6600 !important;
            color: #ffffff !important;
            font-weight: 500;
        }

        .admin-main {
            flex: 1;
            padding: 24px;
            background-color: #121212 !important;
            overflow-x: hidden;
        }

        /* Paksa semua card di area admin jadi gelap ala PO. 27 Trans */
        .admin-main .card,
        .admin-main .card-body,
        .admin-main .card-header,
        .admin-main .card-footer {
            background-color: #1b1b1b !important;
            border-color: #2e2e2e !important;
            color: #e0e0e0 !important;
        }

        .admin-main .card-header {
            background-color: #222222 !important;
            border-bottom: 1px solid #2e2e2e !important;
        }

        @media (max-width: 767.98px) {
            .admin-body {
                flex-direction: column;
            }
            .admin-sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #2b2b2b;
            }
        }
    </style>
</head>
<body>
<div class="admin-wrapper">

    <!-- Topbar -->
    <header class="admin-topbar px-4 py-2 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2 fw-bold fs-5">
            <i class="bi bi-bus-front-fill"></i>
            <span>PO. 27 Trans — Admin</span>
        </div>

        <!-- Tombol Beranda & Logout di sebelah kanan -->
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('home') }}" class="btn btn-sm btn-dark text-white px-3">
                <i class="bi bi-house-door me-1"></i> Beranda
            </a>

            @if (Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-dark text-warning border-warning px-3">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            @else
                <a href="{{ url('/') }}" class="btn btn-sm btn-dark text-warning border-warning px-3"
                   onclick="event.preventDefault(); localStorage.removeItem('api_token'); localStorage.removeItem('token'); window.location.href='{{ route('home') }}';">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            @endif
        </div>
    </header>

    <div class="admin-body">
        <!-- Sidebar -->
        <aside class="admin-sidebar p-3">
            <div class="text-uppercase small text-secondary fw-semibold px-2 mb-3" style="letter-spacing: 0.5px;">
                Admin Menu
            </div>
            <ul class="nav flex-column gap-2">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.projects.index') }}" class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                        <i class="bi bi-kanban"></i>
                        <span>Data Project</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.articles.index') }}" class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                        <i class="bi bi-newspaper"></i>
                        <span>Artikel / Berita</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.company-profile.index') }}" class="nav-link {{ request()->routeIs('admin.company-profile.*') ? 'active' : '' }}">
                        <i class="bi bi-building"></i>
                        <span>Profil Perusahaan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                        <i class="bi bi-grid"></i>
                        <span>Produk / Layanan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.galleries.index') }}" class="nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                        <i class="bi bi-images"></i>
                        <span>Galeri</span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Konten Utama -->
        <main class="admin-main">
            @yield('content')
        </main>
    </div>

</div>

@stack('scripts')
</body>
</html>