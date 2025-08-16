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
        Schema::table('reg_pd', function (Blueprint $table) {
            $table->char('asal_data_ijazah', 1)->nullable()->default('0')->change();
            $table->dateTime('tgl_create')->nullable()->change();
            $table->integer('a_pernah_paud')->nullable()->default(0)->change();
            $table->integer('a_pernah_tk')->nullable()->default(0)->change();
            $table->integer('soft_delete')->nullable()->default(0)->change();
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
        Schema::table('reg_pd', function (Blueprint $table) {
            //
        });
    }
};
