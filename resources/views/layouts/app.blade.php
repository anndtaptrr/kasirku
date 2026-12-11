
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'KasirKu')</title>

    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}">

    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/apexcharts/apexcharts.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/flatpickr/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar-wrapper" id="sidebar">

        <a href="{{ route('categories.index') }}" class="sidebar-brand">
            <i class="bi bi-shop"></i>
            <span>KasirKu</span>
        </a>

        <div class="flex-grow-1 overflow-y-auto">

            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Menu Utama</div>

                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('dashboard') }}"
                        class="sidebar-menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('categories.index') }}"
                           class="sidebar-menu-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                            <i class="bi bi-tags-fill"></i>
                            <span>Kategori</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item">
                        <a href="{{ route('products.index') }}" class="sidebar-menu-link">
                            <i class="bi bi-box-seam"></i>
                            <span>Produk</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item">
                        <a href="{{ route('suppliers.index') }}" class="sidebar-menu-link">
                            <i class="bi bi-truck"></i>
                            <span>Supplier</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('expenses.index') }}"
                        class="sidebar-menu-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                            <i class="bi bi-wallet2"></i>
                            <span>Pengeluaran</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">Transaksi</div>

                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('transactions.create') }}" class="sidebar-menu-link">
                            <i class="bi bi-cart-check"></i>
                            <span>Kasir</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item">
                        <a href="{{ route('transactions.index') }}" class="sidebar-menu-link">
                            <i class="bi bi-receipt"></i>
                            <span>Riwayat Transaksi</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item">
                        <a href="{{ route('stock-movements.index') }}" class="sidebar-menu-link">
                            <i class="bi bi-arrow-left-right"></i>
                            <span>Pergerakan Stok</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('reports.sales') }}"
                        class="sidebar-menu-link {{ request()->routeIs('reports.sales') ? 'active' : '' }}">
                            <i class="bi bi-graph-up-arrow"></i>
                            <span>Laporan Penjualan</span>
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <div class="sidebar-profile">
            <img src="{{ asset('assets/images/avatar.png') }}"
                 alt="Administrator"
                 class="sidebar-profile-img">

            <div class="sidebar-profile-info">
                <div class="sidebar-profile-name">Administrator</div>
                <div class="sidebar-profile-email">KasirKu</div>
            </div>
        </div>

    </div>

    <!-- Main Content -->
    <div class="main-wrapper">

        <!-- Navbar -->
        <header class="navbar-custom">

            <div class="navbar-left">
                <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
                        id="desktop-sidebar-toggle">
                    <i class="bi bi-chevron-bar-left"></i>
                </button>

                <button class="sidebar-toggle-btn me-2" id="sidebar-toggle">
                    <i class="bi bi-list"></i>
                </button>
            </div>

            <div class="navbar-actions">
                <span class="fw-semibold">KasirKu</span>
            </div>

        </header>

        <!-- Page Header -->
        <div class="page-header">
            <div>
                <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                <p class="page-subtitle">@yield('page-subtitle', 'Sistem Informasi Kasir')</p>
            </div>
        </div>

        <!-- Notifications -->
        <div class="container-fluid px-4">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </div>

        <!-- Footer -->
        <footer class="footer-custom">
            <div class="footer-left">
                <span class="footer-logo">
                    <i class="bi bi-shop"></i> KasirKu
                </span>
                <span class="footer-separator">|</span>
                <span class="footer-copy">Sistem Informasi Kasir</span>
            </div>
        </footer>

    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>
@stack('scripts')
</body>
</html>
