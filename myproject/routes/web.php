<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hello', function () {
    return 'Hello Shyam! Welcome to Laravel';
});
Route::get('/home', function () {
    return 'Welcome to My Home Page';
});
Route::get('/about', function () {
    return 'Welcome to My About Page';
});
Route::get('/contact', function () {
    return 'Contact Us: 9876543210';
});
