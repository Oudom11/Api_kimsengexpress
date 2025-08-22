<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingDetail extends Model
{
    use HasFactory;

    protected $primaryKey = 'BookingDetail_id';

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'Booking_id', 'Booking_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'BookingDetail_id', 'BookingDetail_id');
    }

    public function histories()
    {
        return $this->hasMany(History::class, 'BookingDetail_id', 'BookingDetail_id');
    }
}
