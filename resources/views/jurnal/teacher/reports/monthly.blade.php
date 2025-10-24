@extends('jurnal.layouts.app')

@section('content')
<div class="mobile-header d-md-none">
    <div class="header-content">
        <a href="{{ route('jurnal.teacher.dashboard') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
        <div class="logo">
            <div class="icon-wrapper">
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>
        <div class="spacer"></div>
    </div>
</div>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="kids-title">
            <i class="fas fa-calendar-alt text-warning"></i> 
            Laporan Bulanan
        </h3>
        <div class="download-section">
            <div class="input-group">
                <input type="number" id="yearInput" class="form-control" placeholder="Tahun" min="2020" max="{{ date('Y') }}" value="{{ date('Y') }}">
                <button type="button" id="downloadPdf" class="btn btn-warning">
                    <i class="fas fa-download me-2"></i>Download Laporan Tahunan
                </button>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form id="monthlyReportForm" method="POST" action="{{ route('jurnal.teacher.reports.monthly.store') }}">
                @csrf
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Kelas:</label>
                            <select class="form-select" name="kelas" id="kelasSelect" required>
                                <option value="">Pilih Kelas</option>
                                @foreach($classes as $kelas)
                                    <option value="{{ $kelas }}">{{ $kelas }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Siswa:</label>
                            <select class="form-select" name="student_id" id="studentSelect" required disabled>
                                <option value="">Pilih Siswa</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}" data-kelas="{{ $student->kelas }}" style="display: none;">
                                        {{ $student->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Periode:</label>
                            <input type="month" class="form-control" name="period" required value="{{ $currentYearMonth }}" max="{{ date('Y-m') }}">
                            <small class="text-muted">Tidak dapat memilih bulan yang akan datang</small>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No.</th>
                                <th>Tujuh Kebiasaan Anak Indonesia Hebat</th>
                                <th colspan="2" class="text-center">Penerapan Tujuh Kebiasaan<br>(Beri tanda ceklis (√))</th>
                            </tr>
                            <tr>
                                <th></th>
                                <th></th>
                                <th class="text-center">Belum Terbiasa</th>
                                <th class="text-center">Sudah Terbiasa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($habits as $index => $habit)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $habit }}</td>
                                <td class="text-center">
                                    <div class="form-check d-flex justify-content-center">
                                        <input class="form-check-input" type="radio" name="habits[{{ $index }}]" value="belum" required>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="form-check d-flex justify-content-center">
                                        <input class="form-check-input" type="radio" name="habits[{{ $index }}]" value="sudah">
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-submit">Simpan Laporan</button>
                </div>
            </form>
        </div>
        <!-- Loading Overlay -->
        <div id="loading-overlay" style="display: none;">
            <div class="loading-content">
                <img src="{{ asset('images/dino-loading.gif') }}" alt="Loading..." class="loading-image">
                <p>Sedang menyimpan data...</p>
            </div>
        </div>

        <!-- Loading Data Overlay -->
        <div id="loading-data-overlay" style="display: none;">
            <div class="loading-content">
                <img src="{{ asset('images/dino-loading.gif') }}" alt="Loading..." class="loading-image">
                <p>Sedang memuat data...</p>
            </div>
        </div>
    </div>
</div>

