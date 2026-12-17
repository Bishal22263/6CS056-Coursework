<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/register', 'auth.register')->name('register');

Route::post('/register', [\App\Http\Controllers\RegisterController::class, 'store']);

Route::get('/dashboard', fn () => 'Welcome, ' . e(auth()->user()->name))
    ->middleware('auth');
