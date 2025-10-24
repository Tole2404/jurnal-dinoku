@extends('jurnal.layouts.app')

@section('content')
<style>
.loading-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.9);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.dino-loading {
    width: 100px;
    height: 100px;
    background: url('{{ asset('images/logo1.png') }}') no-repeat center;
    background-size: contain;
}

.loading-text {
    margin-top: 20px;
    font-size: 18px;
    color: #FF6B6B;
    font-weight: bold;
}

.mobile-header {
    background: linear-gradient(135deg, #FF6B6B, #FF8E8E);
    padding: 15px;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    width: 100%;
    z-index: 1000;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    position: relative;
}

.back-button {
    display: flex;
    align-items: center;
    gap: 8px;
    color: white;
    text-decoration: none;
    font-size: 1rem;
    min-width: 80px;
}

.back-button i {
    font-size: 1.2rem;
}

.back-button:hover {
    color: white;
}

.logo {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
}

.icon-wrapper {
    width: 48px;
    height: 48px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-wrapper i {
    color: white;
    font-size: 24px;
}

.container {
    padding-top: 0px;
}

.card {
    border: none;
    box-shadow: 0 8px 30px rgba(0,0,0,0.05);
    border-radius: 20px;
}

.card-header {
    background: transparent;
    border-bottom: 2px solid #f8f9fa;
    padding: 25px;
    border-radius: 20px 20px 0 0 !important;
}

.card-header h4 {
    color: #444;
    font-weight: 600;
    margin: 0;
}

.form-select {
    border: 2px solid #f0f0f0;
    border-radius: 12px;
    padding: 10px 15px;
    font-size: 0.95rem;
    background-color: #fff;
    color: #444;
    min-width: 200px;
}

.form-select:focus {
    border-color: #FF6B6B;
    box-shadow: 0 0 0 0.25rem rgba(255, 107, 107, 0.15);
}

.form-control {
    border: 2px solid #f0f0f0;
    border-radius: 12px;
    padding: 10px 15px;
    font-size: 0.95rem;
    background-color: #fff;
    color: #444;
}

.form-control:focus {
    border-color: #FF6B6B;
    box-shadow: 0 0 0 0.25rem rgba(255, 107, 107, 0.15);
}

.search-wrapper {
    position: relative;
    min-width: 300px;
}

.search-wrapper i {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #666;
}

.search-wrapper .form-control {
    padding-right: 40px;
    transition: all 0.3s ease;
}

.search-wrapper .form-control:focus {
    min-width: 350px;
}

.no-data-message {
    display: none;
    text-align: center;
    padding: 40px 20px;
    color: #666;
}

.no-data-message i {
    font-size: 48px;
    color: #f0f0f0;
    margin-bottom: 15px;
}

.no-data-message h5 {
    color: #444;
    margin-bottom: 8px;
}

.no-data-message p {
    color: #666;
    margin-bottom: 0;
}

.table {
    margin: 0;
}

.table th {
    font-weight: 600;
    color: #555;
    border-bottom: 2px solid #f0f0f0;
    padding: 15px;
    font-size: 0.95rem;
}

.table td {
    padding: 15px;
    vertical-align: middle;
    color: #666;
    font-size: 0.95rem;
}

.btn-primary {
    background: linear-gradient(135deg, #FF6B6B, #FF8E8E);
    border: none;
    border-radius: 12px;
    padding: 8px 20px;
    font-size: 0.9rem;
    font-weight: 500;
}

.table-responsive {
    border-radius: 15px;
    overflow: hidden;
}

.student-name {
    font-weight: 500;
    color: #444;
}

.class-badge {
    display: inline-block;
    padding: 5px 12px;
    background: #f8f9fa;
    border-radius: 8px;
    color: #666;
    font-size: 0.85rem;
    font-weight: 500;
}

@media (max-width: 768px) {
    .container {
        padding-top: 20px;
    }
    
    .card-header {
        flex-direction: column;
        gap: 15px;
    }
    
    .form-select, .form-control, .search-wrapper {
        width: 100%;
        min-width: auto;
    }

    .search-wrapper .form-control:focus {
        min-width: 100%;
    }

    .filter-group {
        flex-direction: column;
        width: 100%;
    }
    
    .px-4 {
        padding-left: 15px !important;
        padding-right: 15px !important;
    }
}
</style>

<div class="loading-container" id="loadingContainer">
    <div class="text-center">
        <div class="dino-loading"></div>
        <div class="loading-text">Loading...</div>
    </div>
</div>

<div class="mobile-header d-md-none">
    <div class="header-content">
        <a href="{{ route('jurnal.teacher.dashboard') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
        <div class="logo">
            <div class="icon-wrapper">
                <i class="fas fa-users"></i>
            </div>
        </div>
        <div class="spacer"></div>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Data Jurnal Siswa</h4>
                    <div class="d-flex align-items-center gap-3">
                        <form method="get" class="d-flex align-items-center gap-3" id="filterForm">
                            <label for="kelas" class="mb-0">Pilih Kelas:</label>
                            <select name="kelas" id="kelas" class="form-select">
                                <option value="">Semua Kelas</option>
                                @foreach($classes as $kelas)
                                    <option value="{{ $kelas }}" {{ request('kelas') == $kelas ? 'selected' : '' }}>
                                        {{ $kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                        {{-- <a href="{{ route('jurnal.teacher.student-data.export-pdf') }}" class="btn btn-danger">
                            <i class="fas fa-file-pdf me-1"></i> Download PDF
                        </a> --}}
                    </div>
                </div>
                <div class="px-4 py-3 border-bottom">
                    <div class="search-wrapper w-100">
                        <input type="text" class="form-control" id="searchInput" placeholder="Cari nama siswa...">
                        <i class="fas fa-search"></i>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 70px">No</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th style="width: 120px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach($students->sortBy(function($student) {
                                    return $student->user->name;
                                }) as $student)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td class="student-name">{{ $student->user->name }}</td>
                                    <td><span class="class-badge">{{ $student->user->kelas }}</span></td>
                                    <td>
                                        <a href="{{ route('jurnal.teacher.student-data.show', $student->id) }}" 
                                           class="btn btn-primary btn-sm detail-btn">
                                            <i class="fas fa-eye me-1"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="no-data-message">
                            <i class="fas fa-search"></i>
                            <h5>Data Tidak Ditemukan</h5>
                            <p>Maaf, tidak ada siswa yang sesuai dengan pencarian Anda</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const loadingContainer = document.getElementById('loadingContainer');
    const kelasSelect = document.getElementById('kelas');
    const filterForm = document.getElementById('filterForm');
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('tbody tr');
    const noDataMessage = document.querySelector('.no-data-message');
    const tableElement = document.querySelector('.table');
    
    function showLoading() {
        loadingContainer.style.display = 'flex';
    }
    
    function hideLoading() {
        loadingContainer.style.display = 'none';
    }

    if (kelasSelect) {
        const savedKelas = localStorage.getItem('selectedKelas');
        if (savedKelas && !kelasSelect.value) {
            kelasSelect.value = savedKelas;
            showLoading();
            filterForm.submit();
        }

        kelasSelect.addEventListener('change', function() {
            localStorage.setItem('selectedKelas', this.value);
            showLoading();
            filterForm.submit();
        });
    }

    // Fungsi pencarian yang ditingkatkan
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        let found = false;
        
        tableRows.forEach(row => {
            const studentName = row.querySelector('.student-name').textContent.toLowerCase();
            if (studentName.includes(searchTerm)) {
                row.style.display = '';
                found = true;
            } else {
                row.style.display = 'none';
            }
        });

        // Tampilkan/sembunyikan pesan tidak ditemukan
        if (!found && searchTerm !== '') {
            noDataMessage.style.display = 'block';
            tableElement.style.display = 'none';
        } else {
            noDataMessage.style.display = 'none';
            tableElement.style.display = 'table';
        }
    });

    document.querySelectorAll('.detail-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            showLoading();
        });
    });
});
</script>
@endpush
@endsection
