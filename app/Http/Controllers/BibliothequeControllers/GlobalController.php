<?php

namespace App\Http\Controllers\BibliothequeControllers;

use App\Http\Controllers\Controller;
use App\Models\Bibliotheque;
use Illuminate\Http\Request;

class GlobalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //all biblio
        $allDoc=Bibliotheque::get();
        // $videoDoc=$allDoc->where("video","!=",null)->get();
        return view('bibliotheque_views.index',['data'=>$allDoc]);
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
        return view('bibliotheque_views.show')->with('slug',$id);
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
