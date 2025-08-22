<?php

namespace App\Http\Controllers;

use App\Models\PassengerInfo;
use Illuminate\Http\Request;
use Mockery\Generator\StringManipulation\Pass\Pass;

class PassengerController extends Controller
{
     public function index()
    {
        
        return response()->json(PassengerInfo::all(), 200);
    }

    // ✅ Store a new passenger
    public function store(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:100',
            'lastname'  => 'required|string|max:100',
            'phone'     => 'required|string|max:20',
            'email'     => 'required|email|unique:passenger_info,email',
            'note'      => 'nullable|string',
        ]);

        $passenger = PassengerInfo::create($request->all());

        return response()->json($passenger, 201);
    }

    // ✅ Show a passenger by ID
    public function show($id)
    {
        $passenger = PassengerInfo::findOrFail($id);
        return response()->json($passenger, 200);
    }

    // ✅ Update passenger
    public function update(Request $request, $id)
    {
        $passenger = PassengerInfo::findOrFail($id);

        $request->validate([
            'firstname' => 'sometimes|required|string|max:100',
            'lastname'  => 'sometimes|required|string|max:100',
            'phone'     => 'sometimes|required|string|max:20',
            'email'     => 'sometimes|required|email|unique:passenger_info,email,' . $id . ',Passenger_id',
            'note'      => 'nullable|string',
        ]);

        $passenger->update($request->all());

        return response()->json($passenger, 200);
    }

    // ✅ Delete passenger
    public function destroy($id)
    {
        $passenger = PassengerInfo::findOrFail($id);
        $passenger->delete();

        return response()->json(['message' => 'Passenger deleted successfully'], 200);
    }
}
