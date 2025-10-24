@extends('jurnal.layouts.app')

@php
    $currentDate = now();
    $daysInMonth = $currentDate->daysInMonth;
    $today = $currentDate->day;
@endphp

@section('content')
<div class="wave-container">
    <div class="wave wave1"></div>
    <div class="wave wave2"></div>
    <div class="wave wave3"></div>
    <div class="wave wave4"></div>
</div>
<div class="mobile-header d-md-none">
    <div class="header-content">
        <a href="{{ route('jurnal.student.dashboard') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
        <div class="logo">
            <div class="icon-wrapper">
                <i class="fas fa-pray"></i>
            </div>
        </div>
        <div class="spacer"></div>
    </div>
</div>

<!-- Desktop Back Button -->
<div class="desktop-back d-none d-md-block">
    <div class="back-section">
        <a href="{{ route('jurnal.student.dashboard') }}" class="back-button-desktop">
            <div class="button-content">
                <i class="fas fa-home"></i>
                <span>Kembali ke Dashboard</span>
            </div>
        </a>
        <div class="decorations">
            <img src="{{ asset('images/cloud1.gif') }}" alt="Bird" class="bird-decoration bird-1">
            <img src="{{ asset('images/sun.gif') }}" alt="Sun" class="sun-decoration">

        </div>
    </div>
</div>

<!-- Page Decorations -->
<div class="page-decoration">
    <img src="{{ asset('images/cloud1.png') }}" alt="Cloud" class="cloud-decoration cloud-1">
    <img src="{{ asset('images/cloud2.png') }}" alt="Cloud" class="cloud-decoration cloud-2">
</div>

<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="kids-title">
            <i class="fas fa-pray text-success"></i> 
            Beribadah
        </h3>
    </div>

    <form method="POST" action="{{ route('jurnal.student.habits.beribadah.store') }}" class="habit-form" id="habitForm">
        @csrf
        <div class="form-group mb-4">
            <label for="bulan" class="form-label">Bulan:</label>
            <input type="month" class="form-control" id="bulan" name="bulan" value="{{ $currentDate->format('Y-m') }}" required onchange="updateTable(this.value)">
        </div>

        <!-- Table Decorations -->
<div class="table-decorations">
    <!-- Flowers -->
    <i class="fas fa-seedling table-decoration flower-1" style="color: #98FB98;"></i>
    <i class="fas fa-spa table-decoration flower-2" style="color: #DDA0DD;"></i>
    <i class="fas fa-leaf table-decoration flower-3" style="color: #90EE90;"></i>
    <i class="fas fa-fan table-decoration flower-4" style="color: #FFB6C1;"></i>
    
    <!-- Animals -->
    <i class="fas fa-kiwi-bird table-decoration bird-1" style="color: #FFB6C1;"></i>
    <i class="fas fa-dove table-decoration bird-2" style="color: #87CEEB;"></i>
    <i class="fas fa-fish table-decoration fish-1" style="color: #4169E1;"></i>
    <i class="fas fa-dragon table-decoration dragon" style="color: #9370DB;"></i>
    
    <!-- Sky Elements -->
    <i class="fas fa-sun table-decoration sun" style="color: #FFD700;"></i>
    <i class="fas fa-cloud-sun table-decoration cloud-1" style="color: #87CEEB;"></i>
    <i class="fas fa-cloud-moon table-decoration cloud-2" style="color: #B0C4DE;"></i>
    <i class="fas fa-rainbow table-decoration rainbow" style="color: #FF69B4;"></i>
    
    <!-- Stars -->
    <i class="fas fa-star table-decoration star-1" style="color: #FFD700;"></i>
    <i class="fas fa-star table-decoration star-2" style="color: #FFA500;"></i>
    <i class="fas fa-moon table-decoration moon" style="color: #F0E68C;"></i>
    
    <!-- Hearts -->
    <i class="fas fa-heart table-decoration heart-1" style="color: #FF69B4;"></i>
    <i class="fas fa-heart table-decoration heart-2" style="color: #FF1493;"></i>
    
    <!-- Additional -->
    <i class="fas fa-music table-decoration music-1" style="color: #BA55D3;"></i>
    <i class="fas fa-music table-decoration music-2" style="color: #9370DB;"></i>
