<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Usernam extends Controller
{
    /*function index()
    {
         return "Shyam Gediya";
        //return view('controllerveiw');
    }
    function show()
    {
        // print_r("gfh");die;
         $userdata = DB::table('users')->first();

         $user = $userdata->name;

        // $user = "Shubham";
        // return "Hello " . $name;
        return view('controllerveiw', ['name' => $user]);
    }
    // how to view data in controller new view file
    function helloWorld(){
        return view('solo.helloworld');
    }*/
        
    public function shubham($id)
    {
        $user = DB::table('users')->where('id', $id)->first();

        return view('shubham', ['user' => $user]);
    } 
    
    
     /*function show()
    {
        // print_r("gfh");die;
         $userdata = DB::table('users')->first();

         $user = $userdata->name;

        // $user = "Shubham";
        // return "Hello " . $name;
        return view('controllerveiw', ['name' => $user]);
    }*/
    //function taskday8()
    //{
    //    return "Hello Task for day8";
    //}
}
