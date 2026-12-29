<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Usernam;
use App\Http\Controllers\NoteController;


// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/admin/notes', function () {

//     $notes = [
//         [
//             'title' => 'Learn Laravel',
//             'description' => 'Learn Blade layouts and components.',
//             'author' => 'Shyam'
//         ],
//         [
//             'title' => 'Practice PHP',
//             'description' => 'Practice PHP programming.',
//             'author' => 'Rahul'
//         ],
//         [
//             'title' => 'Learn MySQL',
//             'description' => 'Learn database queries.',
//             'author' => 'Amit'
//         ]
//     ];

//     return view('notes.index', ['note' => $notes]);

// })->name('admin.notes.index');

// Route::get('/admin/otes', function (){

//     $user =[
//         [
//         'title' => 'Learn JavaScript',
//         'description' => 'Practice JavaScript functions, events and DOM manipulation.',
//         'author' => 'Priya'
//     ],
//     [
//         'title' => 'Learn HTML & CSS',
//         'description' => 'Learn HTML structure and CSS styling to build web pages.',
//         'author' => 'Neha'
//     ],
//     [
//             'title' => 'Learn Laravel',
//             'description' => 'Learn Blade layouts and components.',
//             'author' => 'Shyam'
//         ],
//         [
//             'title' => 'Practice PHP',
//             'description' => 'Practice PHP programming.',
//             'author' => 'Rahul'
//         ],
//         [
//             'title' => 'Learn MySQL',
//             'description' => 'Learn database queries.',
//             'author' => 'Amit'
//         ]
//     ];    
    
//     return view('notes.user', ['user' => $user]);
// })->name('admin.notes.user');

// Route::get('/student', function () {
//     return view('student.studen');
// });

// Route::get('/home', function () {

//     $homed = [
//         "1. Welcome Paragraph",

//         "Welcome to the Student Management System! This platform helps you manage student information, organize courses, and keep track of student records in one place.",

//         "2. About Student Management",

//         "Our Student Management System makes it easy to add, view, update, and manage student details.",

//         "3. Dashboard Paragraph",

//         "Manage your students, explore available courses, and keep all academic information organized.",

//         "4. Short Professional Paragraph",

//         "Your complete student management solution. Easily manage student records, courses, and academic information."
//     ];  
//      return view('menu.home', ['home' => $homed]);
// })->name('studen.menu.home');

// Route::get('/student/details', function () {

//     $students = [
//                 [
//                     'name' => 'Shyam',
//                     'email' => 'shyam@gmail.com',
//                     'course' => 'Laravel'
//                 ],
//                 [
//                     'name' => 'Rahul',
//                     'email' => 'rahul@gmail.com',
//                     'course' => 'PHP'
//                 ],
//                 [
//                     'name' => 'Amit',
//                     'email' => 'amit@gmail.com',
//                     'course' => 'MySQL'
//                 ],
//                 [
//                     'name' => 'Priya',
//                     'email' => 'priya@gmail.com',
//                     'course' => 'JavaScript'
//                 ],
//                 [
//                     'name' => 'Neha',
//                     'email' => 'neha@gmail.com',
//                     'course' => 'HTML & CSS'
//                 ]
//             ];
//     return view('menu.details', ['studnet' => $students]);
// })->name('studen.menu.details');

// Route::get('/teacher', function () {
//     $subjects = [
//     [
//         'name' => 'Mathematics',
//         'code' => 'MATH101',
//         'teacher' => 'Mr. Patel'
//     ],
//     [
//         'name' => 'Science',
//         'code' => 'SCI102',
//         'teacher' => 'Mrs. Sharma'
//     ],
//     [
//         'name' => 'English',
//         'code' => 'ENG103',
//         'teacher' => 'Mr. Rahul'
//     ],
//     [
//         'name' => 'Computer Science',
//         'code' => 'CS104',
//         'teacher' => 'Mr. Amit'
//     ],
//     [
//         'name' => 'Social Studies',
//         'code' => 'SS105',
//         'teacher' => 'Mrs. Priya'
//     ]
//     ];

//     return view('menu.subject', ['subject' => $subjects]);
// })->name('studen.menu.subject');


// Route::get('/new', function () {
//     return view('exp');
// });

Route::get('/notes/create', [NoteController::class, 'create'])
    ->name('notes.create');

//Route::post('/notes', [NoteController::class, 'store'])
  //  ->name('notes.store');

Route::get('/user/{id}', [NoteController::class, 'show']);

Route::get('/notes', [NoteController::class, 'index'])
    ->name('notes.index');

Route::get('/react', function () {
    return view('react');
});