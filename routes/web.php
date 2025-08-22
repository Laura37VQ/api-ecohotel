<?php

use Illuminate\Support\Facades\Route;

// Ruta raíz redirige al login
Route::get('/', function () {
    return redirect()->route('login');
});

Route::view('/login', 'login')->name('login');
Route::view('/register', 'register')->name('register');
