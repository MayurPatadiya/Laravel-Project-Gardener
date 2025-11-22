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
        Schema::create('coupons', function (Blueprint $table) {
    $table->id();
    $table->string('code')->unique(); // e.g. SUMMER2025
    $table->string('type'); // 'fixed' or 'percentage'
    $table->decimal('value', 10, 2); // e.g. 10.00
    $table->date('expires_at')->nullable();
    $table->boolean('status')->default(true); // 1=Active, 0=Inactive
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
