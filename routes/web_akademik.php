<?php

use App\Http\Controllers\Akademik\AktivitasMahasiswaController;
use App\Http\Controllers\Akademik\ApprovalKRSController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Akademik\JadwalKRSController;
use App\Http\Controllers\Akademik\DashboardController;
use App\Http\Controllers\Akademik\DosenPAController;
use App\Http\Controllers\Akademik\ExportDataController;
use App\Http\Controllers\Akademik\IntegrasiDocController;
use App\Http\Controllers\Akademik\JadwalAktivitasMahasiswaController;
use App\Http\Controllers\Akademik\JadwalKuliahController;
use App\Http\Controllers\Akademik\JadwalPenilaianController;
use App\Http\Controllers\Akademik\KalenderController;
use App\Http\Controllers\Akademik\KaprodiController;
use App\Http\Controllers\Akademik\KelasKuliahController;
use App\Http\Controllers\Akademik\KomponenNilaiController;
use App\Http\Controllers\Akademik\KurikulumController;
use App\Http\Controllers\Akademik\MahasiswaController;
use App\Http\Controllers\Akademik\MahasiswaHapusController;
use App\Http\Controllers\Akademik\MahasiswaLulusController;
use App\Http\Controllers\Akademik\MataKuliahBersyaratController;
use App\Http\Controllers\Akademik\NilaiController;
use App\Http\Controllers\Akademik\NilaiTransferController;
use App\Http\Controllers\Akademik\NotificationController;
use App\Http\Controllers\Akademik\PejabatController;
use App\Http\Controllers\Akademik\RegistrasiAkademikController;
use App\Http\Controllers\Akademik\RegistrasiUlangController;
use App\Http\Controllers\Akademik\SkalaNilaiController;
use App\Http\Controllers\Akademik\TahunAkademikController;
use App\Http\Controllers\Akademik\TranskripController;
use App\Http\Controllers\Akademik\UserMahasiswaController;
use Illuminate\Support\Str;

