<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;

class ScheduleTrip extends Model
{
    use HasFactory;
    protected $table = 'schedule_trips';
    protected $primaryKey = 'ScheduleTrip_id';


    protected $fillable = [
        'ScheduleTrip_id',
        'Route_id',
        'VehicleType_id',
        'Seat_id',
        'TripType_id',
        'TimeBooking_id',
];


    public function route()
    {
        return $this->belongsTo(Route::class, 'Route_id', 'Route_id');
    }

    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class, 'VehicleType_id', 'VehicleType_id');
    }

    public function seat()
    {
        return $this->belongsTo(Seat::class, 'Seat_id', 'Seat_id');
    }

    public function tripType()
    {
        return $this->belongsTo(TripType::class, 'TripType_id', 'TripType_id');
    }

    public function timeBooking()
    {
        return $this->belongsTo(TimeBooking::class, 'TimeBooking_id', 'TimeBooking_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'ScheduleTrip_id', 'ScheduleTrip_id');
    }





}
