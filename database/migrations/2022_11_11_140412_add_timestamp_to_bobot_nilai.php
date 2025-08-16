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
        Schema::table('bobot_nilai', function (Blueprint $table) {
            $table->nullableTimestamps();

            $table->dateTime('last_update')->nullable()->change();
            $table->dateTime('last_sync')->nullable()->change();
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
        Schema::table('bobot_nilai', function (Blueprint $table) {
            $table->dropTimestamps();
        });
    }
};
