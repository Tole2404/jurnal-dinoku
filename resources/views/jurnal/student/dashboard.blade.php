@extends('jurnal.layouts.app')

@section('content')
<div class="mobile-wave-bg"></div>
<div class="desktop-wave-bg"></div>

<div class="floating-clouds">
    <img src="{{ asset('images/cloud3.png') }}" class="cloud cloud1" alt="cloud">
    <img src="{{ asset('images/cloud2.png') }}" class="cloud cloud2" alt="cloud">
    <!-- <img src="{{ asset('images/cloud3.png') }}" class="cloud cloud3" alt="cloud"> -->
</div>

<div style="background-color: #64B5F6; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); position: relative; z-index: 10000;" class="header-animate">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center" style="padding: 15px; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);">
            <h2 class="app-title" style="color: white; margin: 0;">
                Dinoku
            </h2>
            
            <div class="dropdown">
                <div class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                    <img src="{{ asset('images/logo1.png') }}" 
                        alt="App Logo" 
                        class="rounded-circle"
                        style="width: 45px; height: 45px; object-fit: contain; background-color: white; padding: 5px;">
                </div>
                <ul class="dropdown-menu dropdown-menu-end" style="position: absolute !important; z-index: 10000;">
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

            <style>
                .dropdown-menu {
                    background: rgba(255, 255, 255, 0.95);
                    backdrop-filter: blur(10px);
                    -webkit-backdrop-filter: blur(10px);
                    border: none;
                    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                    border-radius: 10px;
                    z-index: 10000;
                }
                .dropdown-item {
                    padding: 8px 20px;
                    font-size: 0.9rem;
                    transition: all 0.2s ease;
                }
                .dropdown-item:hover {
                    background: rgba(248, 249, 250, 0.8);
                }
                .dropdown-item i {
                    width: 20px;
                    text-align: center;
                }
                .dropdown-divider {
                    margin: 0.5rem 0;
                    border-top: 1px solid rgba(0,0,0,0.1);
                }
                .text-danger:hover {
                    background: rgba(255, 245, 245, 0.8) !important;
                }
                
                @media (max-width: 991px) {
                    .app-title {
                        color: var(--text-color);
                    }
                }
            </style>
        </div>
    </div>
</div>

