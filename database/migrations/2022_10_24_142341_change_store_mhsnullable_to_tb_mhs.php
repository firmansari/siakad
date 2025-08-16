<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tb_mhs', function (Blueprint $table) {
            $table->string('pass', 32)->nullable()->change();
            $table->string('pass2', 32)->nullable()->change();
            $table->boolean('pass_send')->nullable()->change();
            $table->integer('id_group')->nullable()->change();
            $table->integer('id_grup_keuangan')->nullable()->change();
            $table->string('dos_pa')->nullable()->change();
            $table->string('kd_prodi', 5)->nullable()->change();
            $table->text('alamat')->nullable()->change();
            $table->string('alamat_kota', 50)->nullable()->change();
            $table->string('alamat_id_provinsi', 3)->nullable()->change();
            $table->string('id_stt_nikah', 3)->nullable()->change();
            $table->string('id_stt_tmp_tinggal', 3)->nullable()->change();
            $table->string('id_stt_kerja', 2)->nullable()->change();
            $table->string('nm_perusahaan', 30)->nullable()->change();
            $table->text('almt_perusahaan')->nullable()->change();
            $table->string('tlp_perusahaan', 15)->nullable()->change();
            $table->string('penghasilan', 2)->nullable()->change();
            $table->char('thn_masuk', 4)->nullable()->change();
            $table->char('thn_angkatan', 4)->nullable()->change();
            $table->string('smt_masuk', 5)->nullable()->change();
            $table->string('smt_aktif', 2)->nullable()->change();
            $table->string('bts_studi', 5)->nullable()->change();
            $table->string('id_pend_akhir')->nullable()->change();
            $table->string('id_stt_aktif', 1)->nullable()->change();
            $table->string('id_jns_keluar', 3)->nullable()->change();
            $table->char('id_stt_awal', 1)->nullable()->change();
            $table->integer('sks_setara')->nullable()->change();
            $table->string('nim_asal', 15)->nullable()->change();
            $table->string('id_pti_asal', 6)->nullable()->change();
            $table->string('id_jenjang_asal', 1)->nullable()->change();
            $table->string('id_prodi_asal', 5)->nullable()->change();
            $table->string('id_biaya_studi', 2)->nullable()->change();
            $table->string('foto1', 50)->nullable()->change();
            $table->string('foto2', 50)->nullable()->change();
            $table->string('foto3', 50)->nullable()->change();
            $table->boolean('akses_login')->nullable()->change();
            $table->boolean('akses_frs')->nullable()->change();
            $table->integer('id_kk')->nullable()->change();
            $table->string('id_sp', 50)->nullable()->change();
            $table->char('id_wil', 8)->nullable()->change();
            $table->string('telepon_seluler', 20)->nullable()->change();
            
            $table->integer('id_jenjang_pendidikan_ayah')->nullable()->change();
            $table->integer('id_pekerjaan_ayah')->nullable()->change();
            $table->integer('id_penghasilan_ayah')->nullable()->change();
            $table->integer('id_kebutuhan_khusus_ayah')->nullable()->change();

            $table->integer('id_jenjang_pendidikan_ibu')->nullable()->change();
            $table->integer('id_pekerjaan_ibu')->nullable()->change();
            $table->integer('id_penghasilan_ibu')->nullable()->change();
            $table->integer('id_kebutuhan_khusus_ibu')->nullable()->change();

            $table->integer('id_jenjang_pendidikan_wali')->nullable()->change();
            $table->integer('id_pekerjaan_wali')->nullable()->change();
            $table->integer('id_penghasilan_wali')->nullable()->change();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tb_mhs', function (Blueprint $table) {
            //
        });
    }
};
