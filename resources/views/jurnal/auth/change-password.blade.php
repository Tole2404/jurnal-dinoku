@extends('jurnal.layouts.app')

@section('content')
<style>
    .change-password-container {
        background-color: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        margin: 20px auto;
    }
    .form-label {
        font-family: 'Comic Sans MS', cursive;
        color: #2196F3;
        font-size: 16px;
        margin-bottom: 8px;
    }
    .form-control {
        border-radius: 12px;
        border: 2px solid #E3F2FD;
        padding: 12px;
        transition: all 0.3s ease;
        background: white;
    }
    .form-control:focus {
        border-color: #90CAF9;
        box-shadow: 0 0 0 0.25rem rgba(144, 202, 249, 0.25);
    }
    .btn-primary {
        background: linear-gradient(45deg, #2196F3, #64B5F6);
        border: none;
        border-radius: 12px;
        padding: 12px 24px;
        font-family: 'Comic Sans MS', cursive;
        transition: all 0.3s ease;
        width: 100%;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(33, 150, 243, 0.3);
    }
    .alert {
        border-radius: 12px;
        font-family: 'Comic Sans MS', cursive;
    }
    .invalid-feedback {
        font-family: 'Comic Sans MS', cursive;
        font-size: 14px;
    }
    @keyframes bubble {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    .btn:active {
        animation: bubble 0.3s ease;
    }
    .input-group-text {
        border-radius: 12px 0 0 12px;
        border: 2px solid #E3F2FD;
        border-right: none;
        background-color: white;
        color: #2196F3;
    }
    .btn-outline-secondary {
        background-color: white;
        border: 2px solid #E3F2FD;
        border-left: none;
        color: #2196F3;
    }
    .btn-outline-secondary:hover {
        background-color: #E3F2FD;
        color: #2196F3;
        border-color: #E3F2FD;
    }
</style>

<!-- Header Bar -->
<div style="background-color: #64B5F6; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); position: relative; z-index: 10000;" class="header-animate">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center" style="padding: 15px;">
            <h2 class="app-title text-white mb-0">
                <i class="fas fa-key me-2"></i>Ubah Password
            </h2>
            
            <div class="dropdown">
                <div class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                    <img src="{{ asset('images/logo1.png') }}" 
                        alt="App Logo" 
                        class="rounded-circle"
                        style="width: 45px; height: 45px; object-fit: contain; background-color: white; padding: 5px;">
                </div>
                <ul class="dropdown-menu dropdown-menu-end" style="position: absolute !important; z-index: 10000;">
                    <li>
                        <a class="dropdown-item" href="{{ route('jurnal.student.dashboard') }}">
                            <i class="fas fa-home me-2"></i>Kembali ke Dashboard
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="change-password-container">
                <form method="POST" action="{{ route('password.change') }}" id="passwordChangeForm">
                    @csrf
                    <div class="mb-4">
                        <label for="current_password" class="form-label">
                            <i class="fas fa-lock me-2"></i>Password Kamu Saat Ini
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input id="current_password" type="password" 
                                class="form-control @error('current_password') is-invalid @enderror" 
                                name="current_password" required
                                autocomplete="current-password"
                                placeholder="Masukkan password kamu yang sekarang...">
                            <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('current_password', 'toggleIcon1')">
                                <i class="fas fa-eye" id="toggleIcon1"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <span class="invalid-feedback" role="alert">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="new_password" class="form-label">
                            <i class="fas fa-star me-2"></i>Password Baru
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input id="new_password" type="password" 
                                class="form-control @error('new_password') is-invalid @enderror" 
                                name="new_password" required
                                autocomplete="new-password"
                                placeholder="Buat password baru yang keren...">
                            <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('new_password', 'toggleIcon2')">
                                <i class="fas fa-eye" id="toggleIcon2"></i>
                            </button>
                        </div>
                        @error('new_password')
                            <span class="invalid-feedback" role="alert">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="new_password_confirmation" class="form-label">
                            <i class="fas fa-check-circle me-2"></i>Ulangi Password Baru
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input id="new_password_confirmation" type="password" 
                                class="form-control" 
                                name="new_password_confirmation" required
                                autocomplete="new-password"
                                placeholder="Ketik ulang password baru kamu...">
                            <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('new_password_confirmation', 'toggleIcon3')">
                                <i class="fas fa-eye" id="toggleIcon3"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-magic me-2"></i>Simpan Password Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="bear-image">
    <img src="{{ asset('images/beruang.png') }}" alt="Bear" class="bear">
</div>

<style>
.bear-image {
    position: fixed;
    bottom: 80px;
    left: 0;
    width: 100%;
    display: flex;
    justify-content: center;
    z-index: 999;
    pointer-events: none;
    opacity: 0.3;
}

.bear {
    width: 300px;
    height: auto;
    margin-bottom: 0;
}

@media (max-width: 768px) {
    .bear {
        width: 250px;
        margin-bottom: 0;
    }
    
    .bear-image {
        bottom: 70px;
        z-index: 999;
    }
}

@media screen and (max-width: 320px) {
    .change-password-container {
        padding: 15px;
        margin: 10px;
    }
    
    .form-label {
        font-size: 14px;
    }
    
    .form-control {
        padding: 8px;
        font-size: 14px;
    }
    
    .input-group-text {
        padding: 8px;
    }
    
    .btn-outline-secondary {
        padding: 8px;
    }
    
    .btn-primary {
        padding: 10px 16px;
        font-size: 14px;
    }
    
    .bear {
        width: 200px;
    }
    
    .bear-image {
        bottom: 60px;
    }

    .header-animate h2 {
        font-size: 20px;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

document.getElementById('passwordChangeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(json => Promise.reject(json));
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            Swal.fire({
                title: 'Yeay!',
                text: data.message,
                icon: 'success',
                confirmButtonText: 'Oke!',
                confirmButtonColor: '#2196F3',
                showClass: {
                    popup: 'animate__animated animate__bounceIn'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = data.redirectUrl;
                }
            });
        } else {
            throw new Error(data.message || 'Terjadi kesalahan');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        let errorMessage = 'Terjadi kesalahan saat mengubah password';
        
        // Handle validation errors
        if (error.errors) {
            errorMessage = Object.values(error.errors).flat().join('<br>');
        } else if (error.message) {
            errorMessage = error.message;
        }
        
        Swal.fire({
            title: 'Oops!',
            html: errorMessage,
            icon: 'error',
            confirmButtonText: 'Coba Lagi',
            confirmButtonColor: '#2196F3',
            showClass: {
                popup: 'animate__animated animate__shakeX'
            }
        });
    });
});

// Show error messages if any
@if($errors->any())
    Swal.fire({
        title: 'Oops!',
        html: '{!! implode("<br>", $errors->all()) !!}',
        icon: 'error',
        confirmButtonText: 'Oke',
        confirmButtonColor: '#2196F3',
        showClass: {
            popup: 'animate__animated animate__shakeX'
        }
    });
@endif

// Show success message if any
@if(session('success'))
    Swal.fire({
        title: 'Yeay!',
        text: '{{ session('success') }}',
        icon: 'success',
        confirmButtonText: 'Oke!',
        confirmButtonColor: '#2196F3',
        showClass: {
            popup: 'animate__animated animate__bounceIn'
        }
    });
@endif
</script>
@endsection
