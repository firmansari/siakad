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
        Schema::create('registrasi_ulang', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 50);
            $table->string('semester_code')->comment('20252');
            $table->integer('semester');
            $table->string('prodi_code');
            $table->string('waktu_kuliah');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrasi_ulang');
    }
};
