<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\JobPositionController;
use App\Http\Controllers\SessionController;
use GuzzleHttp\Promise\Create;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

Route::controller(SessionController::class)->group(function () {
    Route::get('/login', 'create')->name('login');
    Route::post('/login', 'store');
    Route::post('/logout', 'destroy');
});

Route::controller(EmployeeController::class)->group(function () {
    Route::get('/employees', 'index');
    Route::get('/employees/edit/{employee}', 'edit')->name('employee-edit');
    Route::get('/employees/create', 'create');
    Route::post('/employees/create', 'store');
    Route::patch('/employees/edit/{employee}', 'update');
    Route::delete('/employees/delete/{employee}', 'destroy');
})->middleware('auth');

Route::controller(JobPositionController::class)->group(function () {
    Route::get('/positions', 'index');
    Route::get('/positions/create', 'create');
    Route::post('/positions/create', 'store');
    Route::get('/positions/edit/{jobPosition}', 'edit')->name('job-edit');
    Route::patch('/positions/edit/{jobPosition}', 'update');
    Route::delete('/positions/delete/{jobPosition}', 'destroy');
})->middleware('auth');
