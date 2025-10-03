<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('vendor.adminlte.auth.login');
});

Route::post('/login', function () {
    $attributes = request()->validate(
        [
            'email' => ['required', 'email'],
            'password' => ['required']
        ]
    );

    //attempt to log in the user 

    if (! Auth::attempt($attributes)) {
        throw ValidationException::withMessages([
            'email' => 'Sorry, those credentials do not match.'
        ]);
    }
    //regenerate the session token
    request()->session()->regenerate();
    return redirect('/');
});
