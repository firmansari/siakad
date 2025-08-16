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
        Schema::create('pmb_import_logs', function (Blueprint $table) {
            $table->id();
            $table->string('no_formulir');
            $table->string('nim');
            $table->text('description');
            $table->foreignId('user_id')->constrained('gici_users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pmb_import_logs');
    }
};
