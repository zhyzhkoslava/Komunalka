<?php

use App\Http\Controllers\Api\MeterController;
use App\Http\Controllers\Api\ReadingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('api')->group(function () {

    Route::apiResource('meters', MeterController::class);
    Route::apiResource('meters.readings', ReadingController::class)->shallow();

});
