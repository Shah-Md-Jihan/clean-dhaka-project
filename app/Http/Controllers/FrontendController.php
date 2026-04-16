<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Volunteer;

class FrontendController extends Controller
{
    function about (){
        return view('about');
    }

    function members(){
        $volunteers = Volunteer:: all();
        return view('members', compact('volunteers'));
    }

    function events(){
        return view('events');
    }

    function contact(){
        return view('contact');
    }
}
