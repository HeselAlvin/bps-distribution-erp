<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ $appCompany->name ?? config('app.name') }}</title>


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; }
        .navbar-vertical .nav-link-icon { width: 1.25rem; font-size: 1.15rem; }
        .navbar-vertical .nav-link { padding-top: 0.35rem; padding-bottom: 0.35rem; }
    </style>
    @stack('styles')
</head>
<body>
<div class="page">
    {{-- SIDEBAR --}}
    <aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <h1 class="navbar-brand navbar-brand-autodark">
                <a href="{{ route('dashboard') }}" class="text-decoration-none text-white d-flex align-items-center gap-2">
                    <i class="ti ti-building-warehouse fs-2 text-primary"></i>
                    <span class="fs-4 fw-bold text-truncate" style="max-width: 170px;">
                        {{ $appCompany->name ?? 'Sistem Gudang' }}
                    </span>
                </a>
            </h1>

            <div class="collapse navbar-collapse" id="sidebar-menu">
                <ul class="navbar-nav pt-lg-3">
                    {{-- Dashboard --}}
                    <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <span class="nav-link-icon"><i class="ti ti-home"></i></span>
                            <span class="nav-link-title">Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item mt-1">
                        <span class="nav-link disabled text-uppercase fs-6 fw-bold text-secondary py-1">Penjualan & Piutang</span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <span class="nav-link-icon"><i class="ti ti-file-plus"></i></span>
                            <span class="nav-link-title">Buat Faktur Baru</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <span class="nav-link-icon"><i class="ti ti-receipt"></i></span>
                            <span class="nav-link-title">Daftar Faktur & Piutang</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <span class="nav-link-icon"><i class="ti ti-package-off"></i></span>
                            <span class="nav-link-title">Retur Barang Rusak</span>
                        </a>
                    </li>

                    {{-- Gudang & Utang Pabrik --}}
                    <li class="nav-item mt-1">
                        <span class="nav-link disabled text-uppercase fs-6 fw-bold text-secondary py-1">Gudang & Pabrik</span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <span class="nav-link-icon"><i class="ti ti-arrows-exchange"></i></span>
                            <span class="nav-link-title">Stok & Opname</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <span class="nav-link-icon"><i class="ti ti-building-factory-2"></i></span>
                            <span class="nav-link-title">Utang Pabrik</span>
                        </a>
                    </li>

                    {{-- Master Data --}}
                    <li class="nav-item mt-1">
                        <span class="nav-link disabled text-uppercase fs-6 fw-bold text-secondary py-1">Master Data</span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <span class="nav-link-icon"><i class="ti ti-box"></i></span>
                            <span class="nav-link-title">Master Barang</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <span class="nav-link-icon"><i class="ti ti-users"></i></span>
                            <span class="nav-link-title">Master Pelanggan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <span class="nav-link-icon"><i class="ti ti-user-star"></i></span>
                            <span class="nav-link-title">Master Marketing</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <span class="nav-link-icon"><i class="ti ti-truck-delivery"></i></span>
                            <span class="nav-link-title">Master Pabrik</span>
                        </a>
                    </li>

                    {{-- Laporan & Pengaturan --}}
                    <li class="nav-item mt-1">
                        <span class="nav-link disabled text-uppercase fs-6 fw-bold text-secondary py-1">Laporan & Sistem</span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <span class="nav-link-icon"><i class="ti ti-chart-bar"></i></span>
                            <span class="nav-link-title">Omset & Komisi</span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('company-settings.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('company-settings.edit') }}">
                            <span class="nav-link-icon"><i class="ti ti-settings"></i></span>
                            <span class="nav-link-title">Pengaturan Perusahaan</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </aside>

    {{-- TOP NAVBAR & KONTEN UTAMA --}}
    <div class="page-wrapper">
        <header class="navbar navbar-expand-md d-none d-lg-flex d-print-none">
            <div class="container-xl">
                <div class="navbar-nav flex-row order-md-last ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown">
                            <span class="avatar avatar-sm bg-primary-lt fw-bold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </span>
                            <div class="d-none d-xl-block ps-2">
                                <div>{{ auth()->user()->name }}</div>
                                <div class="mt-1 small text-secondary">{{ auth()->user()->email }}</div>
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <a href="{{ route('profile.edit') }}" class="dropdown-item">Profil & Password</a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="collapse navbar-collapse">
                    <span class="text-secondary small">
                        <i class="ti ti-calendar me-1"></i>
                        {{ now()->translatedFormat('l, d F Y') }}
                    </span>
                </div>
            </div>
        </header>

        {{-- Header Halaman --}}
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <h2 class="page-title">@yield('page-title', 'Dashboard')</h2>
                        @hasSection('page-subtitle')
                            <div class="text-secondary mt-1">@yield('page-subtitle')</div>
                        @endif
                    </div>
                    <div class="col-auto ms-auto d-print-none">
                        @yield('page-actions')
                    </div>
                </div>
            </div>
        </div>

        {{-- Isi Halaman --}}
        <div class="page-body">
            <div class="container-xl">
                {{-- Alert Flash Message Otomatis --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div><i class="ti ti-check icon alert-icon"></i></div>
                            <div>{{ session('success') }}</div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div><i class="ti ti-alert-circle icon alert-icon"></i></div>
                            <div>{{ session('error') }}</div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>

        <footer class="footer footer-transparent d-print-none">
            <div class="container-xl">
                <div class="text-center text-secondary small">
                    © {{ date('Y') }} {{ $appCompany->name ?? 'Sistem Gudang' }} — Sistem Operasional Gudang & Pembukuan
                </div>
            </div>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js"></script>
@stack('scripts')
</body>
</html>