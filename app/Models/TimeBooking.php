<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeBooking extends Model
{
    use HasFactory;
    protected $table = 'timebookings';
    protected $primaryKey = 'TimeBooking_id';

    public function scheduleTrips()
    {
        return $this->hasMany(ScheduleTrip::class, 'TimeBooking_id', 'TimeBooking_id');
    }

    protected $fillable = [
        'Start_time',
    ];
}
