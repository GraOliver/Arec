<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ParagrapheController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        dd('acceuil0');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        dd('acceuil1');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($lecon,string $id)
    {
        dd($lecon.' '.$id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        dd('acceuil');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        dd('acceuil');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        dd('acceuil');
    }
}
