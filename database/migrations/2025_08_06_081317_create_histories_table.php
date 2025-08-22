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
     Schema::create('histories', function (Blueprint $table) {
            $table->id('History_id');
            $table->unsignedBigInteger('BookingDetail_id');
            $table->text('status');
            $table->timestamps();

            $table->foreign('BookingDetail_id')->references('BookingDetail_id')->on('booking_details')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('histories');
    }
};
