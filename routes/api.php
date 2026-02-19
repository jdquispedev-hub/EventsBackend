<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\UsersController;

Route::get('/ping', function () {
    return response()->json([
        'status' => 'ok',
        'version' => 'Laravel 12'
    ]);
});

Route::get('/getevents', [EventController::class, 'GetEvents']);
Route::post('/storeevents', [EventController::class, 'store']);
Route::get('/getevents/{id}', [EventController::class, 'show']);
Route::put('/updateevents/{id}', [EventController::class, 'update']);
Route::delete('/deleteevents/{id}', [EventController::class, 'destroy']);

Route::get('/getusers', [UsersController::class, 'index']);
Route::post('/storeusers', [UsersController::class, 'store']);
Route::get('/getusers/{id}', [UsersController::class, 'show']);
Route::put('/updateusers/{id}', [UsersController::class, 'update']);
Route::delete('/deleteusers/{id}', [UsersController::class, 'destroy']);
