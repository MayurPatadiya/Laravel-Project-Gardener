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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->integer('bookings')->default(0);
            $table->decimal('total_spent', 10, 2)->default(0);
            $table->enum('status', ['active', 'inactive', 'pending'])->default('active');
            $table->string('avatar')->nullable();
            $table->date('joined_date');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('customers');
    }
};
