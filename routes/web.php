<?php

use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

Route::get('/', function () {
    return view('welcome');
})->middleware('auth');

Route::controller(SessionController::class)->group(function () {
    Route::get('/login','create')->name('login');
    Route::post('/login', 'store');
    Route::post('/logout', 'destroy');
});
