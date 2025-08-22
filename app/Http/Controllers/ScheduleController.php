<?php

namespace App\Http\Controllers;

use App\Models\ScheduleTrip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ScheduleController extends Controller
{
  public function index()
    {
        $scheduleTrips = DB::table('schedule_trips')->get();

        return response()->json($scheduleTrips);
    }

    // Get a single schedule trip
  public function show($id)
{
  $scheduleTrip = ScheduleTrip::with([
    'route.fromCity',  // correct: route has fromCity
    'route.toCity',    // correct: route has toCity
    'vehicleType',
    'seat',
    'tripType',
    'timeBooking'
])->findOrFail($id);

    return response()->json($scheduleTrip);
}

    // Create a new schedule trip
    // public function store(Request $request)
    // {
    //     $data = $request->validate([
    //         'Route_id' => 'required|exists:routes,Route_id',
    //         'VehicleType_id' => 'required|exists:vehicle_types,VehicleType_id',
    //         'Seat_id' => 'required|exists:seats,Seat_id',
    //         'TripType_id' => 'required|exists:trip_types,TripType_id',
    //         'TimeBooking_id' => 'required|exists:time_bookings,TimeBooking_id',
    //     ]);

    //     $scheduleTrip = ScheduleTrip::create($data);

    //     return response()->json($scheduleTrip, 201);
    // }

   public function store(Request $request)
{
    try {
        // ✅ Validation
        $request->validate([
            'from_city'     => 'required|string|exists:cities,City_name',
            'to_city'       => 'required|string|exists:cities,City_name',
            'vehicle_name'  => 'required|string|exists:vehicle_types,Vehicle_name',
            'seat_number'   => 'required|string|exists:seats,Seat_number',
            'trip_name'     => 'required|string|exists:trip_types,Trip_name',
            'start_time'    => 'required|string|exists:timebookings,Start_time',
        ]);

        // ✅ Resolve IDs from names
        $fromCityId   = \App\Models\City::where('City_name', $request->from_city)->value('City_id');
        $toCityId     = \App\Models\City::where('City_name', $request->to_city)->value('City_id');

        $route = \App\Models\Route::where('From_city_id', $fromCityId)
            ->where('To_city_id', $toCityId)
            ->firstOrFail();

        $vehicleTypeId = \App\Models\VehicleType::where('Vehicle_name', $request->vehicle_name)->value('VehicleType_id');
        $seatId        = \App\Models\Seat::where('Seat_number', $request->seat_number)->value('Seat_id');
        $tripTypeId    = \App\Models\TripType::where('Trip_name', $request->trip_name)->value('TripType_id');
        $timeBookingId = \App\Models\TimeBooking::where('Start_time', $request->start_time)->value('TimeBooking_id');

        // ✅ Log incoming data for debugging
        Log::info('Incoming ScheduleTrip POST:', $request->all());
        Log::info('Resolved IDs', [
            'from_city_id'   => $fromCityId,
            'to_city_id'     => $toCityId,
            'route_id'       => $route->Route_id,
            'vehicleType_id' => $vehicleTypeId,
            'seat_id'        => $seatId,
            'tripType_id'    => $tripTypeId,
            'timeBooking_id' => $timeBookingId
        ]);

        // ✅ Create new ScheduleTrip
        $scheduleTrip = \App\Models\ScheduleTrip::create([
            'Route_id'        => $route->Route_id,
            'VehicleType_id'  => $vehicleTypeId,
            'Seat_id'         => $seatId,
            'TripType_id'     => $tripTypeId,
            'TimeBooking_id'  => $timeBookingId,
        ]);

        Log::info('Created ScheduleTrip record:', $scheduleTrip->toArray());

        // ✅ Load relationships so names are returned in API response
        $scheduleTrip->load([
            'route.fromCity', 
            'route.toCity', 
            'vehicleType', 
            'seat', 
            'tripType', 
            'timeBooking'
        ]);

        return response()->json($scheduleTrip, 201);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json(['error' => 'Resource not found'], 404);
    }
}

    // Update a schedule trip
    public function update(Request $request, $id)
    {
        $scheduleTrip = ScheduleTrip::findOrFail($id);

        $data = $request->validate([
            'Route_id' => 'exists:routes,Route_id',
            'VehicleType_id' => 'exists:vehicle_types,VehicleType_id',
            'Seat_id' => 'exists:seats,Seat_id',
            'TripType_id' => 'exists:trip_types,TripType_id',
            'TimeBooking_id' => 'exists:timebookings,TimeBooking_id',
        ]);

        $scheduleTrip->update($data);

        return response()->json($scheduleTrip);
    }

    // Delete a schedule trip
    public function destroy($id)
    {
        $scheduleTrip = ScheduleTrip::findOrFail($id);
        $scheduleTrip->delete();

        return response()->json(['message' => 'Schedule trip deleted successfully.']);
    }
}
