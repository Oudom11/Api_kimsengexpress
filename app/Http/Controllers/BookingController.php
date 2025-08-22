<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\City;
use App\Models\PassengerInfo;
use App\Models\Route;
use App\Models\ScheduleTrip;
use App\Models\Seat;
use App\Models\TimeBooking;
use App\Models\TripType;
use App\Models\User;
use App\Models\VehicleType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class BookingController extends Controller
{

public function index(){
    $bookings = Booking::with([
        'user',                 // ✅ correct
        'passenger',            // match your model method
        'scheduleTrip.route.fromCity',
        'scheduleTrip.route.toCity',
        'scheduleTrip.vehicleType',
        'scheduleTrip.seat',
       'scheduleTrip.tripType',
        'scheduleTrip.timeBooking',
])->get();

    return response()->json($bookings);
}


   public function store(Request $request)
{
    try {
        // ✅ Validation
        $request->validate([
            'from_city'             => 'required|string',
            'to_city'               => 'required|string',
            'Vehicle_name'          => 'required|string',
            'Seat_number'           => 'required|string',
            'trip_types'            => 'required|string',
            'Start_time'            => 'required|string',
            'passenger_firstname'   => 'required|string',
            'passenger_lastname'    => 'required|string',
            'passenger_phone'       => 'required|string',
            'passenger_email'       => 'required|email',
            'passenger_count'       => 'required|string',
            'returndate'            => 'nullable|date',
            'Arrival_time'          => 'required|string',
            'Duration'              => 'required|string',
        ]);

        // ✅ Lookup cities (case-insensitive)
        $fromCity = City::whereRaw('LOWER(City_name) = ?', [strtolower($request->from_city)])->first();
        $toCity   = City::whereRaw('LOWER(City_name) = ?', [strtolower($request->to_city)])->first();

        if (!$fromCity || !$toCity) {
            return response()->json(['error' => 'City not found'], 422);
        }

        // ✅ Find or create route
        $route = Route::firstOrCreate(
            ['From_city_id' => $fromCity->City_id, 'To_city_id' => $toCity->City_id],
            ['Arrival_time' => $request->Arrival_time, 'Duration' => $request->Duration]
        );

        // ✅ Resolve vehicle, seat, trip type, time booking
        $vehicleType = VehicleType::where('Vehicle_name', $request->Vehicle_name)->firstOrFail();
        $seat        = Seat::where('Seat_number', $request->Seat_number)->firstOrFail();
        $tripType    = TripType::where('Trip_name', $request->trip_types)->firstOrFail();
        $timeBooking = TimeBooking::where('Start_time', $request->Start_time)->firstOrFail();

        // ✅ Ensure schedule trip exists
        $scheduleTrip = ScheduleTrip::firstOrCreate([
            'Route_id'       => $route->Route_id,
            'VehicleType_id' => $vehicleType->VehicleType_id,
            'Seat_id'        => $seat->Seat_id,
            'TripType_id'    => $tripType->TripType_id,
            'TimeBooking_id' => $timeBooking->TimeBooking_id,
        ]);

        // ✅ Create or find passenger info
        $passengerInfo = PassengerInfo::firstOrCreate(
            ['email' => $request->passenger_email],
            [
                'firstname' => $request->passenger_firstname,
                'lastname'  => $request->passenger_lastname,
                'phone'     => $request->passenger_phone,
            ]
        );

        //  $user = $request->user(); // Authenticated user via Sanctum
       $bookingUserId = $request->user() ? $request->user()->id : null;

        // ✅ Prepare booking data including mandatory Passenger_id
        $bookingData = [
            'ScheduleTrip_id'  => $scheduleTrip->ScheduleTrip_id,
            'Booking_date'     => now(),
            'passenger'        => $request->passenger_count,
            'Passenger_id'     => $passengerInfo->Passenger_id, // mandatory
            'returndate'       => $request->returndate ?? null,
            'User_id'          =>  $bookingUserId, // guest booking
            'status'           => 'pending',
        ];

        // ✅ Log booking data for debugging
        Log::info('Booking data to insert:', $bookingData);

        // ✅ Create booking
        $booking = Booking::create($bookingData);

        // ✅ Load relationships for response
        $booking->load([
            'passenger',
            'scheduleTrip.route.fromCity',
            'scheduleTrip.route.toCity',
            'scheduleTrip.vehicleType',
            'scheduleTrip.seat',
            'scheduleTrip.tripType',
            'scheduleTrip.timeBooking'
        ]);

        return response()->json($booking, 201);

    } catch (\Exception $e) {
        Log::error('Booking error:', ['message' => $e->getMessage()]);
        return response()->json(['error' => $e->getMessage()], 422);
    }
}




 public function storeguest(Request $request)
{
    try {
        // ✅ Validation
        $request->validate([
            'from_city'             => 'required|string',
            'to_city'               => 'required|string',
            'Vehicle_name'          => 'required|string',
            'Seat_number'           => 'required|string',
            'trip_types'            => 'required|string',
            'Start_time'            => 'required|string',
            'passenger_firstname'   => 'required|string',
            'passenger_lastname'    => 'required|string',
            'passenger_phone'       => 'required|string',
            'passenger_email'       => 'required|email',
            'passenger_count'       => 'required|string',
            'returndate'            => 'nullable|date',
            'Arrival_time'          => 'required|string',
            'Duration'              => 'required|string',
        ]);

        // ✅ Lookup cities (case-insensitive)
        $fromCity = City::whereRaw('LOWER(City_name) = ?', [strtolower($request->from_city)])->first();
        $toCity   = City::whereRaw('LOWER(City_name) = ?', [strtolower($request->to_city)])->first();

        if (!$fromCity || !$toCity) {
            return response()->json(['error' => 'City not found'], 422);
        }

        // ✅ Find or create route
        $route = Route::firstOrCreate(
            ['From_city_id' => $fromCity->City_id, 'To_city_id' => $toCity->City_id],
            ['Arrival_time' => $request->Arrival_time, 'Duration' => $request->Duration]
        );

        // ✅ Resolve vehicle, seat, trip type, time booking
        $vehicleType = VehicleType::where('Vehicle_name', $request->Vehicle_name)->firstOrFail();
        $seat        = Seat::where('Seat_number', $request->Seat_number)->firstOrFail();
        $tripType    = TripType::where('Trip_name', $request->trip_types)->firstOrFail();
        $timeBooking = TimeBooking::where('Start_time', $request->Start_time)->firstOrFail();

        // ✅ Ensure schedule trip exists
        $scheduleTrip = ScheduleTrip::firstOrCreate([
            'Route_id'       => $route->Route_id,
            'VehicleType_id' => $vehicleType->VehicleType_id,
            'Seat_id'        => $seat->Seat_id,
            'TripType_id'    => $tripType->TripType_id,
            'TimeBooking_id' => $timeBooking->TimeBooking_id,
        ]);

        // ✅ Create or find passenger info
        $passengerInfo = PassengerInfo::firstOrCreate(
            ['email' => $request->passenger_email],
            [
                'firstname' => $request->passenger_firstname,
                'lastname'  => $request->passenger_lastname,
                'phone'     => $request->passenger_phone,
            ]
        );

         $userId = $request->user() ? $request->user()->id : null;

        // ✅ Prepare booking data including mandatory Passenger_id
        $bookingData = [
            'ScheduleTrip_id'  => $scheduleTrip->ScheduleTrip_id,
            'Booking_date'     => now(),
            'passenger'        => $request->passenger_count,
            'Passenger_id'     => $passengerInfo->Passenger_id, // mandatory
            'returndate'       => $request->returndate ?? null,
            'User_id'          => null, // guest booking
            'status'           => 'pending',
        ];

        // ✅ Log booking data for debugging
        Log::info('Booking data to insert:', $bookingData);

        // ✅ Create booking
        $booking = Booking::create($bookingData);

        // ✅ Load relationships for response
        $booking->load([
            'passenger',
            'scheduleTrip.route.fromCity',
            'scheduleTrip.route.toCity',
            'scheduleTrip.vehicleType',
            'scheduleTrip.seat',
            'scheduleTrip.tripType',
            'scheduleTrip.timeBooking'
        ]);

        return response()->json($booking, 201);

    } catch (\Exception $e) {
        Log::error('Booking error:', ['message' => $e->getMessage()]);
        return response()->json(['error' => $e->getMessage()], 422);
    }
}


}
