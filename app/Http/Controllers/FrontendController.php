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
}
