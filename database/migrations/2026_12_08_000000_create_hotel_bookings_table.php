<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('hotel_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->uuid('reference')->unique(); // our idempotency key at the provider
            $table->string('provider_booking_id')->nullable();
            $table->string('confirmation_code')->nullable();
            $table->string('hotel_id');
            $table->string('hotel_name');
            $table->string('room_name');
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedTinyInteger('adults');
            $table->decimal('price', 15, 2);
            $table->string('currency', 3);
            $table->boolean('refundable')->default(false);
            $table->string('guest_name');
            $table->string('guest_email');
            $table->string('guest_phone');
            $table->string('status', 20);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hotel_bookings');
    }
};
