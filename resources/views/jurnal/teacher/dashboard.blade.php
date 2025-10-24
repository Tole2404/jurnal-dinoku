@extends('jurnal.layouts.app')

@section('content')
<div class="wave-bg"></div>

<div class="floating-clouds">
    <img src="{{ asset('images/cloud3.png') }}" class="cloud cloud1" alt="cloud">
    <img src="{{ asset('images/cloud2.png') }}" class="cloud cloud2" alt="cloud">
    <!-- <img src="{{ asset('images/cloud3.png') }}" class="cloud cloud3" alt="cloud"> -->
</div>

<div style="background-color: #64B5F6; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); position: relative; z-index: 10000;" class="header-animate">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center" style="padding: 15px;">
            <h2 class="app-title" style="color: white; margin: 0; font-family: 'Comic Neue', cursive;">
                Dinoku
            </h2>
            
            <div class="dropdown">
                <div class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                    <img src="{{ asset('images/logo1.png') }}" 
                        alt="App Logo" 
                        class="rounded-circle"
                        style="width: 45px; height: 45px; object-fit: contain; background-color: white; padding: 5px;">
                </div>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="{{ route('password.change') }}">
                            <i class="fas fa-key me-2"></i>Ubah Password
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="#" onclick="confirmLogout(event)">
                            <i class="fas fa-sign-out-alt me-2"></i>Keluar
                        </a>
                        <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid main-content">
    <div class="d-flex flex-column">
        <!-- Welcome Message -->
        <div class="welcome-container">
            <div class="welcome-card">
                <div class="welcome-content">
                    <div class="welcome-text">
                        <h4 class="greeting mb-0">Hai, {{ Auth::user()->name }}!<span class="wave-emoji">👋</span></h4>
                        <p class="welcome-subtitle mb-0">Selamat datang kembali</p>
                    </div>
                    <div class="profile-image">
                        @php
                            $profile = Auth::user()->teacherProfile;
                            $avatar = $profile && $profile->avatar ? asset('storage/' . $profile->avatar) : asset('images/default-teacher.png');
                        @endphp
                        <img src="{{ $avatar }}" alt="Profile Picture" class="rounded-circle">
                    </div>
                </div>
            </div>
        </div>

        <!-- Habits Grid -->
        <div class="container px-4">
            <div class="habits-grid">
                <div class="row row-cols-2 g-4">
                    <!-- Berolahraga -->
                    <div class="col">
                        <a href="{{ route('jurnal.teacher.habits.berolahraga.index') }}" class="text-decoration-none w-100">
                            <div class="habit-card" data-habit="berolahraga">
                                <div class="habit-icon">
                                    ⚽
                                </div>
                                <h4 class="habit-title">Berolahraga<br>di Sekolah</h4>
                            </div>
                        </a>
                    </div>

                    <!-- Makan Sehat -->
                    <div class="col">
                        <a href="{{ route('jurnal.teacher.habits.makan-sehat.index') }}" class="text-decoration-none w-100">
                            <div class="habit-card" data-habit="makan-sehat">
                                <div class="habit-icon">
                                    🥗
                                </div>
                                <h4 class="habit-title">Makan Sehat<br>di Sekolah</h4>
                            </div>
                        </a>
                    </div>

                    <!-- Gemar Membaca -->
                    <div class="col">
                        <a href="{{ route('jurnal.teacher.habits.membaca.index') }}" class="text-decoration-none w-100">
                            <div class="habit-card" data-habit="membaca">
                                <div class="habit-icon">
                                    📚
                                </div>
                                <h4 class="habit-title">Gemar Membaca<br>di Sekolah</h4>
                            </div>
                        </a>
                    </div>

                    <!-- Lihat Data Siswa -->
                    <div class="col">
                        <a href="{{ route('jurnal.teacher.student-data.index') }}" class="text-decoration-none w-100">
                            <div class="habit-card" data-habit="student-data">
                                <div class="habit-icon">
                                    👥
                                </div>
                                <h4 class="habit-title">Lihat Data Siswa</h4>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Divider dengan Text -->
        <div class="divider-container mt-5 mb-4">
            <div class="divider">
                <span class="divider-text">Laporan</span>
            </div>
        </div>

        <!-- Section Laporan -->
        <div class="row g-2 justify-content-center">
            <!-- Laporan Bulanan -->
            <div class="col-6 col-lg-4">
                <a href="{{ route('jurnal.teacher.reports.monthly.index') }}" class="text-decoration-none">
                    <div class="habit-card" data-habit="laporan-bulanan">
                        <div class="habit-icon">
                            📅
                        </div>
                        <h4 class="habit-title">Laporan Bulanan</h4>
                    </div>
                </a>
            </div>

            <!-- Laporan Semester -->
            <div class="col-6 col-lg-4">
                <a href="{{ route('jurnal.teacher.reports.semester.index') }}" class="text-decoration-none">
                    <div class="habit-card" data-habit="laporan-semester">
                        <div class="habit-icon">
                            📊
                        </div>
                        <h4 class="habit-title">Laporan Semester</h4>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="bear-image">
    <img src="{{ asset('images/beruang.png') }}" alt="Bear" class="bear">