<div class="container-fluid main-content" style="position: relative; z-index: 1;">
    <div class="d-flex flex-column">
        <div class="desktop-top-section">
            <div class="welcome-container">
                <div class="welcome-card">
                    <div class="welcome-content">
                        <div class="welcome-text">
                            <h4 class="greeting mb-0">Hai, {{ Auth::user()->name }}!<span class="wave-emoji">👋</span></h4>
                            <p class="welcome-subtitle mb-0">Selamat datang kembali</p>
                        </div>
                        <div class="profile-image">
                            @php
                                $profile = Auth::user()->studentProfile;
                                $avatar = $profile && $profile->avatar ? asset('storage/' . $profile->avatar) : asset('images/default-kid.png');
                            @endphp
                            <img src="{{ $avatar }}" alt="Profile Picture" class="rounded-circle">
                        </div>
                    </div>
                </div>
            </div>

            <div class="daily-status-section">
                <div class="status-container" id="statusContainer">
                    <div class="status-header p-3 d-flex justify-content-between align-items-center" onclick="toggleStatus()">
                        <div class="d-flex align-items-center">
                            <div class="status-icon-wrapper me-2">
                                <i class="fas fa-star star-icon"></i>
                            </div>
                            <div>
                                <h6 class="status-title mb-0">Pencapaianku Hari Ini!</h6>
                                <small class="text-white-50">{{ now()->format('d/m/Y') }}</small>
                            </div>
                        </div>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="status-content p-3" style="display: block;">
                        @php
                            $habitController = app(\App\Http\Controllers\Jurnal\Student\HabitController::class);
                            try {
                                $uncompletedHabits = $habitController->getUncompletedHabits() ?? [];
                                $completedHabits = $habitController->getCompletedHabits() ?? [];
                            } catch (\Exception $e) {
                                $uncompletedHabits = [];
                                $completedHabits = [];
                                \Log::error('Error getting habits: ' . $e->getMessage());
                            }
                            $habitIcons = [
                                'Bangun Pagi' => 'sun',
                                'Beribadah' => 'pray',
                                'Berolahraga' => 'running',
                                'Makan Sehat' => 'utensils',
                                'Tidur Cepat' => 'moon',
                                'Bermasyarakat' => 'users'
                            ];
                        @endphp

                        <div class="habits-list">
                            @if(count($completedHabits) > 0)
                                <div class="habits-section completed mb-3">
                                    <div class="section-title mb-2">
                                        <div class="section-icon-wrapper">
                                            <i class="fas fa-check-circle text-success"></i>
                                        </div>
                                        <div class="section-text">
                                            <h6 class="mb-0">Habits yang Sudah Kukerjakan</h6>
                                            <small class="text-muted">Kamu sudah menyelesaikan {{ count($completedHabits) }} habits hari ini!</small>
                                        </div>
                                    </div>
                                    <div class="habits-container">
                                        @foreach($completedHabits as $habit)
                                            <div class="habit-item completed-item d-flex align-items-center p-2 mb-2">
                                                <div class="habit-icon-wrapper me-3">
                                                    <i class="fas fa-{{ $habitIcons[$habit] ?? 'check-circle' }}"></i>
                                                </div>
                                                <div class="habit-info">
                                                    <span class="habit-name">{{ $habit }}</span>
                                                    <div class="habit-time">
                                                        <small class="text-success"><i class="fas fa-clock me-1"></i>Selesai hari ini</small>
                                                    </div>
                                                </div>
                                                <div class="habit-badge ms-auto">
                                                    <span class="badge bg-success"><i class="fas fa-medal me-1"></i>+1 Point</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if(count($uncompletedHabits) > 0)
                                <div class="habits-section uncompleted">
                                    <div class="section-title mb-2">
                                        <div class="section-icon-wrapper">
                                            <i class="fas fa-hourglass-half text-warning"></i>
                                        </div>
                                        <div class="section-text">
                                            <h6 class="mb-0">Habits yang Masih Harus Dikerjakan</h6>
                                            <small class="text-muted">Yuk selesaikan {{ count($uncompletedHabits) }} habits lagi!</small>
                                        </div>
                                    </div>
                                    <div class="habits-container">
                                        @foreach($uncompletedHabits as $habit)
                                            <div class="habit-item uncompleted-item d-flex align-items-center p-2 mb-2">
                                                <div class="habit-icon-wrapper me-3">
                                                    <i class="fas fa-{{ $habitIcons[$habit] ?? 'check-circle' }}"></i>
                                                </div>
                                                <div class="habit-info">
                                                    <span class="habit-name">{{ $habit }}</span>
                                                    <div class="habit-time">
                                                        <small class="text-warning"><i class="fas fa-hourglass-start me-1"></i>Belum dikerjakan</small>
                                                    </div>
                                                </div>
                                                <div class="habit-progress ms-auto">
                                                    <span class="badge bg-warning"><i class="fas fa-clock me-1"></i>Pending</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if(count($uncompletedHabits) === 0)
                                <div class="completed-status text-center py-4">
                                    <div class="celebration-icon mb-3">
                                        <i class="fas fa-trophy"></i>
                                    </div>
                                    <div class="celebration-content">
                                        <h5 class="celebration-text mb-2">Horee! Kamu Hebat! 🎉</h5>
                                        <p class="text-success mb-2">Semua tugas hari ini sudah selesai</p>
                                        <div class="achievement-badge">
                                            <span class="badge bg-success"><i class="fas fa-star me-1"></i>Perfect Day!</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container px-4">
            <div class="habits-grid">
                <div class="row row-cols-2 g-3">
                    <!-- Bangun Pagi -->
                    <div class="col d-flex justify-content-center">
                        <a href="{{ route('jurnal.student.habits.bangun-pagi') }}" class="text-decoration-none w-100">
                            <div class="habit-card" data-habit="bangun-pagi">
                                <div class="habit-icon">
                                    🌞
                                </div>
                                <h4 class="habit-title">Bangun Pagi</h4>
                            </div>
                        </a>
                    </div>

                    <!-- Beribadah -->
                    @if(Auth::user()->agama === 'Islam')
                    <div class="col d-flex justify-content-center">
                        <a href="{{ route('jurnal.student.habits.beribadah') }}" class="text-decoration-none w-100">
                            <div class="habit-card" data-habit="beribadah">
                                <div class="habit-icon">
                                    🕌
                                </div>
                                <h4 class="habit-title">Beribadah</h4>
                            </div>
                        </a>
                    </div>
                    @endif

                    <div class="col d-flex justify-content-center">
                        <a href="{{ route('jurnal.student.habits.berolahraga') }}" class="text-decoration-none w-100">
                            <div class="habit-card" data-habit="berolahraga">
                                <div class="habit-icon">
                                    ⚽
                                </div>
                                <h4 class="habit-title">Berolahraga</h4>
                            </div>
                        </a>
                    </div>

                    <!-- Makan Sehat -->
                    <div class="col d-flex justify-content-center">
                        <a href="{{ route('jurnal.student.habits.makan-sehat') }}" class="text-decoration-none w-100">
                            <div class="habit-card" data-habit="makan-sehat">
                                <div class="habit-icon">
                                    🥗
                                </div>
                                <h4 class="habit-title">Makan Sehat</h4>
                            </div>
                        </a>
                    </div>

                    <!-- Bermasyarakat -->
                    <div class="col d-flex justify-content-center">
                        <a href="{{ route('jurnal.student.habits.bermasyarakat') }}" class="text-decoration-none w-100">
                            <div class="habit-card" data-habit="bermasyarakat">
                                <div class="habit-icon">
                                    👥
                                </div>
                                <h4 class="habit-title">Bermasyarakat</h4>
                            </div>
                        </a>
                    </div>

                    <!-- Tidur Cepat -->
                    <div class="col d-flex justify-content-center">
                        <a href="{{ route('jurnal.student.habits.tidur-cepat') }}" class="text-decoration-none w-100">
                            <div class="habit-card" data-habit="tidur-cepat">
                                <div class="habit-icon">
                                    🌙
                                </div>
                                <h4 class="habit-title">Tidur Cepat</h4>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bear-image">
    <img src="{{ asset('images/beruang.png') }}" alt="Bear" class="bear">
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusContainer = document.getElementById('statusContainer');
    const statusHeader = statusContainer.querySelector('.status-header');
    const statusContent = statusContainer.querySelector('.status-content');
    const toggleIcon = statusContainer.querySelector('.toggle-icon');
    
    // Set initial state
    let isExpanded = true;
    statusContent.style.display = 'block';
    statusHeader.setAttribute('aria-expanded', 'true');
    
    function toggleStatus() {
        isExpanded = !isExpanded;
        
        // Update ARIA attributes
        statusHeader.setAttribute('aria-expanded', isExpanded);
        
        // Animate the toggle icon
        toggleIcon.style.transform = isExpanded ? 'rotate(0deg)' : 'rotate(180deg)';
        
        // Toggle the content with animation
        if (isExpanded) {
            statusContent.style.display = 'block';
            setTimeout(() => {
                statusContent.style.opacity = '1';
                statusContent.style.maxHeight = statusContent.scrollHeight + 'px';
            }, 10);
        } else {
            statusContent.style.opacity = '0';
            statusContent.style.maxHeight = '0';
            setTimeout(() => {
                statusContent.style.display = 'none';
            }, 300);
        }
    }
    
    // Add click event listener
    statusHeader.addEventListener('click', toggleStatus);
});
</script>
@endpush

