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
       Schema::create('schedules', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->date('date');
    $table->json('time_slots')->nullable();
    $table->json('break_slots')->nullable();
    $table->string('status')->default('active');

    // If gardeners are users
    $table->unsignedBigInteger('gardener_id')->nullable();
    $table->foreign('gardener_id')->references('id')->on('users')->onDelete('set null');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
