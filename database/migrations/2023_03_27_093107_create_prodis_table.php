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
        Schema::create('prodis', function (Blueprint $table) {
            $table->id();
            $table->char('id_sms', 36);
            $table->string('nm_lemb', 100);
            $table->string('jenjang', 20);
            $table->char('smt_mulai', 5);
            $table->string('kode_prodi', 10);
            $table->string('sk_selenggara')->nullable();
            $table->date('tgl_sk_selenggara')->nullable();
            $table->integer('sks_lulus')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('prodis');
    }
};