</div>

        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th width="60">Tgl</th>
                        <th>Subuh</th>
                        <th>Dzuhur</th>
                        <th>Ashar</th>
                        <th>Magrib</th>
                        <th>Isya</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @for ($i = 1; $i <= $daysInMonth; $i++)
                    @php
                        $status = '';
                        if (isset($existingData[$i])) {
                            $status = $existingData[$i]->status;
                        } elseif ($i < $today) {
                            $status = 'terlewat';
                        } elseif ($i == $today) {
                            $status = 'sekarang';
                        } else {
                            $status = 'akan_datang';
                        }
                    @endphp
                    <tr class="{{ $status }}">
                        <td class="tanggal">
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
                            <div class="d-flex flex-column align-items-center">
                                <input type="checkbox" class="form-check-input mb-2" name="subuh[{{ $i }}]" value="1" 
                                    {{ isset($existingData[$i]) && $existingData[$i]->subuh ? 'checked' : '' }}
                                    {{ $status === 'akan_datang' ? 'disabled' : '' }}>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex flex-column align-items-center">
                                <input type="checkbox" class="form-check-input mb-2" name="dzuhur[{{ $i }}]" value="1"
                                    {{ isset($existingData[$i]) && $existingData[$i]->dzuhur ? 'checked' : '' }}
                                    {{ $status === 'akan_datang' ? 'disabled' : '' }}>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex flex-column align-items-center">
                                <input type="checkbox" class="form-check-input mb-2" name="ashar[{{ $i }}]" value="1"
                                    {{ isset($existingData[$i]) && $existingData[$i]->ashar ? 'checked' : '' }}
                                    {{ $status === 'akan_datang' ? 'disabled' : '' }}>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex flex-column align-items-center">
                                <input type="checkbox" class="form-check-input mb-2" name="magrib[{{ $i }}]" value="1"
                                    {{ isset($existingData[$i]) && $existingData[$i]->magrib ? 'checked' : '' }}
                                    {{ $status === 'akan_datang' ? 'disabled' : '' }}>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex flex-column align-items-center">
                                <input type="checkbox" class="form-check-input mb-2" name="isya[{{ $i }}]" value="1"
                                    {{ isset($existingData[$i]) && $existingData[$i]->isya ? 'checked' : '' }}
                                    {{ $status === 'akan_datang' ? 'disabled' : '' }}>
                            </div>
                        </td>
                    </tr>
                    <tr class="{{ $status }} keterangan-row">
                        <td colspan="6">
                            <input type="text" class="form-control form-control-sm" name="keterangan[{{ $i }}]" 
                                placeholder="Keterangan..." value="{{ isset($existingData[$i]) ? $existingData[$i]->keterangan : '' }}"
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

<!-- Loading Overlay for Form Submission -->
<div id="loading-overlay" style="display: none;">
    <div class="loading-content">
        <img src="{{ asset('images/dino-loading.gif') }}" alt="Loading..." class="loading-image">
        <p>Sedang menyimpan data...</p>
    </div>
</div>

<!-- Loading Overlay for Data Loading -->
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
    
    Swal.fire({
        title: 'Konfirmasi',
        text: 'Apakah Anda yakin ingin menyimpan data ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Tampilkan loading
            document.getElementById('loading-overlay').style.display = 'flex';
            
            // Submit form biasa
            this.submit();
        }
    });
});

// Handle session messages with SweetAlert2
@if(session('success'))
    Swal.fire({
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        icon: 'success',
        confirmButtonText: 'OK'
    });
@endif

@if(session('error'))
    Swal.fire({
        title: 'Error!',
        text: '{{ session('error') }}',
        icon: 'error',
        confirmButtonText: 'OK'
    });
@endif

// Handle session messages with SweetAlert2
@if(session('success'))
    // Scroll ke atas menggunakan anchor
    location.href = '#top';
    
    // Tampilkan SweetAlert2 sukses setelah scroll
    setTimeout(() => {
        Swal.fire({
            title: 'Dinoku',
            text: '{{ session('success') }}',
            imageUrl: '{{ asset('images/dino-success.png') }}',
            imageWidth: 200,
            imageHeight: 200,
            confirmButtonText: 'Oke!',
            confirmButtonColor: '#FF6B6B',
            background: '#fff url({{ asset('images/kids-bg.png') }})',
            customClass: {
                popup: 'swal-kids-theme',
                title: 'swal-kids-title',
                confirmButton: 'swal-kids-button'
            }
        });
    }, 100);
