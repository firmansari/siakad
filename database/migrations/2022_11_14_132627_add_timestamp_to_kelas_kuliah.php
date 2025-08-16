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
            $table->nullableTimestamps();
            $table->integer('a_selenggara_pditt')->nullable()->change();
            $table->integer('a_pengguna_pditt')->nullable()->change();
            $table->decimal('kuota_pditt')->nullable()->change();
            $table->dateTime('last_update')->nullable()->change();
            $table->dateTime('last_sync')->nullable()->change();
            $table->char('id_updater', 36)->nullable()->change();
            $table->bigInteger('csf')->nullable()->change();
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
            $table->dropTimestamps();
        });
    }
};
