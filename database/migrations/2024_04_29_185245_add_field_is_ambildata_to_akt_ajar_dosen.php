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
        Schema::table('akt_ajar_dosen', function (Blueprint $table) {
            $table->boolean('is_ambildata')->nullable()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('akt_ajar_dosen', function (Blueprint $table) {
            $table->dropColumn('is_ambildata');
        });
    }
};
