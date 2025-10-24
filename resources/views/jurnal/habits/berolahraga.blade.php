@extends('jurnal.layouts.app')

@php
    $currentDate = now();
    $daysInMonth = $currentDate->daysInMonth;
@endphp

@section('content')
<div class="mobile-header d-md-none">
    <div class="header-content">
        <a href="{{ route('jurnal.student.dashboard') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
        <div class="logo">
            <div class="icon-wrapper">
                <i class="fas fa-running"></i>
            </div>
        </div>
        <div class="spacer"></div>
    </div>
</div>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="kids-title">
            <i class="fas fa-running text-warning"></i> 
            Berolahraga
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

    <form method="POST" action="{{ route('jurnal.student.habits.berolahraga.store') }}" class="habit-form" id="habitForm">
        @csrf
        <div class="form-group mb-4">
            <label for="bulan" class="form-label">Bulan:</label>
            <input type="month" class="form-control" id="bulan" name="bulan" value="{{ $currentDate->format('Y-m') }}" required onchange="updateTable(this.value)">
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
                        <td class="tanggal" rowspan="2">
                            <div class="date-number">{{ $i }}</div>
                            <div class="day-name">{{ \Carbon\Carbon::create($currentDate->year, $currentDate->month, $i)->locale('id')->isoFormat('dddd') }}</div>
                            <div class="status-badge">
                                @if($status === 'terlewat')
                                    <span class="badge bg-danger">Terlewat</span>
                                @elseif($status === 'akan_datang')
                                    <span class="badge bg-secondary">Belum <br> Waktunya</span>
                                @elseif($status === 'sekarang')
                                    <span class="badge bg-primary">Hari Ini</span>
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
// Add getDaysInMonth function
function getDaysInMonth(yearMonth) {
    const [year, month] = yearMonth.split('-');
    return new Date(year, month, 0).getDate();
}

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
            // Scroll ke atas menggunakan anchor
            location.href = '#top';
            
            // Tampilkan SweetAlert2 sukses setelah scroll
            setTimeout(() => {
                Swal.fire({
                    title: 'Dinoku',
                    text: data.message,
                    imageUrl: '{{ asset('images/dino-success.png') }}',
                    imageWidth: 200,
                    imageHeight: 200,
                    confirmButtonText: 'Oke!',
                    confirmButtonColor: '#4CAF50',
                    background: '#fff url({{ asset('images/kids-bg.png') }})',
                    customClass: {
                        popup: 'swal-kids-theme',
                        title: 'swal-kids-title',
                        confirmButton: 'swal-kids-button'
                    }
                });
            }, 100);
        } else {
            // Tampilkan SweetAlert2 error
            Swal.fire({
                title: 'Ups!',
                text: data.message,
                imageUrl: '{{ asset('images/dino-error.png') }}',
                imageWidth: 200,
                imageHeight: 200,
                confirmButtonText: 'Coba Lagi',
                confirmButtonColor: '#4CAF50',
                background: '#fff url({{ asset('images/kids-bg.png') }})',
                customClass: {
                    popup: 'swal-kids-theme',
                    title: 'swal-kids-title',
                    confirmButton: 'swal-kids-button'
                }
            });
        }
    })
    .catch(error => {
        // Sembunyikan loading
        document.getElementById('loading-overlay').style.display = 'none';
        
        // Tampilkan error dengan SweetAlert2
        Swal.fire({
            title: 'Ups!',
            text: 'Terjadi kesalahan saat menyimpan data',
            imageUrl: '{{ asset('images/dino-error.png') }}',
            imageWidth: 200,
            imageHeight: 200,
            confirmButtonText: 'Coba Lagi',
            confirmButtonColor: '#4CAF50',
            background: '#fff url({{ asset('images/kids-bg.png') }})',
            customClass: {
                popup: 'swal-kids-theme',
                title: 'swal-kids-title',
                confirmButton: 'swal-kids-button'
            }
        });
    });
});

