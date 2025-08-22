<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
   use HasFactory;

    protected $primaryKey = 'Route_id';

    public function fromCity()
    {
        return $this->belongsTo(City::class, 'From_city_id', 'City_id');
    }

    public function toCity()
    {
        return $this->belongsTo(City::class, 'To_city_id', 'City_id');
    }

    public function scheduleTrips()
    {
        return $this->hasMany(ScheduleTrip::class, 'Route_id', 'Route_id');
    }

    protected $fillable = [
        'From_city_id',
        'To_city_id',
        'Arrival_time',
        'Duration',
        'Price'
    ];
}
