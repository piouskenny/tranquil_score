<?php

use App\Http\Controllers\v1\auth\UserAuthController;
use Illuminate\Support\Facades\Route;



Route::post('/register', [UserAuthController::class, 'register']);
Route::post('/login', [UserAuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [UserAuthController::class, 'logout']);

});

Route::get('/', function( ){
    return response()->json(
        [
            'message'=> 'Welcome to Tranquil Score Backend API',
        ]
    );
})->name('home');
