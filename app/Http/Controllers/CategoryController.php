<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    function addCategory (){
        return view('admin.category.index');
    }

    function addCategoryPost (Request $request){
        $request->validate([
            'category_name' => 'required'
        ]);
        echo $request->category_name;
    }
}
