<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Note;


class NoteController extends Controller
{
    public function create()
    {
        return view('notes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([

            'title' => 'required|string|max:255',

            'description' => 'required|string|min:10|max:500',

        ]);


        return redirect()
            ->route('notes.create')
            ->with('success', 'Note submitted successfully!');
    }
    public function show($id)
    {
        $user = User::find($id);

        if ($user) {
            return $user;
        } else {
            return "User not found!";
        }

    }
//     public function store(Request $request)
//     {
//         $user = new User();

//         $user->name = $request->name;
//         $user->email = $request->email;
//         $user->password = bcrypt($request->password);

//         if ($user->save()) {
//             return "User added successfully!";
//         } else {
//             return "User not added!";
//         }
//     }
    // public function destroy($id)
    // {
    //     $note = Note::find($id);

    //     if ($note) {
    //         $note->delete();

    //         return "Note deleted successfully!";
    //     } else {
    //         return "Note not found!";
    //     }
    // }
    public function index()
    {
        $notes = Note::with('category')->get();

        return view('notes.index', compact('notes'));
    }
 }