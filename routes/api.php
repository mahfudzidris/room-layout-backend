<?php

use App\Http\Controllers\Api\RoomLayoutController;
use Illuminate\Support\Facades\Route;

Route::get('/events', [RoomLayoutController::class, 'events']);
Route::get('/events/{event}/room-layout', [RoomLayoutController::class, 'show']);
Route::post('/events/{event}/room-layout', [RoomLayoutController::class, 'store']);
Route::delete('/events/{event}/room-layout', [RoomLayoutController::class, 'destroy']);
