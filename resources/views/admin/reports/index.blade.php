@extends('admin.admin_layout')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
        <h1 class="h3 mb-0">
            <i class="fas fa-chart-bar text-primary me-2"></i>Reports & Analytics
        </h1>
        <button type="button" class="btn btn-primary w-100 w-sm-auto" data-bs-toggle="modal" data-bs-target="#exportModal">
            <i class="fas fa-download me-2"></i> Export Report
        </button>
    </div>

    <!-- Growth Overview -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-start border-primary border-4 shadow h-100">
                <div class="card-body">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <div class="text-uppercase fw-bold text-primary mb-1 small">
                                Current Month Users
                            </div>
                            <div class="h3 mb-0 fw-bold">{{ $currentMonthUsers }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-primary opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-start border-info border-4 shadow h-100">
                <div class="card-body">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <div class="text-uppercase fw-bold text-info mb-1 small">
                                Last Month Users
                            </div>
                            <div class="h3 mb-0 fw-bold">{{ $lastMonthUsers }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-info opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-start border-success border-4 shadow h-100">
                <div class="card-body">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <div class="text-uppercase fw-bold text-success mb-1 small">
                                Growth Rate
                            </div>
                            <div class="h3 mb-0 fw-bold d-flex align-items-center gap-2">
                                {{ number_format($growthRate, 1) }}%
                                @if($growthRate > 0)
                                    <i class="fas fa-arrow-up text-success small"></i>
                                @elseif($growthRate < 0)
                                    <i class="fas fa-arrow-down text-danger small"></i>
                                @endif
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-success opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-start border-warning border-4 shadow h-100">
                <div class="card-body">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <div class="text-uppercase fw-bold text-warning mb-1 small">
                                Total Roles
                            </div>
                            <div class="h3 mb-0 fw-bold">{{ $usersByRole->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-tag fa-2x text-warning opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- User Registration Chart -->
        <div class="col-12 col-xl-8">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-primary d-flex align-items-center">
                        <i class="fas fa-chart-line me-2"></i>User Registration Trend
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 300px;">
                        <canvas id="userRegistrationChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Role Distribution -->
        <div class="col-12 col-xl-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-primary d-flex align-items-center">
                        <i class="fas fa-chart-pie me-2"></i>Role Distribution
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 300px;">
                        <canvas id="roleDistributionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-header bg-white py-3 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2">
            <h6 class="m-0 fw-bold text-primary d-flex align-items-center">
                <i class="fas fa-history fa-sm me-2"></i>Recent Activity
            </h6>
            <span class="badge bg-primary-subtle text-primary rounded-pill">
                Last {{ count($recentUsers) }} Users
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">User</th>
                            <th class="d-none d-md-table-cell">NISN</th>
                            <th>Role</th>
                            <th class="text-end px-4">Registered</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentUsers as $user)
                        <tr>
                            <td class="px-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-primary-subtle text-primary rounded-circle me-2 d-flex align-items-center justify-content-center flex-shrink-0" 
                                         style="width: 32px; height: 32px; font-size: 14px;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="fw-medium text-truncate">{{ $user->name }}</div>
                                        <div class="small text-muted d-md-none">{{ $user->nisn }}</div>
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
                            <td class="text-end px-4">
                                <div class="text-muted" data-bs-toggle="tooltip" title="{{ $user->created_at->format('Y-m-d H:i:s') }}">
                                    <i class="fas fa-clock fa-sm me-1"></i>
                                    <span class="d-none d-sm-inline">{{ $user->created_at->diffForHumans() }}</span>
                                    <span class="d-sm-none">{{ $user->created_at->format('d/m/y') }}</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Export Modal -->
    <div class="modal fade" id="exportModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-file-export me-2"></i>Export Report
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.reports.export') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-file-alt me-2"></i>Report Type
                            </label>
                            <select name="type" class="form-select" required>
                                <option value="users">User Report</option>
                                <option value="roles">Role Distribution Report</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-file-export me-2"></i>Format
                            </label>
                            <select name="format" class="form-select" required>
                                <option value="csv">CSV</option>
                                <option value="excel">Excel</option>
                            </select>
                        </div>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-calendar me-2"></i>Date From
                                    </label>
                                    <input type="date" name="date_from" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-calendar me-2"></i>Date To
                                    </label>
                                    <input type="date" name="date_to" class="form-control" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-download me-2"></i>Export
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
    /* Card Styles */
    .card {
        border-radius: 0.75rem;
        transition: transform 0.2s;
    }

    .card:hover {
        transform: translateY(-2px);
    }

    .card-body {
        padding: 1.25rem;
    }

    @media (max-width: 576px) {
        .card-body {
            padding: 1rem;
        }
    }

    /* Chart Styles */
    .chart-container {
        width: 100%;
        margin: 0 auto;
    }

    /* Table Styles */
    .table > :not(caption) > * > * {
        padding: 1rem 0.75rem;
    }

    @media (max-width: 576px) {
        .table > :not(caption) > * > * {
            padding: 0.75rem 0.5rem;
        }
    }

    /* Text Truncation */
    .text-truncate {
        max-width: 150px;
    }

    @media (min-width: 768px) {
        .text-truncate {
            max-width: 250px;
        }
    }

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

    /* Avatar Styles */
    .avatar-sm {
        font-weight: 500;
        transition: transform 0.2s;
    }

    /* Modal Styles */
    .modal-content {
        border-radius: 0.75rem;
    }

    .form-control,
    .form-select {
        border-radius: 0.5rem;
        padding: 0.625rem 0.875rem;
    }

    .btn {
        border-radius: 0.5rem;
        padding: 0.625rem 1rem;
    }

    @media (max-width: 576px) {
        .modal-footer {
            flex-direction: column;
            gap: 0.5rem;
        }

        .modal-footer .btn {
            width: 100%;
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

        // Handle responsive charts
        function handleResize() {
            $('.chart-container').each(function() {
                $(this).css('height', $(this).width() > 600 ? '300px' : '250px');
            });
        }

        handleResize();
        $(window).resize(handleResize);
    });
    </script>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chart.js default configuration
    Chart.defaults.font.size = 12;
    Chart.defaults.font.family = "'Nunito', 'Segoe UI', arial";
    Chart.defaults.plugins.legend.labels.usePointStyle = true;

    // User Registration Chart
    const registrationCtx = document.getElementById('userRegistrationChart').getContext('2d');
    new Chart(registrationCtx, {
        type: 'line',
        data: {
            labels: @json($userRegistrations->pluck('month')),
            datasets: [{
                label: 'New Users',
                data: @json($userRegistrations->pluck('count')),
                borderColor: '#4e73df',
                tension: 0.3,
                fill: true,
                backgroundColor: 'rgba(78, 115, 223, 0.05)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Role Distribution Chart
    const roleCtx = document.getElementById('roleDistributionChart').getContext('2d');
    new Chart(roleCtx, {
        type: 'doughnut',
        data: {
            labels: @json($usersByRole->pluck('name')),
            datasets: [{
                data: @json($usersByRole->pluck('users_count')),
                backgroundColor: [
                    '#4e73df',
                    '#1cc88a',
                    '#36b9cc',
                    '#f6c23e',
                    '#e74a3b'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        boxWidth: 12,
                        boxHeight: 12
                    }
                }
            },
            cutout: '60%'
        }
    });
});
</script>
@endpush
