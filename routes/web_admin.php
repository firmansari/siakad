<?php

use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DosenController;
use App\Http\Controllers\Admin\KelasKuliahController;
use App\Http\Controllers\Admin\KomponenNilaiController;
use App\Http\Controllers\Admin\KurikulumController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\Admin\NilaiPerkuliahanController;
use App\Http\Controllers\Admin\PenugasanDosenController;
use App\Http\Controllers\Admin\RegAkademikController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SkalaNilaiController;
use App\Http\Controllers\Admin\TranskripNilaiController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UserMhsController;
use App\Http\Controllers\Feeder\LogImportController;
use App\Http\Controllers\Feeder\SettingController as FeederSettingController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'check.user:superadmin'])->group(function() {
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    # Data Master
    Route::prefix('data-master')->group(function() {
        // Program Studi
        Route::controller(App\Http\Controllers\Admin\ProgramStudiController::class)->group(function() {
            Route::get('program-studi', 'index')->name('admin.programStudi.index');
            Route::get('program-studi/data-for-select', 'dataForSelect')->name('admin.programStudi.dataForSelect');
        });

        // Mata Kuliah
        Route::controller(MataKuliahController::class)->name('admin.mataKuliah.')->group(function() {
            Route::get('mata-kuliah', 'index')->name('index');
            Route::post('mata-kuliah', 'store')->name('store');
            Route::post('mata-kuliah/{id}/update-command', 'updateCommand')->name('updateCommand');
            Route::put('mata-kuliah/{id}', 'update')->name('update');

            Route::post('mata-kuliah/print/{title}', 'print')->name('print');
            Route::post('mata-kuliah/download/{title}', 'download')->name('download');
        });

        // Kurikulum
        Route::controller(KurikulumController::class)->name('admin.kurikulum.')->group(function() {
            Route::get('kurikulum', 'index')->name('index');
            Route::get('kurikulum/data-list-mk', 'dataListMK')->name('data.listMk');
            Route::post('kurikulum', 'store')->name('store');
            Route::put('kurikulum/{id}', 'update')->name('update');
            Route::get('kurikulum/{id}', 'show')->name('show');
            Route::get('kurikulum/{id}/data-matkul', 'dataMataKuliah')->name('data.mataKuliah');
            Route::put('kurikulum/{id}', 'update')->name('update');
            Route::post('kurikulum/{id}/store-mk', 'storeMk')->name('store.mk');
            Route::delete('kurikulum/{id}/{id_mk}', 'destroyMk')->name('delete.mk');
            Route::delete('kurikulum/{id}', 'destroy')->name('destroy');

            Route::post('kurikulum/print/{title}', 'print')->name('print');
            Route::post('kurikulum/download/{title}', 'download')->name('download');
        });

        // Komponen Nilai
        Route::controller(KomponenNilaiController::class)->name('admin.komponenNilai.')->group(function() {
            Route::get('komponen-nilai', 'index')->name('index');
            Route::post('komponen-nilai', 'store')->name('store');
            Route::put('komponen-nilai/{id}', 'update')->name('update');
            Route::delete('komponen-nilai/{id}', 'destroy')->name('delete');
        });

        // Skala Nilai
        Route::controller(SkalaNilaiController::class)->name('admin.skalaNilai.')->group(function() {
            Route::get('skala-nilai', 'index')->name('index');
            Route::post('skala-nilai', 'store')->name('store');
            Route::put('skala-nilai/{id}', 'update')->name('update');
            Route::delete('skala-nilai/{id}', 'destroy')->name('delete');
        });
    });

    # Mahasiswa
    Route::prefix('mahasiswa')->group(function() {
        // Data Mahasiswa
        Route::controller(MahasiswaController::class)->name('admin.mahasiswa.')->group(function() {
            Route::get('mahasiswa', 'index')->name('index');
            Route::post('mahasiswa/data-satuan-pendidikan', 'dataSatuanPendidikan')->name('dataSatuanPendidikan');
            Route::post('mahasiswa/data-active', 'dataActive')->name('dataActive');
            Route::post('mahasiswa/data-prodi', 'dataProdi')->name('dataProdi');
            Route::get('mahasiswa/{id}/data-krs', 'dataKrs')->name('dataKrs');
            Route::get('mahasiswa/{id}/data-nilai', 'dataNilai')->name('dataNilai');
            Route::get('mahasiswa/{id}/data-aktivitas', 'dataAktivitas')->name('dataAktivitas');
            Route::get('mahasiswa/{id}/data-prestasi', 'dataPrestasi')->name('dataPrestasi');
            Route::get('mahasiswa/{id}', 'show')->name('show');
            Route::post('mahasiswa/{id}/update-bio', 'updateBio')->name('updateBio');
            Route::post('mahasiswa/{id}/update-ortu', 'updateOrangTua')->name('updateOrangTua');
            Route::post('mahasiswa/{id}/update-sekolah', 'updateSekolah')->name('updateSekolah');
            Route::post('mahasiswa/{id}/store-history-pendidikan', 'storeHistoryPendidikan')->name('storeHistoryPendidikan');
            Route::put('mahasiswa/{id}/update-history-pendidikan', 'updateHistoryPendidikan')->name('updateHistoryPendidikan');
            Route::delete('mahasiswa/{id}/delete-history-pendidikan', 'deleteHistoryPendidikan')->name('deleteHistoryPendidikan');
            Route::get('mahasiswa/data-pendidikan/{nim}', 'dataPendidikan')->name('dataPendidikan');
            Route::get('mahasiswa/{id}/cetak-krs', 'cetakKrs')->name('cetakKrs');
            Route::get('mahasiswa/{id}/cetak-nilai', 'cetakNilai')->name('cetakNilai');
        });

        // Registrasi Akademik
        Route::controller(RegAkademikController::class)->name('admin.regAkademik.')->group(function() {
            Route::get('registrasi-akademik', 'index')->name('index');
            Route::post('registrasi/store', 'store')->name('store');
            Route::post('registrasi/destroy', 'destroy')->name('delete');
        });
    });

    # Dosen
    Route::prefix('dosen')->group(function() {
        // Data Dosen
        Route::controller(DosenController::class)->name('admin.dosen.')->group(function() {
            Route::get('dosen', 'index')->name('index');
            Route::get('dosen/data-for-select', 'dataForSelect')->name('dataForSelect');
            Route::post('dosen', 'store')->name('store');
            Route::post('dosen', 'generateUser')->name('generateUser');
            Route::get('dosen/{id}', 'show')->name('show');
        });

        // Penugasan Dosen
        Route::controller(PenugasanDosenController::class)->name('admin.dosenpa.')->group(function() {
            Route::get('penugasan', 'index')->name('index');
            Route::get('penugasan/data-dosen', 'dataDosen')->name('data.dosen');
            Route::get('penugasan/data-mhs-prodi', 'dataMhsProdi')->name('data.mhsProdi');
            Route::get('penugasan/{id}', 'show')->name('show');
            Route::get('penugasan/{id}/data-mhs', 'dataMhs')->name('data.mhs');

            Route::post('penugasan', 'store')->name('store');
            Route::post('penugasan/store-mhs', 'storeMhs')->name('store.mhs');
            Route::delete('penugasan/{id}/delete-mhs', 'destroyMhs')->name('destroy.mhs');
        });
    });

    # Akademik
    Route::prefix('akademik')->group(function() {
        // Kelas Perkuliahan
        Route::controller(KelasKuliahController::class)->name('admin.kelasKuliah.')->group(function() {
            Route::get('kelas-kuliah', 'index')->name('index');
            Route::get('kelas-kuliah/data-matkul', 'dataMatKul')->name('dataMatKul');
            Route::get('kelas-kuliah/data-penugasan-dosen', 'dataPenugasanDosen')->name('data.penugasan');
            Route::post('kelas-kuliah', 'store')->name('store');
            Route::get('kelas-kuliah/{id}', 'show')->name('show');
            Route::get('kelas-kuliah/{id}/data-mhs', 'dataMhs')->name('data.mhs');
            Route::get('kelas-kuliah/{id}/data-dosen', 'dataDosen')->name('data.dosen');
            Route::post('kelas-kuliah/{id}/store-pengajaran', 'storePengajaran')->name('store.pengajaran');
            Route::post('kelas-kuliah/{id}/store-mhs', 'storeMhs')->name('store.mhs');
            Route::put('kelas-kuliah/{id}/update', 'update')->name('update');
            Route::put('kelas-kuliah/{id}/update-pengajaran', 'updatePengajaran')->name('update.pengajaran');
            Route::delete('kelas-kuliah/{id}', 'destroy')->name('delete');
            Route::delete('kelas-kuliah/{id}/pengajaran', 'destroyPengajaran')->name('delete.pengajaran');
            Route::delete('kelas-kuliah/{id}/mhs', 'destroyMhs')->name('delete.mhs');
        });

        // Nilai Perkuliahan
        Route::controller(NilaiPerkuliahanController::class)->name('admin.nilaiPerkuliahan.')->group(function() {
            Route::get('nilai-perkuliahan', 'index')->name('index');
            Route::get('nilai-perkuliahan/{id}', 'show')->name('show');
            Route::get('nilai-perkuliahan/{id}/edit-all', 'editAll')->name('editAll');
            Route::post('nilai-perkuliahan/{id}/data', 'dataNilai')->name('data.nilai');
            route::put('nilai-perkuliahan/{id}', 'update')->name('update');
            Route::put('nilai-perkuliahan/{id}/mass-update', 'massUpdate')->name('massUpdate');
        });

        // Transkrip Nilai
        Route::controller(TranskripNilaiController::class)->name('admin.transkrip.')->group(function() {
            Route::get('transkrip-nilai', 'index')->name('index');
            Route::get('transkrip-nilai/{id}', 'show')->name('show');
            Route::get('transkrip-nilai/{id}/print', 'print')->name('print');
            Route::get('transkrip-nilai/{id}/print-ipk', 'printIpk')->name('print.ipk');
        });

        // Set Tahun Akademik
        Route::controller(App\Http\Controllers\Admin\TahunAkademikController::class)->group(function() {
            Route::get('tahun', 'index')->name('admin.tahunAkademik.index');
            Route::post('tahun', 'store')->name('admin.tahunAkademik.store');
            Route::post('tahun/{id}/update', 'update')->name('admin.tahunAkademik.update');
        });
    });

    # Pengaturan
    Route::prefix('pengaturan')->group(function() {
        // Referensi Jabatan
        Route::controller(App\Http\Controllers\Admin\JabatanController::class)->group(function() {
            Route::get('jabatan', 'index')->name('admin.jabatan.index');
        });

        // Referensi Ruangan
        Route::controller(App\Http\Controllers\Admin\RuanganController::class)->group(function() {
            Route::get('ruangan', 'index')->name('admin.ruangan.index');
        });

        // Modul
        Route::controller(App\Http\Controllers\Admin\ModulController::class)->group(function() {
            Route::get('modul', 'index')->name('admin.modul.index');
        });

        // User
        Route::controller(UserController::class)->group(function() {
            Route::get('user-admin', 'index')->name('admin.user.index');
            Route::post('user-admin/data', 'data')->name('admin.user.data');
            Route::post('user-admin', 'store')->name('admin.user.store');
            Route::post('user-admin/{id}/update-command', 'updateCommand')->name('admin.user.updateCmd');
            Route::put('user-admin/{user}', 'update')->name('admin.user.update');
            Route::post('user-admin/print/{title}', 'print')->name('admin.user.print');
            Route::post('user-admin/download/{title}', 'download')->name('admin.download.print');

            Route::get('user-dosen', 'indexDosen')->name('admin.user.indexDosen');
        });

        // User Mahasiswa
        Route::controller(UserMhsController::class)->name('admin.usermhs.')->group(function() {
            Route::get('user-mahasiswa', 'index')->name('index');
            Route::get('user-mahasiswa/data-mhs-aktif', 'dataMhsAktif')->name('data.mhsAktif');
            Route::post('user-mahasiswa/data', 'data')->name('data');
            Route::post('user-mahasiswa', 'store')->name('store');
            Route::post('user-mahasiswa/store-bulk', 'storeBulk')->name('storeBulk');
        });

        // Role
        Route::controller(RoleController::class)->name('admin.roles.')->group(function() {
            Route::get('roles', 'index')->name('index');
            Route::get('roles/data-permission', 'dataPermission')->name('data.permission');
            Route::post('roles', 'store')->name('store');
            Route::get('roles/{id}', 'show')->name('show');
            Route::put('roles/{id}', 'update')->name('update');
            Route::put('roles/{id}/permission', 'updatePermission')->name('update.permission');
            Route::delete('roles/{id}', 'destroy')->name('delete');
            Route::delete('roles/{id}/permission', 'destroyPermission')->name('delete.permission');
        });

        // Setting Feeder
        Route::controller(FeederSettingController::class)->name('admin.feedersetting.')->group(function() {
            Route::get('feeder-setting', 'index')->name('index');
            Route::put('feeder-setting', 'update')->name('update');
        });
    });

    # Feeder
    Route::prefix('feeder')->name('feeder.')->group(function() {
        // Data Master
        Route::controller(App\Http\Controllers\Feeder\DataMasterController::class)->group(function() {
            Route::get('data-master', 'index')->name('dataMaster.index');
            Route::post('data-master/sync', 'sync')->name('dataMaster.sync');
        });

        // Mahasiswa
        Route::controller(App\Http\Controllers\Feeder\MahasiswaController::class)->group(function() {
            Route::get('mahasiswa', 'index')->name('mahasiswa.index');
            Route::post('mahasiswa/ambil-data', 'ambilData')->name('mahasiswa.ambilData');
            Route::get('mahasiswa/count-all', 'countMhs')->name('mahasiswa.count');
            Route::post('mahasiswa/kirim-feeder', 'kirimFeeder')->name('mahasiswa.kirimFeeder');
            Route::post('mahasiswa/{id}/sync-item', 'syncItem')->name('mahasiswa.syncItem');
            Route::delete('mahasiswa/{id}', 'hapus')->name('mahasiswa.delete');
        });

        // Kelas Perkuliahan
        Route::controller(App\Http\Controllers\Feeder\KelasKuliahController::class)->group(function() {
            Route::get('kelas-kuliah', 'index')->name('kelasKuliah.index');
            Route::post('kelas-kuliah/ambil-data', 'ambilData')->name('kelasKuliah.ambilData');
            Route::post('kelas-kuliah/kirim-feeder', 'kirimFeeder')->name('kelasKuliah.kirimFeeder');
            Route::post('kelas-kuliah/{id}/sync-item', 'syncItem')->name('kelasKuliah.syncItem');
        });

        // KRS
        Route::controller(App\Http\Controllers\Feeder\KRSController::class)->group(function() {
            Route::get('krs', 'index')->name('krs.index');
            Route::post('krs/ambil-data', 'ambilData')->name('krs.ambilData');
            Route::post('krs/kirim-feeder', 'kirimFeeder')->name('krs.kirimFeeder');
            Route::post('krs/{id}/sync-item', 'syncItem')->name('krs.syncItem');
        });

        // Dosen Ajar
        Route::controller(App\Http\Controllers\Feeder\DosenAjarController::class)->group(function() {
            Route::get('dosen-ajar', 'index')->name('dosenAjar.index');
            Route::post('dosen-ajar/ambil-data', 'ambilData')->name('dosenAjar.ambilData');
            Route::post('dosen-ajar/kirim-feeder', 'kirimFeeder')->name('dosenAjar.kirimFeeder');
            Route::post('dosen-ajar/{id}/sync-item', 'syncItem')->name('dosenAjar.syncItem');
        });

        // Nilai Per Semester
        Route::controller(App\Http\Controllers\Feeder\NilaiController::class)->group(function() {
            Route::get('nilai', 'index')->name('nilai.index');
            Route::post('nilai/jumlah-ambil-data', 'getJumlahAmbilData')->name('nilai.jumlahAmbilData');
            Route::post('nilai/ambil-data', 'ambilData')->name('nilai.ambilData');
            Route::post('nilai/kirim-feeder', 'kirimFeeder')->name('nilai.kirimFeeder');
            Route::post('nilai/{id}/sync-item', 'syncItem')->name('nilai.syncItem');
        });

        // Nilai Transfer
        Route::controller(App\Http\Controllers\Feeder\NilaiTransferController::class)->group(function() {
            Route::get('nilai-transfer', 'index')->name('nilaiTransfer.index');
        });

        // Aktivitas Mahasiswa
        Route::controller(App\Http\Controllers\Feeder\AktivitasMahasiswaController::class)->group(function() {
            Route::get('aktivitas-mahasiswa', 'index')->name('aktivitasMhs.index');
            Route::post('aktivitas-mahasiswa/ambil-data', 'ambilData')->name('aktivitasMhs.ambilData');
            Route::post('aktivitas-mahasiswa/kirim-feeder', 'kirimFeeder')->name('aktivitasMhs.kirimFeeder');
            Route::post('aktivitas-mahasiswa/{id}/sync-item', 'syncItem')->name('aktivitasMhs.syncItem');
            Route::delete('aktivitas-mahasiswa/{id}', 'hapus')->name('aktivitasMhs.delete');
        });

        // Peserta Aktivitas
        Route::controller(App\Http\Controllers\Feeder\PesertaAktivitasController::class)->group(function() {
            Route::get('peserta-aktivitas', 'index')->name('pesertaAktivitas.index');
            Route::post('peserta-aktivitas/ambil-data', 'ambilData')->name('pesertaAktivitas.ambilData');
            Route::post('peserta-aktivitas/kirim-feeder', 'kirimFeeder')->name('pesertaAktivitas.kirimFeeder');
            Route::post('peserta-aktivitas/{id}/sync-item', 'syncItem')->name('pesertaAktivitas.syncItem');
            Route::delete('peserta-aktivitas/{id}', 'hapus')->name('pesertaAktivitas.delete');
        });

        // Pembimbing & Penguji
        Route::controller(App\Http\Controllers\Feeder\DosenPembimbingPengujiController::class)->group(function() {
            Route::get('pembimbing-penguji', 'index')->name('pembimbingPenguji.index');
            Route::post('pembimbing-penguji/ambil-data-pembimbing', 'ambilDataPembimbing')->name('pembimbingPenguji.ambilData.pembimbing');
            Route::post('pembimbing-penguji/ambil-data-penguji', 'ambilDataPenguji')->name('pembimbingPenguji.ambilData.penguji');
            Route::post('pembimbing-penguji/kirim-feeder', 'kirimFeeder')->name('pembimbingPenguji.kirimFeeder');
            Route::post('pembimbing-penguji/{id}/sync-item', 'syncItem')->name('pembimbingPenguji.syncItem');
            Route::delete('pembimbing-penguji/{id}', 'hapus')->name('pembimbingPenguji.delete');
        });

        // Log Import
        Route::controller(LogImportController::class)->name('log-import.')->group(function() {
            Route::get('log-import', 'index')->name('index');
        });
    });

    # Client User
    Route::prefix('client')->name('admin.client.')->group(function() {
        Route::controller(ClientController::class)->group(function() {
            Route::get('/','index')->name('index');
        });
    });
});
