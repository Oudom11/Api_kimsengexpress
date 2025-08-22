<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripType extends Model

   
{
    use HasFactory;

    protected $primaryKey = 'TripType_id';

    public function scheduleTrips()
    {
        return $this->hasMany(ScheduleTrip::class, 'TripType_id', 'TripType_id');
    }
}
