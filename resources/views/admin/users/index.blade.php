@extends('admin.admin_layout')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
        <h1 class="h3 mb-0">
            <i class="fas fa-users fa-sm text-primary me-2"></i>Manajemen Pengguna
        </h1>
        <div class="d-flex flex-column flex-sm-row gap-2">
            <a href="{{ route('admin.users.export') }}" class="btn btn-success d-inline-flex align-items-center">
                <i class="fas fa-file-excel fa-sm me-2"></i>Export Excel
            </a>
            <button type="button" class="btn btn-info d-inline-flex align-items-center" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="fas fa-file-import fa-sm me-2"></i>Import Excel
            </button>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary d-inline-flex align-items-center">
                <i class="fas fa-plus fa-sm me-2"></i>Tambah Pengguna Baru
            </a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body p-3 p-sm-4">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <label for="role-filter" class="form-label mb-1">
                        <i class="fas fa-filter fa-sm text-gray-500 me-1"></i>Filter berdasarkan Peran:
                    </label>
                    <select id="role-filter" class="form-select">
                        <option value="">Semua Peran</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0 p-sm-3">
            <div class="table-responsive">
                <table id="usersTable" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="d-none d-sm-table-cell">No</th>
                            <th>Nama</th>
                            <th class="d-none d-md-table-cell">Username</th>
                            <th class="d-none d-lg-table-cell">NISN</th>
                            <th class="d-none d-lg-table-cell">Agama</th>
                            <th class="d-none d-lg-table-cell">Kelas</th>
                            <th class="d-none d-lg-table-cell">Tanggal Lahir</th>
                            <th>Peran</th>
                            <th class="d-none d-xl-table-cell">Dibuat Pada</th>
                            <th width="100px" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td class="d-none d-sm-table-cell"></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary-subtle text-primary rounded-circle me-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px;">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-truncate">{{ $user->name }}</div>
                                            <div class="text-muted small d-md-none">{{ $user->username }}</div>
                                            <div class="text-muted small d-lg-none">{{ $user->nisn }}</div>
                                            <div class="text-muted small d-xl-none">
                                                <i class="fas fa-clock fa-sm me-1"></i>{{ $user->created_at->format('Y-m-d') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell">{{ $user->username }}</td>
                                <td class="d-none d-lg-table-cell">{{ $user->nisn }}</td>
                                <td class="d-none d-lg-table-cell">{{ $user->agama ?? '-' }}</td>
                                <td class="d-none d-lg-table-cell">{{ $user->kelas ?? '-' }}</td>
                                <td class="d-none d-lg-table-cell">
                                    @if($user->birth_date)
                                        {{ $user->birth_date->format('d/m/Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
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
                                            <span class="d-none d-sm-inline">Tidak Ada Peran</span>
                                            <span class="d-sm-none">N/A</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="d-none d-xl-table-cell">
                                    <div class="text-muted small">
                                        <i class="fas fa-clock fa-sm me-1"></i>
                                        {{ $user->created_at->format('Y-m-d H:i') }}
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('admin.users.edit', $user) }}" 
                                           class="btn btn-sm btn-outline-primary d-flex align-items-center justify-content-center"
                                           style="width: 32px; height: 32px;"
                                           data-bs-toggle="tooltip"
                                           title="Edit Pengguna">
                                            <i class="fas fa-edit fa-sm"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-danger delete-user d-flex align-items-center justify-content-center"
                                                style="width: 32px; height: 32px;"
                                                data-id="{{ $user->id }}" 
                                                data-name="{{ $user->name }}"
                                                data-bs-toggle="tooltip"
                                                title="Hapus Pengguna">
                                            <i class="fas fa-trash fa-sm"></i>
                                        </button>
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

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importModalLabel">Import Data Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.users.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="file" class="form-label">File Excel/CSV</label>
                        <input type="file" class="form-control" id="file" name="file" accept=".xlsx,.xls,.csv" required>
                        <div class="form-text">
                            <i class="fas fa-info-circle fa-sm me-1"></i>Format yang didukung: .xlsx, .xls, .csv
                        </div>
                    </div>
                    <div class="alert alert-info">
                        <h6 class="alert-heading fw-bold mb-2">
                            <i class="fas fa-info-circle me-1"></i>Informasi
                        </h6>
                        <p class="mb-2">Password default: <strong>P + Tanggal Lahir (YYYYMMDD)</strong></p>
                        <p class="mb-2">Contoh: Untuk tanggal lahir 15 Mei 2008, password-nya adalah <strong>P20080515</strong></p>
                        <hr>
                        <p class="mb-2">Download template:</p>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.users.template', 'xlsx') }}" class="btn btn-sm btn-success">
                                <i class="fas fa-file-excel fa-sm me-1"></i>Excel (.xlsx)
                            </a>
                            <a href="{{ route('admin.users.template', 'csv') }}" class="btn btn-sm btn-info">
                                <i class="fas fa-file-csv fa-sm me-1"></i>CSV (.csv)
                            </a>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times fa-sm me-2"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-file-import fa-sm me-2"></i>Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<form id="delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl, {
            trigger: 'hover'
        })
    });

    // Initialize DataTable with responsive configuration
    var table = $('#usersTable').DataTable({
        language: {
            search: '<i class="fas fa-search fa-sm"></i>',
            searchPlaceholder: 'Cari pengguna...',
            lengthMenu: '<i class="fas fa-list fa-sm"></i> _MENU_ per halaman',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ pengguna',
            paginate: {
                first: '<i class="fas fa-angle-double-left"></i>',
                last: '<i class="fas fa-angle-double-right"></i>',
                next: '<i class="fas fa-angle-right"></i>',
                previous: '<i class="fas fa-angle-left"></i>'
            },
            emptyTable: 'Tidak ada data yang tersedia',
            zeroRecords: 'Tidak ditemukan data yang sesuai',
            infoEmpty: 'Menampilkan 0 sampai 0 dari 0 pengguna',
            infoFiltered: '(difilter dari _MAX_ total pengguna)'
        },
        dom: "<'row g-3'<'col-12 col-sm-6'l><'col-12 col-sm-6'f>>" +
             "<'table-responsive my-3't>" +
             "<'row align-items-center g-3'<'col-12 col-sm-6'i><'col-12 col-sm-6'p>>",
        order: [[0, 'asc']],
        pageLength: 10,
        responsive: {
            details: {
                type: 'column',
                target: 'tr'
            }
        },
        columnDefs: [
            {
                targets: 0,
                searchable: false,
                orderable: false,
                className: 'd-none d-sm-table-cell'
            },
            {
                targets: [2, 3, 4, 5, 6],
                responsivePriority: 2
            },
            {
                targets: -1,
                orderable: false,
                searchable: false,
                responsivePriority: 1
            }
        ],
        drawCallback: function(settings) {
            // Update row numbers
            this.api().column(0).nodes().each(function(cell, i) {
                cell.innerHTML = i + 1;
            });

            // Reinitialize tooltips after draw
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl, {
                    trigger: 'hover'
                })
            });
        }
    });

    // Role filter functionality
    $('#role-filter').on('change', function() {
        var role = $(this).val();
        table.column(7).search(role).draw();
    });

    // Delete user confirmation with responsive design
    $('.delete-user').click(function() {
        var userId = $(this).data('id');
        var userName = $(this).data('name');
        
        Swal.fire({
            title: 'Hapus Pengguna?',
            html: 'Anda akan menghapus pengguna: <strong>' + userName + '</strong><br>Tindakan ini tidak dapat dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-trash fa-sm me-1"></i>Ya, hapus!',
            cancelButtonText: '<i class="fas fa-times fa-sm me-1"></i>Batal',
            reverseButtons: true,
            customClass: {
                container: 'swal2-responsive',
                popup: 'rounded-3',
                confirmButton: 'btn btn-danger',
                cancelButton: 'btn btn-secondary me-2'
            },
            buttonsStyling: false,
            showClass: {
                popup: 'animate__animated animate__fadeIn'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOut'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                var form = $('#delete-form');
                form.attr('action', '/admin/users/' + userId);
                form.submit();
            }
        });
    });

    // Style the DataTables elements
    $('.dataTables_length select').addClass('form-select form-select-sm');
    $('.dataTables_filter input')
        .addClass('form-control form-control-sm ms-2')
        .attr('placeholder', 'Cari pengguna...');

    // Handle responsive layout
    $(window).on('resize', function() {
        table.columns.adjust();
    });
});
</script>

