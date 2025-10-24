@extends('admin.admin_layout')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-plus fa-sm text-primary me-2"></i>Create New User
        </h1>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm px-3 d-inline-flex align-items-center">
            <i class="fas fa-arrow-left fa-sm me-2"></i>Back to List
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-3 p-sm-4">
            <form action="{{ route('admin.users.store') }}" method="POST" class="needs-validation" novalidate>
                @csrf

                <!-- Personal Information -->
                <div class="mb-4">
                    <h5 class="text-primary d-flex align-items-center mb-4">
                        <i class="fas fa-user fa-sm me-2"></i>
                        <span>Personal Information</span>
                    </h5>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label fw-medium">
                                <i class="fas fa-signature fa-sm text-gray-500 me-1"></i>Nama Lengkap
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" 
                                   placeholder="Masukkan nama lengkap" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="username" class="form-label fw-medium">
                                <i class="fas fa-user fa-sm text-gray-500 me-1"></i>Username
                            </label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror" 
                                   id="username" name="username" value="{{ old('username') }}" 
                                   placeholder="Masukkan username" required>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="nisn" class="form-label fw-medium">
                                <i class="fas fa-id-card fa-sm text-gray-500 me-1"></i>NISN
                            </label>
                            <input type="text" class="form-control @error('nisn') is-invalid @enderror" 
                                   id="nisn" name="nisn" value="{{ old('nisn') }}" 
                                   placeholder="Masukkan NISN" required>
                            @error('nisn')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="birth_date" class="form-label fw-medium">
                                <i class="fas fa-calendar fa-sm text-gray-500 me-1"></i>Tanggal Lahir
                            </label>
                            <input type="date" class="form-control @error('birth_date') is-invalid @enderror" 
                                   id="birth_date" name="birth_date" value="{{ old('birth_date') }}" 
                                   max="{{ date('Y-m-d') }}" required>
                            @error('birth_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="agama" class="form-label fw-medium">
                                <i class="fas fa-pray fa-sm text-gray-500 me-1"></i>Agama
                            </label>
                            <select class="form-select @error('agama') is-invalid @enderror" 
                                    id="agama" name="agama" required>
                                <option value="">Pilih Agama</option>
                                <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                <option value="Kristen" {{ old('agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                            </select>
                            @error('agama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="kelas" class="form-label fw-medium">
                                <i class="fas fa-chalkboard fa-sm text-gray-500 me-1"></i>Kelas
                            </label>
                            <select class="form-select @error('kelas') is-invalid @enderror" 
                                    id="kelas" name="kelas" required>
                                <option value="">Pilih Kelas</option>
                                <option value="1A" {{ old('kelas') == '1A' ? 'selected' : '' }}>1A</option>
                                <option value="1B" {{ old('kelas') == '1B' ? 'selected' : '' }}>1B</option>
                                <option value="Guru" {{ old('kelas') == 'Guru' ? 'selected' : '' }}>Guru</option>
                            </select>
                            @error('kelas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Account Settings -->
                <div class="mb-4">
                    <h5 class="text-primary d-flex align-items-center mb-4">
                        <i class="fas fa-lock fa-sm me-2"></i>
                        <span>Account Settings</span>
                    </h5>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="password" class="form-label fw-medium">
                                <i class="fas fa-key fa-sm text-gray-500 me-1"></i>Password
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" 
                                       placeholder="Enter password" required>
                                <button class="btn btn-outline-secondary d-flex align-items-center" type="button" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text mt-1">
                                <i class="fas fa-info-circle fa-sm me-1"></i>Minimum 8 characters
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="password_confirmation" class="form-label fw-medium">
                                <i class="fas fa-key fa-sm text-gray-500 me-1"></i>Confirm Password
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control" 
                                       id="password_confirmation" name="password_confirmation" 
                                       placeholder="Confirm password" required>
                                <button class="btn btn-outline-secondary d-flex align-items-center" type="button" id="toggleConfirmPassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="role_id" class="form-label fw-medium">
                                <i class="fas fa-user-tag fa-sm text-gray-500 me-1"></i>Role
                            </label>
                            <select class="form-select @error('role_id') is-invalid @enderror" 
                                    id="role_id" name="role_id" required>
                                <option value="">Select Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i>Create User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Form Controls */
.form-control, .form-select, .btn {
    min-height: 45px;
    border-radius: 0.5rem;
    font-size: 0.9rem;
}

.form-control[type="date"] {
    min-height: 45px;
    line-height: 1.5;
}

@media (max-width: 576px) {
    .form-control, .form-select, .btn {
        min-height: 42px;
        font-size: 0.875rem;
    }
}

.form-control:focus, .form-select:focus {
    border-color: #4e73df;
    box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
}

/* Input Groups */
.input-group .btn {
    border-radius: 0 0.5rem 0.5rem 0;
    border: 1px solid #d1d3e2;
    border-left: none;
    padding-left: 0.75rem;
    padding-right: 0.75rem;
}

.input-group .form-control {
    border-radius: 0.5rem 0 0 0.5rem;
}

/* Labels and Text */
.form-label {
    color: #5a5c69;
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
}

.form-text {
    font-size: 0.75rem;
    color: #858796;
}

.text-primary {
    color: #4e73df !important;
}

/* Card Styles */
.card {
    border-radius: 0.75rem;
}

@media (max-width: 576px) {
    .card-body {
        padding: 1rem;
    }
    
    h5 {
        font-size: 1rem;
    }
    
    .h3 {
        font-size: 1.25rem;
    }
}

/* Button Styles */
.btn-primary {
    min-height: 48px;
    font-weight: 500;
}

@media (max-width: 576px) {
    .btn-primary {
        min-height: 44px;
    }
}

/* Section Headers */
.section-header {
    border-bottom: 2px solid #e3e6f0;
    padding-bottom: 1rem;
    margin-bottom: 1.5rem;
}

/* Validation Styles */
.was-validated .form-control:invalid:focus,
.form-control.is-invalid:focus {
    box-shadow: 0 0 0 0.2rem rgba(231, 74, 59, 0.25);
}

/* Date Input Styles */
input[type="date"]::-webkit-calendar-picker-indicator {
    cursor: pointer;
    padding: 0.25rem;
    margin-right: 0.25rem;
}
</style>

<script>
$(document).ready(function() {
    // Toggle password visibility
    function togglePasswordVisibility(inputId, buttonId) {
        $(buttonId).on('click', function() {
            const input = $(inputId);
            const icon = $(this).find('i');
            
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                input.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });
    }

    // Initialize password toggles
    togglePasswordVisibility('#password', '#togglePassword');
    togglePasswordVisibility('#password_confirmation', '#toggleConfirmPassword');

    // Set max date for birth date
    const today = new Date().toISOString().split('T')[0];
    $('#birth_date').attr('max', today);

    // Bootstrap form validation
    (function() {
        'use strict';
        var forms = document.querySelectorAll('.needs-validation');
        Array.prototype.slice.call(forms).forEach(function(form) {
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    })();
});
</script>
@endsection