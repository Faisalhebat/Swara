<?php

use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\PerformanceController;
use App\Http\Controllers\Admin\PerformanceMemberController;
use App\Http\Controllers\Admin\PracticeSessionController;
use App\Http\Controllers\Admin\SkillAssessmentController as AdminSkillAssessmentController;
use App\Http\Controllers\Admin\SongController as AdminSongController;
use App\Http\Controllers\Anggota\AttendanceController as AnggotaAttendanceController;
use App\Http\Controllers\Anggota\GalleryController as AnggotaGalleryController;
use App\Http\Controllers\Anggota\PerformanceController as AnggotaPerformanceController;
use App\Http\Controllers\Anggota\PracticeSessionController as AnggotaPracticeSessionController;
use App\Http\Controllers\Anggota\SkillAssessmentController as AnggotaSkillAssessmentController;
use App\Http\Controllers\Anggota\SongController as AnggotaSongController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Hanya dapat diakses oleh pengguna yang belum login (tamu)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// Wajib login terlebih dahulu untuk mengakses semua fitur di bawah ini
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Hak akses khusus Admin: kelola lagu, evaluasi kemampuan, CRUD pertunjukan, dan hapus peserta
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::resource('songs', AdminSongController::class)->except(['index', 'show']);
        Route::resource('skill-assessments', AdminSkillAssessmentController::class)->except(['destroy']);
        Route::resource('performances', PerformanceController::class)->except(['index', 'show']);
        Route::delete('performances/{performance}/participants/{performanceMember}', [PerformanceMemberController::class, 'destroy'])
            ->scopeBindings()
            ->name('performances.participants.destroy');
    });

    // Hak akses Pengelola (Admin & Pengurus): anggota, galeri, jadwal, absensi, lihat lagu/pertunjukan, tambah peserta
    Route::prefix('admin')->name('admin.')->middleware('role:admin,pengurus')->group(function () {
        Route::resource('members', MemberController::class);
        Route::resource('galleries', GalleryController::class);
        Route::post('galleries/{gallery}/photos', [GalleryController::class, 'storePhotos'])->name('galleries.photos.store');
        Route::delete('galleries/{gallery}/photos/{photo}', [GalleryController::class, 'destroyPhoto'])
            ->scopeBindings()
            ->name('galleries.photos.destroy');
        Route::resource('practice-sessions', PracticeSessionController::class);
        Route::patch('practice-sessions/{practice_session}/status', [PracticeSessionController::class, 'updateStatus'])->name('practice-sessions.update-status');
        Route::get('attendances', [AttendanceController::class, 'index'])->name('attendances.index');
        Route::post('attendances', [AttendanceController::class, 'store'])->name('attendances.store');
        Route::get('attendances/export-excel', [AttendanceController::class, 'exportExcel'])->name('attendances.export-excel');
        Route::get('attendances/export-pdf', [AttendanceController::class, 'exportPdf'])->name('attendances.export-pdf');
        Route::resource('songs', AdminSongController::class)->only(['index', 'show']);
        Route::get('performances', [PerformanceController::class, 'index'])->name('performances.index');
        Route::get('performances/{performance}', [PerformanceController::class, 'show'])->name('performances.show');
        Route::post('performances/{performance}/participants', [PerformanceMemberController::class, 'store'])
            ->name('performances.participants.store');
    });

    // Hak akses khusus Anggota: hanya melihat jadwal, absensi pribadi, galeri, evaluasi pribadi, lagu, dan pertunjukan
    Route::prefix('anggota')->name('anggota.')->middleware('role:anggota')->group(function () {
        Route::get('practice-sessions', [AnggotaPracticeSessionController::class, 'index'])->name('practice-sessions.index');
        Route::get('attendances', [AnggotaAttendanceController::class, 'index'])->name('attendances.index');
        Route::get('galleries', [AnggotaGalleryController::class, 'index'])->name('galleries.index');
        Route::get('galleries/{gallery}', [AnggotaGalleryController::class, 'show'])->name('galleries.show');
        Route::get('skill-assessments', [AnggotaSkillAssessmentController::class, 'index'])->name('skill-assessments.index');
        Route::resource('songs', AnggotaSongController::class)->only(['index', 'show']);
        Route::resource('performances', AnggotaPerformanceController::class)->only(['index', 'show']);
    });
});
