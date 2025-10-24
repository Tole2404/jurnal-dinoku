@extends('jurnal.layouts.app')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@section('content')
@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Berhasil!',
                text: 'Profil kamu berhasil diperbarui',
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#AED9E0'
            });
        });
    </script>
@endif

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="profile-card">
                <div class="card-header-kids">
                    <h2 class="kids-title">Ayo Berkenalan!</h2>
                </div>
                <div class="card-body-kids">
                    <form action="{{ route('jurnal.student.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-5">
                                <div class="photo-frame">
                                    @if($user->studentProfile && $user->studentProfile->avatar)
                                        <img src="{{ asset('storage/' . $user->studentProfile->avatar) }}" class="profile-pic" alt="Fotoku" id="preview-image">
                                    @else
                                        <img src="{{ asset('images/default-kid.png') }}" alt="Default Profile" class="profile-pic" id="preview-image">
                                    @endif
                                    <div class="upload-btn">
                                        <label for="avatar" class="btn btn-light btn-sm mt-2">
                                            <i class="fas fa-camera"></i> Ganti Foto
                                        </label>
                                        <input type="file" name="avatar" id="avatar" class="d-none" accept="image/*">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="profile-info">
                                    <div class="info-group">
                                        <label class="kids-label"> Nama saya</label>
                                        <input type="text" class="kids-input" name="name" value="{{ $user->name }}">
                                    </div>
                                    <div class="info-group">
                                        <label class="kids-label"> Ulang Tahun Saya</label>
                                        <input type="date" class="kids-input" name="birth_date" value="{{ optional($user->studentProfile)->birth_date?->format('Y-m-d') }}">
                                    </div>
                                    <div class="info-group">
                                        <label class="kids-label"> Saya Tinggal di</label>
                                        <input type="text" class="kids-input" name="address" value="{{ $user->studentProfile->address ?? '' }}">
                                    </div>
                                    <div class="info-group">
                                        <label class="kids-label"> Hobi Saya</label>
                                        <input type="text" class="kids-input" name="hobby" value="{{ $user->studentProfile->hobby ?? '' }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="fun-section">
                                    <div class="info-group">
                                        <label class="kids-label"> Cita-Cita Saya</label>
                                        <input type="text" class="kids-input" name="dream" value="{{ $user->studentProfile->dream ?? '' }}">
                                    </div>
                                    <div class="info-group">
                                        <label class="kids-label"> Olahraga Kesukaan</label>
                                        <input type="text" class="kids-input" name="favorite_sport" value="{{ $user->studentProfile->favorite_sport ?? '' }}">
                                    </div>
                                    <div class="info-group">
                                        <label class="kids-label"> Makanan Kesukaan</label>
                                        <input type="text" class="kids-input" name="favorite_food" value="{{ $user->studentProfile->favorite_food ?? '' }}">
                                    </div>
                                    <div class="info-group">
                                        <label class="kids-label"> Buah Kesukaan</label>
                                        <input type="text" class="kids-input" name="favorite_fruit" value="{{ $user->studentProfile->favorite_fruit ?? '' }}">
                                    </div>
                                    <div class="info-group">
                                        <label class="kids-label"> Pelajaran Kesukaan</label>
                                        <input type="text" class="kids-input" name="favorite_subject" value="{{ $user->studentProfile->favorite_subject ?? '' }}">
                                    </div>
                                    <div class="info-group">
                                        <label class="kids-label"> Warna Kesukaan Saya</label>
                                        <div class="favorite-colors">
                                            <div class="color-choice">
                                                <input type="checkbox" name="favorite_colors[]" id="color1" value="1" {{ in_array(1, $user->studentProfile->favorite_colors ?? []) ? 'checked' : '' }}>
                                                <label for="color1" class="heart-checkbox red-heart">❤️</label>
                                                <span class="color-label">Merah</span>
                                            </div>
                                            <div class="color-choice">
                                                <input type="checkbox" name="favorite_colors[]" id="color2" value="2" {{ in_array(2, $user->studentProfile->favorite_colors ?? []) ? 'checked' : '' }}>
                                                <label for="color2" class="heart-checkbox blue-heart">❤️</label>
                                                <span class="color-label">Biru</span>
                                            </div>
                                            <div class="color-choice">
                                                <input type="checkbox" name="favorite_colors[]" id="color3" value="3" {{ in_array(3, $user->studentProfile->favorite_colors ?? []) ? 'checked' : '' }}>
                                                <label for="color3" class="heart-checkbox green-heart">❤️</label>
                                                <span class="color-label">Hijau</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="unique-card">
                                    <div class="unique-header">
                                        <h5 class="mb-0"> Keunikan Saya Adalah</h5>
                                    </div>
                                    <div class="unique-body">
                                        <textarea class="kids-textarea" name="uniqueness" rows="4">{{ $user->studentProfile->uniqueness ?? '' }}</textarea>
                                    </div>
                                </div>
                                
                                <div class="sleep-schedule">
                                    <div class="row">
                                        <div class="col-6">
                                            <label class="kids-label"> Jam Tidur</label>
                                            <input type="time" class="kids-input" name="sleep_time" value="{{ optional($user->studentProfile)->sleep_time }}">
                                        </div>
                                        <div class="col-6">
                                            <label class="kids-label"> Jam Bangun</label>
                                            <input type="time" class="kids-input" name="wake_time" value="{{ optional($user->studentProfile)->wake_time }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="prayer-times">
                                    <h5 class="prayer-title"> Jam Beribadah:</h5>
                                    <div class="info-group">
                                        <label class="kids-label">Subuh:</label>
                                        <input type="time" class="kids-input" name="prayer_time_fajr" value="{{ optional($user->studentProfile)->prayer_time_fajr }}">
                                    </div>
                                    <div class="info-group">
                                        <label class="kids-label">Dzuhur:</label>
                                        <input type="time" class="kids-input" name="prayer_time_dhuhr" value="{{ optional($user->studentProfile)->prayer_time_dhuhr }}">
                                    </div>
                                    <div class="info-group">
                                        <label class="kids-label">Ashar:</label>
                                        <input type="time" class="kids-input" name="prayer_time_asr" value="{{ optional($user->studentProfile)->prayer_time_asr }}">
                                    </div>
                                    <div class="info-group">
                                        <label class="kids-label">Magrib:</label>
                                        <input type="time" class="kids-input" name="prayer_time_maghrib" value="{{ optional($user->studentProfile)->prayer_time_maghrib }}">
                                    </div>
                                    <div class="info-group">
                                        <label class="kids-label">Isya:</label>
                                        <input type="time" class="kids-input" name="prayer_time_isha" value="{{ optional($user->studentProfile)->prayer_time_isha }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="save-button">
                                <i class="fas fa-save"></i> Simpan Profil Saya
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <form id="logoutForm" action="{{ route('auth.logout') }}" method="POST">
                            @csrf
                            <button type="button" class="logout-button" onclick="confirmLogout()">
                                <i class="fas fa-door-open"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
