<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Flight;

class FlightController extends Controller
{
    // GET /api/flights
    public function index()
    {
        return response()->json(Flight::all(), 200);
    }

    // POST /api/flights
    public function store(Request $request)
    {
        $validated = $request->validate([
            'flight_number'    => 'required|string|max:20',
            'origin'           => 'required|string|max:100',
            'destination'      => 'required|string|max:100',
            'departure_time'   => 'required|date',
            'arrival_time'     => 'required|date|after:departure_time',
            'seats_available'  => 'required|integer|min:0'
        ]);

        $flight = Flight::create($validated);

        return response()->json([
            'message' => 'Flight created successfully',
            'flight' => $flight
        ], 201);
    }
}
