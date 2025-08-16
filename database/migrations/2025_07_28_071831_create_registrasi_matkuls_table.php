<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('registrasi_matkul', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registrasi_ulang_id')->constrained('registrasi_ulang');
            $table->string('id_mk');
            $table->string('kode_mk');
            $table->string('nama_mk');
            $table->integer('semester');
            $table->integer('jumlah_sks');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrasi_matkuls');
    }
};
