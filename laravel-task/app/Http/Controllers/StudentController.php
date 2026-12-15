<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return 'display all listing';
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
        return 'store new resource';
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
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
    public function destroy(string $id)
    {
        return 'delete specific resource'. $id;
    }
}
