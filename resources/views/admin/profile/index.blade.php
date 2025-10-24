@extends('admin.admin_layout')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800">
            <i class="fas fa-user-cog fa-sm text-primary me-2"></i>
            <span class="d-none d-sm-inline">Pengaturan</span> Profil
        </h1>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('admin.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Personal Information -->
                <div class="mb-4">
                    <h5 class="text-primary mb-4 d-flex align-items-center">
                        <i class="fas fa-user fa-sm me-2"></i>
                        <span>Informasi Pribadi</span>
                    </h5>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label fw-medium d-flex align-items-center">
                                <i class="fas fa-signature fa-sm text-gray-500 me-1"></i>
                                <span>Nama Lengkap</span>
                            </label>
                            <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Password Section -->
                <div class="mb-4">
                    <h5 class="text-primary mb-4 d-flex align-items-center">
                        <i class="fas fa-lock fa-sm me-2"></i>
                        <span>Ubah Password</span>
                    </h5>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="current_password" class="form-label fw-medium d-flex align-items-center">
                                <i class="fas fa-key fa-sm text-gray-500 me-1"></i>
                                <span>Password Saat Ini</span>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-lg @error('current_password') is-invalid @enderror" 
                                    id="current_password" name="current_password">
                                <button class="btn btn-outline-secondary" type="button">
                                    <i class="fas fa-eye password-toggle"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="new_password" class="form-label fw-medium d-flex align-items-center">
                                <i class="fas fa-key fa-sm text-gray-500 me-1"></i>
                                <span>Password Baru</span>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-lg @error('new_password') is-invalid @enderror" 
                                    id="new_password" name="new_password">
                                <button class="btn btn-outline-secondary" type="button">
                                    <i class="fas fa-eye password-toggle"></i>
                                </button>
                            </div>
                            @error('new_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="new_password_confirmation" class="form-label fw-medium d-flex align-items-center">
                                <i class="fas fa-key fa-sm text-gray-500 me-1"></i>
                                <span>Konfirmasi Password Baru</span>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-lg" 
                                    id="new_password_confirmation" name="new_password_confirmation">
                                <button class="btn btn-outline-secondary" type="button">
                                    <i class="fas fa-eye password-toggle"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-2"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
@media (max-width: 767.98px) {
    .card-body {
        padding: 1.25rem !important;
    }

    .form-control-lg {
        font-size: 1rem;
        padding: 0.5rem 1rem;
    }

    .btn-lg {
        font-size: 1rem;
        padding: 0.5rem 1rem;
    }

    .h3 {
        font-size: 1.5rem;
    }

    h5 {
        font-size: 1.1rem;
    }
}

@media (max-width: 575.98px) {
    .card-body {
        padding: 1rem !important;
    }

    .row {
        --bs-gutter-y: 0.75rem;
    }

    .mb-4 {
        margin-bottom: 1rem !important;
    }
}

.input-group .btn {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0.5rem;
}

.input-group .btn i {
    font-size: 1rem;
}
</style>

<script>
$(document).ready(function() {
    // Toggle password visibility
    $('.password-toggle').click(function() {
        const passwordInput = $(this).closest('.input-group').find('input');
        const icon = $(this);
        
        if (passwordInput.attr('type') === 'password') {
            passwordInput.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            passwordInput.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });
});
</script>
@endsection
