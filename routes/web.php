<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function() {
    return view('home');
});

Route::get('/patients', function() {
    return view('patients');
});

Route::get('/doctors', function() {
    return view('doctors');
});

Route::get('/appointments', function() {
    return view('appointments');
});


