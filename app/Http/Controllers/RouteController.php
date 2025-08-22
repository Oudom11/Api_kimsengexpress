<?php

namespace App\Http\Controllers;

use App\Models\Route;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function index()
    {
        // Get all routes with city names
        $routes = Route::with(['fromCity', 'toCity'])->get();
        return response()->json($routes);
    }
}
