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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->string('account_type')->default('guest'); // guest or registered
            $table->string('service_type');
            $table->text('address');
            $table->date('booking_date');
            $table->string('time_slot');
            $table->json('addons')->nullable(); // Stores array of addons
            $table->decimal('total_price', 10, 2);
            $table->string('payment_method');
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};
