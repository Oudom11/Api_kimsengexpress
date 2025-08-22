<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
   use HasFactory;

    protected $primaryKey = 'Seat_id';

    public function scheduleTrips()
    {
        return $this->hasMany(ScheduleTrip::class, 'Seat_id', 'Seat_id');
    }
    protected $fillable = ['Seat_id', 'Is_available', 'Seat_number'];
}
