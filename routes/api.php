<?php

use App\Http\Controllers\Api\FlightController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/books', function(){
    return response()->json([
        'message' => 'API IS WORKING'
    ]);
});

Route::get('/flights', [FlightController::class, 'index']);
Route::post('/flights', [FlightController::class,'store']);
//Route::apiResource('', FlightController::class);