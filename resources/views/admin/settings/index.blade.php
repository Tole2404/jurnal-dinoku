@extends('admin.admin_layout')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-cog fa-sm text-gray-500 me-2"></i>Settings
        </h1>
    </div>

    <!-- Admin Account Settings Card -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-transparent py-3">
            <h5 class="card-title mb-0 text-primary">
                <i class="fas fa-user-shield fa-sm me-2"></i>Admin Account Settings
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.settings.update-account') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label for="admin_email" class="form-label fw-medium">
                        <i class="fas fa-envelope fa-sm text-gray-500 me-1"></i>Email Address
                    </label>
                    <input type="email" class="form-control @error('admin_email') is-invalid @enderror" 
                           id="admin_email" name="admin_email" 
                           value="{{ old('admin_email', Auth::user()->email) }}"
                           placeholder="admin@example.com">
                    @error('admin_email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="current_password" class="form-label fw-medium">
                        <i class="fas fa-lock fa-sm text-gray-500 me-1"></i>Current Password
                    </label>
                    <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                           id="current_password" name="current_password" 
                           placeholder="Enter current password">
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="new_password" class="form-label fw-medium">
                        <i class="fas fa-key fa-sm text-gray-500 me-1"></i>New Password
                    </label>
                    <input type="password" class="form-control @error('new_password') is-invalid @enderror" 
                           id="new_password" name="new_password" 
                           placeholder="Enter new password">
                    @error('new_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="new_password_confirmation" class="form-label fw-medium">
                        <i class="fas fa-key fa-sm text-gray-500 me-1"></i>Confirm New Password
                    </label>
                    <input type="password" class="form-control" 
                           id="new_password_confirmation" name="new_password_confirmation" 
                           placeholder="Confirm new password">
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Update Account
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- General Settings Card -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-3 p-sm-4">
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                
                <div class="row g-3 g-md-4">
                    <div class="col-12 col-lg-6">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-header bg-transparent py-3">
                                <h5 class="card-title mb-0 text-primary d-flex align-items-center">
                                    <i class="fas fa-globe fa-sm me-2"></i>
                                    <span>General Settings</span>
                                </h5>
                            </div>
                            <div class="card-body p-3 p-sm-4">
                                <div class="mb-4">
                                    <label for="site_name" class="form-label fw-medium">
                                        <i class="fas fa-signature fa-sm text-gray-500 me-1"></i>Site Name
                                    </label>
                                    <input type="text" class="form-control @error('site_name') is-invalid @enderror" 
                                           id="site_name" name="site_name" 
                                           value="{{ old('site_name', \App\Models\Setting::get('site_name')) }}"
                                           placeholder="Enter site name">
                                    @error('site_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="site_description" class="form-label fw-medium">
                                        <i class="fas fa-align-left fa-sm text-gray-500 me-1"></i>Site Description
                                    </label>
                                    <textarea class="form-control @error('site_description') is-invalid @enderror" 
                                              id="site_description" name="site_description" 
                                              rows="4"
                                              placeholder="Enter site description">{{ old('site_description', \App\Models\Setting::get('site_description')) }}</textarea>
                                    @error('site_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-header bg-transparent py-3">
                                <h5 class="card-title mb-0 text-primary d-flex align-items-center">
                                    <i class="fas fa-server fa-sm me-2"></i>
                                    <span>System Settings</span>
                                </h5>
                            </div>
                            <div class="card-body p-3 p-sm-4">
                                <div class="mb-4">
                                    <label for="login_type" class="form-label fw-medium">
                                        <i class="fas fa-sign-in-alt fa-sm text-gray-500 me-1"></i>Login Method
                                    </label>
                                    <select class="form-select @error('login_type') is-invalid @enderror" 
                                            id="login_type" name="login_type">
                                        <option value="both" {{ old('login_type', \App\Models\Setting::get('login_type')) === 'both' ? 'selected' : '' }}>
                                            NISN atau Username
                                        </option>
                                        <option value="nisn" {{ old('login_type', \App\Models\Setting::get('login_type')) === 'nisn' ? 'selected' : '' }}>
                                            NISN saja
                                        </option>
                                        <option value="username" {{ old('login_type', \App\Models\Setting::get('login_type')) === 'username' ? 'selected' : '' }}>
                                            Username saja
                                        </option>
                                    </select>
                                    @error('login_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text text-muted">
                                        <i class="fas fa-info-circle fa-sm me-1"></i>Metode login yang diizinkan untuk siswa dan guru
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="pagination_limit" class="form-label fw-medium">
                                        <i class="fas fa-list-ol fa-sm text-gray-500 me-1"></i>Items Per Page
                                    </label>
                                    <div class="input-group">
                                        <input type="number" class="form-control @error('pagination_limit') is-invalid @enderror" 
                                               id="pagination_limit" name="pagination_limit" min="5" max="100"
                                               value="{{ old('pagination_limit', \App\Models\Setting::get('pagination_limit')) }}"
                                               placeholder="10">
                                        <span class="input-group-text bg-light">items</span>
                                    </div>
                                    @error('pagination_limit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text text-muted">
                                        <i class="fas fa-info-circle fa-sm me-1"></i>Number of items to show per page in tables (5-100)
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary w-100 w-sm-auto">
                        <i class="fas fa-save me-2"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Card Styles */
.card {
    transition: transform 0.2s ease-in-out;
    border-radius: 0.75rem;
}

.card:hover {
    transform: translateY(-2px);
}

/* Form Control Styles */
.form-control {
    border-radius: 0.5rem;
    padding: 0.75rem 1rem;
    font-size: 0.9rem;
    border: 1px solid #d1d3e2;
}

.form-control:focus {
    border-color: #4e73df;
    box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
}

/* Button Styles */
.btn {
    padding: 0.75rem 1.5rem;
    font-size: 0.9rem;
    border-radius: 0.5rem;
    transition: all 0.2s;
}

.btn:hover {
    transform: translateY(-1px);
}

/* Colors and Typography */
.text-primary {
    color: #4e73df !important;
}

.card-header {
    border-bottom: 1px solid rgba(0,0,0,.05);
}

.form-label {
    color: #5a5c69;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

/* Input Group Styles */
.input-group .form-control {
    border-right: none;
}

.input-group-text {
    border-radius: 0 0.5rem 0.5rem 0;
    border: 1px solid #d1d3e2;
    border-left: none;
    background-color: #f8f9fc;
    padding: 0.75rem 1rem;
    font-size: 0.9rem;
}

/* Helper Text */
.form-text {
    font-size: 0.875rem;
    margin-top: 0.5rem;
    color: #858796;
}

/* Responsive Adjustments */
@media (max-width: 576px) {
    .card-body {
        padding: 1rem;
    }
    
    .form-control, 
    .input-group-text {
        font-size: 1rem;
        padding: 0.625rem 0.875rem;
    }
    
    .btn {
        width: 100%;
        padding: 0.875rem;
    }
    
    .card-header {
        padding: 0.875rem 1rem;
    }
}

/* Card Title Alignment */
.card-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1.1rem;
}

/* Invalid Feedback Positioning */
.invalid-feedback {
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

/* Focus States */
.form-control:focus,
.btn:focus {
    outline: none;
    box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
}

/* Smooth Transitions */
.form-control,
.btn,
.card {
    transition: all 0.2s ease-in-out;
}
</style>
@endsection