@endif

@if(session('error'))
    Swal.fire({
        title: 'Ups!',
        text: '{{ session('error') }}',
        imageUrl: '{{ asset('images/dino-error.png') }}',
        imageWidth: 200,
        imageHeight: 200,
        confirmButtonText: 'Coba Lagi',
        confirmButtonColor: '#FF6B6B',
        background: '#fff url({{ asset('images/kids-bg.png') }})',
        customClass: {
            popup: 'swal-kids-theme',
            title: 'swal-kids-title',
            confirmButton: 'swal-kids-button'
        }
    });
@endif

function updateTable(yearMonth) {
    // Tampilkan loading
    document.getElementById('loading-data-overlay').style.display = 'flex';
    
    // Ambil data untuk bulan yang dipilih
    fetch(`{{ route('jurnal.student.habits.beribadah') }}?bulan=${yearMonth}`, {
        headers: {
            'Accept': 'application/json',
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
            let subuh = '';
            let dzuhur = '';
            let ashar = '';
            let magrib = '';
            let isya = '';
            let keterangan = '';
            
            // Cek apakah ada data yang sudah tersimpan
            if (data.existingData && data.existingData[i]) {
                status = data.existingData[i].status;
                subuh = data.existingData[i].subuh ? 'checked' : '';
                dzuhur = data.existingData[i].dzuhur ? 'checked' : '';
                ashar = data.existingData[i].ashar ? 'checked' : '';
                magrib = data.existingData[i].magrib ? 'checked' : '';
                isya = data.existingData[i].isya ? 'checked' : '';
                keterangan = data.existingData[i].keterangan || '';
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
                : (status === 'sekarang' ? '<span class="badge bg-primary">Hari Ini</span>' 
                : (status === 'selesai' ? '<span class="badge bg-success">Selesai</span>' : '')));

            html += `
                <tr class="${status}">
                    <td class="tanggal">
                        <div class="date-number">${i}</div>
                        <div class="day-name">${new Date(selectedYear, selectedMonth - 1, i).toLocaleDateString('id-ID', {weekday: 'long'})}</div>
                        <div class="status-badge">${badge}</div>
                    </td>
                    <td>
                        <div class="d-flex flex-column align-items-center">
                            <input type="checkbox" class="form-check-input mb-2" name="subuh[${i}]" value="1" ${subuh} ${isDisabled}>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column align-items-center">
                            <input type="checkbox" class="form-check-input mb-2" name="dzuhur[${i}]" value="1" ${dzuhur} ${isDisabled}>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column align-items-center">
                            <input type="checkbox" class="form-check-input mb-2" name="ashar[${i}]" value="1" ${ashar} ${isDisabled}>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column align-items-center">
                            <input type="checkbox" class="form-check-input mb-2" name="magrib[${i}]" value="1" ${magrib} ${isDisabled}>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column align-items-center">
                            <input type="checkbox" class="form-check-input mb-2" name="isya[${i}]" value="1" ${isya} ${isDisabled}>
                        </div>
                    </td>
                </tr>
                <tr class="${status} keterangan-row">
                    <td colspan="6">
                        <input type="text" class="form-control form-control-sm" name="keterangan[${i}]" 
                               placeholder="Keterangan..." value="${keterangan}" ${isDisabled}>
                    </td>
                </tr>
            `;
        }
        
        tbody.innerHTML = html;

        // Update catatan jika ada
        if (data.catatan) {
            document.getElementById('catatan').value = data.catatan;
        }

        // Sembunyikan loading setelah data dimuat
        document.getElementById('loading-data-overlay').style.display = 'none';
    })
    .catch(error => {
        console.error('Error:', error);
        // Sembunyikan loading jika terjadi error
        document.getElementById('loading-data-overlay').style.display = 'none';
        
        // Tampilkan SweetAlert2 error
        Swal.fire({
            title: 'Ups!',
            text: 'Terjadi kesalahan saat memuat data.',
            imageUrl: '{{ asset('images/dino-error.png') }}',
            imageWidth: 200,
            imageHeight: 200,
            confirmButtonText: 'Coba Lagi',
            confirmButtonColor: '#FF6B6B',
            background: '#fff url({{ asset('images/kids-bg.png') }})',
            customClass: {
                popup: 'swal-kids-theme',
                title: 'swal-kids-title',
                confirmButton: 'swal-kids-button'
            }
        });
    });
}

