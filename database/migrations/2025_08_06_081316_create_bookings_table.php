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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id('Booking_id');
            $table->unsignedBigInteger('User_id');
            $table->unsignedBigInteger('Passenger_id');
            $table->unsignedBigInteger('ScheduleTrip_id');
            $table->dateTime('Booking_date');
            $table->string('passenger');
            $table->dateTime('returndate')->nullable();


            $table->foreign('User_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('Passenger_id')->references('Passenger_id')->on('passenger_infos')->onDelete('cascade');
            $table->foreign('ScheduleTrip_id')->references('ScheduleTrip_id')->on('schedule_trips')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
