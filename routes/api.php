<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingtimeController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\PassengerController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SeatController;
use App\Http\Controllers\TriptypeController;
use App\Http\Controllers\VehicleController;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/user', [RegisterController::class, 'index']);
Route::post('/Register', [RegisterController::class, 'register']);
// Route::post('/login', [RegisterController::class, 'login']);
Route::post('/login', [RegisterController::class, 'login'])->name('login.post');
Route::get('/welcome', [RegisterController::class, 'welcome'])->name('welcome');

 Route::get('/cities', [CityController::class, 'indexcity']);
 Route::get('/routes', [RouteController::class, 'index']);
 Route::get('/triptype', [TriptypeController::class, 'index']);
 
 Route::get('/seat', [SeatController::class, 'index']);
 Route::patch('/seat/{id}', [SeatController::class, 'updateAvailability']);
 Route::patch('/seat/by-name/{seatNumber}', [SeatController::class, 'updateByName']);

 Route::get('/times', [BookingtimeController::class, 'index']);
 Route::get('/vehicles', [VehicleController::class, 'index']);


// Routes protected by Sanctum middleware (require authentication)

Route::middleware('auth:sanctum')->group(function () {
     Route::post('/bookings', [BookingController::class, 'store']);
     Route::post('/logout', [RegisterController::class, 'logout']);
});

    Route::get('/bookingall', [BookingController::class, 'index']);




Route::post('/bookings/guest', [BookingController::class, 'storeguest']);

Route::get('/scheduletrips', [ScheduleController::class, 'index']);
Route::get('/scheduletrips/{id}', [ScheduleController::class, 'show']);
Route::post('/scheduletrips', [ScheduleController::class, 'store']);
Route::put('/scheduletrips/{id}', [ScheduleController::class, 'update']);
Route::delete('/scheduletrips/{id}', [ScheduleController::class, 'destroy']);

Route::get('/passengers', [PassengerController::class, 'index']);
Route::post('/passengers', [PassengerController::class, 'store']);
Route::get('/passengers/{id}', [PassengerController::class, 'show']);
Route::put('/passengers/{id}', [PassengerController::class, 'update']);
Route::delete('/passengers/{id}', [PassengerController::class, 'destroy']);
