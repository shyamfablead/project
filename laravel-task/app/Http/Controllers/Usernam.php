<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Usernam extends Controller
{
    function index()
    {
        // return "Shyam Gediya";
        return view('controllerveiw');
    }
    function show($name)
    {
        // return "Hello " . $name;
        return view('controllerveiw', ['name' => $name]);
    }
    // how to view data in controller new view file
    function helloWorld(){
        return view('solo.helloworld');
    }
}
