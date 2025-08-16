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
        Schema::table('kelas_kuliah', function (Blueprint $table) {
            $table->string('id_kurikulum_sp', 50)->nullable();
            $table->char('thn_angkatan', 4)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('kelas_kuliah', function (Blueprint $table) {
            $table->dropColumn('id_kurikulum_sp');
            $table->dropColumn('thn_angkatan');
        });
    }
};
