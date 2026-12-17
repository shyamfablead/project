<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NoteController extends Controller
{
    // Display the Notes form
    public function create()
    {
        return view('notes.create');
    }

    // Process submitted form
    public function store(Request $request)
    {
        // Server-side validation
        $validated = $request->validate([

            'title' => 'required|string|max:255',

            'description' => 'required|string|min:10|max:500',

        ]);

        // For this exercise, we only validate.
        // We are not saving notes in MySQL.

        return redirect()
            ->route('notes.create')
            ->with('success', 'Note submitted successfully!');
    }
}