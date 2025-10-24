@extends('admin.admin_layout')

@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-tachometer-alt fa-sm text-primary me-2"></i>Dashboard
        </h1>
    </div>

    <div class="row">
        <!-- Total Users Card -->
        <div class="col-12 col-sm-6 col-xl-3 mb-4">
            <div class="card border-start border-primary border-4 shadow h-100">
                <div class="card-body">
                    <div class="row align-items-center g-0">
                        <div class="col">
                            <div class="text-uppercase fw-bold text-primary mb-1 small">
                                Total Users
                            </div>
                            <div class="h3 mb-0 fw-bold">{{ $totalUsers }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-primary opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @foreach($rolesData as $index => $role)
        <!-- {{ $role['name'] }} Users Card -->
        <div class="col-12 col-sm-6 col-xl-3 mb-4">
            <div class="card border-start border-info border-4 shadow h-100">
                <div class="card-body">
                    <div class="row align-items-center g-0">
                        <div class="col">
                            <div class="text-uppercase fw-bold text-info mb-1 small">
                                {{ $role['name'] }}
                            </div>
                            <div class="h3 mb-0 fw-bold">{{ $role['count'] }}</div>
                            <div class="text-muted small mt-2">{{ $role['percentage'] }}% of total</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-tag fa-2x text-info opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row">
        <!-- Latest Users -->
        <div class="col-12 col-xl-8 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2">
                        <h6 class="m-0 fw-bold text-primary">
                            <i class="fas fa-users fa-sm me-2"></i>Latest Registered Users
                        </h6>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge bg-primary-subtle text-primary rounded-pill">
                                Last {{ count($latestUsers) }} Users
                            </span>
                            <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center">
                                <i class="fas fa-plus fa-sm me-2"></i>Add User
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4">User</th>
                                    <th class="d-none d-md-table-cell">NISN</th>
                                    <th>Role</th>
                                    <th class="text-end px-4 d-none d-sm-table-cell">Registered</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestUsers as $user)
                                <tr>
                                    <td class="px-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary-subtle text-primary rounded-circle me-2 d-flex align-items-center justify-content-center flex-shrink-0" 
                                                 style="width: 32px; height: 32px; font-size: 14px;">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="fw-medium text-truncate">{{ $user->name }}</div>
                                                <div class="text-muted small d-sm-none">{{ $user->created_at->diffForHumans() }}</div>
                                                <div class="text-muted small d-md-none">{{ $user->nisn }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="d-none d-md-table-cell">
                                        <span class="text-muted">{{ $user->nisn }}</span>
                                    </td>
                                    <td>
                                        @if($user->role)
                                            @php
                                                $roleColors = [
                                                    'admin' => ['bg-primary-subtle text-primary', 'fa-user-shield'],
                                                    'teacher' => ['bg-success-subtle text-success', 'fa-chalkboard-teacher'],
                                                    'student' => ['bg-info-subtle text-info', 'fa-user-graduate'],
                                                    'staff' => ['bg-secondary-subtle text-secondary', 'fa-user-tie']
                                                ];
                                                $defaultColor = ['bg-primary-subtle text-primary', 'fa-user-tag'];
                                                [$colorClass, $icon] = $roleColors[strtolower($user->role->name)] ?? $defaultColor;
                                            @endphp
                                            <span class="badge rounded-pill {{ $colorClass }} px-2 py-1">
                                                <i class="fas {{ $icon }} fa-sm me-1"></i>
                                                <span class="d-none d-sm-inline">{{ $user->role->name }}</span>
                                                <span class="d-sm-none">{{ substr($user->role->name, 0, 1) }}</span>
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-warning-subtle text-warning px-2 py-1">
                                                <i class="fas fa-exclamation-circle fa-sm me-1"></i>
                                                <span class="d-none d-sm-inline">No Role</span>
                                                <span class="d-sm-none">N/A</span>
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end px-4 d-none d-sm-table-cell">
                                        <div class="text-muted" data-bs-toggle="tooltip" title="{{ $user->created_at->format('Y-m-d H:i:s') }}">
                                            <i class="fas fa-clock fa-sm me-1"></i>
                                            {{ $user->created_at->diffForHumans() }}
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Role Distribution -->
        <div class="col-12 col-xl-4 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex align-items-center">
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="fas fa-chart-pie fa-sm me-2"></i>User Role Distribution
                    </h6>
                </div>
                <div class="card-body">
                    @foreach($rolesData as $role)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small fw-bold">{{ $role['name'] }}</span>
                            <span class="small text-muted">{{ $role['count'] }} users</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-info" role="progressbar" 
                                 style="width: {{ $role['percentage'] }}%" 
                                 aria-valuenow="{{ $role['percentage'] }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <div class="mt-4">
                        <h6 class="fw-bold mb-3">Quick Actions</h6>
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.users.create') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-center">
                                <i class="fas fa-user-plus me-2"></i> Add New User
                            </a>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-center">
                                <i class="fas fa-users me-2"></i> Manage Users
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Color Utilities */
.bg-primary-subtle { background-color: rgba(78, 115, 223, 0.1); }
.bg-success-subtle { background-color: rgba(40, 167, 69, 0.1); }
.bg-info-subtle { background-color: rgba(23, 162, 184, 0.1); }
.bg-warning-subtle { background-color: rgba(246, 194, 62, 0.1); }
.bg-secondary-subtle { background-color: rgba(108, 117, 125, 0.1); }

.text-primary { color: #4e73df !important; }
.text-success { color: #28a745 !important; }
.text-info { color: #17a2b8 !important; }
.text-warning { color: #f6c23e !important; }
.text-secondary { color: #6c757d !important; }

/* Table Styles */
.table > :not(caption) > * > * {
    padding: 1rem 0.75rem;
}

@media (max-width: 575.98px) {
    .table > :not(caption) > * > * {
        padding: 0.75rem 0.5rem;
    }
}

/* Card & Button Styles */
.card {
    margin-bottom: 1rem;
}

.btn-sm {
    padding: 0.25rem 0.75rem;
    font-size: 0.875rem;
    border-radius: 0.5rem;
}

.avatar-sm {
    font-weight: 500;
}

.card-header {
    border-bottom: 1px solid rgba(0,0,0,.05);
}

/* Progress Bar */
.progress {
    border-radius: 0.5rem;
    background-color: rgba(0,0,0,.05);
}

.progress-bar {
    border-radius: 0.5rem;
}

/* Responsive Text */
@media (max-width: 575.98px) {
    .h3 {
        font-size: 1.5rem;
    }
    
    .card-body {
        padding: 1rem;
    }
}

/* Fix text truncation */
.text-truncate {
    max-width: 150px;
}

@media (min-width: 768px) {
    .text-truncate {
        max-width: 250px;
    }
}
</style>

<script>
$(document).ready(function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl, {
            trigger: 'hover'
        })
    });

    // Handle table responsiveness
    if (window.innerWidth < 576) {
        $('.table-responsive').addClass('table-sm');
    }
});
</script>
@endsection
