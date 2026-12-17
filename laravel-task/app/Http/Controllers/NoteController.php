<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
}