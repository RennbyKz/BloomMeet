<?php

use App\Http\Controllers\MatchController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile/{user}', [UserProfileController::class, 'show']);
    Route::patch('/profile/{user}', [UserProfileController::class, 'update']);
    Route::delete('/profile/{user}', [UserProfileController::class, 'destroy']);

    Route::get('/matches/suggestions', [MatchController::class, 'suggestions']);
    Route::post('/matches/{target}/respond', [MatchController::class, 'respond']);
});
