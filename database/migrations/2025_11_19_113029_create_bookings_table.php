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
    {Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->enum('account_type', ['guest', 'registered']);
            $table->string('service_type');
            $table->text('address');
            $table->date('booking_date');
            $table->string('time_slot');
            $table->json('addons')->nullable();
            $table->decimal('total_price', 8, 2);
            $table->string('payment_method');
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->enum('status', ['pending_payment', 'confirmed', 'payment_failed', 'cancelled'])->default('pending_payment');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bookings');
    }
};
