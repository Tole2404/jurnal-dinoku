# 📚 Dinoku - Jurnal Pemantauan 7 Kebiasaan Anak TK

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/TailwindCSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind">
  <img src="https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
</p>

## 📖 Tentang Dinoku

**Dinoku** adalah aplikasi web berbasis Laravel untuk pemantauan dan pencatatan **7 Kebiasaan Baik Anak Taman Kanak-Kanak (TK)**. Aplikasi ini dirancang untuk membantu guru dan orang tua dalam memantau perkembangan karakter anak secara terstruktur dan sistematis.

### 🎯 Tujuan Aplikasi

- Memudahkan guru dalam mencatat perkembangan kebiasaan baik anak didik
- Memberikan transparansi kepada orang tua tentang perkembangan anak di sekolah
- Menyediakan data terstruktur untuk evaluasi perkembangan karakter anak
- Meningkatkan kolaborasi antara guru dan orang tua dalam pendidikan karakter

### ✨ Keunggulan & Inovasi

1. **Sistem Multi-Role Terintegrasi**
   - Dashboard khusus untuk Admin, Guru, dan Orang Tua
   - Akses data yang disesuaikan dengan peran pengguna
   - Keamanan data dengan autentikasi terpisah

2. **Pemantauan Real-Time**
   - Pencatatan harian kebiasaan anak oleh guru
   - Notifikasi langsung ke orang tua
   - Visualisasi perkembangan dalam bentuk grafik dan statistik

3. **Laporan Komprehensif**
   - Export data ke PDF dan Excel
   - Laporan berkala (harian, mingguan, bulanan)
   - Analisis perkembangan per anak atau per kelas

## 🚀 Fitur Utama

### 👨‍💼 Admin
- ✅ Manajemen data guru dan orang tua
- ✅ Manajemen data siswa dan kelas
- ✅ Konfigurasi 7 kebiasaan yang dipantau
- ✅ Dashboard statistik keseluruhan
- ✅ Export laporan komprehensif

### 👩‍🏫 Guru
- ✅ Input jurnal harian per siswa
- ✅ Pencatatan 7 kebiasaan baik
- ✅ Catatan tambahan dan observasi
- ✅ Lihat riwayat perkembangan siswa
- ✅ Komunikasi dengan orang tua

### 👨‍👩‍👧 Orang Tua
- ✅ Lihat perkembangan anak secara real-time
- ✅ Riwayat jurnal harian
- ✅ Grafik perkembangan kebiasaan
- ✅ Download laporan perkembangan
- ✅ Komunikasi dengan guru

## 🛠️ Teknologi yang Digunakan

- **Backend:** Laravel 11.x
- **Frontend:** Blade Templates, TailwindCSS, Alpine.js
- **Database:** MySQL
- **Authentication:** Laravel Breeze (Multi-Auth)
- **Export:** DomPDF, Maatwebsite Excel
- **Charts:** Chart.js
- **Icons:** Heroicons

## 📋 Persyaratan Sistem

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL >= 8.0
- Web Server (Apache/Nginx)

## 🔧 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username/jurnal-dinoku.git
cd jurnal-dinoku
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 3. Konfigurasi Environment

```bash
# Copy file .env.example
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env` dan sesuaikan dengan konfigurasi database Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_tk
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Migrasi Database

```bash
# Jalankan migrasi
php artisan migrate

# (Opsional) Jalankan seeder untuk data dummy
php artisan db:seed
```

### 6. Build Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## 👤 Akun Default

Setelah menjalankan seeder, Anda dapat login dengan akun berikut:

### Admin
- Email: `admin@dinoku.com`
- Password: `password`

### Guru
- Email: `guru@dinoku.com`
- Password: `password`

### Orang Tua
- Email: `orangtua@dinoku.com`
- Password: `password`

> ⚠️ **Penting:** Segera ubah password default setelah login pertama kali!

## 📁 Struktur Project

```
jurnal_dinoku/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          # Controller untuk Admin
│   │   ├── Teacher/        # Controller untuk Guru
│   │   ├── Parent/         # Controller untuk Orang Tua
│   │   └── Auth/           # Authentication Controllers
│   ├── Models/             # Eloquent Models
│   └── Providers/          # Service Providers
├── database/
│   ├── migrations/         # Database Migrations
│   └── seeders/            # Database Seeders
├── resources/
│   ├── views/
│   │   ├── admin/          # Views untuk Admin
│   │   ├── teacher/        # Views untuk Guru
│   │   ├── parent/         # Views untuk Orang Tua
│   │   └── layouts/        # Layout Templates
│   └── js/                 # JavaScript Files
├── routes/
│   └── web.php             # Web Routes
└── public/                 # Public Assets
```

## 🔐 Keamanan

- ✅ Multi-authentication dengan guard terpisah
- ✅ CSRF Protection
- ✅ Password hashing dengan bcrypt
- ✅ Input validation & sanitization
- ✅ SQL Injection protection (Eloquent ORM)
- ✅ XSS Protection

## 📊 Database Schema

Aplikasi ini menggunakan beberapa tabel utama:

- `users` - Data pengguna (admin, guru, orang tua)
- `students` - Data siswa
- `classes` - Data kelas
- `habits` - Data 7 kebiasaan yang dipantau
- `journals` - Jurnal harian siswa
- `journal_habits` - Detail kebiasaan per jurnal

## 🤝 Kontribusi

Kontribusi selalu diterima! Jika Anda ingin berkontribusi:

1. Fork repository ini
2. Buat branch fitur baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## 📝 License

Project ini dibuat untuk keperluan pendidikan dan pengembangan sistem informasi pendidikan.

## 📧 Kontak

Untuk pertanyaan atau saran, silakan hubungi:

- Email: support@dinoku.com
- Website: [dinoku.com](https://dinoku.com)

## 🙏 Acknowledgments

- Tim KKN yang telah mendukung pengembangan aplikasi ini
- Sekolah TK yang telah memberikan masukan berharga
- Laravel Community untuk framework yang luar biasa

---

<p align="center">Dibuat dengan ❤️ untuk pendidikan karakter anak Indonesia</p>
