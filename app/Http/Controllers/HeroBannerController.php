<?php

namespace App\Http\Controllers;

use App\Models\HeroBanner;
use Illuminate\Http\Request;

class HeroBannerController extends Controller
{
    function HeroBanner(){
        $heroBannerInfo = HeroBanner:: all();
        return view('admin.hero', compact('heroBannerInfo'));
    }

    function HeroBannerUpdate($category_id){
        $categoryInfo = HeroBanner::find($category_id);
        return view('admin.heroupdate', compact('categoryInfo'));
    }
}
