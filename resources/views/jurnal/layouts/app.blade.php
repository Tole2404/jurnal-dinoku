<!DOCTYPE html>
<html lang="id" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    
    <!-- Primary Meta Tags -->
    <meta name="title" content="@yield('meta_title', config('app.name') . ' - Jurnal Digital untuk Siswa dan Guru')">
    <meta name="description" content="@yield('meta_description', 'Jurnal Digital inovatif untuk memantau perkembangan siswa dan memudahkan guru dalam pencatatan aktivitas pembelajaran. Dilengkapi dengan fitur habits tracking untuk membentuk kebiasaan positif.')">
    <meta name="keywords" content="jurnal digital, jurnal siswa, jurnal guru, pendidikan, sekolah, habits tracking, pembelajaran digital, perkembangan siswa, aktivitas belajar, kebiasaan positif, bangun pagi, beribadah, olahraga, makan sehat, membaca">
    <meta name="author" content="Tim Pengembang Jurnal Dinoku">
    <meta name="robots" content="index, follow">
    <meta name="language" content="Indonesian">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('meta_title', config('app.name') . ' - Jurnal Digital untuk Siswa dan Guru')">
    <meta property="og:description" content="@yield('meta_description', 'Jurnal Digital inovatif untuk memantau perkembangan siswa dan memudahkan guru dalam pencatatan aktivitas pembelajaran.')">
    <meta property="og:image" content="{{ asset('images/logo1.png') }}">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('meta_title', config('app.name') . ' - Jurnal Digital untuk Siswa dan Guru')">
    <meta property="twitter:description" content="@yield('meta_description', 'Jurnal Digital inovatif untuk memantau perkembangan siswa dan memudahkan guru dalam pencatatan aktivitas pembelajaran.')">
    <meta property="twitter:image" content="{{ asset('images/logo1.png') }}">
    
    <!-- Mobile App Meta -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="{{ config('app.name') }}">
    <meta name="theme-color" content="#FF6B6B">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo1.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo1.png') }}">

    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#FF6B6B">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="Dinoku">
    
    <!-- PWA Icons -->
    <link rel="apple-touch-icon" href="{{ asset('images/icons/icon-152x152.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/icons/icon-72x72.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/icons/icon-72x72.png') }}">


    
    <!-- Dynamic Title -->
    <title>
        Jurnal - 
        @if(request()->routeIs('jurnal.teacher.dashboard'))
            Beranda Guru - {{ config('app.name') }}
        @elseif(request()->routeIs('jurnal.teacher.journal*'))
            Jurnal - {{ config('app.name') }}
        @elseif(request()->routeIs('jurnal.teacher.class*'))
            Kelas - {{ config('app.name') }}
        @elseif(request()->routeIs('jurnal.teacher.grades*'))
            Nilai - {{ config('app.name') }}
        @elseif(request()->routeIs('jurnal.teacher.student-data*'))
            Data Siswa - {{ config('app.name') }}
        @elseif(request()->routeIs('jurnal.teacher.profile.*'))
            Profil Guru - {{ config('app.name') }}
        @elseif(request()->routeIs('jurnal.student.dashboard'))
            Beranda Siswa - {{ config('app.name') }}
        @elseif(request()->routeIs('jurnal.student.profile.*'))
            Profil Siswa - {{ config('app.name') }}
        @elseif(request()->routeIs('jurnal.teacher.habits.berolahraga*'))
            Berolahraga di Sekolah - {{ config('app.name') }}
        @elseif(request()->routeIs('jurnal.teacher.habits.makan-sehat*'))
            Makan Sehat di Sekolah - {{ config('app.name') }}
        @elseif(request()->routeIs('jurnal.teacher.habits.membaca*'))
            Membaca di Sekolah - {{ config('app.name') }}
        @elseif(request()->routeIs('jurnal.teacher.reports.monthly*'))
            Laporan Bulanan - {{ config('app.name') }}
        @elseif(request()->routeIs('jurnal.teacher.reports.semester*'))
            Laporan Semester - {{ config('app.name') }}
        @elseif(request()->routeIs('jurnal.student.habits.bangun-pagi*'))
            Bangun Pagi - {{ config('app.name') }}
        @elseif(request()->routeIs('jurnal.student.habits.beribadah*'))
            Beribadah - {{ config('app.name') }}
        @else
            {{ config('app.name') }}
        @endif
    </title>
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:wght@300;400;700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #64B5F6; /* Material Design Blue 300 */
            --secondary-color: #42A5F5; /* Material Design Blue 400 */
            --accent-color: #90CAF9; /* Material Design Blue 200 */
            --background-color: #F8F9FA;
            --text-color: #4A4A4A;
            --focus-outline-color: #2196F3; /* Material Design Blue 500 */
        }

        body {
            font-family: 'Poppins', 'Arial Rounded MT Bold', 'Helvetica Rounded', Arial, sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
            padding-bottom: 0;
        }

        .navbar {
            box-shadow: 0 4px 8px rgba(0,0,0,.08);
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 0.8rem 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: white !important;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            padding: 0.7rem 1.2rem;
            border-radius: 20px;
            margin: 0.25rem 0.5rem;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            text-align: center;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white !important;
            transform: scale(1.05);
        }

        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white !important;
            font-weight: bold;
        }

        .nav-link i {
            font-size: 1.2rem;
        }

        .nav-link i {
            font-size: 1.2rem;
        }

        .content {
            padding: 0.5rem;
            padding-top: 6rem;
        }

        /* Bottom Navigation Styles */
        @media (max-width: 991px) {
            body {
                padding-bottom: 4.5rem;
            }

            .navbar {
                top: auto !important;
                bottom: 0;
                padding: 0;
                height: 4.5rem;
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border-top: 1px solid rgba(174, 198, 207, 0.2);
            }

            .content {
                padding: 0;
                padding-top: 1rem;
                padding-bottom: 4.5rem;
            }

            .container {
                padding: 0;
                max-width: 100%;
            }

            .teacher-content {
                padding: 0 !important;
            }

            .teacher-content .container,
            .teacher-content .container-fluid {
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }

            .navbar > .container {
                padding: 0;
                max-width: 100%;
            }

            .navbar-brand, 
            .navbar > .container > .navbar-brand {
                display: none !important;
            }

            .navbar-collapse {
                display: block !important;
                height: 100%;
            }

            .navbar-nav {
                flex-direction: row !important;
                justify-content: space-around;
                width: 100%;
                margin: 0 !important;
                padding: 0;
                height: 100%;
            }

            .nav-item {
                flex: 1;
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
            }

            .nav-item:not(.center-item) .nav-link {
                margin: 8px;
                padding: 12px 5px 8px;
                border-radius: 16px;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                font-size: 0.75rem;
                min-width: 65px;
                height: 75%;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
                background: rgba(174, 198, 207, 0.05);
            }

            .nav-item:not(.center-item) .nav-link i {
                font-size: 1.3rem;
                margin: 0 0 6px 0;
                padding: 0;
                color: #9AA0A6 !important;
                transition: all 0.3s ease;
            }

            .nav-item:not(.center-item) .nav-link span {
                font-size: 0.7rem;
                color: #9AA0A6;
                font-weight: 500;
                transition: all 0.3s ease;
                white-space: nowrap;
                margin-top: auto;
            }

            .nav-item:not(.center-item) .nav-link.active {
                background: linear-gradient(135deg, #64B5F6, #2196F3) !important;
                transform: translateY(-2px);
                box-shadow: 0 2px 8px rgba(100, 181, 246, 0.3);
            }

            .nav-item:not(.center-item) .nav-link.active i,
            .nav-item:not(.center-item) .nav-link.active span {
                color: white !important;
            }

            .nav-link {
                border-radius: 0;
                margin: 0;
                padding: 0;
            }

            .nav-item .nav-link i {
                background-color: transparent;
                padding: 0;
                margin: 0;
            }

            .nav-link:hover {
                transform: none;
                background-color: transparent;
            }
            
            .nav-link:hover i {
                animation: none;
            }

            .nav-item.center-item {
                margin-top: -20px;
            }

            .nav-item.center-item .nav-link {
                width: 60px;
                height: 60px;
                background: linear-gradient(135deg, #64B5F6, #42A5F5);
                border-radius: 50%;
                padding: 0;
                box-shadow: 0 4px 15px rgba(100, 181, 246, 0.3);
                margin-bottom: 5px;
                pointer-events: none;
                cursor: default;
                position: relative;
                overflow: hidden;
            }

            .nav-item.center-item .nav-link::after {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(135deg, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 50%);
                border-radius: 50%;
            }

            .nav-item.center-item .nav-link i {
                font-size: 1.8rem;
                color: white !important;
                margin: 0;
                padding: 0;
                transform: translateY(2px);
            }

            .nav-item.center-item .nav-link.active {
                transform: translateY(-5px);
            }

            .nav-item.center-item .nav-link:active {
                transform: translateY(-2px) scale(0.95);
            }

            .nav-link {
                margin: 0;
                padding: 0.5rem 0;
                border-radius: 0;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                font-size: 0.75rem;
                width: 100%;
                height: 100%;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
            }

            .nav-link i {
                font-size: 1.4rem;
                margin: 0 0 0.2rem 0;
                padding: 0;
                color: #9AA0A6 !important;
                transition: all 0.3s ease;
                transform: translateY(0);
            }

            .nav-link span {
                font-size: 0.7rem;
                margin-top: 0.2rem;
                color: #9AA0A6;
                transition: all 0.3s ease;
                transform: translateY(0);
            }

            .nav-link:active {
                transform: scale(0.95);
            }

            .nav-link.active {
                background: linear-gradient(135deg, #64B5F6, #42A5F5) !important;
            }

            .nav-link.active i,
            .nav-link.active span {
                color: white !important;
            }

            .nav-item:not(.center-item) .nav-link.active {
                background: linear-gradient(135deg, #64B5F6, #2196F3) !important;
                transform: translateY(-2px);
                box-shadow: 0 2px 8px rgba(100, 181, 246, 0.3);
            }

            .nav-item:not(.center-item) .nav-link.active i,
            .nav-item:not(.center-item) .nav-link.active span {
                color: white !important;
            }

            .nav-link.active {
                background: linear-gradient(135deg, #64B5F6, #42A5F5) !important;
            }

            .nav-link.active i,
            .nav-link.active span {
                color: white !important;
            }

            .nav-item:not(.center-item) .nav-link.active,
            .nav-link.active {
                background: linear-gradient(135deg, #64B5F6, #42A5F5) !important;
                transform: translateY(-2px);
                box-shadow: 0 2px 8px rgba(100, 181, 246, 0.3);
            }

            .nav-item:not(.center-item) .nav-link.active i,
            .nav-item:not(.center-item) .nav-link.active span {
                color: white !important;
            }

            .nav-link {
                margin: 0;
                padding: 0.5rem 0;
                border-radius: 0;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                font-size: 0.75rem;
                width: 100%;
                height: 100%;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
            }

            .nav-link i {
                font-size: 1.4rem;
                margin: 0 0 0.2rem 0;
                padding: 0;
                color: #9AA0A6 !important;
                transition: all 0.3s ease;
                transform: translateY(0);
            }

            .nav-link span {
                font-size: 0.7rem;
                margin-top: 0.2rem;
                color: #9AA0A6;
                transition: all 0.3s ease;
                transform: translateY(0);
            }

            .nav-link:active {
                transform: scale(0.95);
            }

            .nav-link.active {
                background: linear-gradient(135deg, #64B5F6, #42A5F5) !important;
            }

            .nav-link.active i,
            .nav-link.active span {
                color: white !important;
            }

            .nav-item:not(.center-item) .nav-link.active {
                background: linear-gradient(135deg, #64B5F6, #2196F3) !important;
                transform: translateY(-2px);
                box-shadow: 0 2px 8px rgba(100, 181, 246, 0.3);
            }

            .nav-item:not(.center-item) .nav-link.active i,
            .nav-item:not(.center-item) .nav-link.active span {
                color: white !important;
            }

            .nav-link.active {
                background: linear-gradient(135deg, #64B5F6, #42A5F5) !important;
            }

            .nav-link.active i,
            .nav-link.active span {
                color: white !important;
            }

            .nav-item:not(.center-item) .nav-link.active,
            .nav-link.active {
                background: linear-gradient(135deg, #64B5F6, #42A5F5) !important;
                transform: translateY(-2px);
                box-shadow: 0 2px 8px rgba(100, 181, 246, 0.3);
            }

            .nav-item:not(.center-item) .nav-link.active i,
            .nav-item:not(.center-item) .nav-link.active span {
                color: white !important;
            }

            .dropdown-menu {
                position: absolute;
                bottom: 100%;
                margin-bottom: 0.5rem;
                left: 50%;
                transform: translateX(-50%);
                min-width: 200px;
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border: 1px solid rgba(174, 198, 207, 0.2);
                box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.1);
            }

            .content {
                padding: 0;
                padding-top: 0;
                padding-bottom: 0.5rem;
            }

            .card {
                margin-bottom: 1rem;
                padding: 1rem;
            }

            .mobile-profile-link {
                display: flex !important;
            }
            
            .desktop-profile-link,
            .mobile-direct-link .dropdown-menu {
                display: none !important;
            }
        }

        @media (min-width: 992px) {
            .mobile-profile-link {
                display: none !important;
            }
            
            .desktop-profile-link {
                display: flex !important;
            }
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,.08);
            background-color: white;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .btn {
            border-radius: 20px;
            padding: 0.6rem 1.2rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: scale(1.05);
        }

        .dropdown-menu {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,.1);
        }

        .dropdown-item {
            padding: 0.7rem 1.5rem;
            border-radius: 10px;
            margin: 0.2rem;
        }

        .dropdown-item:hover {
            background-color: var(--secondary-color);
        }

        .alert {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,.1);
        }

        .table {
            border-radius: 15px;
            overflow: hidden;
        }

        /* Custom styles for kindergarten theme */
        .nav-item .nav-link i {
            background-color: transparent;
            padding: 0;
            margin: 0;
        }

        /* Animation for nav items */
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .nav-link:hover i {
            animation: bounce 0.5s ease;
        }

        @media (max-width: 991px) {
            .nav-link {
                color: var(--text-color) !important;
            }
            
            .nav-item:not(.center-item) .nav-link span {
                color: #9AA0A6;
            }

            .nav-link:hover {
                background-color: transparent;
            }

            .nav-link.active {
                background: linear-gradient(135deg, #64B5F6, #42A5F5) !important;
            }
        }

        /* Accessibility Styles */
        .skip-link {
            position: absolute;
            top: -40px;
            left: 0;
            background: var(--primary-color);
            color: white;
            padding: 8px;
            z-index: 100;
            transition: top 0.3s;
        }

        .skip-link:focus {
            top: 0;
            outline: 3px solid var(--focus-outline-color);
            outline-offset: 2px;
        }

        /* High contrast focus styles */
        a:focus,
        button:focus,
        input:focus,
        textarea:focus,
        select:focus,
        .nav-link:focus {
            outline: 3px solid var(--focus-outline-color);
            outline-offset: 2px;
        }

        /* Ensure sufficient color contrast */
        .nav-link {
            color: #000000 !important; /* Darker color for better contrast */
        }

        .btn-submit {
            background-color: #E35555; /* Darker shade for better contrast */
            color: white;
        }

        /* Remove animation for users who prefer reduced motion */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation: none !important;
                transition: none !important;
            }
        }

        /* Screen reader only text */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            border: 0;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @stack('styles')
</head>
<body>
    <!-- Skip to main content link for screen readers -->
    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

    <nav class="navbar navbar-expand-lg fixed-top" role="navigation" aria-label="Menu utama">
        <div class="container">
             <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0" role="menubar">
                    @if(Auth::user()->role->name === 'teacher')
                    <!-- Teacher Menu -->
                    <li class="nav-item" role="none">
                        <a class="nav-link {{ request()->routeIs('jurnal.teacher.dashboard') ? 'active' : '' }}" 
                           href="{{ route('jurnal.teacher.dashboard') }}"
                           role="menuitem"
                           aria-current="{{ request()->routeIs('jurnal.teacher.dashboard') ? 'page' : 'false' }}">
                            <i class="fas fa-home" aria-hidden="true"></i>
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('jurnal.teacher.journal*') ? 'active' : '' }}" 
                           href="{{ route('jurnal.teacher.journal.index') }}">
                            <i class="fas fa-book" aria-hidden="true"></i>
                            <span>Jurnal</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('jurnal.teacher.class*') ? 'active' : '' }}" 
                           href="{{ route('jurnal.teacher.class.index') }}">
                            <i class="fas fa-users" aria-hidden="true"></i>
                            <span>Kelas</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('jurnal.teacher.grades*') ? 'active' : '' }}" 
                           href="{{ route('jurnal.teacher.grades.index') }}">
                            <i class="fas fa-star" aria-hidden="true"></i>
                            <span>Nilai</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('jurnal.teacher.student-data*') ? 'active' : '' }}" 
                           href="{{ route('jurnal.teacher.student-data.index') }}">
                            <i class="fas fa-users" aria-hidden="true"></i>
                            <span>Lihat Data Siswa</span>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        {{-- Mobile Profile Link --}}
                        <a class="nav-link mobile-profile-link {{ request()->routeIs('jurnal.teacher.profile.*') ? 'active' : '' }}" 
                           href="{{ route('jurnal.teacher.profile.show') }}">
                            <i class="fas fa-user-circle" aria-hidden="true"></i>
                            <span>Profil</span>
                        </a>
                        {{-- Desktop Profile Link --}}
                        <a class="nav-link desktop-profile-link {{ request()->routeIs('jurnal.teacher.profile.*') ? 'active' : '' }}" 
                           href="{{ route('jurnal.teacher.profile.show') }}">
                            <i class="fas fa-user-circle" aria-hidden="true"></i>
                            <span>Profil</span>
                        </a>
                    </li>
                    @else
                    <!-- Student Menu -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('jurnal.student.dashboard') ? 'active' : '' }}" 
                           href="{{ route('jurnal.student.dashboard') }}">
                            <i class="fas fa-home" aria-hidden="true"></i>
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li class="nav-item center-item">
                        <div class="nav-link">
                            <i class="fas fa-book-reader" aria-hidden="true"></i>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        {{-- Mobile Profile Link --}}
                        <a class="nav-link mobile-profile-link {{ request()->routeIs('jurnal.student.profile.*') ? 'active' : '' }}" 
                           href="{{ route('jurnal.student.profile.show') }}">
                            <i class="fas fa-user-circle" aria-hidden="true"></i>
                            <span>Profil</span>
                        </a>
                        {{-- Desktop Profile Link --}}
                        <a class="nav-link desktop-profile-link {{ request()->routeIs('jurnal.student.profile.*') ? 'active' : '' }}" 
                           href="{{ route('jurnal.student.profile.show') }}">
                            <i class="fas fa-user-circle" aria-hidden="true"></i>
                            <span>Profil</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <main id="main-content" class="content {{ Auth::user()->role->name === 'teacher' ? 'teacher-content' : '' }}" role="main">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- Loading Overlay -->
    <div id="loading-overlay" style="display: none;" role="alert" aria-live="polite">
        <div class="loading-content">
            <img src="{{ asset('images/dino-loading.gif') }}" alt="Sedang memuat..." class="loading-image">
            <p>Sedang menyimpan data...</p>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- PWA Script -->
    <script src="{{ asset('js/pwa.js') }}"></script>
    <script>
        // Keyboard navigation enhancement
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const overlay = document.getElementById('loading-overlay');
                if (overlay && overlay.style.display !== 'none') {
                    overlay.style.display = 'none';
                }
            }
        });

        // Announce dynamic content changes
        function announceToScreenReader(message) {
            const announcement = document.createElement('div');
            announcement.setAttribute('aria-live', 'polite');
            announcement.classList.add('sr-only');
            announcement.textContent = message;
            document.body.appendChild(announcement);
            setTimeout(() => announcement.remove(), 3000);
        }
    </script>
    @stack('scripts')
</body>
</html>
