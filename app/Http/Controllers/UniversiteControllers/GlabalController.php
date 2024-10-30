<?php

namespace App\Http\Controllers\UniversiteControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GlabalController extends Controller
{
    public function inscription($institution){
        return view('universite.inscription',['institution'=>$institution]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('universite.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
