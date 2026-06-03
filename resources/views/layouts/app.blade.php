<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inventra - Admin Dashboard</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #1e1e2f;
            --sidebar-hover: #27293d;
            --navbar-height: 65px;
            --primary-color: #e14eca;
            --primary-bg: #f5f6fa;
            --text-muted: #8d9498;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--primary-bg);
            color: #333;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(0deg, #1e1e2f 0%, #1e1e24 100%);
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            color: #fff;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar.collapsed {
            margin-left: calc(-1 * var(--sidebar-width));
        }

        .sidebar-brand {
            height: var(--navbar-height);
            display: flex;
            align-items: center;
            padding: 0 20px;
            font-size: 24px;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            letter-spacing: 1px;
        }
        
        .sidebar-brand i { color: #e14eca; margin-right: 10px; }

        .sidebar-menu {
            padding: 20px 0;
            list-style: none;
            margin: 0;
        }

        .sidebar-menu li {
            padding: 5px 20px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.7);
            padding: 12px 15px;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 15px;
        }

        .sidebar-menu a i {
            font-size: 18px;
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: #e14eca;
            color: #fff;
            box-shadow: 0 4px 15px rgba(225, 78, 202, 0.4);
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        .main-content.expanded {
            margin-left: 0;
        }

        /* Navbar */
        .top-navbar {
            height: var(--navbar-height);
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.04);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .toggle-btn {
            background: none;
            border: none;
            font-size: 24px;
            color: #333;
            cursor: pointer;
            padding: 0;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-profile .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e14eca;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        /* General Card Styling */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            transition: transform 0.2s ease;
        }

        /* Tables */
        table {
            vertical-align: middle;
        }

        .table-custom th {
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            border-top: none;
            padding: 15px;
        }
        
        .table-custom td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .table-custom tbody tr:hover {
            background-color: #f8f9fa;
        }

        /* Utility */
        .loader-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255,255,255,0.8);
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            display: none;
        }
        
        .no-caret::after {
            display: none !important;
        }

        @media (max-width: 768px) {
            .sidebar { margin-left: calc(-1 * var(--sidebar-width)); }
            .sidebar.show { margin-left: 0; }
            .main-content { margin-left: 0; }
            .toggle-btn { display: block; }
        }
    </style>
</head>
<body>

    @if(request()->is('/') || request()->is('register'))
        @yield('content')
    @else

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <a href="{{ url('dashboard') }}" class="sidebar-brand">
            <i class="bi bi-box-seam"></i>
            Inventra
        </a>
        <ul class="sidebar-menu">
            <li><a href="{{ route('dashboard') }}"><i class="bi bi-grid-fill"></i> Dashboard</a></li>
            
            <li><a href="{{ route('products.index') }}"><i class="bi bi-box-fill"></i> Products</a></li>
            <li><a href="{{ route('reports') }}"><i class="bi bi-clipboard-data-fill"></i> Stock / Reports</a></li>
            <li><a href="{{ route('categories.index') }}"><i class="bi bi-tags-fill"></i> Categories</a></li>
            <li><a href="{{ route('suppliers.index') }}"><i class="bi bi-truck"></i> Suppliers</a></li>
            <li><a href="{{ route('shops.index') }}"><i class="bi bi-shop"></i> Shops Distribution</a></li>
            <li><a href="{{ route('ledgers.index') }}"><i class="bi bi-journal-text"></i> Ledger & Payments</a></li>

            <li><a href="{{ route('profile') }}"><i class="bi bi-person-circle"></i> My Profile</a></li>

            <li class="mt-4">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                <a href="javascript:void(0)" onclick="document.getElementById('logout-form').submit();">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="main-content">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <button class="toggle-btn" id="sidebar-toggle">
                <i class="bi bi-list"></i>
            </button>
            <div class="d-flex align-items-center gap-3">
                <!-- Notifications Bell -->
                <div class="dropdown">
                    <button class="btn btn-link position-relative p-1 text-dark text-decoration-none dropdown-toggle no-caret" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-bell fs-4"></i>
                        @if($globalLowStockProducts->count() > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="margin-top: 5px; margin-left: -5px; font-size: 10px;">
                                {{ $globalLowStockProducts->count() }}
                            </span>
                        @endif
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-0 overflow-hidden" aria-labelledby="notifDropdown" style="width: 320px; border-radius: 15px;">
                        <li class="bg-primary text-white p-3">
                            <h6 class="mb-0 fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i> Stock Alerts</h6>
                        </li>
                        <div style="max-height: 350px; overflow-y: auto;">
                            @forelse($globalLowStockProducts as $lowProduct)
                                <li>
                                    <a class="dropdown-item p-3 border-bottom d-flex align-items-center gap-3" href="{{ route('products.edit', $lowProduct->id) }}">
                                        <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-box-seam"></i>
                                        </div>
                                        <div style="white-space: normal;">
                                            <p class="mb-0 text-dark fw-bold" style="font-size: 14px;">{{ $lowProduct->name }}</p>
                                            <small class="text-danger fw-bold">Only {{ $lowProduct->quantity }} units left!</small>
                                        </div>
                                    </a>
                                </li>
                            @empty
                                <li class="p-4 text-center text-muted">
                                    <i class="bi bi-check2-circle fs-1 text-success d-block mb-2"></i>
                                    All items are in healthy stock levels.
                                </li>
                            @endforelse
                        </div>
                        @if($globalLowStockProducts->count() > 0)
                            <li class="p-2 bg-light text-center">
                                <a href="{{ route('reports') }}" class="text-primary small fw-bold text-decoration-none">Manage Stock →</a>
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="user-profile">
                    <div class="d-none d-md-block text-end">
                        <div class="fw-bold" id="user-name">@auth {{ Auth::user()->name }} @endauth</div>
                        <small class="text-muted" style="font-size: 12px;">Administrator</small>
                    </div>
                    <div class="avatar" id="user-avatar">
                        @auth 
                            @if(Auth::user()->profile_image)
                                <img src="{{ asset('storage/'.Auth::user()->profile_image) }}" alt="Profile" class="w-100 h-100 rounded-circle" style="object-fit: cover;">
                            @else
                                {{ substr(Auth::user()->name, 0, 1) }}
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="font-weight-bold mb-0" id="page-title">Dashboard</h3>
                @yield('page-actions')
            </div>
            
            @yield('content')
        </div>
    </div>
    @endif

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Toggle Sidebar
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('main-content');
        const toggleBtn = document.getElementById('sidebar-toggle');
        
        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                if(window.innerWidth <= 768) {
                    sidebar.classList.toggle('show');
                } else {
                    sidebar.classList.toggle('collapsed');
                    mainContent.classList.toggle('expanded');
                }
            });
        }

        // Active Link handling
        const navLinks = document.querySelectorAll('.sidebar-menu a');
        navLinks.forEach(link => {
            if (link.href === window.location.href) {
                link.classList.add('active');
            }
        });

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        function showAlert(message, type = 'success') {
            Toast.fire({
                icon: type,
                title: message
            });
        }

        @if(session('success'))
            showAlert("{{ session('success') }}", 'success');
        @endif

        @if(session('error'))
            showAlert("{{ session('error') }}", 'error');
        @endif

        // SweetAlert Delete Confirmation
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e14eca',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true,
                    borderRadius: '15px'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });
    </script>
    
    @yield('scripts')
</body>
</html>
