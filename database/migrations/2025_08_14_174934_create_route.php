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
         Schema::create('routes', function (Blueprint $table) {
            $table->id('Route_id');
            $table->unsignedBigInteger('From_city_id');
            $table->unsignedBigInteger('To_city_id');
            $table->time('Arrival_time');
            $table->string('Duration');

            $table->foreign('From_city_id')->references('City_id')->on('cities')->onDelete('cascade');
            $table->foreign('To_city_id')->references('City_id')->on('cities')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};