function getDaysInMonth(yearMonth) {
    const [year, month] = yearMonth.split('-');
    return new Date(year, month, 0).getDate();
}
</script>

<style>

        /* Wave Background */
.wave-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    z-index: -1;
    background: linear-gradient(180deg, #E8F5E9 0%, #F1F8E9 100%);
}

.wave {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 100px;
    background-size: 1440px 100px;
    animation: wave-animation 20s linear infinite;
}

.wave1 {
    opacity: 1;
    bottom: 0;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%2390EE90' fill-opacity='0.4' d='M0,96L48,112C96,128,192,160,288,186.7C384,213,480,235,576,224C672,213,768,171,864,149.3C960,128,1056,128,1152,149.3C1248,171,1344,213,1392,234.7L1440,256L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E");
}

.wave2 {
    opacity: 0.5;
    bottom: 10px;
    animation-delay: -5s;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%2398FB98' fill-opacity='0.4' d='M0,128L48,144C96,160,192,192,288,197.3C384,203,480,181,576,165.3C672,149,768,139,864,154.7C960,171,1056,213,1152,224C1248,235,1344,213,1392,202.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E");
}

.wave3 {
    opacity: 0.3;
    bottom: 15px;
    animation-delay: -2s;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23C1E1C1' fill-opacity='0.4' d='M0,64L48,80C96,96,192,128,288,128C384,128,480,96,576,90.7C672,85,768,107,864,128C960,149,1056,171,1152,165.3C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E");
}

.wave4 {
    opacity: 0.2;
    bottom: 20px;
    animation-delay: -7s;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23E0FFE0' fill-opacity='0.4' d='M0,32L48,37.3C96,43,192,53,288,80C384,107,480,149,576,165.3C672,181,768,171,864,154.7C960,139,1056,117,1152,112C1248,107,1344,117,1392,122.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E");
}

@keyframes wave-animation {
    0% {
        background-position-x: 0;
    }
    100% {
        background-position-x: 1440px;
    }
}

/* Adjust container background */
.container-fluid {
    background: transparent !important;
}

/* Adjust table wrapper background */
.table-wrapper {
    background: rgba(255, 255, 255, 0.9) !important;
}
/* Table Decorations */
.table-decorations {
    position: relative;
    width: 100%;
    height: 0;
    z-index: 1;
}

.table-decoration {
    position: absolute;
    font-size: 2rem;
    pointer-events: none;
}

/* Flowers */
.flower-1 { top: 20px; left: -40px; animation: bounce 3s ease-in-out infinite; }
.flower-2 { bottom: -460px; right: -40px; animation: bounce 3s ease-in-out infinite 1.5s; }
.flower-3 { top: 80px; left: -35px; animation: bounce 3s ease-in-out infinite 1s; }
.flower-4 { bottom: -380px; right: -35px; animation: spin 4s linear infinite; }

/* Animals */
.bird-1 { top: 150px; right: -25px; animation: fly 15s linear infinite; }
.bird-2 { bottom: -320px; left: -25px; animation: fly 15s linear infinite reverse; }
.fish-1 { top: 250px; left: -30px; animation: swim 10s linear infinite; }
.dragon { bottom: -280px; right: -35px; animation: float 6s ease-in-out infinite; }

/* Sky Elements */
.sun { top: -20px; left: -30px; font-size: 2.5rem; animation: spin 20s linear infinite; }
.cloud-1 { top: 50px; right: -35px; animation: float 4s ease-in-out infinite; }
.cloud-2 { bottom: -400px; left: -35px; animation: float 4s ease-in-out infinite 2s; }
.rainbow { top: -30px; right: 50px; font-size: 3rem; animation: glow 2s ease-in-out infinite; }
.moon { bottom: -420px; right: -30px; font-size: 2.5rem; animation: glow 3s ease-in-out infinite; }

/* Stars */
.star-1 { top: 200px; left: -35px; font-size: 1.5rem; animation: twinkle 1.5s ease-in-out infinite; }
.star-2 { bottom: -300px; right: -35px; font-size: 1.5rem; animation: twinkle 1.5s ease-in-out infinite 0.5s; }

