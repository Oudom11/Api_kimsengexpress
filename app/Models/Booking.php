<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $table = 'bookings';
    protected $primaryKey = 'Booking_id';

    protected $fillable = [
        'User_id',
        'Passenger_id',
        'ScheduleTrip_id',
        'Booking_date',
        'passenger',
        'returndate'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'User_id', 'id');
            
    }

    public function passenger()
    {
        return $this->belongsTo(PassengerInfo::class, 'Passenger_id', 'Passenger_id');
    }

    public function scheduleTrip()
    {
        return $this->belongsTo(ScheduleTrip::class, 'ScheduleTrip_id', 'ScheduleTrip_id');
    }

    public function bookingDetails()
    {
        return $this->hasMany(BookingDetail::class, 'Booking_id', 'Booking_id');
    }
}
