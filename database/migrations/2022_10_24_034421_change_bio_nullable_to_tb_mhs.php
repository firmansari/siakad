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
            $table->string('nik', 16)->nullable()->change();
            $table->integer('anak_ke')->nullable()->change();
            $table->integer('anak_dari')->nullable()->change();
            $table->text('olahraga')->nullable()->change();
            $table->string('olahraga_stt', 2)->nullable()->change();
            $table->text('kesenian')->nullable()->change();
            $table->string('kesenian_stt', 2)->nullable()->change();
            $table->boolean('a_terima_kps')->nullable()->change();
            $table->string('no_kps', 40)->nullable()->change();
            $table->string('jln', 80)->nullable()->change();
            $table->integer('rt')->nullable()->change();
            $table->integer('rw')->nullable()->change();
            $table->string('nm_dsn', 50)->nullable()->change();
            $table->string('ds_kel', 50)->nullable()->change();
            $table->string('kode_pos', 5)->nullable()->change();
            $table->string('id_stt_tmp_tinggal', 3)->nullable()->change();
            $table->integer('id_alat_transport')->nullable()->change();
            $table->string('telepon_rumah', 20)->nullable()->change();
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
