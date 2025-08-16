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
        Schema::table('akt_ajar_dosen', function (Blueprint $table) {
            $table->nullableTimestamps();

            
            $table->string('id_updater')->nullable()->change();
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
        Schema::table('akt_ajar_dosen', function (Blueprint $table) {
            $table->dropTimestamps();
        });
    }
};
