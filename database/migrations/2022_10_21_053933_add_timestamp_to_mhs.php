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
            $table->date('tgl_masuk')->nullable()->change();
            $table->date('tgl_lulus')->nullable()->change();
            $table->date('tgl_lahir_ayah')->nullable()->change();
            $table->date('tgl_lahir_ibu')->nullable()->change();
            $table->date('tgl_lahir_wali')->nullable()->change();
            $table->nullableTimestamps();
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
            $table->dropTimestamps();
        });
    }
};
