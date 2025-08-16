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
        Schema::create('input_nilais', function (Blueprint $table) {
            $table->id();
            $table->char('id_kls', 36);
            $table->unsignedBigInteger('user_id');
            $table->dateTime('submit_date');
            $table->dateTime('approve_date')->nullable();
            $table->unsignedBigInteger('approve_by')->nullable();
            $table->tinyInteger('status')->default(0)->comment('0 = draft, 5 = submit, 10 = approve');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('input_nilais');
    }
};
