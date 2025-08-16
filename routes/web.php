<?php

use App\Http\Controllers\API\DosenAuthenticationController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\Common\JadwalKuliahController as CommonJadwalKuliahController;
use App\Http\Controllers\Common\KalenderController;
use App\Http\Controllers\Common\KecamatanController;
use App\Http\Controllers\Common\KelasKuliahController;
use App\Http\Controllers\Common\RuanganController;
use App\Http\Controllers\Common\SemesterAktifController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JadwalKuliahController;
use App\Http\Controllers\KalenderAkademikController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\KhsController;
use App\Http\Controllers\KrsController;
use App\Http\Controllers\Mahasiswa\LSTController;
use App\Http\Controllers\Mahasiswa\MBKMController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\RegisterUlangController;
use App\Http\Controllers\TranskripController;
use Illuminate\Support\Facades\{Route, Auth};


Route::view('/', 'landing')->name('landing')->middleware('auth');

Auth::routes([
    'register' => false
]);

Route::middleware('auth')->group(function() {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/profile-saya', [HomeController::class, 'profile'])->name('profile');

    Route::post('change-password', ChangePasswordController::class)->name('changePassword');

    Route::middleware('check.user:student')->group(function() {
        Route::controller(KrsController::class)->name('krs.')->group(function() {
            Route::get('krs', 'index')->name('index');
            Route::get('krs/create', 'create')->name('create');
            Route::get('krs/show', 'show')->name('show');
            Route::get('krs/print', 'print')->name('print');
            Route::post('krs/data-my-krs', 'dataMyKrs')->name('data.myKrs');
            Route::post('krs/data-krs', 'dataKrs')->name('data');
            Route::post('krs/store', 'store')->name('store');
        });

        Route::controller(KhsController::class)->name('khs.')->group(function() {
            Route::get('khs', 'index')->name('index');
            Route::get('khs/print/{id}', 'print')->name('print');
        });

        Route::controller(TranskripController::class)->name('transkrip.')->group(function() {
            Route::get('transkrip', 'index')->name('index');
            Route::get('transkrip/print', 'print')->name('print');
        });
        
        Route::controller(JadwalKuliahController::class)->name('jadwalkuliah.')->group(function() {
            Route::get('jadwal-kuliah', 'index')->name('index');
        });

        Route::controller(KehadiranController::class)->name('kehadiran.')->group(function() {
            Route::get('kehadiran', 'index')->name('index');
        });

        Route::controller(PrestasiController::class)->name('prestasi.')->group(function() {
            Route::get('prestasi', 'index')->name('index');
        });

        Route::controller(KalenderAkademikController::class)->name('kalender.')->group(function() {
            Route::get('kalender-akademik', 'index')->name('index');
        });

        Route::controller(LSTController::class)->name('lst.')->group(function() {
            Route::get('lst', 'index')->name('index');
        });

        Route::controller(MBKMController::class)->name('mbkm.')->group(function() {
            Route::get('mbkm', 'index')->name('index');
        });
    });

    Route::prefix('common')->group(function() {
        Route::get('semester-aktif', SemesterAktifController::class)->name('common.semesterAktif');
        Route::get('kalender', KalenderController::class)->name('common.kalender');
        Route::get('jadwal-kuliah', CommonJadwalKuliahController::class)->name('common.jadwalKuliah');

        Route::controller(RuanganController::class)->name('common.ruangan.')->group(function() {
            Route::get('ruangan', 'data')->name('data');
        });

        Route::controller(KelasKuliahController::class)->name('common.kelaskuliah.')->group(function() {
            Route::get('kelas-kuliah', 'data')->name('data');
        });

        Route::get('kecamatan', KecamatanController::class)->name('common.kecamatan');
    });
});

Route::post('login-lecturer', DosenAuthenticationController::class)->name('login-lecturer');


// register ulang krs
Route::get('/register-ulang-krs', [RegisterUlangController::class, 'index']);
Route::get('/register-ulang-krs/success', [RegisterUlangController::class, 'success']);
Route::post('/register-ulang-krs/cek-pembayaran', [RegisterUlangController::class, 'cekPembayaran']);
Route::post('/register-ulang-krs/store', [RegisterUlangController::class, 'store'])->name('register-ulang-store');