</div>

<style>
/* Wave Background Styles */
.wave-bg {
    position: fixed;
    width: 100%;
    height: 65vh;
    top: 0;
    left: 0;
    z-index: 0;
    background: linear-gradient(135deg, #64B5F6, #2196F3);
}

.wave-bg::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 170px;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120' preserveAspectRatio='none'%3E%3Cpath fill='%23ffffff' d='M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z' opacity='1'%3E%3C/path%3E%3C/svg%3E");
    background-size: 100% 100%;
    background-repeat: no-repeat;
}

@media (max-width: 768px) {
    .wave-bg {
        height: 50vh;
        background: linear-gradient(135deg, #64B5F6, #1E88E5);
    }
    
    .wave-bg::after {
        height: 110px;
    }
}

/* Floating Clouds Animation */
.floating-clouds {
    position: fixed;
    width: 100%;
    height: 100%;
    overflow: hidden;
    pointer-events: none;
    z-index: 1;
    top: 0;
    left: 0;
}
.app-title {
    font-family: 'Comic Neue', cursive;
    color: white;
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 0;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
    letter-spacing: 1px;
    position: relative;
    display: inline-block;
}

.app-title::after {
    content: '';
    position: absolute;
    bottom: -3px;
    left: 0;
    width: 100%;
    height: 2px;
    background: linear-gradient(to right, transparent, rgba(255,255,255,0.8), transparent);
}

.cloud {
    position: absolute;
    width: 150px;
    opacity: 0.3;
    animation: float-cloud 20s infinite linear;
}

.cloud1 { top: 15%; animation-delay: 0s; }
.cloud2 { top: 35%; animation-delay: 7s; }

@keyframes float-cloud {
    from { left: -150px; }
    to { left: 100%; }
}

/* Main Content */
.main-content {
    position: relative;
    z-index: 2;
    background: linear-gradient(135deg, #F8FBFF 0%, #F0F7FF 100%);
    background-image: 
        radial-gradient(circle at 10% 20%, rgba(100, 181, 246, 0.1) 0%, transparent 20%),
        radial-gradient(circle at 90% 60%, rgba(100, 181, 246, 0.1) 0%, transparent 20%),
        radial-gradient(circle at 50% 50%, rgba(255, 255, 255, 0.8) 0%, transparent 40%);
    border-radius: 20px 20px 0 0;
    padding: 25px 20px;
    min-height: calc(100vh - 100px);
}

/* Welcome Card */
.welcome-container {
    padding: 0 10px;
}
.welcome-card {
    background: linear-gradient(45deg, #90CAF9, #64B5F6);
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.welcome-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.welcome-text {
    color: white;
}
.greeting {
    font-family: 'Comic Neue', cursive;
    font-weight: 700;
    font-size: 1.4rem;
}
.welcome-subtitle {
    font-size: 0.9rem;
    opacity: 0.9;
}
.profile-image img {
    width: 60px;
    height: 60px;
    border: 3px solid white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

/* Habit Cards */
.habits-grid {
    margin-top: 2rem;
}

.habits-grid .row {
    margin: 0 -0.5rem;
}

.habits-grid .col {
    padding: 0.5rem;
}

.habit-card {
    width: 100%;
    height: 200px;
    margin: 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.habit-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 
        0 15px 30px rgba(0, 0, 0, 0.2),
        0 8px 8px rgba(0, 0, 0, 0.15),
        inset 0 -5px 12px rgba(0, 0, 0, 0.1);
}

.habit-icon {
    font-size: 5rem;
    margin-bottom: 0.75rem;
    position: relative;
    z-index: 2;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.habit-card:hover .habit-icon {
    transform: scale(1.2) rotate(5deg);
}

.habit-title {
    font-family: 'Comic Neue', cursive;
    font-size: 1.1rem;
    font-weight: 700;
    margin-top: 0.75rem;
    text-align: center;
    color: white;
    position: relative;
    z-index: 2;
    text-shadow: 1px 2px 3px rgba(0, 0, 0, 0.2);
}

/* Card Colors */
.habit-card[data-habit="berolahraga"] {
    background: linear-gradient(135deg, #4CAF50, #81C784);
}

.habit-card[data-habit="makan-sehat"] {
    background: linear-gradient(135deg, #FF9800, #FFB74D);
}

.habit-card[data-habit="membaca"] {
    background: linear-gradient(135deg, #9C27B0, #BA68C8);
}

.habit-card[data-habit="student-data"] {
    background: linear-gradient(135deg, #2196F3, #64B5F6);
}

.habit-card[data-habit="laporan-bulanan"] {
    background: linear-gradient(135deg, #F44336, #EF5350);
}

.habit-card[data-habit="laporan-semester"] {
    background: linear-gradient(135deg, #FF5722, #FF7043);
}

@media (max-width: 768px) {
    .habit-card {
        height: 160px;
    }
    
    .habit-icon {
        font-size: 3rem;
    }
    
    .habit-title {
        font-size: 0.9rem;
    }
}

/* Divider */
.divider-container {
    position: relative;
    text-align: center;
    padding: 20px 0;
}

.divider {
    display: flex;
    align-items: center;
    justify-content: center;
}

.divider::before,
.divider::after {
    content: '';
    flex: 1;
    border-bottom: 2px solid #E0E0E0;
}

.divider-text {
    font-family: 'Comic Neue', cursive;
    color: #64B5F6;
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0 15px;
    background: #fff;
    padding: 0 15px;
    border-radius: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

/* Bear Image */
.bear-image {
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    display: flex;
    justify-content: center;
    z-index: -1;
    pointer-events: none;
    opacity: 0.3;
}

.bear {
    width: 400px;
    height: auto;
    margin-bottom: 60px;
}

/* Wave Animation */
.wave-emoji {
    font-size: 2rem;
    margin-left: 8px;
    display: inline-block;
    animation: wave 2s infinite;
}

@keyframes wave {
    0% { transform: rotate(0deg); }
    10% { transform: rotate(14deg); }
    20% { transform: rotate(-8deg); }
    30% { transform: rotate(14deg); }
    40% { transform: rotate(-4deg); }
    50% { transform: rotate(10deg); }
    60% { transform: rotate(0deg); }
    100% { transform: rotate(0deg); }
}

/* Responsive */
@media (max-width: 768px) {
    .bear {
        width: 350px;
        margin-bottom: 80px;
    }
}
</style>

<script>
function confirmLogout(event) {
    event.preventDefault();
    Swal.fire({
        title: 'Keluar dari Dinoku?',
        text: 'Apakah kamu yakin ingin keluar?',
        imageUrl: '{{ asset('images/dino-question.png') }}',
        imageWidth: 200,
        imageHeight: 200,
        showCancelButton: true,
        confirmButtonText: 'Ya, Keluar',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#FF6B6B',
        cancelButtonColor: '#6c757d',
        background: '#fff url({{ asset('images/kids-bg.png') }})',
        customClass: {
            popup: 'swal-kids-theme',
            title: 'swal-kids-title',
            confirmButton: 'swal-kids-button',
            cancelButton: 'swal-kids-button'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('logout-form').submit();
        }
    });
}
</script>
@endsection