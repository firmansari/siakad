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
            $table->string('slta_jenis', 3)->nullable()->change();
            $table->string('slta_jurusan', 50)->nullable()->change();
            $table->string('slta_nama', 50)->nullable()->change();
            $table->text('slta_alamat')->nullable()->change();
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
