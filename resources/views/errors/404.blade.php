@extends('errors.layouts.error')

@section('title', '404 - Halaman Tidak Ditemukan')

@section('content')
<div class="error-page">
    <div class="error-content text-center">
        <img src="{{ asset('images/dino-error.png') }}" alt="404 Error" class="error-image">
        <h1 class="error-title">Ups! Halaman Tidak Ditemukan</h1>
        <p class="error-description">
            Maaf, halaman yang kamu cari tidak ada. 
            Mungkin halaman sudah dipindah atau dihapus.
        </p>
        <div class="error-actions">
            @php
                $previousUrl = url()->previous();
                $currentUrl = url()->current();
                
                // Jika previous URL sama dengan current URL, kembali ke home
                if ($previousUrl === $currentUrl) {
                    $previousUrl = url('/');
                }
            @endphp
            
            <a href="{{ $previousUrl }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            
            @auth
                @php
                    $role = Auth::user()->role->name;
                    $dashboardRoute = 'jurnal.' . $role . '.dashboard';
                @endphp
                
                @if(Route::has($dashboardRoute))
                    <a href="{{ route($dashboardRoute) }}" class="btn btn-primary">
                        <i class="fas fa-home"></i> Ke Dashboard
                    </a>
                @else
                    <a href="{{ url('/') }}" class="btn btn-primary">
                        <i class="fas fa-home"></i> Ke Beranda
                    </a>
                @endif
            @else
                <a href="{{ url('/') }}" class="btn btn-primary">
                    <i class="fas fa-home"></i> Ke Beranda
                </a>
            @endauth
        </div>
    </div>
</div>

<style>
.error-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
}

.error-content {
    max-width: 500px;
    margin: auto;
}

.error-image {
    width: 200px;
    margin-bottom: 2rem;
    animation: bounce 2s infinite;
}

.error-title {
    color: #FF6B6B;
    font-family: 'Comic Neue', cursive;
    font-size: 2rem;
    margin-bottom: 1rem;
}

.error-description {
    color: #666;
    font-size: 1.1rem;
    margin-bottom: 2rem;
}

.error-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.error-actions .btn {
    padding: 0.8rem 1.5rem;
    border-radius: 50px;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: transform 0.3s;
}

.error-actions .btn:hover {
    transform: scale(1.05);
}

.error-actions .btn-primary {
    background: #FF6B6B;
    border: none;
}

.error-actions .btn-secondary {
    background: #AEC6CF;
    border: none;
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

@media (max-width: 576px) {
    .error-title {
        font-size: 1.5rem;
    }
    
    .error-description {
        font-size: 1rem;
    }
    
    .error-actions {
        flex-direction: column;
    }
    
    .error-actions .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endsection
