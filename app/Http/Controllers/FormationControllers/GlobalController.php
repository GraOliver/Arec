<?php

namespace App\Http\Controllers\FormationControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GlobalController extends Controller
{
    public function inscription($form){
        return view('formation_views.inscription');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('formation_views.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('formation_views.create');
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
    public function show(string $id)
    {
        return view('formation_views.show')->with('slug',$id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
