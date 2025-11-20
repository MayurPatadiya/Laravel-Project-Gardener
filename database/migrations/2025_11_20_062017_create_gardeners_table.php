<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('gardeners', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Link to Users table
        $table->text('bio')->nullable();
        $table->string('experience_level')->nullable();
        $table->decimal('hourly_rate', 8, 2)->nullable();
        $table->json('skills')->nullable(); // Store skills as JSON array
        $table->string('kyc_id_path')->nullable(); // Path to uploaded ID
        $table->string('kyc_address_path')->nullable(); // Path to uploaded address proof
        $table->string('status')->default('pending'); // pending, approved, rejected
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gardeners');
    }
};
