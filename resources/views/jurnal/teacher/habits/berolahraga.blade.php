@extends('jurnal.layouts.app')

@php
    $currentDate = now();
    $daysInMonth = $currentDate->daysInMonth;
@endphp

@section('content')
<div class="mobile-header d-md-none">
    <div class="header-content">
        <a href="{{ route('jurnal.teacher.dashboard') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
        <div class="logo">
            <div class="icon-wrapper">
                <i class="fas fa-dumbbell"></i>
            </div>
        </div>
        <div class="spacer"></div>
    </div>
</div>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="kids-title">
            <i class="fas fa-dumbbell text-warning"></i> 
            Berolahraga di Sekolah
        </h3>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('jurnal.teacher.habits.berolahraga.store') }}" class="habit-form" id="habitForm">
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
                                {{ $student->username }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-4">
                    <label for="bulan" class="form-label">Bulan:</label>
                    <input type="month" class="form-control" id="bulan" name="bulan" value="{{ $currentDate->format('Y-m') }}" required onchange="updateTable(this.value)">
                </div>
            </div>
        </div>

        <div class="alert alert-reminder mb-4" id="reminderAlert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <span id="reminderText">Jangan lupa mengisi data olahraga untuk tanggal {{ $currentDate->format('d F Y') }}!</span>
        </div>

        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th width="60" rowspan="2">Tgl</th>
                        <th colspan="2">Waktu</th>
                        <th rowspan="2">Olahraga</th>
                    </tr>
                    <tr>
                        <th>Mulai</th>
                        <th>Berakhir</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @for ($i = 1; $i <= $daysInMonth; $i++)
                    @php
                        $status = '';
                        if (isset($existingData[$i])) {
                            $status = $existingData[$i]->status; // Gunakan status dari database
                        } elseif ($i < $currentDate->day) {
                            $status = 'terlewat';
                        } elseif ($i == $currentDate->day) {
                            $status = 'sekarang';
                        } else {
                            $status = 'akan_datang';
                        }
                    @endphp
                    <tr class="{{ $status }}">
                        <td class="tanggal" rowspan="2">
                            <div>{{ $i }}</div>
                            <div class="date-text">{{ \Carbon\Carbon::create(null, null, $i)->isoFormat('dddd') }}</div>
                            <div>
                                @if($status === 'terlewat')
                                    <span class="badge bg-danger">Terlewat</span>
                                @elseif($status === 'akan_datang')
                                    <span class="badge bg-secondary">Belum <br> Waktunya</span>
                                @elseif($status === 'sekarang')
                                    <span class="badge bg-warning">Hari Ini</span>
                                @elseif($status === 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <input type="time" class="form-control form-control-sm" name="mulai[{{ $i }}]" 
                                value="{{ isset($existingData[$i]) ? $existingData[$i]->mulai : '' }}"
                                {{ $status === 'akan_datang' ? 'disabled' : '' }}>
                        </td>
                        <td>
                            <input type="time" class="form-control form-control-sm" name="berakhir[{{ $i }}]"
                                value="{{ isset($existingData[$i]) ? $existingData[$i]->berakhir : '' }}"
                                {{ $status === 'akan_datang' ? 'disabled' : '' }}>
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm" name="olahraga[{{ $i }}]" 
                                placeholder="Jenis olahraga..." 
                                value="{{ isset($existingData[$i]) ? $existingData[$i]->olahraga : '' }}"
                                {{ $status === 'akan_datang' ? 'disabled' : '' }}>
                        </td>
                    </tr>
                    <tr class="{{ $status }}">
                        <td colspan="3">
                            <textarea class="form-control keterangan-textarea" name="keterangan[{{ $i }}]" 
                                placeholder="Keterangan..."
                                {{ $status === 'akan_datang' ? 'disabled' : '' }}>{{ isset($existingData[$i]) ? $existingData[$i]->keterangan : '' }}</textarea>
                        </td>
                    </tr>
                    @endfor
                </tbody>
            </table>
        </div>

        <div class="form-group mt-4">
            <label for="catatan" class="form-label">Keterangan:</label>
            <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Tambahkan keterangan...">{{ $catatan }}</textarea>
        </div>

        <div class="text-end mt-4">
            <button type="submit" class="btn btn-submit">Simpan</button>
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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById('habitForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Tampilkan loading
    document.getElementById('loading-overlay').style.display = 'flex';
    
    // Kirim form
    fetch(this.action, {
        method: 'POST',
        body: new FormData(this),
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        // Sembunyikan loading
        document.getElementById('loading-overlay').style.display = 'none';
        
        if (data.success) {
            // Scroll ke atas
            window.scrollTo(0, 0);
            
            Swal.fire({
                title: 'Berhasil!',
                text: data.message,
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#4CAF50'
            });
        } else {
            Swal.fire({
                title: 'Error!',
                text: data.message,
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#4CAF50'
            });
        }
    })
    .catch(error => {
        // Sembunyikan loading
        document.getElementById('loading-overlay').style.display = 'none';
        
        Swal.fire({
            title: 'Error!',
            text: 'Terjadi kesalahan saat menyimpan data',
            icon: 'error',
            confirmButtonText: 'OK',
            confirmButtonColor: '#4CAF50'
        });
    });
});

function getDaysInMonth(yearMonth) {
    const [year, month] = yearMonth.split('-');
    return new Date(year, month, 0).getDate();
}

function updateTable(yearMonth) {
    const studentId = document.getElementById('studentSelect').value;
    if (!studentId) return;

    // Tampilkan loading
    document.getElementById('loading-data-overlay').style.display = 'flex';
    
    // Ambil data untuk bulan yang dipilih
    fetch(`{{ route('jurnal.teacher.habits.berolahraga.data') }}?bulan=${yearMonth}&student_id=${studentId}`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        const daysInMonth = getDaysInMonth(yearMonth);
        const tbody = document.getElementById('tableBody');
        const serverDate = new Date(data.serverTime);
        const today = serverDate.getDate();
        const currentMonth = serverDate.getMonth() + 1;
        const currentYear = serverDate.getFullYear();
        const [selectedYear, selectedMonth] = yearMonth.split('-');
        
        let html = '';
        
        for (let i = 1; i <= daysInMonth; i++) {
            let status = '';
            let mulai = '';
            let berakhir = '';
            let olahraga = '';
            let keterangan = '';
            
            if (data.existingData && data.existingData[i]) {
                mulai = data.existingData[i].mulai;
                berakhir = data.existingData[i].berakhir;
                olahraga = data.existingData[i].olahraga;
                keterangan = data.existingData[i].keterangan;
                status = data.existingData[i].status; // Gunakan status dari database
            } else if (parseInt(selectedYear) < currentYear || 
                (parseInt(selectedYear) === currentYear && parseInt(selectedMonth) < currentMonth)) {
                status = 'terlewat';
            } else if (parseInt(selectedYear) === currentYear && 
                       parseInt(selectedMonth) === currentMonth) {
                if (i < today) {
                    status = 'terlewat';
                } else if (i === today) {
                    status = 'sekarang';
                } else {
                    status = 'akan_datang';
                }
            } else {
                status = 'akan_datang';
            }

            const isDisabled = status === 'akan_datang' ? 'disabled' : '';
            const badge = status === 'terlewat' 
                ? '<span class="badge bg-danger">Terlewat</span>'
                : (status === 'akan_datang' ? '<span class="badge bg-secondary">Belum <br> Waktunya</span>' 
                : (status === 'selesai' ? '<span class="badge bg-success">Selesai</span>' 
                : (status === 'sekarang' ? '<span class="badge bg-warning">Hari Ini</span>'
                : '')));

            html += `
                <tr class="${status}">
                    <td class="tanggal" rowspan="2">
                        <div>${i}</div>
                        <div class="date-text">${new Date(selectedYear, selectedMonth - 1, i).toLocaleDateString('id-ID', {weekday: 'long'})}</div>
                        <div>${badge}
                        </div>
                    </td>
                    <td>
                        <input type="time" class="form-control form-control-sm" name="mulai[${i}]" 
                            value="${mulai || ''}" ${isDisabled}>
                    </td>
                    <td>
                        <input type="time" class="form-control form-control-sm" name="berakhir[${i}]"
                            value="${berakhir || ''}" ${isDisabled}>
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm" name="olahraga[${i}]" 
                            placeholder="Jenis olahraga..." 
                            value="${olahraga || ''}" ${isDisabled}>
                    </td>
                </tr>
                <tr class="${status}">
                    <td colspan="3">
                        <textarea class="form-control keterangan-textarea" name="keterangan[${i}]" 
                            placeholder="Keterangan..."
                            ${isDisabled}>${keterangan || ''}</textarea>
                    </td>
                </tr>
            `;
        }
        
        tbody.innerHTML = html;

        // Update catatan jika ada
        if (data.catatan) {
            document.getElementById('catatan').value = data.catatan;
        }

        // Sembunyikan loading
        document.getElementById('loading-data-overlay').style.display = 'none';
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('loading-data-overlay').style.display = 'none';
        
        Swal.fire({
            title: 'Error!',
            text: 'Gagal memuat data',
            icon: 'error',
            confirmButtonText: 'OK',
            confirmButtonColor: '#4CAF50'
        });
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const kelasSelect = document.getElementById('kelasSelect');
    const studentSelect = document.getElementById('studentSelect');
    const studentOptions = studentSelect.querySelectorAll('option[data-kelas]');
    const bulanInput = document.querySelector('input[name="bulan"]');

    // Fungsi untuk menyimpan nilai yang dipilih
    function saveSelectedValues() {
        localStorage.setItem('selectedKelas', kelasSelect.value);
        localStorage.setItem('selectedStudent', studentSelect.value);
    }

    // Fungsi untuk memulihkan nilai yang dipilih
    function restoreSelectedValues() {
        const savedKelas = localStorage.getItem('selectedKelas');
        const savedStudent = localStorage.getItem('selectedStudent');

        if (savedKelas) {
            kelasSelect.value = savedKelas;
            
            // Tampilkan opsi siswa yang sesuai dengan kelas
            studentOptions.forEach(option => {
                if (option.dataset.kelas === savedKelas) {
                    option.style.display = '';
                } else {
                    option.style.display = 'none';
                }
            });
        }

        if (savedStudent) {
            studentSelect.value = savedStudent;
            studentSelect.disabled = false;
            
            // Load data jika ada siswa yang dipilih
            const bulanValue = bulanInput.value;
            updateTable(bulanValue);
        }
    }

    kelasSelect.addEventListener('change', function() {
        const selectedKelas = this.value;
        studentSelect.disabled = !selectedKelas;
        
        studentOptions.forEach(option => {
            if (!selectedKelas || option.dataset.kelas === selectedKelas) {
                option.style.display = '';
            } else {
                option.style.display = 'none';
            }
        });

        if (!selectedKelas) {
            studentSelect.value = '';
        }
        
        saveSelectedValues();
    });

    studentSelect.addEventListener('change', function() {
        if (this.value) {
            saveSelectedValues();
            const bulanValue = bulanInput.value;
            updateTable(bulanValue);
        }
    });

    bulanInput.addEventListener('change', function() {
        if (studentSelect.value) {
            updateTable(this.value);
        }
    });

    // Pulihkan nilai yang dipilih saat halaman dimuat
    restoreSelectedValues();
});
</script>

<style>
.mobile-header {
    background: linear-gradient(135deg, #4CAF50, #8BC34A);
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
    padding-left: 0 !important;
    padding-right: 0 !important;
    margin-top: 64px;
}

.kids-title {
    font-family: 'Comic Neue', cursive;
    color: #4CAF50;
    font-size: 1.8rem;
    margin: 0;
}

.btn-submit {
    background-color: #4CAF50;
    color: white;
    border: none;
    padding: 10px 30px;
    border-radius: 50px;
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.btn-submit:hover {
    background-color: #45a049;
    transform: translateY(-2px);
}

.form-control {
    border: 2px solid #E8F5E9;
    border-radius: 10px;
    padding: 10px;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #4CAF50;
    box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
}

.form-label {
    color: #666;
    font-weight: 600;
    margin-bottom: 8px;
}

.table-wrapper {
    background: white;
    overflow-x: auto;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.table {
    width: 100%;
    margin-bottom: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.table th {
    background-color: #E8F5E9;
    color: #4CAF50;
    font-family: 'Comic Neue', cursive;
    font-weight: 700;
    padding: 12px 8px;
    text-align: center;
    white-space: nowrap;
    border: 1px solid #fff;
}

.table td {
    padding: 12px;
    vertical-align: middle;
    border: 1px solid #E8F5E9;
    text-align: center;
}

.table td.tanggal {
    font-weight: bold;
    color: #666;
    background-color: #fafafa;
    padding: 12px 8px;
}

.date-text {
    font-size: 0.8em;
    color: #888;
    margin: 2px 0;
}

.reminder-text {
    font-size: 0.75em;
    margin-top: 4px;
    font-style: italic;
}

.text-warning {
    color: #ffc107 !important;
}

.table tr.terlewat td {
    background-color: #fff5f5;
    color: #dc3545;
}

.table tr.akan_datang td {
    background-color: #f8f9fa;
    color: #6c757d;
}

.table tr.selesai td {
    background-color: #f0fff0;
    color: #28a745;
}

.form-control-sm {
    height: 30px;
    padding: 4px 8px;
    font-size: 12px;
}

.alert-reminder {
    background-color: #fff3cd;
    border-left: 4px solid #ffc107;
    color: #856404;
    padding: 1rem;
    border-radius: 8px;
    font-family: 'Comic Neue', cursive;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    margin-bottom: 1.5rem;
}

.alert-reminder i {
    font-size: 1.2rem;
    margin-right: 0.5rem;
}

.keterangan-textarea {
    min-height: 80px;
    resize: vertical;
    font-size: 14px !important;
    line-height: 1.5;
    padding: 12px !important;
    border-radius: 8px;
}

@media screen and (max-width: 768px) {
    .keterangan-textarea {
        min-height: 60px;
        font-size: 13px !important;
        padding: 8px !important;
    }
    .table th {
        padding: 6px 4px;
        font-size: 11px;
    }

    .table td {
        padding: 4px;
    }

    .form-control-sm {
        height: 26px;
        padding: 2px 4px;
        font-size: 11px;
    }
}

@media print {
    .form-control {
        border: none;
    }

    .table-wrapper {
        overflow: visible;
    }

    .table th {
        background-color: #E8F5E9 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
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
    color: #4CAF50;
    font-family: 'Comic Neue', cursive;
    font-size: 1.2rem;
    margin: 0;
}
</style>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const kelasSelect = document.getElementById('kelasSelect');
    const studentSelect = document.getElementById('studentSelect');
    const studentOptions = studentSelect.querySelectorAll('option[data-kelas]');

    kelasSelect.addEventListener('change', function() {
        const selectedKelas = this.value;
        studentSelect.disabled = !selectedKelas;
        
        studentOptions.forEach(option => {
            if (!selectedKelas || option.dataset.kelas === selectedKelas) {
                option.style.display = '';
            } else {
                option.style.display = 'none';
            }
        });

        studentSelect.value = '';
    });
});
</script>
@endpush