Route::middleware(['auth', 'check.user:admin'])->group(function() {
    Route::get('/', [DashboardController::class, 'index'])->name('akademik.index');
    Route::get('/test', [DashboardController::class, 'test'])->name('akademik.test');
    Route::get('/my-profile', [DashboardController::class, 'profile'])->name('akademik.profile');
    Route::put('/my-profile', [DashboardController::class, 'updateProfile'])->name('akademik.profile.update');
    Route::get('/data-ta-aktif', [DashboardController::class, 'dataTAAktif'])->name('akademik.data.taaktif');
    Route::get('/data-grafik-mhs', [DashboardController::class, 'dataGrafikMhs'])->name('akademik.data.grafiksmhs');
    Route::get('/data-grafik-dosen', [DashboardController::class, 'dataGrafikDosen'])->name('akademik.data.grafikdosen');
    Route::get('/data-mhs-per-status', [DashboardController::class, 'dataMhsPerStatus'])->name('akademik.data.mhsPerStatus');
    Route::get('/data-mhs-tidak-aktif', [DashboardController::class, 'dataMhsTidakAktif'])->name('akademik.data.mhsTdkAktif');
    Route::get('/data-mhs-tidak-aktif-detail', [DashboardController::class, 'dataMhsTidakAktifDetail'])->name('akademik.data.mhsTdkAktifDetail');
    Route::post('/data-mhs-tidak-aktif-detail/download/{title}', [DashboardController::class, 'dataMhsTidakAktifDetailDownload'])->name('akademik.data.mhsTdkAktifDetail.download');

    // user mahasiswa
    Route::prefix('user-mahasiswa')->group(function() {
        Route::controller(UserMahasiswaController::class)->name('akademik.userMhs.')->group(function() {
            Route::get('/', 'index')->name('index');
            Route::post('data', 'data')->name('data');
            Route::get('data-mhs-aktif', 'dataMhsAktif')->name('data.mhsAktif');
            Route::post('/', 'store')->name('store');
            Route::post('store-bulk', 'storeBulk')->name('storeBulk');
            Route::post('/{id}/update-command', 'updateCommand')->name('updateCmd');
        });
    });

    // change log
    Route::get('changelog', function() {
        return view('changelog', [
            'content' => Str::markdown(app('files')->get(base_path('/CHANGELOG.md'))),
            'title' => 'Change Log'
        ]);
    })->name('changelog');

    // panduan
    Route::get('panduan', function() {
        return view('akademik.panduan', ['title' => 'Panduan']);
    })->name('akademik.panduan');

    // set jadwal krs
    Route::controller(JadwalKRSController::class)->name('akademik.jadwalKrs.')->group(function() {
        Route::get('set-jadwal-krs', 'index')->name('index');
        Route::post('set-jadwal-krs', 'store')->name('store');
    });

    // set tahun akademik
    Route::controller(TahunAkademikController::class)->name('akademik.tahunAkademik.')->group(function() {
        Route::get('set-tahun-akademik', 'index')->name('index');
        Route::post('set-tahun-akademik', 'store')->name('store');
        Route::post('set-tahun-akademik/{id}/update', 'update')->name('update');
        Route::post('set-tahun-akademik/{id}/update-status', 'updateStatus')->name('updateStatus');
    });

    // set jadwal penilaian
    Route::controller(JadwalPenilaianController::class)->name('akademik.jadwalPenilaian.')->group(function() {
        Route::get('set-jadwal-penilaian', 'index')->name('index');
        Route::post('set-jadwal-penilaian', 'store')->name('store');
    });

    // Mahasiswa
    Route::controller(MahasiswaController::class)->name('akademik.mahasiswa.')->group(function() {
        Route::get('mahasiswa', 'index')->name('index');
        Route::get('mahasiswa/create', 'create')->name('create');
        Route::get('mahasiswa/import-excel', 'importExcel')->name('importExcel');
        Route::get('mahasiswa/import-pmb', 'importPmb')->name('importPmb');
        Route::post('mahasiswa/store', 'store')->name('store');
        Route::post('mahasiswa/store-import-excel', 'storeImportExcel')->name('storeImportExcel');
        Route::post('mahasiswa/store-import-pmb', 'storeImportPmb')->name('storeImportPmb');
        Route::post('mahasiswa/data', 'data')->name('data');
        Route::post('mahasiswa/data-pmb', 'dataPMB')->name('data.pmb');
        Route::post('mahasiswa/data-active', 'dataActive')->name('dataActive');
        Route::post('mahasiswa/data-satuan-pendidikan', 'dataSatuanPendidikan')->name('dataSatuanPendidikan');
        Route::post('mahasiswa/data-prodi', 'dataProdi')->name('dataProdi');
        Route::get('mahasiswa/data-matkul', 'dataMatkul')->name('dataMatkul');
        Route::get('mahasiswa/data-pendidikan/{nim}', 'dataPendidikan')->name('dataPendidikan');
        Route::get('mahasiswa/{id}', 'show')->name('show');
        Route::get('mahasiswa/{id}/data-krs', 'dataKrs')->name('dataKrs');
        Route::get('mahasiswa/{id}/data-krs-history', 'dataKrsHistory')->name('dataKrsHistory');
        Route::get('mahasiswa/{id}/data-kelas', 'dataKelas')->name('dataKelas');
        Route::get('mahasiswa/{id}/data-nilai', 'dataNilai')->name('dataNilai');
        Route::get('mahasiswa/{id}/data-aktivitas', 'dataAktivitas')->name('dataAktivitas');
        Route::get('mahasiswa/{id}/data-prestasi', 'dataPrestasi')->name('dataPrestasi');
        Route::get('mahasiswa/{id}/cetak-krs', 'cetakKrs')->name('cetakKrs');
        Route::get('mahasiswa/{id}/cetak-nilai', 'cetakNilai')->name('cetakNilai');

        // krs
        Route::post('mahasiswa/{id}/store-krs', 'storeKrs')->name('storeKrs');
        Route::delete('mahasiswa/{id}/delete-krs', 'deleteKrs')->name('deleteKrs');

        Route::post('mahasiswa/{id}/update-sekolah', 'updateSekolah')->name('updateSekolah');
        Route::post('mahasiswa/{id}/update-ortu', 'updateOrangTua')->name('updateOrangTua');
        Route::post('mahasiswa/{id}/update-bio', 'updateBio')->name('updateBio');
        Route::post('mahasiswa/{id}/store-history-pendidikan', 'storeHistoryPendidikan')->name('storeHistoryPendidikan');
        Route::put('mahasiswa/{id}/update-history-pendidikan', 'updateHistoryPendidikan')->name('updateHistoryPendidikan');
        Route::delete('mahasiswa/{id}/delete-history-pendidikan', 'deleteHistoryPendidikan')->name('deleteHistoryPendidikan');

        Route::post('mahasiswa/{id}/store-prestasi', 'storePrestasi')->name('storePrestasi');
        Route::delete('mahasiswa/{id}/delete-prestasi', 'deletePrestasi')->name('deletePrestasi');

        Route::post('mahasiswa/data/download/{title}', 'downloadExcel')->name('downloadExcel');
    });

    // Nilai Transfer
    Route::controller(NilaiTransferController::class)->name('akademik.nilaitransfer.')->group(function() {
        Route::get('nilai-transfer/{mahasiswa}/data-by-mhs', 'dataByMhs')->name('dataByMhs');
        Route::get('nilai-transfer/{id_pd}/print', 'print')->name('print');
        Route::post('nilai-transfer/{id_pd}/store', 'store')->name('store');
        Route::put('nilai-transfer/{id}', 'update')->name('update');
        Route::delete('nilai-transfer/{id}', 'destroy')->name('destroy');
    });

    // Mahasiswa Lulus
    Route::controller(MahasiswaLulusController::class)->name('akademik.mahasiswaLulus.')->group(function() {
        Route::get('mahasiswa-lulus', 'index')->name('index');
        Route::get('mahasiswa-lulus/search-mhs', 'searchMhs')->name('search');
        Route::get('mahasiswa-lulus/download-excel', 'downloadExcel')->name('template');
        Route::post('mahasiswa-lulus', 'store')->name('store');
        Route::post('mahasiswa-lulus/update-from-excel', 'updateFromExcel')->name('updateFromExcel');
        Route::put('mahasiswa-lulus/{id}', 'update')->name('update');
    });

    // Register Mahsasiswa
    Route::controller(RegistrasiAkademikController::class)->name('akademik.registrasi.')->group(function() {
        Route::get('registrasi', 'index')->name('index');
        Route::post('registrasi/store', 'store')->name('store');
        Route::post('registrasi/destroy', 'destroy')->name('delete');
    });

    // Hapus Data Mahasiswa
    Route::controller(MahasiswaHapusController::class)->name('akademik.mahasiswahapus.')->group(function() {
        Route::get('hapus-mahasiswa', 'index')->name('index');
        Route::get('hapus-mahasiswa/search-mhs', 'searchMhs')->name('search');
        Route::post('hapus-mahasiswa', 'hapusData')->name('delete');
    });

    // Kurikulum
    Route::controller(KurikulumController::class)->name('akademik.kurikulum.')->group(function() {
        Route::get('kurikulum', 'index')->name('index');
        Route::get('kurikulum/data-list-mk', 'dataListMK')->name('data.listMk');
        Route::get('kurikulum/{id}', 'show')->name('show');
        Route::get('kurikulum/{id}/data-matkul', 'dataMataKuliah')->name('data.mataKuliah');
        Route::post('kurikulum', 'store')->name('store');
        Route::put('kurikulum/{id}', 'update')->name('update');
        Route::post('kurikulum/{id}/update-status', 'updateStatus')->name('update.status');
        Route::post('kurikulum/{id}/store-mk', 'storeMk')->name('store.mk');
        Route::delete('kurikulum/{id}/{id_mk}', 'destroyMk')->name('delete.mk');
        Route::delete('kurikulum/{id}', 'destroy')->name('destroy');
    });

    // Komponen Penilaian
    Route::controller(KomponenNilaiController::class)->name('akademik.komp_nilai.')->group(function() {
        Route::get('komponen-nilai', 'index')->name('index');
        Route::post('komponen-nilai', 'store')->name('store');
        Route::put('komponen-nilai/{id}', 'update')->name('update');
        Route::delete('komponen-nilai/{id}', 'destroy')->name('delete');
    });

    // Set Jadwal Aktivitas Mahasiswa
    Route::controller(JadwalAktivitasMahasiswaController::class)->name('akademik.jadwalAktivitasMhs.')->group(function() {
        Route::get('set-jadwal-aktivitas-mhs', 'index')->name('index');
        Route::post('set-jadwal-aktivitas-ms', 'store')->name('store');
    });

    // Skala Nilai
    Route::controller(SkalaNilaiController::class)->name('akademik.skalaNilai.')->group(function() {
        Route::get('skala-nilai', 'index')->name('index');
        Route::post('skala-nilai', 'store')->name('store');
        Route::put('skala-nilai/{id}', 'update')->name('update');
        Route::delete('skala-nilai/{id}', 'destroy')->name('delete');
    });

    // Kelas Perkuliahan
    Route::controller(KelasKuliahController::class)->name('akademik.kelasKuliah.')->group(function() {
        Route::get('kelas-kuliah', 'index')->name('index');
        Route::get('kelas-kuliah/data-matkul', 'dataMatKul')->name('dataMatKul');
        Route::get('kelas-kuliah/data-kurikulum', 'dataKurikulum')->name('dataKurikulum');
        Route::get('kelas-kuliah/data-penugasan-dosen', 'dataPenugasanDosen')->name('data.penugasan');
        Route::post('kelas-kuliah', 'store')->name('store');
        Route::get('kelas-kuliah/{id}', 'show')->name('show');
        Route::get('kelas-kuliah/{id}/data-mhs', 'dataMhs')->name('data.mhs');
        Route::get('kelas-kuliah/{id}/data-dosen', 'dataDosen')->name('data.dosen');
        Route::post('kelas-kuliah/{id}/store-pengajaran', 'storePengajaran')->name('store.pengajaran');
        Route::post('kelas-kuliah/{id}/store-mhs', 'storeMhs')->name('store.mhs');
        Route::post('kelas-kuliah/{id}/store-mhs-bulk', 'storeMhsBulk')->name('store.mhs.bulk');
        Route::put('kelas-kuliah/{id}/update', 'update')->name('update');
        Route::put('kelas-kuliah/{id}/update-pengajaran', 'updatePengajaran')->name('update.pengajaran');
        Route::delete('kelas-kuliah/{id}', 'destroy')->name('delete');
        Route::delete('kelas-kuliah/{id}/pengajaran', 'destroyPengajaran')->name('delete.pengajaran');
        Route::delete('kelas-kuliah/{id}/mhs', 'destroyMhs')->name('delete.mhs');
        Route::delete('kelas-kuliah/{id}/mhs-bulk', 'destroyMhsBulk')->name('delete.mhs.bulk');
    });

    // Dosen PA
    Route::controller(DosenPAController::class)->name('akademik.dosenpa.')->group(function() {
        Route::get('dosen-pa', 'index')->name('index');
        Route::get('dosen-pa/data-dosen', 'dataDosen')->name('data.dosen');
        Route::get('dosen-pa/data-dosen-for-select', 'dataDosenForSelect')->name('data.dosenForSelect');
        Route::get('dosen-pa/data-mhs-prodi', 'dataMhsProdi')->name('data.mhsProdi');
        Route::get('dosen-pa/{id}', 'show')->name('show');
        Route::get('dosen-pa/{id}/data-mhs', 'dataMhs')->name('data.mhs');

        Route::post('dosen-pa', 'store')->name('store');
        Route::post('dosen-pa/store-mhs', 'storeMhs')->name('store.mhs');
        Route::delete('dosen-pa/{id}/delete-mhs', 'destroyMhs')->name('destroy.mhs');
    });

    // Nilai
    Route::controller(NilaiController::class)->name('akademik.nilai.')->group(function() {
        Route::get('nilai', 'index')->name('index');
        Route::get('nilai/history-nilai-by-dosen', 'history')->name('history');
        Route::get('nilai/{id}/download-template-excel', 'downloadExcel')->name('downloadExcel');
        Route::get('nilai/{id}/download-excel', 'downloadExcelNilai')->name('downloadExcelNilai');
        Route::get('nilai/{id}', 'show')->name('show');
        Route::get('nilai/{id}/edit-all', 'editAll')->name('editAll');
        Route::post('nilai/{id}/data', 'dataNilai')->name('data.nilai');
        Route::put('nilai/{id}', 'update')->name('update');
        Route::put('nilai/{id}/mass-update', 'massUpdate')->name('massUpdate');
        Route::put('nilai/{id}/update-from-excel', 'updateFromExcel')->name('updateFromExcel');
    });

    // Transkrip Nilai
    Route::controller(TranskripController::class)->name('akademik.transkrip.')->group(function() {
        Route::get('transkrip', 'index')->name('index');
        Route::get('transkrip/{id}', 'show')->name('show');
        Route::post('transkrip/{id}/set-mengulang', 'setMengulang')->name('setMengulang');
        Route::get('transkrip/{id}/print/{semester}', 'print')->name('print');
        Route::get('transkrip/{id}/print-ipk', 'printIpk')->name('print.ipk');
    });

    // Jadwal Kuliah
    Route::controller(JadwalKuliahController::class)->name('akademik.jadwalKuliah.')->group(function() {
        Route::get('jadwal-kuliah', 'index')->name('index');
        Route::post('jadwal-kuliah', 'store')->name('store');
        Route::put('jadwal-kuliah/{id}', 'update')->name('update');
        Route::delete('jadwal-kuliah/{id}', 'destroy')->name('delete');
    });

    // Kalender Akademik
    Route::controller(KalenderController::class)->name('akademik.kalender.')->group(function() {
        Route::get('kalender-akademik', 'index')->name('index');
        Route::post('kalender-akademik', 'store')->name('store');
        Route::put('kalender-akademik/{id}', 'update')->name('update');
        Route::delete('kalender-akademik/{id}', 'destroy')->name('delete');
    });

    // Mata Kuliah Bersyarat
    Route::controller(MataKuliahBersyaratController::class)->name('akademik.matkulSyarat.')->group(function() {
        Route::get('matakuliah-bersyarat', 'index')->name('index');
        Route::post('matakuliah-bersyarat', 'store')->name('store');
        Route::put('matakuliah-bersyarat/{id}', 'update')->name('update');
        Route::delete('matakuliah-bersyarat/{id}', 'destroy')->name('delete');
    });

    // Approval KRS
    Route::controller(ApprovalKRSController::class)->name('akademik.approvekrs.')->group(function() {
        Route::get('approvekrs', 'index')->name('index');
        Route::get('approvekrs/{id}/detail', 'show')->name('show');
        Route::get('approvekrs/{id}/last-ipk', 'getLastIpk')->name('lastIpk');
        Route::get('approvekrs/{id}/krs', 'getKrsMhs')->name('krs');
        Route::put('approvekrs/{id}/approve', 'approveKRS')->name('krs.approve');
    });

    // Aktivitas Mahasiswa
    Route::prefix('aktivitas-mhs')->group(function() {
        Route::controller(AktivitasMahasiswaController::class)->name('akademik.aktivitas.mhs.')->group(function() {
            Route::get('/', 'index')->name('index');
            Route::get('/download-template-excel', 'downloadExcelTemplate')->name('template');
            Route::post('/', 'store')->name('store');
            Route::post('/upload-excel', 'uploadFromExcel')->name('uploadExcel');
            Route::get('/{id}', 'show')->name('show');
            Route::post('/{id}/store-peserta', 'storePeserta')->name('store.peserta');
            Route::post('/{id}/store-pembimbing', 'storePembimbing')->name('store.pembimbing');
            Route::post('/{id}/store-penguji', 'storePenguji')->name('store.penguji');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
            Route::delete('/{id}/destroy-peserta', 'destroyPeserta')->name('destroy.peserta');
            Route::delete('/{id}/destroy-pembimbing', 'destroyPembimbing')->name('destroy.pembimbing');
            Route::delete('/{id}/destroy-penguji', 'destroyPenguji')->name('destroy.penguji');
        });
    });

    // Periode Kaprodi
    Route::prefix('kaprodi')->group(function() {
        Route::controller(KaprodiController::class)->name('akademik.kaprodi.')->group(function() {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('{id}', 'update')->name('update');
        });
    });

    // Pejabat
    Route::prefix('pejabat')->group(function() {
        Route::controller(PejabatController::class)->name('akademik.pejabat.')->group(function() {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('{id}', 'update')->name('update');
            Route::delete('{id}', 'delete')->name('delete');
        });
    });

    // Export Data
    Route::prefix('export-data')->group(function() {
        Route::controller(ExportDataController::class)->name('akademik.exportData.')->group(function() {
            Route::get('mhs', 'mahasiswa')->name('mhs');
            Route::get('mhs/export', 'export')->name('mhs.export');

            Route::get('krs', 'mahasiswaKrs')->name('krs');
            Route::get('krs/export', 'exportKrs')->name('krs.export');
        });
    });

    // Integrasi
    Route::prefix('integrasi')->group(function() {
        Route::controller(IntegrasiDocController::class)->name('akademik.integrasi.')->group(function() {
            Route::get('{id}/krs', 'krs')->name('krs');
            Route::get('{id}/check-data', 'checkData')->name('checkData');
            Route::post('{id}/generate-file-krs', 'generateFileKrs')->name('krs.generate');

            Route::get('{id}/khs', 'khs')->name('khs');
            Route::post('{id}/generate-file-khs', 'generateFileKhs')->name('khs.generate');
        });
    });

    // Notifikasi
    Route::prefix('notifications')->group(function() {
        Route::controller(NotificationController::class)->name('akademik.notifications.')->group(function() {
            Route::get('notifications', 'index')->name('index');
            Route::get('notifications/{id}', 'show')->name('show');
        });
    });

    // Data Registrasi Ulang
    Route::controller(RegistrasiUlangController::class)->group(function() {
        Route::get('registrasi-ulang', 'index')->name('akademik.registrasi-ulang.index');
        Route::get('registrasi-ulang/data', 'index')->name('akademik.registrasi-ulang.data');
        Route::get('registrasi-ulang/{id}', 'show')->name('akademik.registrasi-ulang.show');
        Route::post('registrasi-ulang/download/{title}', 'downloadExcel')->name('akademik.registrasi-ulang.download');
    });
});
