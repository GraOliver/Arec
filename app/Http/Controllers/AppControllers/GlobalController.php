<?php

namespace App\Http\Controllers\AppControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GlobalController extends Controller
{
    public function about(){
        return view('app_views.about');
    }
    public function contact(){
        return view('app_views.contact');
    }
}
