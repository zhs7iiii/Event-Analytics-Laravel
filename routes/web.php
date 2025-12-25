<?php

use App\Http\Controllers\EventIngestionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/create',[EventIngestionController::class, 'create']);
