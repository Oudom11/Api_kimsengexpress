<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
   use HasFactory;

    protected $primaryKey = 'Payment_id';

    public function bookingDetail()
    {
        return $this->belongsTo(BookingDetail::class, 'BookingDetail_id', 'BookingDetail_id');
    }
}
