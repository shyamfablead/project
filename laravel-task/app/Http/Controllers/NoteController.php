<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;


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
}