/* Hearts */
.heart-1 { top: 120px; left: -30px; font-size: 1.8rem; animation: beat 1s ease-in-out infinite; }
.heart-2 { bottom: -340px; right: -30px; font-size: 1.8rem; animation: beat 1s ease-in-out infinite 0.5s; }

/* Music Notes */
.music-1 { top: 180px; right: -25px; font-size: 1.5rem; animation: dance 2s ease-in-out infinite; }
.music-2 { bottom: -260px; left: -25px; font-size: 1.5rem; animation: dance 2s ease-in-out infinite 1s; }

/* Animations */
@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

@keyframes fly {
    0% { transform: translate(0, 0) rotate(0deg); }
    25% { transform: translate(20px, -20px) rotate(10deg); }
    50% { transform: translate(40px, 0) rotate(0deg); }
    75% { transform: translate(20px, 20px) rotate(-10deg); }
    100% { transform: translate(0, 0) rotate(0deg); }
}

@keyframes swim {
    0% { transform: translate(0, 0) scaleX(1); }
    25% { transform: translate(20px, -10px) scaleX(-1); }
    50% { transform: translate(40px, 0) scaleX(1); }
    75% { transform: translate(20px, 10px) scaleX(-1); }
    100% { transform: translate(0, 0) scaleX(1); }
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@keyframes glow {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.8; transform: scale(1.1); }
}

@keyframes twinkle {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.5; transform: scale(0.8); }
}

@keyframes beat {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}

@keyframes dance {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    25% { transform: translateY(-5px) rotate(10deg); }
    75% { transform: translateY(5px) rotate(-10deg); }
}

    /* Desktop Back Button Styles */
.desktop-back {
    position: relative;
    margin: 20px 0;
    padding: 0 20px;
}

.back-section {
    display: flex;
    align-items: center;
    gap: 20px;
}

