<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        :root {
            --primary-color: #5B8EF4;
            --primary-light: #7BA4FF;
        }

        body {
            min-height: 100vh;
            background: url('{{ asset('images/background-tk.jpg') }}') no-repeat center center fixed;
            background-size: cover;
            position: relative;
            font-family: 'Nunito', sans-serif;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
            background: rgba(255, 255, 255, 0.85);
        }

        .login-header {
            background: var(--primary-color);
            color: white;
            padding: 25px;
            border-radius: 20px 20px 0 0;
            text-align: center;
        }

        .login-header h4 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }

        .login-body {
            padding: 35px;
            background: rgba(255, 255, 255, 0.85);
            border-radius: 0 0 20px 20px;
        }

        .form-label {
            color: #333;
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 0.5rem;
        }

        .input-group {
            border-radius: 12px;
            overflow: hidden;
            background: white;
            border: 2px solid #e9ecef;
        }

        .input-group:focus-within {
            border-color: var(--primary-color);
        }

        .input-group-text {
            background: white;
            border: none;
            color: #5B8EF4;
            padding: 0.75rem 1rem;
        }

        .form-control {
            border: none;
            padding: 0.75rem 1rem;
            font-size: 1rem;
            background: white;
        }

        .form-control:focus {
            box-shadow: none;
            background: white;
        }

        .btn-primary {
            background: var(--primary-color);
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            border-radius: 12px;
            font-size: 1rem;
        }

        .alert {
            border: none;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-weight: 500;
            background: #FFF3F3;
            color: #dc3545;
            border: 1px solid #FFE5E5;
        }

        .invalid-feedback {
            font-size: 0.85rem;
            color: #dc3545;
            margin-top: 0.5rem;
        }

        @media (max-width: 576px) {
            .login-card {
                margin: 0 15px;
            }

            .login-header {
                padding: 20px;
            }

            .login-body {
                padding: 25px;
            }

            .login-header h4 {
                font-size: 1.3rem;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-card {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="card login-card">
            <div class="login-header">
                <h4 class="mb-0">
                    <i class="fas fa-user-shield me-2"></i>Admin Login
                </h4>
            </div>
            <div class="login-body">
                @if(session('error'))
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf
                    <div class="mb-4">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope me-2 text-primary"></i>Email Address
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-at"></i>
                            </span>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                id="email" name="email" value="{{ old('email') }}" 
                                placeholder="Enter your email"
                                required autofocus>
                        </div>
                        @error('email')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock me-2 text-primary"></i>Password
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-key"></i>
                            </span>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                id="password" name="password" 
                                placeholder="Enter your password"
                                required>
                            <button class="btn btn-outline-secondary border-0 bg-transparent" type="button" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt me-2"></i>Login to Dashboard
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });

        // SweetAlert untuk error session
        @if(session('error'))
            Swal.fire({
                title: 'Login Gagal',
                text: '{{ session('error') }}',
                imageUrl: '{{ asset('images/dino-error.png') }}',
                imageWidth: 150,
                imageHeight: 150,
                confirmButtonColor: '#5B8EF4',
                confirmButtonText: 'Coba Lagi'
            });
        @endif

        // SweetAlert untuk validasi form
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            
            if (!email && !password) {
                Swal.fire({
                    title: 'Form Kosong',
                    text: 'Silakan isi Email dan Password!',
                    imageUrl: '{{ asset('images/dino-warning.png') }}',
                    imageWidth: 150,
                    imageHeight: 150,
                    confirmButtonColor: '#5B8EF4',
                    confirmButtonText: 'Ok'
                });
                return;
            }
            
            if (!email) {
                Swal.fire({
                    title: 'Email Kosong',
                    text: 'Silakan isi Email anda!',
                    imageUrl: '{{ asset('images/dino-warning.png') }}',
                    imageWidth: 150,
                    imageHeight: 150,
                    confirmButtonColor: '#5B8EF4',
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
                    confirmButtonColor: '#5B8EF4',
                    confirmButtonText: 'Ok'
                });
                return;
            }

            // Validasi format email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                Swal.fire({
                    title: 'Format Email Salah',
                    text: 'Silakan masukkan format email yang benar!',
                    imageUrl: '{{ asset('images/dino-warning.png') }}',
                    imageWidth: 150,
                    imageHeight: 150,
                    confirmButtonColor: '#5B8EF4',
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

        // SweetAlert untuk error validasi
        @error('email')
            Swal.fire({
                title: 'Email Tidak Valid',
                text: '{{ $message }}',
                imageUrl: '{{ asset('images/dino-error.png') }}',
                imageWidth: 150,
                imageHeight: 150,
                confirmButtonColor: '#5B8EF4',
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
                confirmButtonColor: '#5B8EF4',
                confirmButtonText: 'Ok'
            });
        @enderror
    </script>
</body>
</html>