body {
    background-color: #E6F3FF;
    font-family: inherit;
}

.profile-card {
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    margin: 20px 0;
    overflow: hidden;
}

.card-header-kids {
    background: linear-gradient(135deg, #AED9E0, #B8E2E8);
    padding: 20px;
    text-align: center;
    position: relative;
}

.kids-title {
    color: #5B8E9D;
    font-size: 2.5rem;
    font-weight: bold;
    text-shadow: 2px 2px 4px rgba(255,255,255,0.5);
    margin: 0;
}

.card-body-kids {
    padding: 30px;
    background-color: #fff;
}

.photo-frame {
    background: #fff;
    border: 8px solid #AED9E0;
    border-radius: 15px;
    padding: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    text-align: center;
}

.profile-pic {
    width: 100%;
    height: 300px;
    object-fit: cover;
    border-radius: 8px;
}

.info-group {
    margin-bottom: 20px;
}

.kids-label {
    display: block;
    font-size: 1.2rem;
    color: #5B8E9D;
    margin-bottom: 5px;
    font-weight: bold;
}

.kids-input {
    width: 100%;
    padding: 12px;
    border: 3px solid #AED9E0;
    border-radius: 10px;
    font-size: 1.1rem;
    background-color: #fff;
    transition: all 0.3s ease;
}

.kids-input:focus {
    border-color: #5B8E9D;
    box-shadow: 0 0 0 3px rgba(174, 217, 224, 0.2);
    outline: none;
}

.kids-textarea {
    width: 100%;
    padding: 12px;
    border: 3px solid #AED9E0;
    border-radius: 10px;
    font-size: 1.1rem;
    background-color: #fff;
    resize: vertical;
    min-height: 100px;
}

.unique-card {
    background: linear-gradient(135deg, #B8E2E8, #AED9E0);
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 20px;
    color: #5B8E9D;
}

.unique-header h5 {
    font-size: 1.3rem;
    font-weight: bold;
}

.sleep-schedule, .prayer-times {
    background: #F0F8FF;
    border-radius: 15px;
    padding: 20px;
    margin-top: 20px;
    border: 3px solid #AED9E0;
}

.prayer-title {
    color: #5B8E9D;
    font-size: 1.3rem;
    font-weight: bold;
    margin-bottom: 15px;
}

.save-button {
    background: linear-gradient(135deg, #AED9E0, #B8E2E8);
    border: none;
    padding: 15px 40px;
    border-radius: 50px;
    font-size: 1.2rem;
    color: #5B8E9D;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.save-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

.logout-button {
    background: linear-gradient(135deg, #FF9999, #FF6666);
    border: none;
    padding: 12px 30px;
    border-radius: 50px;
    font-size: 1.2rem;
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 8px rgba(255, 102, 102, 0.3);
    width: 100%;
    max-width: 200px;
}

.logout-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(255, 102, 102, 0.4);
    background: linear-gradient(135deg, #FF8080, #FF4D4D);
}

.favorite-colors {
    display: flex;
    justify-content: center;
    gap: 30px;
    margin-top: 15px;
    background: #f8f9fa;
    padding: 15px;
    border-radius: 10px;
    border: 2px dashed #AED9E0;
}

.color-choice {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
}

.color-choice input[type="checkbox"] {
    display: none;
}

.heart-checkbox {
    font-size: 2.5rem;
    cursor: pointer;
    opacity: 0.5;
    transition: all 0.3s ease;
    filter: grayscale(1);
}

.color-choice input[type="checkbox"]:checked + .heart-checkbox {
    opacity: 1;
    transform: scale(1.2);
    filter: grayscale(0);
}

.heart-checkbox:hover {
    transform: scale(1.1);
}

.red-heart {
    color: #ff4d4d;
}

.blue-heart {
    color: #4d79ff;
}

.green-heart {
    color: #4dff4d;
}

.color-label {
    font-size: 0.9rem;
    color: #666;
    font-weight: bold;
}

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

/* Animations */
@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

.cloud-icon, .cloud-icon-right {
    width: 60px;
    height: 60px;
    position: absolute;
    animation: float 3s ease-in-out infinite;
}

.cloud-icon {
    left: 20px;
    top: 10px;
}

.cloud-icon-right {
    right: 20px;
    top: 10px;
    transform: scaleX(-1);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .container {
        padding-left: 0 !important;
        padding-right: 0 !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        max-width: 100% !important;
    }

    .row {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }

    .col-md-5, .col-md-6, .col-md-7, .col-md-10 {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    .profile-card {
        margin: 0 !important;
        border-radius: 0 !important;
    }

    .card-body-kids {
        padding: 15px !important;
    }
    
    .kids-title {
        font-size: 2rem;
    }
    
    .cloud-icon, .cloud-icon-right {
        width: 40px;
        height: 40px;
    }

    .photo-frame {
        border-width: 4px;
        margin: 0 -5px;
    }

    .info-group {
        margin-bottom: 15px;
    }

    .kids-input, .kids-textarea {
        font-size: 1rem;
        padding: 8px;
    }

    .save-button {
        width: 100%;
        padding: 12px;
    }

    .logout-button {
        max-width: 100%;
        margin: 10px 0;
        font-size: 1.1rem;
        padding: 10px 20px;
    }

    .favorite-colors {
        gap: 20px;
        padding: 10px;
    }

    .heart-checkbox {
        font-size: 2rem;
    }

    .color-label {
        font-size: 0.8rem;
    }
}
</style>

<script>
document.getElementById('avatar').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-image').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
});

function confirmLogout() {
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
            document.getElementById('logoutForm').submit();
        }
    });
}
</script>

@endsection
