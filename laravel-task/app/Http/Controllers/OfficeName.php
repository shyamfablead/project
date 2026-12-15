<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class OfficeName extends Controller
{
    public function index()
    {
        $use = new User();
        
        $data = $use->get();

        return $data;
    }

    public function store(Request $request)
    {
         
        $name = $request->input('name');
        $email = $request->input('email');
        $password = $request->input('password');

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
                return "Data not inserted successfully";

            }

    }
    public function show($id)
    {
        $use = new User();
        $date = $use -> where('id', $id)->first();
        return $date;
        
    }
    public function destroy($id)
    {
        $user = new User();

        $result = $user->where('id', $id)->delete();

         if($result == 1 || $result == true)
        {
            return "Data deleted successfully";
        }else {
            return "Not work";
        }
    }
}
