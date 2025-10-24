<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 250px;
            --header-height: 60px;
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --danger-color: #e74a3b;
            --body-bg: #f8f9fc;
            --navbar-height: 70px;
            --navbar-height-sm: 60px;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fc;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
            color: white;
            z-index: 1030;
            transition: transform 0.3s ease-in-out;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        @media (max-width: 767.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0 !important;
            }

            .top-navbar {
                left: 0 !important;
                width: 100% !important;
            }
        }

        .sidebar-brand {
            height: var(--navbar-height);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            font-size: 1.2rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 1rem 1.5rem;
            margin: 0.2rem 0.8rem;
            border-radius: 0.35rem;
            transition: all 0.3s;
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            color: white;
        }

        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.15);
            color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .sidebar .nav-link i {
            width: 1.5rem;
            text-align: center;
            margin-right: 0.5rem;
            font-size: 0.85rem;
        }

        /* Main Layout Styles */
        .main-wrapper {
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            background: var(--body-bg);
            transition: margin-left 0.3s ease-in-out;
            display: flex;
            flex-direction: column;
        }

        @media (max-width: 991.98px) {
            .main-wrapper {
                margin-left: 0;
            }
        }

        /* Navbar Styles */
        .top-navbar {
            height: var(--navbar-height);
            background: #fff;
            border-bottom: 1px solid rgba(0,0,0,.05);
            padding: 0;
            position: sticky;
            top: 0;
            right: 0;
            z-index: 1020;
        }

        /* Content Area Styles */
        .content-wrapper {
            flex: 1;
            padding: 1.5rem;
            background: var(--body-bg);
        }

        @media (max-width: 576px) {
            :root {
                --navbar-height: var(--navbar-height-sm);
            }
            
            .content-wrapper {
                padding: 1rem;
            }
        }

        /* User Dropdown Styles */
        .user-dropdown {
            padding: 0.5rem;
            color: #5a5c69;
            transition: all 0.15s ease-in-out;
        }

        .user-dropdown:hover,
        .user-dropdown:focus {
            color: #4e73df;
        }

        .user-dropdown::after {
            display: none;
        }

        .avatar-sm {
            width: 40px;
            height: 40px;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.15s ease-in-out;
        }

        .bg-primary-subtle {
            background-color: rgba(78, 115, 223, 0.1);
        }

        .text-primary {
            color: #4e73df !important;
        }

        /* Dropdown Menu Styles */
        .dropdown-menu {
            border-radius: 0.5rem;
            margin-top: 0.5rem;
            min-width: 200px;
        }

        .dropdown-item {
            font-size: 0.875rem;
            transition: all 0.15s ease-in-out;
        }

        .dropdown-item:hover {
            background-color: #f8f9fc;
        }

        .dropdown-item i {
            font-size: 0.875rem;
            margin-right: 0.75rem;
        }

        .w-20px {
            width: 20px;
            text-align: center;
        }

        /* Responsive Adjustments */
        @media (max-width: 576px) {
            .top-navbar {
                height: 60px;
            }

            .avatar-sm {
                width: 35px;
                height: 35px;
                font-size: 0.875rem;
            }

            .dropdown-menu {
                margin-top: 0.75rem;
                min-width: 180px;
            }
        }

        /* Hover Effects */
        .user-dropdown:hover .avatar-sm {
            transform: translateY(-1px);
        }

        .dropdown-item:active {
            background-color: #4e73df;
            color: #fff;
        }

        .dropdown-item:active i {
            color: #fff !important;
        }

        /* Shadow Effects */
        .dropdown-menu {
            box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, 0.1);
        }

        /* Form Styles */
        .form-control, .form-select {
            border-radius: 0.5rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        .input-group .btn {
            border-radius: 0 0.5rem 0.5rem 0;
            border: 1px solid #d1d3e2;
            border-left: none;
        }

        .input-group .form-control {
            border-radius: 0.5rem 0 0 0.5rem;
        }

        .btn-lg {
            border-radius: 0.5rem;
        }

        .form-label {
            color: #5a5c69;
            margin-bottom: 0.5rem;
        }

        /* Card Styles */
        .card {
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border-radius: 0.35rem;
            margin-bottom: 1.5rem;
        }

        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            padding: 1rem 1.25rem;
        }

        /* Alert Styles */
        .swal2-popup {
            font-size: 0.85rem;
        }

        /* Responsive Utilities */
        @media (max-width: 991.98px) {
            .container-fluid {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
        }

        @media (max-width: 767.98px) {
            .content-wrapper {
                padding: 1rem;
            }
        }

        @media (max-width: 575.98px) {
            .navbar-user span {
                display: none;
            }

            .content-wrapper {
                padding: 0.75rem;
            }

            .card-body {
                padding: 1rem;
            }
        }

        /* Mobile Menu Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1025;
        }

        @media (max-width: 767.98px) {
            .sidebar.show + .sidebar-overlay {
                display: block;
            }
        }

        /* Sidebar Toggle Button */
        .sidebar-toggle {
            padding: 0.5rem;
            color: #5a5c69;
            transition: color 0.15s ease-in-out;
        }

        .sidebar-toggle:hover {
            color: #4e73df;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-laugh-wink me-2"></i>
            Admin Panel
        </div>
        <nav class="mt-3">
            <a class="nav-link {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link {{ Request::routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                <i class="fas fa-fw fa-users"></i>
                <span>Users</span>
            </a>
            <a class="nav-link {{ Request::routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}">
                <i class="fas fa-fw fa-cog"></i>
                <span>Settings</span>
            </a>
            <a class="nav-link {{ Request::routeIs('admin.reports') ? 'active' : '' }}" href="{{ route('admin.reports') }}">
                <i class="fas fa-fw fa-chart-area"></i>
                <span>Reports</span>
            </a>
        </nav>
    </div>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay"></div>

    <!-- Main Content -->
    <div class="main-wrapper">
        <!-- Top Navbar -->
        <nav class="navbar top-navbar navbar-expand">
            <div class="container-fluid px-3 px-lg-4">
                <!-- Sidebar Toggle -->
                <button class="btn btn-link sidebar-toggle d-lg-none" type="button">
                    <i class="fas fa-bars fa-lg"></i>
                </button>

                <!-- Navbar Right -->
                <ul class="navbar-nav ms-auto d-flex align-items-center">
                    <!-- User Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle user-dropdown pe-1" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <div class="d-none d-sm-block">
                                    <div class="fw-medium text-dark">{{ Auth::user()->name }}</div>
                                    <div class="small text-muted">Administrator</div>
                                </div>
                                <i class="fas fa-chevron-down ms-2 small"></i>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm py-2">
                            <li>
                                <a class="dropdown-item px-4 py-2 d-flex align-items-center" href="{{ route('admin.profile') }}">
                                    <i class="fas fa-user-cog fa-sm text-gray-500 w-20px"></i>
                                    <span>Profile Settings</span>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider mx-2 my-2"></li>
                            <li>
                                <form method="POST" action="{{ route('admin.logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item px-4 py-2 d-flex align-items-center text-danger">
                                        <i class="fas fa-sign-out-alt fa-sm w-20px"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Page Content -->
        <div class="content-wrapper">
            @yield('content')
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: "{{ session('success') }}",
            timer: 3000,
            showConfirmButton: false,
            customClass: {
                popup: 'animated fadeInDown faster'
            }
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: "{{ session('error') }}",
            timer: 3000,
            showConfirmButton: false,
            customClass: {
                popup: 'animated fadeInDown faster'
            }
        });
    </script>
    @endif

    <script>
        // Mobile sidebar toggle
        const toggleSidebar = () => {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            sidebar.classList.toggle('show');
        };

        // Toggle sidebar on button click
        document.querySelector('.btn-link').addEventListener('click', toggleSidebar);

        // Close sidebar when clicking overlay
        document.querySelector('.sidebar-overlay').addEventListener('click', toggleSidebar);

        // Password toggle
        const passwordToggle = document.querySelectorAll('.password-toggle');
        passwordToggle.forEach((toggle) => {
            toggle.addEventListener('click', function() {
                const passwordInput = this.closest('.input-group').querySelector('input');
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        });

        // Handle responsive tables
        $(document).ready(function() {
            $('.table-responsive').each(function() {
                const table = $(this).find('table');
                if (table.length) {
                    table.addClass('w-100');
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
