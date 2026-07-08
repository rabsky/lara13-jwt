<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MovieController;


Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);

Route::middleware('auth:api')->group(function () {

    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);

    Route::controller(MovieController::class)->group(function () {
        Route::get('/movies', 'movies');
        Route::get('/movies/{movie}', 'show');
        // Route::match(['put', 'patch'], '/movies/{movie}', 'update');
        // Route::delete('/movies/{movie}', 'destroy');
    });
});