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
        Schema::table('kategori_kegiatan', function (Blueprint $table) {
            $table->nullableTimestamps();
            $table->dateTime('last_update')->nullable()->change();
            $table->dateTime('last_sync')->nullable()->change();
            $table->decimal('level_kat')->nullable()->change();
            $table->integer('a_aktif')->nullable()->change();
            $table->integer('a_anak_bimb')->nullable()->change();
            $table->integer('a_judul')->nullable()->change();
            $table->integer('a_sk')->nullable()->change();
            $table->integer('a_peer_review')->nullable()->change();
            $table->char('acuan_waktu', 1)->nullable()->change();
            $table->integer('u_bkd')->nullable()->change();
            $table->integer('u_pak')->nullable()->change();
            $table->bigInteger('csf')->nullable()->change();
            $table->integer('id_jns_sdm')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kategori_kegiatan', function (Blueprint $table) {
            $table->dropTimestamps();
        });
    }
};
