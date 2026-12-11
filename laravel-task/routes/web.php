<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/contect', function () {
    return view('Contact Us: 9876543210');
});