.back-button-desktop {
    display: inline-flex;
    align-items: center;
    background: linear-gradient(135deg, #2E7D32, #4CAF50);
    color: white;
    padding: 12px 25px;
    border-radius: 50px;
    text-decoration: none;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    position: relative;
    box-shadow: 0 4px 15px rgba(46, 125, 50, 0.3);
}

.back-button-desktop:hover {
    transform: translateY(-2px);
    color: white;
    box-shadow: 0 6px 20px rgba(46, 125, 50, 0.4);
}

.back-button-desktop .button-content {
    display: flex;
    align-items: center;
    gap: 10px;
}

.decorations {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-left: 20px;
}

.sun-decoration {
    width: 60px;
    height: 60px;
    object-fit: contain;
    animation: spin 20s linear infinite;
}

.bird-decoration {
    width: 45px;
    height: 45px;
    object-fit: contain;
}

.bird-1 {
    animation: fly 15s linear infinite;
}

.bird-2 {
    animation: fly 12s linear infinite 2s;
}

/* Animations */
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@keyframes fly {
    0% { transform: translateX(0) translateY(0); }
    25% { transform: translateX(20px) translateY(-20px); }
    50% { transform: translateX(40px) translateY(0); }
    75% { transform: translateX(20px) translateY(20px); }
    100% { transform: translateX(0) translateY(0); }
}

/* Page Decorations */
.page-decoration {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    pointer-events: none;
}

.cloud-decoration {
    position: absolute;
    width: 40px;
    transition: all 0.5s ease;
}

.cloud-1 {
    top: -20px;
    right: 20px;
    animation: float 3s ease-in-out infinite;
}

.cloud-2 {
    bottom: -15px;
    left: 30px;
    animation: float 4s ease-in-out infinite reverse;
}
.mobile-header {
    background: linear-gradient(135deg, #2E7D32, #4CAF50);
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
    color: #2E7D32;
    font-size: 1.8rem;
    margin: 0;
}

.btn-submit {
    background-color: #2E7D32;
    color: white;
    border: none;
    padding: 10px 30px;
    border-radius: 50px;
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.btn-submit:hover {
    background-color: #1B5E20;
    transform: translateY(-2px);
}

.form-control {
    border: 2px solid #C8E6C9;
    border-radius: 10px;
    padding: 10px;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #2E7D32;
    box-shadow: 0 0 0 0.2rem rgba(46, 125, 50, 0.25);
}

.form-check-input {
    width: 1.2em;
    height: 1.2em;
    margin-top: 0.25em;
    border: 2px solid #C8E6C9;
    cursor: pointer;
}

.form-check-input:checked {
    background-color: #2E7D32;
    border-color: #2E7D32;
}

.form-label {
    color: #666;
    font-weight: 600;
    margin-bottom: 8px;
}

.table-wrapper {
    background: white;
    overflow-x: auto;
    padding: 0 10px;  /* Menambahkan padding kanan kiri */
}

.table {
    width: 100%;
    margin-bottom: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.table th {
    background-color: #C8E6C9;
    color: #2E7D32;
    font-family: 'Comic Neue', cursive;
    font-weight: 700;
    padding: 15px;
    text-align: center;
    white-space: nowrap;
}

.table td {
    padding: 12px 15px;
    vertical-align: middle;
    border-bottom: 1px solid #C8E6C9;
    text-align: center;
}

.table td.tanggal {
    width: 60px;
    text-align: center;
    font-weight: bold;
    color: #666;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    padding: 8px 4px;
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

.table tr.terlewat {
    background-color: #FFEBEE;
}

.table tr.terlewat td {
    color: #c62828;
}

.table tr.terlewat .form-control {
    background-color: #FFEBEE;
    border-color: #c62828;
    color: #c62828;
}

.table tr.akan_datang {
    background-color: #f8f9fa;
}

.table tr.akan_datang td {
    color: #6c757d;
}

.table tr.akan_datang .form-control {
    background-color: #f8f9fa;
    border-color: #dee2e6;
    color: #6c757d;
    cursor: not-allowed;
}

.table tr.akan_datang .form-check-input {
    background-color: #f8f9fa;
    border-color: #dee2e6;
    cursor: not-allowed;
}

.table tr.selesai {
    background-color: #f0fff0;
}

.table tr.selesai td {
    color: #28a745;
}

.table tr.selesai .form-control,
.table tr.selesai .form-check-input:checked {
    background-color: #f0fff0;
    border-color: #28a745;
    color: #28a745;
}

.badge {
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: normal;
    white-space: normal;
    display: block;
    line-height: 1.2;
}

.bg-danger {
    background-color: #c62828 !important;
    color: white;
}

.bg-secondary {
    background-color: #6c757d !important;
    color: white;
}

.bg-success {
    background-color: #28a745 !important;
    color: white;
}

.bg-primary {
    background-color: #007bff !important;
    color: white;
}

#loading-overlay, #loading-data-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.8);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.loading-content {
    text-align: center;
}

.loading-image {
    width: 150px;
    margin-bottom: 10px;
}

/* Responsive styles */
@media screen and (max-width: 768px) {
    .container-fluid {
        padding: 0 10px !important;
    }

    .kids-title {
        font-size: 1.5rem;
    }

    .table-wrapper {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin: 0 -10px;
    }

    .table {
        font-size: 12px;
    }

    .table th {
        padding: 6px 4px;
        font-size: 11px;
    }

    .table td {
        padding: 6px 4px;
    }

    .form-check-input {
        width: 1em;
        height: 1em;
        margin-top: 0.2em;
    }

    .form-control-sm {
        height: 24px;
        padding: 2px 4px;
        font-size: 11px;
    }

    .btn-submit {
        padding: 8px 20px;
        font-size: 1rem;
    }

    .form-label {
        font-size: 14px;
        margin-bottom: 4px;
    }

    .form-control {
        padding: 6px 8px;
        font-size: 14px;
    }

    textarea.form-control {
        padding: 6px 8px;
    }

    .alert {
        padding: 8px 12px;
        font-size: 14px;
        margin-bottom: 15px;
    }

    .table td.tanggal {
        padding: 8px 20px;
        margin: 0 10px;  /* Menambah padding kanan kiri untuk sel tanggal */
    }
    .table td.tanggal .status-badge {
        padding: 0 100px;     /* Menambah margin kanan kiri badge */
    }

    .table td.tanggal .status-badge .badge {
        margin: 0 100px;     /* Menambah margin kanan kiri badge */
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
        background-color: #FFE0E0 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
}

/* SweetAlert2 Custom Theme */
.swal-kids-theme {
    font-family: 'Comic Neue', cursive !important;
    border-radius: 20px !important;
    padding: 30px !important;
}

.swal-kids-title {
    color: #2E7D32 !important;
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
