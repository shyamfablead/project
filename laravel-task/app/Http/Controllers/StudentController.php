<?php

namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = new User();

        $alldata = $user->get();

        return $alldata;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return 'create new resource';
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $name = $request->input('name');
        $email = $request->input('email');
        $password = $request->input('password');
        //echo "Name: " . $name . "<br>";die;

        $user = new User();
        $user->name = $name;
        $user->email = $email;
        $user->password = bcrypt($password);
        $user->email = $email;
        $result = $user->save();

            if($result == 1 || $result == true)
            {
                return "Data inserted successfully";

            }else {
                return "Data not inserted";

            }




        // return 'store new resource';
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = new User();
        $specificData = $user->where('id', $id)->first();

        echo "<pre>";

        print_r($specificData);
        
        echo "</pre>";

        die;

        return 'display specific resource '. $id;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        return 'edit specific resource'. $id;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return 'update specific resource'. $id;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = new User();

        $result = $user->where('id', $id)->delete();

        if($result == 1 || $result == true)
        {
            return "Data deleted successfully";

        }else {
            return "Data not deleted";

        }
    }
    // public function destroy($id)
    // {
    //     $student = User::find($id);

    //     if (!$student) {
    //         return 'Student not found';
    //     }

    //     $student->delete();

    //     return 'Student deleted successfully';
    // }
}
