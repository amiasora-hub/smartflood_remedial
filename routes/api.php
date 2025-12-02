<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ReportApiController;

Route::post('/register', [AuthController::class,'register']);
Route::post('/login', [AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout', [AuthController::class,'logout']);

    Route::get('/reports', [ReportApiController::class,'index']);
    Route::post('/reports', [ReportApiController::class,'store']);
    Route::get('/reports/{report}', [ReportApiController::class,'show']);
    Route::delete('/reports/{report}', [ReportApiController::class,'destroy']);
});
