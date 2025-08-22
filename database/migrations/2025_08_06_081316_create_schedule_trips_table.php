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
        Schema::create('schedule_trips', function (Blueprint $table) {
            $table->id('ScheduleTrip_id');
            $table->unsignedBigInteger('Route_id');
            $table->unsignedBigInteger('VehicleType_id');
            $table->unsignedBigInteger('Seat_id');
            $table->unsignedBigInteger('TripType_id');
            $table->unsignedBigInteger('TimeBooking_id');

            $table->foreign('Route_id')->references('Route_id')->on('routes')->onDelete('cascade');
            $table->foreign('VehicleType_id')->references('VehicleType_id')->on('vehicle_types')->onDelete('cascade');
            $table->foreign('Seat_id')->references('Seat_id')->on('seats')->onDelete('cascade');
            $table->foreign('TripType_id')->references('TripType_id')->on('trip_types')->onDelete('cascade');
            $table->foreign('TimeBooking_id')->references('TimeBooking_id')->on('timebookings')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedule_trips');
    }
};
