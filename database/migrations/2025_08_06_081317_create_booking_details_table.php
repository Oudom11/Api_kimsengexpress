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
    


         Schema::create('booking_details', function (Blueprint $table) {
            $table->id('BookingDetail_id');
            $table->unsignedBigInteger('Booking_id');
            $table->decimal('price', 10, 2);
            $table->integer('passenger_count')->default(1);
            $table->decimal('amount', 10, 2)->storedAs('price * passenger_count');

            $table->foreign('Booking_id')->references('Booking_id')->on('bookings')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_details');
    }
};
