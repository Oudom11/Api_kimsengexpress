<?php

namespace App\Http\Controllers;

use App\Models\Seat;
use Illuminate\Http\Request;

class SeatController extends Controller
{
    public function index()
    {
        $seats = Seat::all();
        return response()->json($seats);
    }

    public function updateAvailability(Request $request, $id)
{
    $seat = Seat::find($id);
    if (!$seat) {
        return response()->json(['error' => 'Seat not found'], 404);
    }

    $seat->Is_available = $request->input('Is_available', $seat->Is_available);
    $seat->save();

    return response()->json(['message' => 'Seat updated', 'seat' => $seat]);
}


public function updateByName(Request $request, $seatNumber)
{
    $seat = Seat::where('Seat_number', $seatNumber)->first();

    if (!$seat) {
        return response()->json(['message' => 'Seat not found'], 404);
    }

    $seat->Is_available = $request->Is_available ?? $seat->Is_available;
    $seat->save();

    return response()->json($seat);
}





}
