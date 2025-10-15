<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\JobPositionController;
use App\Http\Controllers\SessionController;
use GuzzleHttp\Promise\Create;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

Route::controller(SessionController::class)->group(function () {
    Route::get('/', 'create')->name('login');
    Route::post('/login', 'store');
    Route::post('/logout', 'destroy');
});

Route::controller(EmployeeController::class)->group(function () {
    Route::get('/employees', 'index')->middleware('auth');
    Route::get('/employees/edit/{employee}', 'edit')->name('employee-edit')->middleware('auth');
    Route::get('/employees/create', 'create')->middleware('auth');
    Route::post('/employees/create', 'store')->middleware('auth');
    Route::patch('/employees/edit/{employee}', 'update')->middleware('auth');
    Route::delete('/employees/delete/{employee}', 'destroy')->middleware('auth');
});

Route::controller(JobPositionController::class)->group(function () {
    Route::get('/positions', 'index')->middleware('auth');
    Route::get('/positions/create', 'create')->middleware('auth');
    Route::post('/positions/create', 'store')->middleware('auth');
    Route::get('/positions/edit/{jobPosition}', 'edit')->name('job-edit')->middleware('auth');
    Route::patch('/positions/edit/{jobPosition}', 'update')->middleware('auth');
    Route::delete('/positions/delete/{jobPosition}', 'destroy')->middleware('auth');
});
