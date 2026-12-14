<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    
    return view('home');
});

Route::get('/about', function (){
    return view('about');
});

// Route::view('/home', 'home');
 
// Route::redirect('/home', '/about');