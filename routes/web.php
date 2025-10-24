<?php

use App\Http\Controllers\Admin\AdminAccountController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Jurnal\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Jurnal\Student\HabitController;
use App\Http\Controllers\Jurnal\Student\ProfileController as StudentProfileController;
use App\Http\Controllers\Jurnal\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Jurnal\Teacher\HabitBerolahragaController;
use App\Http\Controllers\Jurnal\Teacher\HabitMakanSehatController;
use App\Http\Controllers\Jurnal\Teacher\HabitMembacaController;
use App\Http\Controllers\Jurnal\Teacher\MonthlyReportController;
use App\Http\Controllers\Jurnal\Teacher\ProfileController as TeacherProfileController;
use App\Http\Controllers\Jurnal\Teacher\SemesterReportController;
use App\Http\Controllers\Jurnal\Teacher\StudentDataController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/users/export', [UserController::class, 'export'])->name('users.export');
        Route::get('/users/template/{type?}', [UserController::class, 'downloadTemplate'])->name('users.template');
        Route::post('/users/import', [UserController::class, 'import'])->name('users.import');
        Route::resource('/users', UserController::class)->names('users');
        Route::get('/settings', [SettingController::class, 'index'])->name('settings');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/update-account', [AdminAccountController::class, 'updateAccount'])->name('settings.update-account');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports');
        Route::post('/reports/export', [ReportController::class, 'export'])->name('reports.export');
        Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile');
        Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
    });
});

// User Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/', [UserAuthController::class, 'showLoginForm'])->name('login');
    Route::get('/login', [UserAuthController::class, 'showLoginForm']);
    Route::post('/login', [UserAuthController::class, 'login'])->name('auth.login');
});

Route::post('/logout', [UserAuthController::class, 'logout'])->name('auth.logout');

Route::middleware('auth')->group(function () {
    // Password Change Routes
    Route::get('/change-password', [ChangePasswordController::class, 'showChangePasswordForm'])->name('password.change');
    Route::post('/change-password', [ChangePasswordController::class, 'changePassword'])->name('password.update');

    // Teacher Routes
    Route::middleware(CheckRole::class . ':teacher')->prefix('teacher')->name('jurnal.teacher.')->group(function () {
        Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [TeacherProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [TeacherProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile/update', [TeacherProfileController::class, 'update'])->name('profile.update');
        
        // Student Data Routes
        Route::prefix('student-data')->name('student-data.')->group(function () {
            Route::get('/', [StudentDataController::class, 'index'])->name('index');
            Route::get('/export-pdf', [StudentDataController::class, 'exportAllPdf'])->name('export-pdf');
            Route::get('/{student}/export-pdf', [StudentDataController::class, 'exportPdf'])->name('student.export-pdf');
            Route::get('/{student}', [StudentDataController::class, 'show'])->name('show');
        });

        // Habits Routes
        Route::prefix('habits')->name('habits.')->group(function () {
            // Berolahraga Routes
            Route::get('/berolahraga', [HabitBerolahragaController::class, 'index'])->name('berolahraga.index');
            Route::post('/berolahraga', [HabitBerolahragaController::class, 'store'])->name('berolahraga.store');
            Route::get('/berolahraga/data', [HabitBerolahragaController::class, 'getData'])->name('berolahraga.data');

            // Makan Sehat Routes
            Route::get('/makan-sehat', [HabitMakanSehatController::class, 'index'])->name('makan-sehat.index');
            Route::post('/makan-sehat', [HabitMakanSehatController::class, 'store'])->name('makan-sehat.store');
            Route::get('/makan-sehat/data', [HabitMakanSehatController::class, 'getData'])->name('makan-sehat.data');

            // Gemar Membaca Routes
            Route::get('/membaca', [HabitMembacaController::class, 'index'])->name('membaca.index');
            Route::post('/membaca', [HabitMembacaController::class, 'store'])->name('membaca.store');
            Route::get('/membaca/data', [HabitMembacaController::class, 'getData'])->name('membaca.data');
        });

        // Reports Routes
        Route::prefix('reports')->name('reports.')->group(function () {
            // Monthly Report Routes
            Route::get('/monthly', [MonthlyReportController::class, 'index'])->name('monthly.index');
            Route::post('/monthly', [MonthlyReportController::class, 'store'])->name('monthly.store');
            Route::get('/monthly/data', [MonthlyReportController::class, 'getData'])->name('monthly.data');
            Route::get('/monthly/download', [MonthlyReportController::class, 'download'])->name('monthly.download');

            // Semester Report Routes
            Route::get('/semester', [SemesterReportController::class, 'index'])->name('semester.index');
            Route::post('/semester', [SemesterReportController::class, 'store'])->name('semester.store');
            Route::get('/semester/data', [SemesterReportController::class, 'getData'])->name('semester.data');
            Route::get('/semester/download-pdf', [SemesterReportController::class, 'downloadPdf'])->name('semester.download-pdf');
            Route::get('/semester/download-pdf/{student}', [SemesterReportController::class, 'downloadPdfByStudent'])->name('semester.download-pdf.student');
        });
    });
    
    // Student Routes
    Route::middleware(CheckRole::class . ':student')->prefix('student')->name('jurnal.student.')->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [StudentProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [StudentProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [StudentProfileController::class, 'update'])->name('profile.update');

        // Habit Tracking Routes
        Route::prefix('habits')->name('habits.')->group(function() {
            Route::get('/bangun-pagi', [HabitController::class, 'bangunPagi'])->name('bangun-pagi');
            Route::post('/bangun-pagi', [HabitController::class, 'storeBangunPagi'])->name('bangun-pagi.store');
            Route::get('/beribadah', [HabitController::class, 'beribadah'])->name('beribadah');
            Route::get('/beribadah/data', [HabitController::class, 'getBeribadahData'])->name('beribadah.data');
            Route::post('/beribadah', [HabitController::class, 'storeBeribadah'])->name('beribadah.store');
            Route::get('/berolahraga', [HabitController::class, 'berolahraga'])->name('berolahraga');
            Route::get('/berolahraga/data', [HabitController::class, 'getBerolahragaData'])->name('berolahraga.data');
            Route::post('/berolahraga', [HabitController::class, 'storeBerolahraga'])->name('berolahraga.store');
            Route::get('/tidur-cepat', [HabitController::class, 'tidurCepat'])->name('tidur-cepat');
            Route::post('/tidur-cepat', [HabitController::class, 'storeTidurCepat'])->name('tidur-cepat.store');
            Route::get('/makan-sehat', [HabitController::class, 'makanSehat'])->name('makan-sehat');
            Route::get('/makan-sehat/data', [HabitController::class, 'getMakanSehatData'])->name('makan-sehat.data');
            Route::post('/makan-sehat', [HabitController::class, 'storeMakanSehat'])->name('makan-sehat.store');
            Route::get('/bermasyarakat', [HabitController::class, 'bermasyarakat'])->name('bermasyarakat');
            Route::post('/bermasyarakat', [HabitController::class, 'storeBermasyarakat'])->name('bermasyarakat.store');
        });
    });
});
