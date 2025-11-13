<?php

use App\Http\Controllers\Api\ReservationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/hello', function (Request $request) {
    return response()->json(['message'=>'Hello API']);
});

Route::get('/reservations', [App\Http\Controllers\Api\ReservationController::class, 'index']);
Route::get('/reservations/{id}', [App\Http\Controllers\Api\ReservationController::class, 'show']);
Route::post('/reservation', [App\Http\Controllers\Api\ReservationController::class, 'store']);
Route::put('/reservation/{id}', [App\Http\Controllers\Api\ReservationController::class, 'update']);
Route::post('/reservations/{id}', [App\Http\Controllers\Api\ReservationController::class, 'update']);
Route::delete('/reservations/{id}', [App\Http\Controllers\Api\ReservationController::class, 'destroy']);