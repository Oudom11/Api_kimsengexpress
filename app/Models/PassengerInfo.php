<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PassengerInfo extends Model
{
     use HasFactory;
    protected $table = 'passenger_info';
    protected $primaryKey = 'Passenger_id';

    protected $fillable = ['firstname','lastname', 'phone', 'email', 'user_id'];


    public function bookings()
    {
        return $this->hasMany(Booking::class, 'Passenger_id', 'Passenger_id');
    }
}
