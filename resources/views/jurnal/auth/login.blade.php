<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Jurnal - {{ config('app.name') }}</title>
    
    <!-- PWA  -->
    <meta name="theme-color" content="#4A90E2"/>
    <link rel="manifest" href="{{ asset('/manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icons/icon-192x192.png') }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:wght@400;700&family=Bubblegum+Sans&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4A90E2;  /* Biru lebih gelap */
            --secondary-color: #2C3E50;  /* Abu-abu gelap */
            --text-color: #34495E;  /* Abu-abu sangat gelap untuk teks */
            --border-color: #7FB3D5;  /* Biru medium untuk border */
            --input-bg: rgba(255, 255, 255, 0.8);  /* Background input lebih solid */
            --hover-color: #3498DB;  /* Biru untuk hover */
            --title-font: 'Bubblegum Sans', cursive;
            --body-font: 'Comic Neue', cursive;
        }

        body {
            font-family: var(--body-font);
            background: linear-gradient(135deg, var(--pastel-blue) 0%, var(--pastel-pink) 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            border: none;
            border-radius: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            background: url('{{ asset("images/clouds.jpg") }}') no-repeat center center;
            background-size: cover;
            overflow: hidden;
            position: relative;
        }

        .login-header {
            background-color: transparent;
            color: #2C3E50;
            padding: 25px;
            text-align: center;
            position: relative;
        }

        .login-header h3 {
            font-family: var(--title-font);
            font-size: 28px;
            color: #2C3E50;
            text-shadow: 2px 2px 0 #fff,
                         -2px -2px 0 #fff,
                         2px -2px 0 #fff,
                         -2px 2px 0 #fff,
                         0 2px 0 #fff,
                         2px 0 0 #fff,
                         0 -2px 0 #fff,
                         -2px 0 0 #fff;
            margin-bottom: 5px;
            font-weight: bold;
            position: relative;
        }

        .login-header h5 {
            font-family: var(--title-font);
            font-size: 22px;
            color: #3498DB;
            text-shadow: 1.5px 1.5px 0 #fff,
                        -1.5px -1.5px 0 #fff,
                        1.5px -1.5px 0 #fff,
                        -1.5px 1.5px 0 #fff,
                        0 1.5px 0 #fff,
                        1.5px 0 0 #fff,
                        0 -1.5px 0 #fff,
                        -1.5px 0 0 #fff;
            margin-bottom: 5px;
            font-weight: bold;
            position: relative;
        }

        .login-header p {
            font-family: var(--body-font);
            font-size: 16px;
            color: #34495E;
            text-shadow: 1px 1px 0 #fff,
                        -1px -1px 0 #fff,
                        1px -1px 0 #fff,
                        -1px 1px 0 #fff,
                        0 1px 0 #fff,
                        1px 0 0 #fff,
                        0 -1px 0 #fff,
                        -1px 0 0 #fff;
            font-weight: bold;
            position: relative;
        }

        .login-header img {
            position: relative;
            z-index: 1;
            width: 180px;
            margin-bottom: 20px;
            border-radius: 50%;
            padding: 10px;
        }

        .login-header img:hover {
            transform: scale(1.05);
            transition: transform 0.3s ease;
        }

        .login-body {
            padding: 30px;
            position: relative;
        }

        .login-body form {
            position: relative;
            z-index: 1;
            background-color: transparent;
            padding: 20px;
            border-radius: 20px;
        }

        .form-label {
            font-family: var(--title-font);
            color: var(--text-color);
            font-size: 18px;
            margin-bottom: 8px;
            text-shadow: 1px 1px 0 rgba(255,255,255,0.8);
        }

        .form-control {
            font-family: var(--body-font);
            font-size: 16px;
            border-radius: 20px;
            border: 3px solid var(--border-color);
            padding: 12px 20px;
            background-color: var(--input-bg);
            color: var(--text-color);
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            font-family: var(--body-font);
            font-size: 15px;
            color: #95A5A6;
            font-weight: 400;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            border-width: 3px;
            background-color: rgba(255, 255, 255, 0.9);
            box-shadow: 0 0 15px rgba(74, 144, 226, 0.3);
            transform: scale(1.02);
        }

        .input-group-text {
            border-radius: 20px 0 0 20px;
            border: 3px solid var(--border-color);
            border-right: none;
            background-color: var(--input-bg);
            color: var(--primary-color);
            font-weight: 500;
        }

        .btn-outline-secondary {
            background-color: var(--input-bg);
            border: 3px solid var(--border-color);
            border-left: none;
            color: var(--primary-color);
            font-weight: 500;
        }

        .btn-group .btn {
            background-color: var(--input-bg);
            border: 3px solid #64B5F6;
            color: #64B5F6;
            font-weight: 500;
            font-family: var(--title-font);
            font-size: 16px;
        }

        .btn-group .btn:hover {
            background-color: #64B5F6;
            color: white;
        }

        .btn-group .btn-check:checked + .btn {
            background-color: #64B5F6;
            border-color: #64B5F6;
            border-width: 3px;
            color: white;
        }

        .btn-login {
            font-family: var(--title-font);
            font-size: 18px;
            background: linear-gradient(45deg, var(--primary-color), var(--hover-color));
            border: none;
            border-radius: 20px;
            padding: 12px 30px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            background: linear-gradient(45deg, var(--hover-color), var(--primary-color));
        }

        .invalid-feedback {
            color: #ff6b6b;
            font-weight: bold;
        }

        .login-footer {
            background: linear-gradient(-45deg, var(--pastel-pink), var(--pastel-purple));
            text-align: center;
            padding: 20px;
            color: #444;
            font-weight: 500;
            box-shadow: 0 -4px 10px rgba(0,0,0,0.1);
            position: relative;
            z-index: 2;
        }

        .login-footer p {
            font-family: var(--body-font);
            font-size: 15px;
            text-shadow: 1px 1px 0 rgba(255,255,255,0.8);
            margin-bottom: 0;
        }

        .character {
            position: absolute;
            width: 150px;
            bottom: 20px;
            animation: float 3s ease-in-out infinite;
        }

        .character.left {
            left: 20px;
        }

        .character.right {
            right: 20px;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }

        @keyframes sway {
            0%, 100% { transform: rotate(-5deg); }
            50% { transform: rotate(5deg); }
        }

        /* Dekorasi container */
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Dekorasi bintang */
        @keyframes twinkle {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.2); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .star {
            position: absolute;
            width: 30px;
            height: 30px;
            clip-path: polygon(50% 0%, 61% 35%, 98% 35%, 68% 57%, 79% 91%, 50% 70%, 21% 91%, 32% 57%, 2% 35%, 39% 35%);
            background: #FFD700;
            animation: twinkle 2s ease-in-out infinite;
            z-index: 1;
        }

        .star-1 {
            top: 15%;
            left: 15%;
            animation-delay: 0s;
            background: #FFA500;
        }

        .star-2 {
            top: 10%;
            right: 20%;
            animation-delay: 0.5s;
            background: #FFD700;
        }

        .star-3 {
            top: 25%;
            left: 30%;
            width: 20px;
            height: 20px;
            animation-delay: 1s;
            background: #FF69B4;
        }

        .star-4 {
            top: 20%;
            right: 35%;
            width: 25px;
            height: 25px;
            animation-delay: 1.5s;
            background: #87CEEB;
        }

        /* Responsif untuk mobile */
        @media (max-width: 768px) {
            .character {
                display: none;
            }

            .login-card {
                height: 100vh;
                max-width: 100%;
                border-radius: 0;
                display: flex;
                flex-direction: column;
            }

            .login-container {
                padding: 0;
            }

            .login-body {
                flex: 1;
                display: flex;
                flex-direction: column;
                padding: 20px;  
            }

            .login-body form {
                flex: 1;
                display: flex;
                flex-direction: column;
            }

            .login-body .d-grid {
                margin-top: auto;
            }

            /* Menyesuaikan ukuran input dan tombol di mobile */
            .form-control {
                height: 45px;  
                font-size: 14px;  
                padding: 8px 12px;  
            }

            .input-group-text {
                padding: 8px 12px;  
                font-size: 14px;  
            }

            .btn-login {
                height: 45px;  
                font-size: 16px;  
                padding: 8px;  
            }

            /* Menyesuaikan ukuran radio button group */
            .btn-group .btn {
                padding: 8px 12px;  
                font-size: 14px;  
            }

            /* Menyesuaikan header dan footer */
            .login-header {
                padding: 15px;  
            }

            .login-header img {
                width: 120px !important;
                margin-bottom: 15px;
            }

            .login-header h3 {
                font-size: 22px;
                margin-bottom: 4px;
            }

            .login-header h5 {
                font-size: 18px;
                margin-bottom: 4px;
            }

            .login-header p {
                font-size: 14px;
                margin-bottom: 0;
            }

            .login-footer {
                padding: 15px;  
                font-size: 14px;  
            }

            .star {
                width: 20px;
                height: 20px;
            }
            
            .star-3, .star-4 {
                width: 15px;
                height: 15px;
            }
        }

        /* Responsif untuk mobile kecil (iPhone SE, dll) */
        @media (max-width: 375px) {
            .login-header {
                padding: 12px;
            }

            .login-header img {
                width: 100px !important;
                margin-bottom: 10px;
                padding: 5px;
            }

            .login-header h3 {
                font-size: 20px;
                margin-bottom: 3px;
            }

            .login-header h5 {
                font-size: 16px;
                margin-bottom: 3px;
            }

            .login-header p {
                font-size: 13px;
            }

            .login-body {
                padding: 10px;
            }

            .login-body form {
                padding: 10px;
            }

            .form-label {
                font-size: 14px;
                margin-bottom: 4px;
            }

            .form-control {
                height: 40px;
                font-size: 13px;
                padding: 6px 10px;
            }

            .input-group-text {
                padding: 6px 10px;
                font-size: 13px;
            }

            .btn-group .btn {
                padding: 6px 8px;
                font-size: 12px;
            }

            .btn-login {
                height: 40px;
                font-size: 14px;
                padding: 6px;
            }

            .login-footer {
                padding: 10px;
            }

            .login-footer p {
                font-size: 12px;
            }

            /* Menyesuaikan margin dan padding */
            .mb-4 {
                margin-bottom: 1rem !important;
            }

            .mb-3 {
                margin-bottom: 0.75rem !important;
            }

            /* Menyesuaikan ukuran bintang */
            .star {
                width: 15px;
                height: 15px;
            }
            
            .star-3, .star-4 {
                width: 12px;
                height: 12px;
            }
        }

        /* Khusus untuk iPhone SE 2016 dan device serupa */
        @media (max-width: 320px) {
            .login-header {
                padding: 10px;
            }

            .login-header img {
                width: 80px !important;
                margin-bottom: 8px;
                padding: 4px;
            }

            .login-header h3 {
                font-size: 18px;
                margin-bottom: 2px;
            }

            .login-header h5 {
                font-size: 14px;
                margin-bottom: 2px;
            }

            .login-header p {
                font-size: 12px;
            }

            .login-body {
                padding: 8px;
            }

            .login-body form {
                padding: 8px;
            }

            .form-label {
                font-size: 13px;
                margin-bottom: 3px;
            }

            .form-control {
                height: 35px;
                font-size: 12px;
                padding: 4px 8px;
                border-width: 2px;
            }

            .input-group-text {
                padding: 4px 8px;
                font-size: 12px;
                border-width: 2px;
            }

            .btn-outline-secondary {
                padding: 4px 8px;
                font-size: 12px;
                border-width: 2px;
            }

            .btn-group .btn {
                padding: 4px 6px;
                font-size: 11px;
                border-width: 2px;
            }

            .btn-login {
                height: 35px;
                font-size: 13px;
                padding: 4px 15px;
            }

            .mb-4 {
                margin-bottom: 0.75rem !important;
            }

            .mb-3 {
                margin-bottom: 0.5rem !important;
            }

            .form-control::placeholder {
                font-size: 12px;
            }
        }

        /* Desktop Styles */
        @media (min-width: 769px) {
            .login-container {
                padding: 0;
                background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);
            }

            .login-card {
                max-width: 100%;
                height: 100vh;
                display: flex;
                flex-direction: row;
                border-radius: 0;
                background: url('{{ asset("images/clouds.jpg") }}') no-repeat center center;
                background-size: cover;
            }

            .login-header {
                width: 50%;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                padding: 40px;
                background: rgba(255, 255, 255, 0.9);
            }

            .login-header img {
                width: 250px !important;
                margin-bottom: 30px;
            }

            .login-header h3 {
                font-size: 3rem;
                margin-bottom: 15px;
            }

            .login-header h5 {
                font-size: 2.5rem;
                margin-bottom: 15px;
            }

            .login-header p {
                font-size: 1.5rem;
            }

            .login-body {
                width: 50%;
                display: flex;
                flex-direction: column;
                justify-content: center;
                padding: 60px;
                background: rgba(255, 255, 255, 0.95);
            }

            .login-body form {
                max-width: 600px;
                margin: 0 auto;
                width: 100%;
            }

            .form-label {
                font-size: 1.2rem;
                margin-bottom: 12px;
            }

            .form-control {
                height: 55px;
                font-size: 1.1rem;
            }

            .input-group-text {
                width: 55px;
                justify-content: center;
                font-size: 1.2rem;
            }

            .btn-group .btn {
                font-size: 1.1rem;
                padding: 12px 24px;
            }

            .btn-login {
                height: 55px;
                font-size: 1.3rem;
            }

            .login-footer {
                position: fixed;
                bottom: 0;
                left: 0;
                width: 100%;
                background: rgba(255, 255, 255, 0.9);
                padding: 15px;
            }

            .login-footer p {
                font-size: 1.1rem;
            }

            /* Adjust stars for desktop */
            .star {
                width: 40px;
                height: 40px;
            }

            .star-1 {
                top: 10%;
                left: 10%;
            }

            .star-2 {
                top: 15%;
                right: 15%;
            }

            .star-3 {
                bottom: 20%;
                left: 20%;
            }

            .star-4 {
                bottom: 25%;
                right: 25%;
            }

            /* Add decorative elements for desktop */
            .login-header::after {
                content: '';
                position: absolute;
                right: 0;
                top: 0;
                bottom: 0;
                width: 50px;
                background: linear-gradient(to right, rgba(255,255,255,0), #fff);
                z-index: 2;
            }

            .btn-group {
                max-width: 400px;
                margin: 0 auto 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="star star-1" style="background: #FFA500;"></div>
        <div class="star star-2" style="background: #FFD700;"></div>
        <div class="star star-3" style="background: #FF69B4;"></div>
        <div class="star star-4" style="background: #87CEEB;"></div>
        <div class="card login-card">
            <div class="login-header">
                <img src="{{ asset('images/Logo2.png') }}" 
                     alt="Logo" class="mb-3" style="width: 180px;">
                <h3 class="mb-0">TK Pertiwi Ngandong</h3>
                <h5 class="mb-2">Selamat Datang!</h5>
                <p class="mb-0">Jurnal Kegiatan Siswa</p>
            </div>
            <div class="login-body">
                @if(session('error'))
                    <div class="alert alert-danger rounded-pill">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('auth.login') }}" id="loginForm">
                    @csrf
                    <div class="mb-4">
                        @php
                            $loginType = \App\Models\Setting::get('login_type', 'both');
                            $placeholder = $loginType === 'nisn' ? 'Masukkan NISN' : 
                                         ($loginType === 'username' ? 'Masukkan Username' : 
                                         'Masukkan NISN atau Username');
                        @endphp

                        @if($loginType === 'both')
                        <div class="mb-3">
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="login_method" id="nisn_radio" value="nisn" checked>
                                <label class="btn btn-outline-primary rounded-start-pill" for="nisn_radio">
                                    <i class="fas fa-id-card me-1"></i>NISN
                                </label>
                                <input type="radio" class="btn-check" name="login_method" id="username_radio" value="username">
                                <label class="btn btn-outline-primary rounded-end-pill" for="username_radio">
                                    <i class="fas fa-user me-1"></i>Username
                                </label>
                            </div>
                        </div>
                        @endif

                        <label for="login_id" class="form-label">
                            @if($loginType === 'nisn')
                                NISN
                            @elseif($loginType === 'username')
                                Username
                            @else
                                NISN atau Username
                            @endif
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas {{ $loginType === 'username' ? 'fa-user' : 'fa-id-card' }} text-primary"></i>
                            </span>
                            <input type="text" class="form-control @error('login_id') is-invalid @enderror" 
                                id="login_id" name="login_id" value="{{ old('login_id') }}" 
                                required autofocus placeholder="{{ $placeholder }}">
                        </div>
                        @error('login_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-lock text-primary"></i>
                            </span>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                id="password" name="password" required 
                                placeholder="Masukkan Password">
                            <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-login">
                            <i class="fas fa-sign-in-alt me-2"></i>Masuk
                        </button>
                    </div>
                </form>

                <script>
                function togglePassword() {
                    const password = document.getElementById('password');
                    const toggleIcon = document.getElementById('toggleIcon');
                    
                    if (password.type === 'password') {
                        password.type = 'text';
                        toggleIcon.classList.remove('fa-eye');
                        toggleIcon.classList.add('fa-eye-slash');
                    } else {
                        password.type = 'password';
                        toggleIcon.classList.remove('fa-eye-slash');
                        toggleIcon.classList.add('fa-eye');
                    }
                }

                @if($loginType === 'both')
                document.querySelectorAll('[name="login_method"]').forEach(radio => {
                    radio.addEventListener('change', function() {
                        const icon = document.querySelector('.input-group-text i');
                        const input = document.getElementById('login_id');
                        
                        if (this.value === 'nisn') {
                            icon.className = 'fas fa-id-card text-primary';
                            input.placeholder = 'Masukkan NISN';
                        } else {
                            icon.className = 'fas fa-user text-primary';
                            input.placeholder = 'Masukkan Username';
                        }
                    });
                });
                @endif
                </script>
            </div>
            <div class="login-footer">
                <p class="mb-0">Butuh bantuan? Tanyakan kepada Guru</p>
            </div>
        </div>            
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('/js/pwa.js') }}"></script>

    <script>
        @if(session('error'))
            Swal.fire({
                title: 'Gagal Login',
                text: '{{ session('error') }}',
                imageUrl: '{{ asset('images/dino-error.png') }}',
                imageWidth: 150,
                imageHeight: 150,
                confirmButtonColor: '#AEC6CF',
                confirmButtonText: 'Coba Lagi'
            });
        @endif

        @error('login_id')
            Swal.fire({
                title: 'NISN/Username Tidak Valid',
                text: '{{ $message }}',
                imageUrl: '{{ asset('images/dino-error.png') }}',
                imageWidth: 150,
                imageHeight: 150,
                confirmButtonColor: '#AEC6CF',
                confirmButtonText: 'Ok'
            });
        @enderror

        @error('password')
            Swal.fire({
                title: 'Password Salah',
                text: '{{ $message }}',
                imageUrl: '{{ asset('images/dino-error.png') }}',
                imageWidth: 150,
                imageHeight: 150,
                confirmButtonColor: '#AEC6CF',
                confirmButtonText: 'Ok'
            });
        @enderror

        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const loginId = document.getElementById('login_id').value.trim();
            const password = document.getElementById('password').value;
            
            if (!loginId && !password) {
                Swal.fire({
                    title: 'Form Kosong',
                    text: 'Silakan isi NISN/Username dan Password!',
                    imageUrl: '{{ asset('images/dino-warning.png') }}',
                    imageWidth: 150,
                    imageHeight: 150,
                    confirmButtonColor: '#AEC6CF',
                    confirmButtonText: 'Ok'
                });
                return;
            }
            
            if (!loginId) {
                Swal.fire({
                    title: 'NISN/Username Kosong',
                    text: 'Silakan isi NISN atau Username anda!',
                    imageUrl: '{{ asset('images/dino-warning.png') }}',
                    imageWidth: 150,
                    imageHeight: 150,
                    confirmButtonColor: '#AEC6CF',
                    confirmButtonText: 'Ok'
                });
                return;
            }
            
            if (!password) {
                Swal.fire({
                    title: 'Password Kosong',
                    text: 'Silakan isi Password anda!',
                    imageUrl: '{{ asset('images/dino-warning.png') }}',
                    imageWidth: 150,
                    imageHeight: 150,
                    confirmButtonColor: '#AEC6CF',
                    confirmButtonText: 'Ok'
                });
                return;
            }

            // Show loading state
            Swal.fire({
                title: 'Memproses...',
                text: 'Mohon tunggu sebentar',
                imageUrl: '{{ asset('images/dino-loading.gif') }}',
                imageWidth: 150,
                imageHeight: 150,
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // If validation passes, submit the form
            this.submit();
        });
    </script>
</body>
</html>
