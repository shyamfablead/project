<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Usernam;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\OfficeName;

Route::get('/', function () {
    return view('welcome');
});

// Show all notes
Route::get('/notes', function () {
    return 'All Notes';
})->name('notes.index');

// Show create note form
Route::get('/notes/create', function () {
    return 'Create Note Form';
})->name('notes.create');

// Store a new note
Route::post('/notes', function () {
    return 'Note Saved Successfully';
})->name('notes.store');

// Show one note
Route::get('/notes/{id}', function ($id) {
    return 'Showing Note: ' . $id;
})->name('notes.show');

// Show edit note form
Route::get('/notes/{id}/edit', function ($id) {
    return 'Edit Note: ' . $id;
})->name('notes.edit');

// Update a note
Route::put('/notes/{id}', function ($id) {
    return 'Note Updated: ' . $id;
})->name('notes.update');

// Delete a note
Route::delete('/notes/{id}', function ($id) {
    return 'Note Deleted: ' . $id;
})->name('notes.destroy');

Route::get('/notes-links', function () {
    return view('notes');
});

Route::get('/user/{name?}', function ($name = 'Guest') {
    return "<h1>Welcome " . $name . "</h1>";
});

Route::get('/user/{name?}', function ($name = 'Guest') {
    return "Welcome " . $name;
});
Route::get('/student/profile', function () {
    return 'Student Profile';
})->name('student.profile');

/* Route::get('/student/{id}', function ($id) {
    return "Student ID: " . $id;
});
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

//Route::get('/shubham', [Usernam::class, 'shubham']);
Route::get('/shubham/{id}', [Usernam::class, 'shubham']);  
Route::get('/name', [Usernam::class, 'show']);
Route::get('/taskday8', [Usernam::class, 'taskday8']);
//Route::redirect('/home', '/about');
Route::get('/about', function (){
    return view('about');
});

Route::resource('students', StudentController::class);
//Route::delete('destroy/{id}', [StudentController::class, 'destroy/{id}']);
Route::get('students/destroy/{id}', [StudentController::class, 'destroy']);


Route::get('/test', function () {
    return view('task');
});

// crate a route for the resource for the StudentController with the name 'students'

Route::resource('officel', OfficeName::class);

Route::get('/office', function(){
    return view('officelogin');
});

Route::get('delete/{id}', [OfficeName::class, 'destroy']);

Route::get('edit', function(){
    return view('app');
});
Route::get('/home', function(){
    return view('components.home');
});
