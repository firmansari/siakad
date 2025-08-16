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
        Schema::table('nilai_smt_mhs', function (Blueprint $table) {
            $table->decimal('nilai_cp_1')->nullable();
            $table->decimal('nilai_cp_2')->nullable();
            $table->decimal('nilai_cp_3')->nullable();
            $table->decimal('nilai_cp_4')->nullable();
            $table->decimal('nilai_cp_rata')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('nilai_smt_mhs', function (Blueprint $table) {
            $table->dropColumn('nilai_cp_1');
            $table->dropColumn('nilai_cp_2');
            $table->dropColumn('nilai_cp_3');
            $table->dropColumn('nilai_cp_4');
            $table->dropColumn('nilai_cp_rata');
        });
    }
};
