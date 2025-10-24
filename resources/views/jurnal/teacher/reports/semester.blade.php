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
                <i class="fas fa-book"></i>
            </div>
        </div>
        <div class="spacer"></div>
    </div>
</div>

<div class="container-fluid py-3">
    <div id="loading-overlay" style="display: none;">
        <div class="loading-spinner"></div>
    </div>
    <div id="loading-data-overlay" style="display: none;">
        <div class="loading-spinner"></div>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="kids-title">
            <i class="fas fa-book text-warning"></i> 
            Laporan Semester
        </h3>
    </div>

    <div class="card">
        <div class="card-body">
            <form id="semesterReportForm" method="POST" action="{{ route('jurnal.teacher.reports.semester.store') }}">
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
                            <select class="form-select" name="users_id" id="studentSelect" required disabled>
                                <option value="">Pilih Siswa</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}" data-kelas="{{ $student->kelas }}" style="display: none;">
                                        {{ $student->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tahun Ajaran:</label>
                            <select class="form-select" name="academic_year" id="academicYearSelect" required>
                                <option value="">Pilih Tahun Ajaran</option>
                                @foreach($academicYears as $year => $label)
                                    <option value="{{ $year }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Semester:</label>
                            <select class="form-select" name="semester" id="semesterSelect" required>
                                <option value="">Pilih Semester</option>
                                @foreach($semesters as $key => $semester)
                                    <option value="{{ $key }}">{{ $semester }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <button type="button" id="downloadPdf" class="btn btn-warning w-100">
                                <i class="fas fa-download me-2"></i>Download Laporan
                            </button>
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

#loading-overlay, #loading-data-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.8);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.loading-spinner {
    width: 50px;
    height: 50px;
    border: 5px solid #f3f3f3;
    border-top: 5px solid #FF9800;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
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
</style>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const kelasSelect = document.getElementById('kelasSelect');
    const studentSelect = document.getElementById('studentSelect');
    const academicYearSelect = document.getElementById('academicYearSelect');
    const semesterSelect = document.getElementById('semesterSelect');
    const studentOptions = studentSelect.querySelectorAll('option[data-kelas]');
    const form = document.getElementById('semesterReportForm');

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
        const savedKelas = localStorage.getItem('selectedKelasSemester');
        const savedStudent = localStorage.getItem('selectedStudentSemester');
        const savedAcademicYear = localStorage.getItem('selectedAcademicYear');
        const savedSemester = localStorage.getItem('selectedSemester');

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
                localStorage.removeItem('selectedStudentSemester');
            }
        }

        if (savedAcademicYear) {
            academicYearSelect.value = savedAcademicYear;
        }

        if (savedSemester) {
            semesterSelect.value = savedSemester;
        }

        // If we have both student and semester, load the data
        if (studentSelect.value && savedSemester && savedAcademicYear) {
            loadData();
        }
    }

    // Save selections to localStorage
    function saveSelections() {
        localStorage.setItem('selectedKelasSemester', kelasSelect.value);
        localStorage.setItem('selectedStudentSemester', studentSelect.value);
        localStorage.setItem('selectedAcademicYear', academicYearSelect.value);
        localStorage.setItem('selectedSemester', semesterSelect.value);
    }

    function loadData() {
        const userId = studentSelect.value;
        const semester = semesterSelect.value;
        const academicYear = academicYearSelect.value;
        
        if (!userId || !semester || !academicYear) return;

        // Tampilkan loading overlay jika ada
        const loadingOverlay = document.getElementById('loading-data-overlay');
        if (loadingOverlay) {
            loadingOverlay.style.display = 'flex';
        }

        fetch(`{{ route('jurnal.teacher.reports.semester.data') }}?users_id=${userId}&semester=${semester}&academic_year=${academicYear}`, {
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
            // Sembunyikan loading overlay jika ada
            if (loadingOverlay) {
                loadingOverlay.style.display = 'none';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Sembunyikan loading overlay jika ada
            if (loadingOverlay) {
                loadingOverlay.style.display = 'none';
            }
            
            Swal.fire({
                title: 'Error!',
                text: 'Gagal memuat data',
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#FF9800'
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
            Array.from(studentSelect.options).forEach(option => {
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
        }
    });

    // Save selections when changed
    studentSelect.addEventListener('change', function() {
        saveSelections();
        loadData();
    });

    semesterSelect.addEventListener('change', function() {
        saveSelections();
        loadData();
    });

    academicYearSelect.addEventListener('change', function() {
        saveSelections();
        loadData();
    });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Tampilkan loading overlay jika ada
        const loadingOverlay = document.getElementById('loading-overlay');
        if (loadingOverlay) {
            loadingOverlay.style.display = 'flex';
        }
        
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
            // Sembunyikan loading overlay jika ada
            if (loadingOverlay) {
                loadingOverlay.style.display = 'none';
            }
            
            if (data.success) {
                Swal.fire({
                    title: 'Berhasil!',
                    text: data.message,
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#FF9800'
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
                    confirmButtonColor: '#FF9800'
                });
            }
        })
        .catch(error => {
            // Sembunyikan loading overlay jika ada
            if (loadingOverlay) {
                loadingOverlay.style.display = 'none';
            }
            
            Swal.fire({
                title: 'Error!',
                text: 'Terjadi kesalahan saat menyimpan data',
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#FF9800'
            });
        });
    });

    // Load saved selections when page loads
    loadSavedSelections();

    // Download PDF functionality
    const downloadPdf = document.getElementById('downloadPdf');
    
    downloadPdf.addEventListener('click', async function() {
        const userId = document.querySelector('select[name="users_id"]').value;
        const academicYear = document.querySelector('select[name="academic_year"]').value;
        
        console.log('Download clicked:', {
            academicYear,
            userId
        });
        
        if (!userId) {
            console.log('No user selected');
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

        if (!academicYear) {
            console.log('No academic year selected');
            Swal.fire({
                title: 'Peringatan!',
                text: 'Pilih tahun ajaran terlebih dahulu',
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
        
        console.log('Starting download process...');
        
        // Show loading overlay
        const loadingOverlay = document.getElementById('loading-overlay');
        if (loadingOverlay) {
            loadingOverlay.style.display = 'flex';
            console.log('Loading overlay shown');
        }

        try {
            console.log('Making fetch request...');
            const downloadUrl = `{{ route('jurnal.teacher.reports.semester.download-pdf') }}?users_id=${userId}&academic_year=${academicYear}`;
            console.log('Download URL:', downloadUrl);

            // Menggunakan fetch untuk mengambil PDF
            const response = await fetch(downloadUrl);
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            
            // Mengubah response menjadi blob
            const blob = await response.blob();
            
            // Membuat URL objek untuk blob
            const url = window.URL.createObjectURL(blob);
            
            // Membuat element anchor untuk download
            const a = document.createElement('a');
            a.href = url;
            a.download = `laporan_semester_${academicYear}.pdf`; // Nama file yang akan didownload
            document.body.appendChild(a);
            a.click();
            
            // Membersihkan
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);

            console.log('PDF downloaded');
        } catch (error) {
            console.error('Error during download:', error);
            Swal.fire({
                title: 'Error!',
                text: 'Terjadi kesalahan saat mengunduh laporan: ' + error.message,
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#FF9800',
                customClass: {
                    popup: 'swal-kids-theme',
                    title: 'swal-kids-title',
                    confirmButton: 'swal-kids-button'
                }
            });
        } finally {
            setTimeout(() => {
                if (loadingOverlay) {
                    loadingOverlay.style.display = 'none';
                    console.log('Loading overlay hidden');
                }
            }, 1000);
        }
    });
});
</script>
@endpush
