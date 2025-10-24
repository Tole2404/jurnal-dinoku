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
    background: url('{{ asset('images/dino-run.gif') }}') no-repeat center;
    background-size: contain;
}

.loading-text {
    margin-top: 20px;
    font-size: 18px;
    color: #FF6B6B;
    font-weight: bold;
}

/* Loading untuk form bulan */
.month-loading {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.9);
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.month-loading .dino-loading {
    width: 100px;
    height: 100px;
    background: url('{{ asset('images/dino-run.gif') }}') no-repeat center;
    background-size: contain;
}

.nav-tabs .nav-link {
    color: #666;
}

.nav-tabs .nav-link.active {
    color: #FF6B6B;
    font-weight: bold;
}

.mobile-header {
    background: linear-gradient(135deg, #FF6B6B, #FF8E8E);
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

.container {
    padding-top: 20px;
}

.card {
    border: none;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    border-radius: 15px;
}

.card-header {
    background: transparent;
    border-bottom: 2px solid #f8f9fa;
    padding: 20px;
}

.form-select {
    border: 2px solid #f8f9fa;
    border-radius: 10px;
    padding: 8px 12px;
}

.form-select:focus {
    border-color: #FF6B6B;
    box-shadow: 0 0 0 0.2rem rgba(255, 107, 107, 0.25);
}

.keterangan-row {
    background-color: rgba(248, 249, 250, 0.7) !important;
}

.keterangan-success {
    border-left: 4px solid #198754 !important;
}

.keterangan-warning {
    border-left: 4px solid #ffc107 !important;
}

.keterangan-danger {
    border-left: 4px solid #dc3545 !important;
}
</style>

<!-- Loading container untuk download PDF -->
<div class="loading-container" id="loadingContainer">
    <div class="text-center">
        <div class="dino-loading"></div>
        <div class="loading-text">Mengunduh PDF...</div>
    </div>
</div>

<!-- Loading container untuk ganti bulan -->
<div class="month-loading" id="monthLoadingContainer">
    <div class="text-center">
        <div class="dino-loading"></div>
        <div class="loading-text">Memuat data bulan...</div>
    </div>
</div>

<div class="mobile-header d-md-none">
    <div class="header-content">
        <a href="{{ route('jurnal.teacher.student-data.index') }}" class="back-button">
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

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card pt-4 p-0" style="border: none;">
                <div class="card-header bg-gradient-primary text-white py-4" style="background: linear-gradient(45deg, #FF6B6B, #FF8E8E); border-radius: 15px 15px 0 0;">
                    <div class="d-flex align-items-center">
                        <div class="icon-wrapper me-3" style="width: 50px; height: 50px; background: rgba(255, 255, 255, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user-graduate" style="font-size: 24px;"></i>
                        </div>
                        <div>
                            <h4 class="mb-1 fw-bold">Detail Jurnal Siswa</h4>
                            <p class="mb-0" style="font-size: 1.1rem; color: #FFE5E5;">{{ $student->user->name }}</p>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end px-3 pt-3">
                    <button type="button" id="downloadPdf" class="btn btn-primary">
                        <i class="fas fa-download me-2"></i>Download PDF
                    </button>
                </div>
                <div class="card-body">
                    <!-- Filter Bulan -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <form id="monthForm" class="d-flex align-items-center">
                                <label for="bulan" class="me-2">Pilih Bulan:</label>
                                <input type="month" id="bulan" name="bulan" class="form-control" 
                                       value="{{ $bulan }}">
                            </form>
                        </div>
                    </div>

                    <!-- Nav Tabs -->
                    <ul class="nav nav-tabs" id="habitTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#bangunPagi">Bangun Pagi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#beribadah">Beribadah</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#berolahraga">Berolahraga (Rumah)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#berolahragaSekolah">Berolahraga (Sekolah)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#bermasyarakat">Bermasyarakat</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#makanSehat">Makan Sehat (Rumah)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#makanSehatSekolah">Makan Sehat (Sekolah)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#membaca">Membaca</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#tidurCepat">Tidur Cepat</a>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content mt-3">
                        <!-- Bangun Pagi -->
                        <div class="tab-pane fade show active" id="bangunPagi">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Hari</th>
                                            <th>Waktu</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($daysInMonth as $day)
                                            @php
                                                $data = $bangunPagi->get($day->format('Y-m-d'));
                                                $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                                                $hari = $namaHari[$day->dayOfWeek];
                                            @endphp
                                            <tr>
                                                <td>
                                                    {{ $day->format('d/m') }}<br>
                                                    <small class="text-muted">{{ $day->format('Y') }}</small>
                                                </td>
                                                <td>{{ $hari }}</td>
                                                <td>
                                                    @if($data)
                                                        {{ $data->waktu ? \Carbon\Carbon::parse($data->waktu)->format('H:i') : '-' }}
                                                    @else
                                                        <span class="text-danger">Belum diisi</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($data)
                                                        <span class="badge bg-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                            {{ ucfirst($data->status) }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">Belum diisi</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($data && $data->keterangan)
                                            <tr class="keterangan-row keterangan-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                <td colspan="4" class="border-top-0">
                                                    <div class="text-muted">
                                                        <small><strong>Keterangan:</strong> {{ $data->keterangan }}</small>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Beribadah -->
                        <div class="tab-pane fade" id="beribadah">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Hari</th>
                                            <th>Ibadah</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($daysInMonth as $day)
                                            @php
                                                $data = $beribadah->get($day->format('Y-m-d'));
                                                $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                                                $hari = $namaHari[$day->dayOfWeek];
                                            @endphp
                                            <tr>
                                                <td>
                                                    {{ $day->format('d/m') }}<br>
                                                    <small class="text-muted">{{ $day->format('Y') }}</small>
                                                </td>
                                                <td>{{ $hari }}</td>
                                                <td>
                                                    @if($data)
                                                        @if($data->subuh) <span class="badge bg-success">Subuh</span> @endif
                                                        @if($data->dzuhur) <span class="badge bg-success">Dzuhur</span> @endif
                                                        @if($data->ashar) <span class="badge bg-success">Ashar</span> @endif
                                                        @if($data->magrib) <span class="badge bg-success">Magrib</span> @endif
                                                        @if($data->isya) <span class="badge bg-success">Isya</span> @endif
                                                    @else
                                                        <span class="text-danger">Belum diisi</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($data)
                                                        <span class="badge bg-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                            {{ ucfirst($data->status) }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">Belum diisi</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($data && $data->keterangan)
                                            <tr class="keterangan-row keterangan-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                <td colspan="4" class="border-top-0">
                                                    <div class="text-muted">
                                                        <small><strong>Keterangan:</strong> {{ $data->keterangan }}</small>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Berolahraga -->
                        <div class="tab-pane fade" id="berolahraga">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Hari</th>
                                            <th>Waktu</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($daysInMonth as $day)
                                            @php
                                                $data = $berolahragaRumah->get($day->format('Y-m-d'));
                                                $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                                                $hari = $namaHari[$day->dayOfWeek];
                                            @endphp
                                            <tr>
                                                <td>
                                                    {{ $day->format('d/m') }}<br>
                                                    <small class="text-muted">{{ $day->format('Y') }}</small>
                                                </td>
                                                <td>{{ $hari }}</td>
                                                <td>
                                                    @if($data)
                                                        {{ $data->mulai ? \Carbon\Carbon::parse($data->mulai)->format('H:i') : '-' }} -
                                                        {{ $data->berakhir ? \Carbon\Carbon::parse($data->berakhir)->format('H:i') : '-' }}
                                                    @else
                                                        <span class="text-danger">Belum diisi</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($data)
                                                        <span class="badge bg-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                            {{ ucfirst($data->status) }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">Belum diisi</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($data && ($data->olahraga || $data->keterangan))
                                            <tr class="keterangan-row keterangan-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                <td colspan="4" class="border-top-0">
                                                    <div class="text-muted">
                                                        <small>
                                                            @if($data->olahraga)
                                                                <strong>Olahraga:</strong> {{ $data->olahraga }}
                                                            @endif
                                                            @if($data->keterangan)
                                                                @if($data->olahraga)<br>@endif
                                                                <strong>Keterangan:</strong> {{ $data->keterangan }}
                                                            @endif
                                                        </small>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Berolahraga di Sekolah -->
                        <div class="tab-pane fade" id="berolahragaSekolah">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Hari</th>
                                            <th>Waktu</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($daysInMonth as $day)
                                            @php
                                                $data = $berolahragaSekolah->get($day->format('Y-m-d'));
                                                $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                                                $hari = $namaHari[$day->dayOfWeek];
                                            @endphp
                                            <tr>
                                                <td>
                                                    {{ $day->format('d/m') }}<br>
                                                    <small class="text-muted">{{ $day->format('Y') }}</small>
                                                </td>
                                                <td>{{ $hari }}</td>
                                                <td>
                                                    @if($data)
                                                        {{ $data->mulai ? \Carbon\Carbon::parse($data->mulai)->format('H:i') : '-' }} -
                                                        {{ $data->berakhir ? \Carbon\Carbon::parse($data->berakhir)->format('H:i') : '-' }}
                                                    @else
                                                        <span class="text-danger">Belum diisi</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($data)
                                                        <span class="badge bg-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                            {{ ucfirst($data->status) }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">Belum diisi</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($data && ($data->olahraga || $data->keterangan))
                                            <tr class="keterangan-row keterangan-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                <td colspan="4" class="border-top-0">
                                                    <div class="text-muted">
                                                        <small>
                                                            @if($data->olahraga)
                                                                <strong>Olahraga:</strong> {{ $data->olahraga }}
                                                            @endif
                                                            @if($data->keterangan)
                                                                @if($data->olahraga)<br>@endif
                                                                <strong>Keterangan:</strong> {{ $data->keterangan }}
                                                            @endif
                                                        </small>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Bermasyarakat -->
                        <div class="tab-pane fade" id="bermasyarakat">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Hari</th>
                                            <th>Kegiatan</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($daysInMonth as $day)
                                            @php
                                                $data = $bermasyarakat->get($day->format('Y-m-d'));
                                                $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                                                $hari = $namaHari[$day->dayOfWeek];
                                            @endphp
                                            <tr>
                                                <td>
                                                    {{ $day->format('d/m') }}<br>
                                                    <small class="text-muted">{{ $day->format('Y') }}</small>
                                                </td>
                                                <td>{{ $hari }}</td>
                                                <td>
                                                    @if($data)
                                                        {{ $data->kegiatan ?: '-' }}
                                                    @else
                                                        <span class="text-danger">Belum diisi</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($data)
                                                        <span class="badge bg-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                            {{ ucfirst($data->status) }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">Belum diisi</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($data && ($data->perasaan || $data->keterangan))
                                            <tr class="keterangan-row keterangan-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                <td colspan="4" class="border-top-0">
                                                    <div class="text-muted">
                                                        <small>
                                                            @if($data->perasaan)
                                                                <strong>Perasaan:</strong> {{ $data->perasaan }}
                                                            @endif
                                                            @if($data->keterangan)
                                                                @if($data->perasaan)<br>@endif
                                                                <strong>Keterangan:</strong> {{ $data->keterangan }}
                                                            @endif
                                                        </small>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Makan Sehat -->
                        <div class="tab-pane fade" id="makanSehat">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Hari</th>
                                            <th>Menu</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($daysInMonth as $day)
                                            @php
                                                $data = $makanSehatRumah->get($day->format('Y-m-d'));
                                                $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                                                $hari = $namaHari[$day->dayOfWeek];
                                            @endphp
                                            <tr>
                                                <td>
                                                    {{ $day->format('d/m') }}<br>
                                                    <small class="text-muted">{{ $day->format('Y') }}</small>
                                                </td>
                                                <td>{{ $hari }}</td>
                                                <td>
                                                    @if($data)
                                                        {{ $data->menu ?: '-' }}
                                                    @else
                                                        <span class="text-danger">Belum diisi</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($data)
                                                        <span class="badge bg-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                            {{ ucfirst($data->status) }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">Belum diisi</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($data && $data->keterangan)
                                            <tr class="keterangan-row keterangan-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                <td colspan="4" class="border-top-0">
                                                    <div class="text-muted">
                                                        <small><strong>Keterangan:</strong> {{ $data->keterangan }}</small>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Makan Sehat di Sekolah -->
                        <div class="tab-pane fade" id="makanSehatSekolah">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Hari</th>
                                            <th>Menu</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($daysInMonth as $day)
                                            @php
                                                $data = $makanSehatSekolah->get($day->format('Y-m-d'));
                                                $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                                                $hari = $namaHari[$day->dayOfWeek];
                                            @endphp
                                            <tr>
                                                <td>
                                                    {{ $day->format('d/m') }}<br>
                                                    <small class="text-muted">{{ $day->format('Y') }}</small>
                                                </td>
                                                <td>{{ $hari }}</td>
                                                <td>
                                                    @if($data)
                                                        {{ $data->menu ?: '-' }}
                                                    @else
                                                        <span class="text-danger">Belum diisi</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($data)
                                                        <span class="badge bg-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                            {{ ucfirst($data->status) }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">Belum diisi</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($data && $data->keterangan)
                                            <tr class="keterangan-row keterangan-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                <td colspan="4" class="border-top-0">
                                                    <div class="text-muted">
                                                        <small><strong>Keterangan:</strong> {{ $data->keterangan }}</small>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Membaca -->
                        <div class="tab-pane fade" id="membaca">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Hari</th>
                                            <th>Buku</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($daysInMonth as $day)
                                            @php
                                                $data = $membaca->get($day->format('Y-m-d'));
                                                $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                                                $hari = $namaHari[$day->dayOfWeek];
                                            @endphp
                                            <tr>
                                                <td>
                                                    {{ $day->format('d/m') }}<br>
                                                    <small class="text-muted">{{ $day->format('Y') }}</small>
                                                </td>
                                                <td>{{ $hari }}</td>
                                                <td>
                                                    @if($data)
                                                        {{ $data->buku ?: '-' }}
                                                    @else
                                                        <span class="text-danger">Belum diisi</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($data)
                                                        <span class="badge bg-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                            {{ ucfirst($data->status) }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">Belum diisi</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($data && ($data->informasi || $data->keterangan))
                                            <tr class="keterangan-row keterangan-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                <td colspan="4" class="border-top-0">
                                                    <div class="text-muted">
                                                        <small>
                                                            @if($data->informasi)
                                                                <strong>Informasi:</strong> {{ $data->informasi }}
                                                            @endif
                                                            @if($data->keterangan)
                                                                @if($data->informasi)<br>@endif
                                                                <strong>Keterangan:</strong> {{ $data->keterangan }}
                                                            @endif
                                                        </small>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tidur Cepat -->
                        <div class="tab-pane fade" id="tidurCepat">
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Hari</th>
                                            <th>Mulai</th>
                                            <th>Berakhir</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($daysInMonth as $day)
                                            @php
                                                $data = $tidurCepat->get($day->format('Y-m-d'));
                                                $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                                                $hari = $namaHari[$day->dayOfWeek];
                                            @endphp
                                            <tr>
                                                <td>
                                                    {{ $day->format('d/m') }}<br>
                                                    <small class="text-muted">{{ $day->format('Y') }}</small>
                                                </td>
                                                <td>{{ $hari }}</td>
                                                <td>
                                                    @if($data)
                                                        {{ $data->mulai ? \Carbon\Carbon::parse($data->mulai)->format('H:i') : '-' }}
                                                    @else
                                                        <span class="text-danger">Belum diisi</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($data)
                                                        {{ $data->berakhir ? \Carbon\Carbon::parse($data->berakhir)->format('H:i') : '-' }}
                                                    @else
                                                        <span class="text-danger">Belum diisi</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($data)
                                                        <span class="badge bg-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                            {{ ucfirst($data->status) }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">Belum diisi</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if($data && $data->keterangan)
                                            <tr class="keterangan-row keterangan-{{ $data->status === 'selesai' ? 'success' : ($data->status === 'terlewat' ? 'danger' : 'warning') }}">
                                                <td colspan="5" class="border-top-0">
                                                    <div class="text-muted">
                                                        <small><strong>Keterangan:</strong> {{ $data->keterangan }}</small>
                                                    </div>
                                                </td>
                                            </tr>
                                            @else
                                            <tr class="keterangan-row">
                                                <td colspan="5" class="border-top-0">
                                                    <div class="text-danger">
                                                        <small><strong>Keterangan:</strong> Belum diisi</small>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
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
    // Event listener untuk perubahan bulan
    const monthInput = document.getElementById('bulan');
    const monthLoadingContainer = document.getElementById('monthLoadingContainer');
    const monthForm = document.getElementById('monthForm');
    
    if (monthInput && monthLoadingContainer && monthForm) {
        monthInput.addEventListener('change', function() {
            monthLoadingContainer.style.display = 'flex';
            monthForm.submit();
        });
    }

    // Event listener untuk tab
    const urlParams = new URLSearchParams(window.location.search);
    const activeTab = urlParams.get('tab');
    if (activeTab) {
        const bsTab = new bootstrap.Tab(document.querySelector(`#habitTabs .nav-link[href="#${activeTab}"]`));
        if (bsTab) {
            bsTab.show();
        }
    }

    // Event listener untuk download PDF
    const downloadButton = document.getElementById('downloadPdf');
    const loadingContainer = document.getElementById('loadingContainer');
    
    if (downloadButton && loadingContainer) {
        downloadButton.addEventListener('click', async function() {
            try {
                loadingContainer.style.display = 'flex';
                const bulan = document.getElementById('bulan').value;
                
                const response = await fetch("{{ route('jurnal.teacher.student-data.student.export-pdf', ['student' => $student->id]) }}" + "?bulan=" + bulan, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const blob = await response.blob();
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.style.display = 'none';
                a.href = url;
                a.download = `jurnal_{{ str_replace(' ', '_', $student->user->name) }}_${bulan}.pdf`;
                
                document.body.appendChild(a);
                a.click();
                
                window.URL.revokeObjectURL(url);
                document.body.removeChild(a);
                loadingContainer.style.display = 'none';
                
            } catch (error) {
                loadingContainer.style.display = 'none';
                Swal.fire({
                    title: 'Error!',
                    text: 'Terjadi kesalahan saat mengunduh laporan: ' + error.message,
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#FF6B6B'
                });
            }
        });
    }
});
</script>
@endpush
@endsection
