<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
     use HasFactory;

    protected $primaryKey = 'City_id';

    public function fromRoutes()
    {
        return $this->hasMany(Route::class, 'From_city_id', 'City_id');
    }

    public function toRoutes()
    {
        return $this->hasMany(Route::class, 'To_city_id', 'City_id');
    }

    protected $fillable = ['City_name'];

}
