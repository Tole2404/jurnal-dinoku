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
                <i class="fas fa-apple-alt"></i>
            </div>
        </div>
        <div class="spacer"></div>
    </div>
</div>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="kids-title">
            <i class="fas fa-apple-alt text-warning"></i> 
            Makan Sehat di Sekolah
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

    <div class="alert alert-reminder mb-4" id="reminderAlert">
        <i class="fas fa-exclamation-circle me-2"></i>
        <span id="reminderText">Jangan lupa mengisi menu makanan sehat untuk tanggal {{ $currentDate->format('d F Y') }}!</span>
    </div>

    <form method="POST" action="{{ route('jurnal.teacher.habits.makan-sehat.store') }}" class="habit-form" id="habitForm">
        @csrf
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Kelas:</label>
                    <select class="form-select" name="kelas" id="kelasSelect" required>
                        <option value="1A">Kelas 1A</option>
                        <option value="1B">Kelas 1B</option>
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

                <div class="form-group mb-4">
                    <label for="bulan" class="form-label">Bulan:</label>
                    <input type="month" class="form-control" id="bulan" name="bulan" value="{{ $currentDate->format('Y-m') }}" required onchange="updateTable(this.value)">
                </div>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th width="60">Tgl</th>
                        <th>Menu Makanan Sehat</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @for ($i = 1; $i <= $daysInMonth; $i++)
                    @php
                        $status = '';
                        if (isset($existingData[$i])) {
                            $status = $existingData[$i]->status;
                        } elseif ($i < $currentDate->day) {
                            $status = 'terlewat';
                        } elseif ($i == $currentDate->day) {
                            $status = 'sekarang';
                        } else {
                            $status = 'akan_datang';
                        }
                    @endphp
                    <tr class="{{ $status }}">
                        <td class="tanggal">
                            <div>{{ $i }}</div>
                            <div>
                                @if($status === 'terlewat')
                                    <span class="badge bg-danger">Terlewat</span>
                                @elseif($status === 'akan_datang')
                                    <span class="badge bg-secondary">Belum <br> Waktunya</span>
                                @elseif($status === 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @elseif($status === 'sekarang')
                                    <span class="badge bg-warning">Hari Ini</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm" name="menu[{{ $i }}]" 
                                placeholder="Menu makanan..." 
                                value="{{ isset($existingData[$i]) ? $existingData[$i]->menu : '' }}"
                                {{ $status === 'akan_datang' ? 'disabled' : '' }}>
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm" name="keterangan[{{ $i }}]" 
                                placeholder="Keterangan..."
                                value="{{ isset($existingData[$i]) ? $existingData[$i]->keterangan : '' }}"
                                {{ $status === 'akan_datang' ? 'disabled' : '' }}>
                        </td>
                    </tr>
                    @endfor
                </tbody>
            </table>
        </div>

        <div class="form-group mt-4">
            <label for="catatan" class="form-label">Catatan:</label>
            <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Tambahkan catatan...">{{ $catatan }}</textarea>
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
    padding-left: 0 !important;
    padding-right: 0 !important;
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
    background-color: #FFF3E0;
    color: #FF9800;
    font-family: 'Comic Neue', cursive;
    font-weight: 700;
    padding: 15px;
    text-align: center;
    white-space: nowrap;
    border: 1px solid #FFE0B2;
}

.table td {
    padding: 12px 15px;
    vertical-align: middle;
    border: 1px solid #FFE0B2;
    text-align: center;
}

.table td.tanggal {
    font-weight: bold;
    color: #666;
    background-color: #FFF8E1;
}

.table tr.terlewat td {
    background-color: #FFF5F5;
}

.table tr.akan_datang td {
    background-color: #F8F9FA;
}

.table tr.selesai td {
    background-color: #F0FFF0;
}

.form-control-sm {
    height: 30px;
    padding: 4px 8px;
    font-size: 12px;
}

.alert-reminder {
    background-color: #FFF3E0;
    border-left: 4px solid #FF9800;
    color: #E65100;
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

@media screen and (max-width: 768px) {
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
        background-color: #FFF3E0 !important;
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
    color: #FF9800;
    font-family: 'Comic Neue', cursive;
    font-size: 1.2rem;
    margin: 0;
}
</style>

@endsection

@push('scripts')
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
                confirmButtonColor: '#FF9800'
            });
        } else {
            Swal.fire({
                title: 'Error!',
                text: data.message,
                icon: 'error',
                confirmButtonText: 'OK',
                confirmButtonColor: '#FF9800'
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
            confirmButtonColor: '#FF9800'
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
    fetch(`{{ route('jurnal.teacher.habits.makan-sehat.data') }}?bulan=${yearMonth}&student_id=${studentId}`, {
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
            let menu = '';
            let keterangan = '';
            
            if (data.existingData && data.existingData[i]) {
                menu = data.existingData[i].menu;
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
                    <td class="tanggal">
                        <div>${i}</div>
                        <div class="date-text">${new Date(selectedYear, selectedMonth - 1, i).toLocaleDateString('id-ID', {weekday: 'long'})}</div>
                        <div>${badge}</div>
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm" name="menu[${i}]" 
                            placeholder="Menu makanan..." 
                            value="${menu || ''}" ${isDisabled}>
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm" name="keterangan[${i}]" 
                            placeholder="Keterangan..."
                            value="${keterangan || ''}" ${isDisabled}>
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
            confirmButtonColor: '#FF9800'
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

@endpush
