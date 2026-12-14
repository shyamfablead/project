<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Usernam;

Route::get('/', function () {
    return view('welcome');
});
/*
Route::get('/home', function () {
    
    return view('home');
});

Route::get('/about', function (){
    return view('about');
});

// Route::view('/home', 'home');
 
// Route::redirect('/home', '/about');

Route::get('/user', [Usernam::class, 'index']);

Route::get('/name', [Usernam::class, 'show']);

Route::get('/helloworld', [Usernam::class, 'helloWorld']);
*/
