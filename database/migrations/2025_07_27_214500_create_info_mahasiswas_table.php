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
        Schema::create('info_mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 50)->unique();
            $table->string('name');
            $table->char('gender', 1)->comment('L/P');
            $table->string('place_dob');
            $table->date('dob');
            $table->string('phone');
            $table->string('phone2')->nullable();
            $table->string('email');
            $table->string('address');
            $table->string('office_name')->nullable();
            $table->string('office_address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('info_mahasiswa');
    }
};