function updateTable(yearMonth) {
    showLoading();

    // Fetch data untuk bulan yang dipilih
    fetch(`{{ route('jurnal.student.habits.berolahraga.data') }}?bulan=${yearMonth}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        const daysInMonth = getDaysInMonth(yearMonth);
        const tbody = document.getElementById('tableBody');
        const today = new Date().getDate();
        const currentMonth = new Date().getMonth() + 1;
        const currentYear = new Date().getFullYear();
        const [selectedYear, selectedMonth] = yearMonth.split('-');
        
        let html = '';
        
        for (let i = 1; i <= daysInMonth; i++) {
            let status = '';
            const existingData = data.existingData[i] || {};
            
            // Gunakan status dari database jika ada
            if (existingData.status) {
                status = existingData.status;
            } else {
                // Jika tidak ada di database, tentukan status berdasarkan tanggal
                if (parseInt(selectedYear) < currentYear || 
                    (parseInt(selectedYear) === currentYear && parseInt(selectedMonth) < currentMonth) ||
                    (parseInt(selectedYear) === currentYear && 
                     parseInt(selectedMonth) === currentMonth && i < today)) {
                    status = 'terlewat';
                } else if (parseInt(selectedYear) === currentYear && 
                           parseInt(selectedMonth) === currentMonth && i === today) {
                    status = 'sekarang';
                } else {
                    status = 'akan_datang';
                }
            }

            const isDisabled = status === 'akan_datang' ? 'disabled' : '';
            let badge = '';
            
            if (status === 'terlewat') {
                badge = '<span class="badge bg-danger">Terlewat</span>';
            } else if (status === 'akan_datang') {
                badge = '<span class="badge bg-secondary">Belum <br> Waktunya</span>';
            } else if (status === 'sekarang') {
                badge = '<span class="badge bg-primary">Hari Ini</span>';
            } else if (status === 'selesai') {
                badge = '<span class="badge bg-success">Selesai</span>';
            }

            html += `
                <tr class="${status}">
                    <td class="tanggal" rowspan="2">
                        <div class="date-number">${i}</div>
                        <div class="day-name">${new Date(selectedYear, selectedMonth - 1, i).toLocaleDateString('id-ID', {weekday: 'long'})}</div>
                        <div class="status-badge">${badge}</div>
                    </td>
                    <td>
                        <input type="time" class="form-control form-control-sm" name="mulai[${i}]" 
                            value="${existingData.mulai || ''}"
                            ${isDisabled}>
                    </td>
                    <td>
                        <input type="time" class="form-control form-control-sm" name="berakhir[${i}]"
                            value="${existingData.berakhir || ''}"
                            ${isDisabled}>
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm" name="olahraga[${i}]" 
                            placeholder="Jenis olahraga..." 
                            value="${existingData.olahraga || ''}"
                            ${isDisabled}>
                    </td>
                </tr>
                <tr class="${status}">
                    <td colspan="3">
                        <input type="text" class="form-control form-control-sm" name="keterangan[${i}]" 
                            placeholder="Keterangan..."
                            value="${existingData.keterangan || ''}"
                            ${isDisabled}>
                    </td>
                </tr>`;
        }
        
        tbody.innerHTML = html;

        // Update catatan if exists
        if (data.catatan) {
            document.getElementById('catatan').value = data.catatan;
        }

        hideLoading();
    })
    .catch(error => {
        console.error('Error:', error);
        hideLoading();
        
        // Tampilkan pesan error dengan SweetAlert2
        Swal.fire({
            title: 'Ups!',
            text: 'Gagal memuat data',
            imageUrl: '{{ asset('images/dino-error.png') }}',
            imageWidth: 200,
            imageHeight: 200,
            confirmButtonText: 'Coba Lagi',
            confirmButtonColor: '#4CAF50',
            background: '#fff url({{ asset('images/kids-bg.png') }})',
            customClass: {
                popup: 'swal-kids-theme',
                title: 'swal-kids-title',
                confirmButton: 'swal-kids-button'
            }
        });
    });
}

function showLoading() {
    document.getElementById('loading-data-overlay').style.display = 'flex';
}

function hideLoading() {
    document.getElementById('loading-data-overlay').style.display = 'none';
}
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
    padding: 8px;
    vertical-align: middle;
    border: 1px solid #E8F5E9;
    text-align: center;
}

.table td.tanggal {
    font-weight: bold;
    color: #666;
    background-color: #fafafa;
}

.table td.tanggal .date-number {
    font-size: 1.2rem;
    margin-bottom: 2px;
}

.table td.tanggal .day-name {
    font-size: 0.8rem;
    color: #888;
    font-weight: normal;
    margin-bottom: 4px;
}

.table td.tanggal .status-badge {
    margin-top: 2px;
}

.table td.tanggal .status-badge .badge {
    font-size: 0.75rem;
    padding: 3px 6px;
}

.table tr.terlewat td {
    background-color: #fff5f5;
    color: #dc3545;
}

.table tr.akan_datang td {
    background-color: #f8f9fa;
    color: #6c757d;
}

.table tr.sekarang td {
    background-color: #f0fff0;
    color: #28a745;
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

/* SweetAlert2 Custom Theme */
.swal-kids-theme {
    font-family: 'Comic Neue', cursive !important;
    border-radius: 20px !important;
    padding: 30px !important;
}

.swal-kids-title {
    color: #4CAF50 !important;
    font-size: 2rem !important;
}

.swal-kids-button {
    font-family: 'Comic Neue', cursive !important;
    font-size: 1.2rem !important;
    padding: 12px 30px !important;
    border-radius: 50px !important;
}
</style>

@endsection
