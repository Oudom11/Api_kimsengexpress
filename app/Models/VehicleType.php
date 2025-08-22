<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VehicleType extends Model
{
   

 use HasFactory;

    protected $primaryKey = 'VehicleType_id';

    public function scheduleTrips()
    {
        return $this->hasMany(ScheduleTrip::class, 'VehicleType_id', 'VehicleType_id');
    }
}
