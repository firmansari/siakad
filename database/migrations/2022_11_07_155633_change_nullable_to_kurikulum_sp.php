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
        Schema::table('kurikulum_sp', function (Blueprint $table) {
            $table->nullableTimestamps();
            $table->dateTime('last_update')->nullable()->change();
            $table->boolean('soft_delete')->nullable()->change();
            $table->dateTime('last_sync')->nullable()->change();
            $table->char('id_updater', 36)->nullable()->change();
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
        Schema::table('kurikulum_sp', function (Blueprint $table) {
            $table->dropTimestamps();
        });
    }
};
