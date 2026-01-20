<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserJTSController;
use App\Http\Controllers\PublicacionJTSController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('users', UserJTSController::class);
Route::resource('publicaciones', PublicacionJTSController::class);