<style>
.mobile-header {
    background: linear-gradient(135deg, #FF9800, #FFC107);
    padding: 12px 15px;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    width: 100%;
    z-index: 1000;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
    gap: 5px;
    color: white;
    text-decoration: none;
    font-size: 0.9rem;
    min-width: 80px;
}

.back-button i {
    font-size: 1.1rem;
}

.back-button:hover {
    color: white;
    opacity: 0.9;
}

.logo {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    align-items: center;
}

.icon-wrapper {
    width: 45px;
    height: 45px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-wrapper i {
    color: white;
    font-size: 26px;
}

.spacer {
    min-width: 80px;
}

.container-fluid {
    padding: 0 !important;
    margin-top: 64px;
}

.kids-title {
    font-family: 'Comic Neue', cursive;
    color: #FF9800;
    font-size: 1.8rem;
    margin: 0;
}

.download-section {
    display: flex;
    align-items: center;
    gap: 10px;
}

.download-section .input-group {
    width: auto;
}

.download-section input {
    max-width: 100px;
    text-align: center;
    border-radius: 10px 0 0 10px;
}

.download-section .btn {
    border-radius: 0 10px 10px 0;
    padding: 10px 20px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 5px;
    background: linear-gradient(135deg, #FF9800, #FFC107);
    border: none;
    color: white;
    transition: all 0.3s ease;
}

.download-section .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.btn-submit {
    background-color: #FF9800;
    color: white;
    border: none;
    padding: 10px 30px;
    border-radius: 50px;
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.btn-submit:hover {
    background-color: #F57C00;
    transform: translateY(-2px);
}

.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    padding: 0;
}

.card-body {
    padding: 0;
}

.form-label {
    color: #666;
    font-weight: 600;
    margin-bottom: 8px;
}

.form-control {
    border: 2px solid #FFE0B2;
    border-radius: 10px;
    padding: 10px;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #FF9800;
    box-shadow: 0 0 0 0.2rem rgba(255, 152, 0, 0.25);
}

.form-select {
    border: 2px solid #FFE0B2;
    border-radius: 10px;
    padding: 10px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.form-select:focus {
    border-color: #FF9800;
    box-shadow: 0 0 0 0.2rem rgba(255, 152, 0, 0.25);
}

.form-check-input {
    cursor: pointer;
    width: 1.2em;
    height: 1.2em;
}

.form-check-input:checked {
    background-color: #FF9800;
    border-color: #FF9800;
}

.form-check-label {
    cursor: pointer;
    font-size: 0.95rem;
    color: #666;
}

.table {
    margin-bottom: 0;
}

.table th {
    background-color: #FFF3E0;
    color: #FF9800;
    font-family: 'Comic Neue', cursive;
    font-weight: 700;
    vertical-align: middle;
}

.table td {
    vertical-align: middle;
}

/* Loading Overlay Style */
#loading-overlay, #loading-data-overlay {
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

.loading-content {
    text-align: center;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.loading-image {
    width: 150px;
    margin-bottom: 20px;
}

.loading-content p {
    color: #FF9800;
    font-family: 'Comic Neue', cursive;
    font-size: 1.2rem;
    margin: 0;
}

@media screen and (max-width: 768px) {
    .container-fluid {
        padding: 10px !important;
    }

    .kids-title {
        font-size: 1.5rem;
    }

    .table {
        font-size: 14px;
    }

    .form-check-label {
        font-size: 14px;
    }

    .download-section {
        margin-top: 10px;
    }
    
    .d-flex {
        flex-direction: column;
    }
    
    .download-section .input-group {
        width: 100%;
    }
    
    .download-section input {
        max-width: none;
    }
}

@media print {
    .mobile-header {
        display: none !important;
    }

    .container-fluid {
        margin-top: 0 !important;
    }

    .btn-submit {
        display: none !important;
    }

    .table th {
        background-color: #FFF3E0 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
}

.swal-kids-theme {
    font-family: 'Comic Neue', cursive;
    background-color: #FFF3E0;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.swal-kids-title {
    color: #FF9800;
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.swal-kids-button {
    background-color: #FF9800;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 50px;
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.swal-kids-button:hover {
    background-color: #F57C00;
    transform: translateY(-2px);
}
</style>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const kelasSelect = document.getElementById('kelasSelect');
    const studentSelect = document.getElementById('studentSelect');
    const periodInput = document.querySelector('input[name="period"]');
    const studentOptions = studentSelect.querySelectorAll('option[data-kelas]');
    const form = document.getElementById('monthlyReportForm');

    // Function to update student options based on selected class
    function updateStudentOptions(selectedKelas) {
        studentSelect.disabled = !selectedKelas;
        
        studentOptions.forEach(option => {
            if (!selectedKelas || option.dataset.kelas === selectedKelas) {
                option.style.display = '';
            } else {
                option.style.display = 'none';
            }
        });
    }

    // Load saved selections from localStorage
    function loadSavedSelections() {
        const savedKelas = localStorage.getItem('selectedKelas');
        const savedStudent = localStorage.getItem('selectedStudent');
        const savedPeriod = localStorage.getItem('selectedPeriod');

        if (savedKelas) {
            kelasSelect.value = savedKelas;
            updateStudentOptions(savedKelas);
        }

        if (savedStudent) {
            const studentOption = Array.from(studentOptions).find(opt => 
                opt.value === savedStudent && 
                (!savedKelas || opt.dataset.kelas === savedKelas)
            );

            if (studentOption) {
                studentSelect.value = savedStudent;
                studentSelect.disabled = false;
            } else {
                localStorage.removeItem('selectedStudent');
            }
        }

        if (savedPeriod) {
            periodInput.value = savedPeriod;
        }

        // If we have both student and period, load the data
        if (studentSelect.value && savedPeriod) {
            loadData();
        }
    }

    // Save selections to localStorage
    function saveSelections() {
        localStorage.setItem('selectedKelas', kelasSelect.value);
        localStorage.setItem('selectedStudent', studentSelect.value);
        localStorage.setItem('selectedPeriod', periodInput.value);
    }

    function loadData() {
        const studentId = studentSelect.value;
        const period = periodInput.value;
        
        if (!studentId || !period) return;

        const loadingOverlay = document.getElementById('loading-data-overlay');
        if (loadingOverlay) {
            loadingOverlay.style.display = 'flex';
        }

        fetch(`{{ route('jurnal.teacher.reports.monthly.data') }}?student_id=${studentId}&period=${period}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(response => {
            if (response.success && response.data) {
                const habits = response.data.habits;
                // Reset semua radio button terlebih dahulu
                document.querySelectorAll('input[type="radio"]').forEach(radio => {
                    radio.checked = false;
                });
                
                // Jika ada data habits dan array tidak kosong, set nilai radio button
                if (habits && habits.length > 0) {
                    habits.forEach((value, index) => {
                        const radio = document.querySelector(`input[name="habits[${index}]"][value="${value}"]`);
                        if (radio) {
                            radio.checked = true;
                        }
                    });
                }
            }
            // Sembunyikan loading overlay
            if (loadingOverlay) {
                loadingOverlay.style.display = 'none';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Sembunyikan loading overlay
            if (loadingOverlay) {
                loadingOverlay.style.display = 'none';
            }
            
            Swal.fire({
                title: 'Error!',
                text: 'Gagal memuat data',
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#FF9800',
                customClass: {
                    popup: 'swal-kids-theme',
                    title: 'swal-kids-title',
                    confirmButton: 'swal-kids-button'
                }
            });
        });
    }

    kelasSelect.addEventListener('change', function() {
        const selectedKelas = this.value;
        const loadingDataOverlay = document.getElementById('loading-data-overlay');
        
        // Tampilkan loading overlay
        loadingDataOverlay.style.display = 'flex';
        
        // Reset dan disable student select
        studentSelect.value = '';
        studentSelect.disabled = true;

        if (selectedKelas) {
            // Sembunyikan semua opsi siswa
            Array.from(studentOptions).forEach(option => {
                if (option.value === '') return; // Skip placeholder option
                const studentKelas = option.getAttribute('data-kelas');
                option.style.display = studentKelas === selectedKelas ? '' : 'none';
            });

            // Enable student select
            studentSelect.disabled = false;
            
            // Sembunyikan loading setelah data dimuat
            setTimeout(() => {
                loadingDataOverlay.style.display = 'none';
            }, 500);
        } else {
            loadingDataOverlay.style.display = 'none';
            localStorage.removeItem('selectedStudent');
        }
        
        saveSelections();
    });

    // Save selections when changed
    studentSelect.addEventListener('change', function() {
        saveSelections();
        loadData();
    });

    periodInput.addEventListener('change', function() {
        const selectedPeriod = this.value;
        const [selectedYear, selectedMonth] = selectedPeriod.split('-').map(Number);
        
        const now = new Date();
        const currentYear = now.getFullYear();
        const currentMonth = now.getMonth() + 1; // getMonth() returns 0-11
        
        if (selectedYear > currentYear || (selectedYear === currentYear && selectedMonth > currentMonth)) {
            Swal.fire({
                title: 'Peringatan!',
                text: 'Tidak dapat memilih bulan yang akan datang',
                icon: 'warning',
                confirmButtonText: 'OK',
                confirmButtonColor: '#FF9800',
                customClass: {
                    popup: 'swal-kids-theme',
                    title: 'swal-kids-title',
                    confirmButton: 'swal-kids-button'
                }
            });
            
            // Format current month and year to YYYY-MM
            const currentYearMonth = `${currentYear}-${String(currentMonth).padStart(2, '0')}`;
            this.value = currentYearMonth;
            return;
        }
        
        saveSelections();
        loadData();
    });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Tampilkan konfirmasi SweetAlert2
        Swal.fire({
            title: 'Konfirmasi',
            text: 'Apakah Anda yakin ingin menyimpan laporan ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#FF9800',
            cancelButtonColor: '#6c757d',
            customClass: {
                popup: 'swal-kids-theme',
                title: 'swal-kids-title',
                confirmButton: 'swal-kids-button',
                cancelButton: 'swal-kids-button'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Tampilkan loading overlay
                document.getElementById('loading-overlay').style.display = 'flex';
                
                // Get form data
                const formData = new FormData(this);
                
                // Send AJAX request
                fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    // Sembunyikan loading overlay
                    document.getElementById('loading-overlay').style.display = 'none';
                    
                    if (data.success) {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: data.message,
                            icon: 'success',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#FF9800',
                            customClass: {
                                popup: 'swal-kids-theme',
                                title: 'swal-kids-title',
                                confirmButton: 'swal-kids-button'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                loadData();
                            }
                        });
                    } else {
                        let errorMessage = data.message;
                        if (data.errors) {
                            errorMessage += '\n' + Object.values(data.errors).flat().join('\n');
                        }
                        Swal.fire({
                            title: 'Error!',
                            text: errorMessage,
                            icon: 'error',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#FF9800',
                            customClass: {
                                popup: 'swal-kids-theme',
                                title: 'swal-kids-title',
                                confirmButton: 'swal-kids-button'
                            }
                        });
                    }
                })
                .catch(error => {
                    // Sembunyikan loading overlay
                    document.getElementById('loading-overlay').style.display = 'none';
                    
                    Swal.fire({
                        title: 'Error!',
                        text: 'Terjadi kesalahan saat menyimpan data',
                        icon: 'error',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#FF9800',
                        customClass: {
                            popup: 'swal-kids-theme',
                            title: 'swal-kids-title',
                            confirmButton: 'swal-kids-button'
                        }
                    });
                });
            }
        });
    });

    // Download PDF functionality
    const downloadPdf = document.getElementById('downloadPdf');
    const yearInput = document.getElementById('yearInput');
    
    // Set max year to current year
    yearInput.max = new Date().getFullYear();
    
    downloadPdf.addEventListener('click', function() {
        const selectedYear = yearInput.value;
        const studentId = studentSelect.value;
        
        if (!studentId) {
            Swal.fire({
                title: 'Peringatan!',
                text: 'Pilih siswa terlebih dahulu',
                icon: 'warning',
                confirmButtonText: 'OK',
                confirmButtonColor: '#FF9800',
                customClass: {
                    popup: 'swal-kids-theme',
                    title: 'swal-kids-title',
                    confirmButton: 'swal-kids-button'
                }
            });
            return;
        }
        
        // Show loading overlay
        const loadingOverlay = document.getElementById('loading-overlay');
        if (loadingOverlay) {
            loadingOverlay.style.display = 'flex';
        }
        
        // Download the PDF
        window.location.href = `{{ route('jurnal.teacher.reports.monthly.download') }}?student_id=${studentId}&year=${selectedYear}`;
        
        // Hide loading overlay after a short delay
        setTimeout(() => {
            if (loadingOverlay) {
                loadingOverlay.style.display = 'none';
            }
        }, 2000);
    });

    // Load saved selections when page loads
    loadSavedSelections();
});
</script>
@endpush
