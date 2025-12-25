<?php

use App\Http\Controllers\EventIngestionController;
use App\Http\Controllers\MetricsController;
use Illuminate\Support\Facades\Route;

Route::post('/events',[EventIngestionController::class,'store']);

Route::prefix('metrics')->group(function(){
    Route::get('dau',[MetricsController::class,'dau']);
    Route::get('wau',[MetricsController::class,'wau']);
    Route::get('mau',[MetricsController::class,'mau']);
    Route::get('funnels/{name}',[MetricsController::class,'funnels']);
});