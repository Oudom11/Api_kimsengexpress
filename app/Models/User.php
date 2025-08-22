<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
   use HasFactory , HasApiTokens, Notifiable;

   protected $table = 'users'; // your actual table name
   protected $primaryKey = 'id'; // your actual PK
    public $incrementing = true;       // if it's auto-increment
    protected $keyType = 'int'; 

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'User_id', 'id');
    }

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'password',
    ];

   
    protected $hidden = [
        'password',
        'remember_token',
    ];

 
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

  
}
