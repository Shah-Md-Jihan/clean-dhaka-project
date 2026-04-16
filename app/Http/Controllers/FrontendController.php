<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontendController extends Controller
{
    function about (){
        return view('about');
    }

    function members(){
        return view('members');
    }

    function events(){
        return view('events');
    }

    function contact(){
        return view('contact');
    }
}
