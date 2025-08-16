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
            $table->date('tgl_mulai_nilai_s2')->nullable();
            $table->date('tgl_selesai_nilai_s2')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ref_semester', function (Blueprint $table) {
            $table->dropColumn('tgl_mulai_nilai_s2');
            $table->dropColumn('tgl_selesai_nilai_s2');
        });
    }
};
