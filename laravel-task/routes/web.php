<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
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

Route::get('/services', function () {
    return 'Our Services: Web Development, App Development, SEO Optimization';
});

Route::get('/student', function () {
    return 'Welcome Student';
});

Route::get('/teacher', function () {
    return 'Welcome Teacher';
});

Route::get('/developer', function () {
    return 'Welcome Developer';
});
use App\Http\Controllers\StudentController;

Route::get('/student', [StudentController::class, 'show']);