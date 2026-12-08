<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('hotel_bookings', function (Blueprint $table) {
            $table->string('hotel_address')->nullable();
            $table->string('hotel_phone')->nullable();
            $table->string('checkin_time', 20)->nullable();
            $table->string('checkout_time', 20)->nullable();
            $table->string('payment_method', 20)->nullable(); // simulated
        });
    }

    public function down()
    {
        Schema::table('hotel_bookings', function (Blueprint $table) {
            $table->dropColumn(['hotel_address', 'hotel_phone', 'checkin_time', 'checkout_time', 'payment_method']);
        });
    }
};
