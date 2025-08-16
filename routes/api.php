<?php

use App\Http\Controllers\API\DosenController;
use App\Http\Controllers\API\KelasKuliahController;
use App\Http\Controllers\API\KurikulumMatkulController;
use App\Http\Controllers\API\MahasiswaController;
use App\Http\Controllers\API\NilaiController;
use App\Http\Controllers\API\RegistrasiUlangController;
use App\Http\Controllers\API\SemesterController;
use App\Http\Controllers\API\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->group(function() {
    Route::get('kelas-kuliah', [KelasKuliahController::class, 'index']);
});

Route::prefix('v1')->group(function() {

    Route::get('semester', [SemesterController::class, 'index'])->middleware('auth:sanctum');

    Route::post('login', [UserController::class, 'login']);
    Route::get('mahasiswa', [MahasiswaController::class, 'data'])->middleware('auth:sanctum');
    Route::get('mahasiswa/get-data-by-keyword', [MahasiswaController::class, 'dataBySearch'])->middleware('auth:sanctum');
    Route::get('mahasiswa/data-by-lulusan', [MahasiswaController::class, 'dataByLulusan'])->middleware('auth:sanctum');
    
    Route::prefix('lecturer')->group(function() {
        Route::post('login', [DosenController::class, 'login']);
        
        Route::middleware('auth:sanctum')->group(function() {
            Route::post('logout', [DosenController::class, 'logout']);
            
            Route::get('me', [DosenController::class, 'myprofile']);

            Route::get('kelas', [DosenController::class, 'kelas']);
            
            Route::get('nilai/jadwal', [NilaiController::class, 'jadwal']);
            Route::get('nilai/{id}', [NilaiController::class, 'index']);
            Route::get('nilai/{id}/download-excel', [NilaiController::class, 'downloadExcelNilai']);
            Route::post('nilai/{id}/submit-nilai', [NilaiController::class, 'submitNilai']);
            Route::post('nilai-update-mass/{id}', [NilaiController::class, 'storeMass']);
            Route::post('nilai/{id}/{id_mhs}', [NilaiController::class, 'store']);
        });
    });
});

Route::get('/kurikulum-mat-kul', KurikulumMatkulController::class);
Route::post('/registrasi-ulang-matkul', RegistrasiUlangController::class);