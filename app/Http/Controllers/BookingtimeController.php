<?php

namespace App\Http\Controllers;

use App\Models\TimeBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingtimeController extends Controller
{
    public function index()
    {

        $timeBookings = DB::table('timebookings')->get();
        // $bookingTimes = TimeBooking::all();
        return response()->json($timeBookings);
    }
}
