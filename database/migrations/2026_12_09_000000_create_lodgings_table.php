<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Directory of Indonesian lodgings from OpenStreetMap. Not bookable, no prices.
        Schema::create('lodgings', function (Blueprint $table) {
            $table->id();
            $table->string('ref', 40)->unique();
            $table->string('name');
            $table->string('kind', 20);
            $table->string('place', 80);
            $table->string('place_key', 80);
            $table->decimal('lat', 9, 6);
            $table->decimal('lon', 9, 6);
            $table->string('address')->nullable();
            $table->string('phone', 60)->nullable();
            $table->string('website')->nullable();
            $table->unsignedTinyInteger('stars')->nullable();
            $table->index(['place_key', 'kind']);
            $table->index('kind');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lodgings');
    }
};