@push('styles')
<style>
.status-header {
    cursor: pointer;
    user-select: none;
}

.status-content {
    opacity: 1;
    max-height: 1000px;
    overflow: hidden;
    transition: all 0.3s ease-in-out;
}

.toggle-icon {
    transition: transform 0.3s ease;
}

/* Mobile specific styles */
@media (max-width: 991px) {
    .status-header {
        background: linear-gradient(135deg, #64B5F6, #42A5F5);
        border-radius: 15px 15px 0 0;
        padding: 15px;
    }

    .status-content {
        background: #fff;
        border-radius: 0 0 15px 15px;
        padding: 15px;
    }

    .status-container {
        margin: 10px;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
}
</style>
@endpush

<style>
    .swal-kids-theme {
        font-family: inherit;
        border-radius: 20px;
        padding: 30px;
    }
    .swal-kids-title {
        color: #FF6B6B;
        font-size: 2rem;
    }
    .swal-kids-button {
        font-family: inherit;
        font-size: 1.2rem;
        padding: 12px 30px;
        border-radius: 50px;
    }
</style>

<style>
/* Mobile Wave Background */
.mobile-wave-bg {
    display: none;
}

@media (max-width: 768px) {
    .mobile-wave-bg {
        display: block;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 45vh;
        background: #64B5F6;
        clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
        z-index: 1;
    }

    .main-content {
        background: transparent !important;
    }

    .welcome-message {
        background: rgba(255, 255, 255, 0.95);
        margin: 0 1rem 20px;
    }

    .habit-card {
        background: rgba(255, 255, 255, 0.95);
    }

    .container-fluid {
        position: relative;
        z-index: 2;
    }

    body {
        background: #f5f5f5;
    }

    .floating-clouds {
        height: 45vh;
    }

    .cloud {
        opacity: 0.2;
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

.cloud {
    position: absolute;
    width: 150px;
    opacity: 0.3;
    animation: float-cloud 20s infinite linear;
}

.cloud1 { top: 15%; animation-delay: 0s; }
.cloud2 { top: 35%; animation-delay: 7s; }
.cloud3 { top: 60%; animation-delay: 13s; }

@keyframes float-cloud {
    from { left: -150px; }
    to { left: 100%; }
}

/* Header Animation */
.header-animate {
    animation: slide-down 0.5s ease-out;
}

@keyframes slide-down {
    from { transform: translateY(-100%); }
    to { transform: translateY(0); }
}

/* Welcome Message Animation */
.bounce-in {
    animation: bounce-in 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

@keyframes bounce-in {
    0% { transform: scale(0); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

/* Profile Picture Animation */
.pulse {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* Main Content and Cards */
.main-content {
    position: relative;
    z-index: 1;
    background: linear-gradient(135deg, #F8FBFF 0%, #F0F7FF 100%);
    background-image: 
        radial-gradient(circle at 10% 20%, rgba(100, 181, 246, 0.1) 0%, transparent 20%),
        radial-gradient(circle at 90% 60%, rgba(100, 181, 246, 0.1) 0%, transparent 20%),
        radial-gradient(circle at 50% 50%, rgba(255, 255, 255, 0.8) 0%, transparent 40%);
    border-radius: 20px 20px 0 0;
    padding: 25px 20px;
    min-height: calc(100vh - 100px);
}

/* Habit Cards Animation */
@keyframes sunshine {
    0% { transform: scale(1) rotate(0deg); }
    50% { transform: scale(1.2) rotate(15deg); }
    100% { transform: scale(1) rotate(0deg); }
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

@keyframes wiggle {
    0% { transform: rotate(0deg); }
    25% { transform: rotate(-10deg); }
    75% { transform: rotate(10deg); }
    100% { transform: rotate(0deg); }
}

@keyframes wave {
    0% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
    100% { transform: translateX(0); }
}

@keyframes float {
    0% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
    100% { transform: translateY(0); }
}

.habit-card {
    animation: pop-in 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

@keyframes pop-in {
    0% { 
        opacity: 0;
        transform: scale(0.5) translateY(20px);
    }
    100% { 
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.habit-card .habit-icon {
    animation-duration: 2s;
    animation-iteration-count: infinite;
    animation-timing-function: ease-in-out;
}

.habit-card[data-habit="bangun-pagi"] .habit-icon {
    animation-name: sunshine;
}

.habit-card[data-habit="berolahraga"] .habit-icon {
    animation-name: bounce;
}

.habit-card[data-habit="makan-sehat"] .habit-icon {
    animation-name: wiggle;
}

.habit-card[data-habit="bermasyarakat"] .habit-icon {
    animation-name: wave;
}

.habit-card[data-habit="tidur-cepat"] .habit-icon {
    animation-name: float;
}

.habit-card[data-habit="beribadah"] .habit-icon {
    animation-name: float;
}

.habit-icon {
    font-size: 5rem; /* Mengubah dari 4rem menjadi 5rem */
    margin-bottom: 0.75rem;
    position: relative;
    z-index: 2;
    transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.habit-card:hover .habit-icon {
    transform: scale(1.2) rotate(5deg);
}

.habit-title, .greeting, .user-name, .app-title {
    font-family: 'Comic Neue', cursive;
    font-weight: 700;
}

.habit-card[data-habit="bangun-pagi"] {
    background: linear-gradient(135deg, #FFA726 0%, #FFB74D 100%);
}
.habit-card[data-habit="bangun-pagi"] .habit-icon {
    content: '🌞';
    font-style: normal;
    color: #FFF9C4;
    animation: sunshine 2s infinite;
}

.habit-card[data-habit="beribadah"] {
    background: linear-gradient(135deg, #4CAF50 0%, #81C784 100%);
}
.habit-card[data-habit="beribadah"] .habit-icon {
    content: '🕌';
    font-style: normal;
    color: #E8F5E9;
}

.habit-card[data-habit="berolahraga"] {
    background: linear-gradient(135deg, #4CAF50 0%, #81C784 100%);
}
.habit-card[data-habit="berolahraga"] .habit-icon {
    content: '⚽';
    font-style: normal;
    color: #E8F5E9;
    animation: bounce 2s infinite;
}

.habit-card[data-habit="makan-sehat"] {
    background: linear-gradient(135deg, #FF9800 0%, #FFB74D 100%);
}
.habit-card[data-habit="makan-sehat"] .habit-icon {
    content: '🥗';
    font-style: normal;
    color: #FFF3E0;
    animation: wiggle 2s infinite;
}

.habit-card[data-habit="bermasyarakat"] {
    background: linear-gradient(135deg, #2196F3 0%, #64B5F6 100%);
}
.habit-card[data-habit="bermasyarakat"] .habit-icon {
    content: '👥';
    font-style: normal;
    color: #E3F2FD;
    animation: wave 2s infinite;
}

.habit-card[data-habit="tidur-cepat"] {
    background: linear-gradient(135deg, #673AB7 0%, #9575CD 100%);
}
.habit-card[data-habit="tidur-cepat"] .habit-icon {
    content: '🌙';
    font-style: normal;
    color: #EDE7F6;
    animation: float 2s infinite;
}

.habit-title {
    font-family: 'Comic Neue', cursive;
    font-size: 2.5rem;
    font-weight: 700;
    text-align: center;
    color: white;
    position: relative;
    z-index: 2;
    text-shadow: 1px 2px 3px rgba(0, 0, 0, 0.2);
    letter-spacing: 0.5px;
}

@media (max-width: 768px) {
    .habit-icon {
        font-size: 5rem;
    }
    
    .habit-title {
        font-size: 1.1rem;
    }
    
    .greeting {
        font-size: 1.2rem;
    }
    
    .user-name {
        font-size: 1.6rem;
    }
}

/* Welcome Message */
.welcome-container {
    padding: 0 10px;
    position: relative;
    z-index: 1;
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
.wave-emoji {
    font-size: 2rem;
    margin-right: 8px;
    animation: wave 2s infinite;
    display: inline-block;
}
.greeting {
    font-weight: 600;
    font-size: 1.4rem;
}
.welcome-subtitle {
    font-size: 0.9rem;
    opacity: 0.9;
    margin-top: 4px;
}
.profile-image img {
    width: 60px;
    height: 60px;
    border: 3px solid white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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

@media (max-width: 768px) {
    .app-title {
        font-size: 1.5rem;
    }
}

.kids-title {
    font-family: 'Poppins', sans-serif;
    color: #64B5F6;
    text-align: center;
    font-size: 2.25rem;
    font-weight: 600;
    margin-bottom: 2rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
}

@media (max-width: 768px) {
    .container-fluid {
        padding: 0 !important;
    }

    .row {
        margin: 0 !important;
    }

    .kids-title {
        font-size: 1.75rem;
        margin-bottom: 1.5rem;
    }

    .habit-card {
        height: 130px;
        width: 130px;
        margin-bottom: 1rem;
    }

    .habit-icon {
        font-size: 2.5rem;
    }

    .welcome-header {
        width: 100%;
        text-align: left !important;
        padding-left: 15px;
    }

    .habit-title {
        font-size: 0.9rem;
        margin-top: 0.5rem;
    }

    .welcome-message {
        margin-left: 0.5rem;
        margin-bottom: 1rem;
    }

    .greeting {
        font-size: 1.1rem;
    }

    .user-name {
        font-size: 1.3rem;
    }
}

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

@media (max-width: 768px) {
    .bear {
        width: 350px;
        margin-bottom: 80px;
    }
    
    .bear-image {
        z-index: -1;
    }
}

.habit-reminder {
    transition: transform 0.2s;
    border: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.habit-reminder:hover {
    transform: translateY(-5px);
}

.habit-icon {
    color: #64B5F6;
}

.habit-info h6 {
    color: #333;
    font-weight: 600;
}

.habit-info p {
    font-size: 0.9rem;
}

/* Responsive styling untuk daily status section */
.daily-status-section {
    margin: 1rem;
    animation: fadeIn 0.5s ease-in;
}

@media (max-width: 768px) {
    .daily-status-section {
        margin: 0.5rem;
    }
    .habit-reminder .card-body {
        padding: 0.75rem;
    }
    .habit-icon i {
        font-size: 1.5rem;
    }
    .habit-info h6 {
        font-size: 0.9rem;
    }
    .habit-info p {
        font-size: 0.8rem;
    }
}

/* Animation untuk card habits */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.habit-reminder {
    transition: all 0.3s ease;
    border-radius: 15px;
    background: #fff;
    overflow: hidden;
}

.habit-reminder:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 15px rgba(100, 181, 246, 0.2);
}

.habit-icon {
    color: #64B5F6;
    background: rgba(100, 181, 246, 0.1);
    padding: 10px;
    border-radius: 50%;
}

/* Styling untuk pesan selamat */
.alert-success {
    background: linear-gradient(135deg, #4CAF50, #45a049);
    color: white;
    border: none;
    border-radius: 15px;
    padding: 1.25rem;
    box-shadow: 0 4px 15px rgba(76, 175, 80, 0.2);
}

.alert-success i {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

/* Grid system penyesuaian */
.uncompleted-habits .row {
    margin: -0.5rem;
}

.uncompleted-habits .col-md-6,
.uncompleted-habits .col-lg-4 {
    padding: 0.5rem;
}

.daily-status-section .card {
    border: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}
.habits-list {
    margin: 0;
    padding: 0;
}
.habit-item {
    border-bottom: 1px solid rgba(0,0,0,0.05);
}
.habit-item:last-child {
    border-bottom: none;
}
.habit-item i {
    font-size: 0.9rem;
}
@media (max-width: 768px) {
    .daily-status-section .card-body {
        padding: 0.75rem;
    }
}

.daily-status-section {
    position: relative;
}
.status-container {
    background: #f8f9fa;
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    overflow: hidden;
}
.status-header {
    background: #90CAF9; /* Biru muda */
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
}
.status-header:hover {
    background: #81C4F7; /* Sedikit lebih gelap saat hover */
}
.status-header small {
    color: rgba(255, 255, 255, 0.9) !important;
}
.status-title {
    font-weight: 600;
    margin: 0;
}
.toggle-icon {
    transition: transform 0.3s ease;
}
.toggle-icon.active {
    transform: rotate(180deg);
}
.status-content {
    border-top: 1px solid rgba(144, 202, 249, 0.2);
    background: #EBF5FE; /* Background konten juga dibuat lebih soft */
}
.habits-list {
    margin: 0;
    padding: 0;
}
.habit-item {
    border-bottom: 1px solid rgba(144, 202, 249, 0.2);
    color: #495057;
}
.habit-item:last-child {
    border-bottom: none;
}
.habit-item i {
    font-size: 0.9rem;
}
@media (max-width: 768px) {
    .status-container {
        margin: 0 0.5rem;
    }
}

.daily-status-section {
    position: relative;
}
.status-container {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    overflow: hidden;
}
.status-header {
    background: linear-gradient(45deg, #90CAF9, #64B5F6);
    color: white;
    cursor: pointer;
    transition: all 0.3s ease;
}
.status-header:hover {
    background: linear-gradient(45deg, #64B5F6, #42A5F5);
}
.status-icon-wrapper {
    width: 40px;
    height: 40px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.section-icon-wrapper {
    width: 40px;
    height: 40px;
    background: rgba(255,255,255,0.9);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.section-title {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 10px;
    border-radius: 12px;
    background: rgba(255,255,255,0.9);
}

.section-text {
    flex: 1;
}

.habits-container {
    padding: 10px;
}

.habit-item {
    background: rgba(255,255,255,0.95);
    border-radius: 12px;
    padding: 12px 15px !important;
    margin-bottom: 10px !important;
    transition: all 0.3s ease;
    border: none !important;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.habit-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.completed-item {
    border-left: 4px solid #4CAF50 !important;
}

.uncompleted-item {
    border-left: 4px solid #FFA726 !important;
}

.habit-info {
    flex: 1;
}

.habit-name {
    display: block;
    font-weight: 600;
    color: #333;
    margin-bottom: 2px;
}

.habit-time {
    font-size: 0.8rem;
}

.habit-badge .badge, 
.habit-progress .badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: 500;
}

.celebration-content {
    background: rgba(255,255,255,0.95);
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.achievement-badge .badge {
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .section-title {
        padding: 8px;
    }
    
    .section-icon-wrapper {
        width: 35px;
        height: 35px;
    }
    
    .habit-item {
        padding: 10px 12px !important;
    }
    
    .habit-name {
        font-size: 0.9rem;
    }
}

/* Habits Grid Styles */
.habits-grid {
    max-width: 480px;
    margin: 0 auto;
}

.habit-card {
    background: white;
    border-radius: 15px;
    padding: 15px;
    text-align: center;
    height: 120px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    margin: 0 auto;
    width: 100%;
}

.habit-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

.habit-icon {
    font-size: 2rem;
    margin-bottom: 8px;
}


@media (min-width: 768px) {
    .habits-grid {
        max-width: 600px;
    }

    .habit-card {
        height: 140px;
        padding: 20px;
    }

    .habit-icon {
        font-size: 2.5rem;
        margin-bottom: 10px;
    }

    .habit-title {
        font-size: 1rem;
    }
}

@media (min-width: 992px) {
    .container-fluid {
        max-width: 100%;
        padding: 0;
        margin: 0;
    }

    .main-content {
        padding: 0;
        margin: 0;
        width: 100%;
    }

    .desktop-top-section {
        display: flex;
        gap: 20px;
        margin: 0;
        padding: 0;
        width: 100%;
    }

    .welcome-container {
        flex: 0 0 25%;
        padding: 0;
        margin: 0 0 0 20px;
    }

    .daily-status-section {
        flex: 0 0 73%;
        padding: 0;
        margin: 0 20px 0 0;
    }

    .welcome-card {
        min-height: 140px;
        margin: 0;
        width: 100%;
    }

    .status-container {
        margin: 0;
        max-height: 400px;
        overflow-y: auto;
        width: 100%;
    }

    .status-content {
        padding: 15px 20px;
        width: 100%;
    }

    .habits-section {
        width: 100%;
        margin-bottom: 15px;
    }

    .habit-item {
        width: 100%;
        margin-bottom: 8px !important;
    }

    /* Memastikan konten dalam daily mengisi penuh */
    .section-title, 
    .habits-container,
    .habit-item,
    .celebration-content {
        width: 100%;
    }
}

@media (min-width: 992px) {
    .container-fluid {
        max-width: 100%;
        padding: 0;
        margin: 0;
    }

    .main-content {
        padding: 0;
        margin: 0;
        width: 100%;
    }

    .desktop-top-section {
        display: flex;
        gap: 20px;
        margin: 0;
        padding: 0 20px;
        width: 100%;
    }

    .welcome-container {
        flex: 0 0 30%;
        padding: 0;
        margin: 0;
    }

    .daily-status-section {
        flex: 0 0 70%;
        padding: 0;
        margin: 0;
    }

    .welcome-card {
        min-height: 140px;
        margin: 0;
    }

    .status-container {
        margin: 0;
        max-height: 400px;
        overflow-y: auto;
    }

    /* Grid Habits */
    .container.px-4 {
        max-width: 100%;
        padding: 0 20px !important;
        margin: 0;
    }

    .habits-grid {
        max-width: 100%;
        margin: 0;
        padding: 20px 0;
    }

    .row.row-cols-2.g-3 {
        margin: 0;
        padding: 0;
    }

    .col {
        padding: 10px;
    }

    /* Menghilangkan margin/padding yang tidak perlu */
    .habits-section {
        margin-bottom: 15px;
    }

    .section-title {
        margin-bottom: 10px;
    }

    .habit-item {
        margin-bottom: 8px !important;
    }

    .status-header {
        padding: 15px 20px;
    }

    .status-content {
        padding: 15px 20px;
    }

    .welcome-content {
        padding: 20px;
    }
}

/* Desktop Wave Background */
.desktop-wave-bg {
    display: none;
}

@media (min-width: 992px) {
    .desktop-wave-bg {
        display: block;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 300px;
        background: #64B5F6;
        z-index: 0;
    }

    .desktop-wave-bg::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 150px;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23ffffff' fill-opacity='1' d='M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E");
        background-size: cover;
        background-repeat: no-repeat;
        transform: translateY(1px);
    }

    .main-content {
        position: relative;
        z-index: 1;
        background: transparent;
    }

    .desktop-top-section {
        margin-top: 20px !important;
    }

    .welcome-card {
        background: linear-gradient(45deg, #90CAF9, #64B5F6);
        box-shadow: 0 4px 15px rgba(100, 181, 246, 0.3);
    }

    .status-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
    }

    .container-fluid {
        position: relative;
        z-index: 2;
    }

    .floating-clouds {
        height: 300px;
    }

    .cloud {
        opacity: 0.2;
    }
}
</style>
@endsection