<style>
/* General Styles */
.card {
    border-radius: 0.75rem;
}

/* Table Styles */
.table > :not(caption) > * > * {
    padding: 0.75rem;
}

@media (max-width: 576px) {
    .table > :not(caption) > * > * {
        padding: 0.5rem;
    }
}

/* DataTables Responsive Styles */
.dataTables_wrapper .row {
    margin: 0;
}

.dataTables_length label,
.dataTables_filter label {
    display: flex;
    align-items: center;
    margin: 0;
    gap: 0.5rem;
}

.dataTables_length select {
    width: auto;
    margin: 0 0.5rem;
}

.dataTables_filter input {
    margin: 0;
}

.dataTables_info {
    font-size: 0.875rem;
    color: #6c757d;
}

.dataTables_paginate {
    display: flex;
    justify-content: flex-end;
    gap: 0.25rem;
}

@media (max-width: 576px) {
    .dataTables_paginate {
        justify-content: center;
    }
    
    .dataTables_info {
        text-align: center;
    }
    
    .dataTables_length,
    .dataTables_filter {
        margin-bottom: 0.5rem;
    }
    
    .dataTables_filter input {
        width: 100%;
        margin: 0;
    }
}

/* Avatar and Badge Styles */
.avatar-sm {
    font-size: 14px;
    font-weight: 500;
}

.badge {
    font-size: 0.75rem;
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

/* Button Styles */
.btn-sm {
    padding: 0.25rem;
    font-size: 0.875rem;
}

/* Fix text truncation */
.text-truncate {
    max-width: 200px;
}

@media (min-width: 768px) {
    .text-truncate {
        max-width: 300px;
    }
}

/* SweetAlert2 Responsive Styles */
.swal2-responsive {
    margin: 1rem;
}

.swal2-responsive .swal2-html-container {
    margin: 1rem 0;
}

@media (max-width: 576px) {
    .swal2-responsive .swal2-actions {
        flex-direction: column-reverse;
        gap: 0.5rem;
    }
    
    .swal2-responsive .btn {
        width: 100%;
        margin: 0 !important;
    }
}
</style>
@endpush
