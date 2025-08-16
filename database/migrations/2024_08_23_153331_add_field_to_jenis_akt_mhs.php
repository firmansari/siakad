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
        Schema::table('jenis_akt_mhs', function (Blueprint $table) {
            $table->integer('untuk_kampus_merdeka')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jenis_akt_mhs', function (Blueprint $table) {
            $table->dropColumn('untuk_kampus_merdeka');
        });
    }
};
