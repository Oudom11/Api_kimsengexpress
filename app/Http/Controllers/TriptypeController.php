<?php

namespace App\Http\Controllers;

use App\Models\TripType;
use Illuminate\Http\Request;

class TriptypeController extends Controller
{
   public function index()
   {
       $tripTypes = TripType::all();
       return response()->json($tripTypes);
   }
}
