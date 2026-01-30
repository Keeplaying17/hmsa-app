<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/registration', 'auth.registration');
Route::view('/login', 'auth.login');
Route::view('/about', 'auth.about');