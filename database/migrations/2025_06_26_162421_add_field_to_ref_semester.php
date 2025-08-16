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
        Schema::table('ref_semester', function (Blueprint $table) {
            $table->date('tgl_mulai_krs')->nullable();
            $table->date('tgl_selesai_krs')->nullable();
            $table->date('tgl_mulai_nilai')->nullable();
            $table->date('tgl_selesai_nilai')->nullable();
            $table->date('tgl_mulai_akt_mhs')->nullable();
            $table->date('tgl_selesai_akt_mhs')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ref_semester', function (Blueprint $table) {
            $table->dropColumn('tgl_mulai_krs');
            $table->dropColumn('tgl_selesai_krs');
            $table->dropColumn('tgl_mulai_nilai');
            $table->dropColumn('tgl_selesai_nilai');
            $table->dropColumn('tgl_mulai_akt_mhs');
            $table->dropColumn('tgl_selesai_akt_mhs');
        });
    }
};
