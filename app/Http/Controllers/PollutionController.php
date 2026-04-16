<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PollutionReport;

class PollutionController extends Controller
{
    function pollutionReportPost(Request $request){

    $request->validate([
        'name' => 'required',
        'location' => 'required',
        'descriptions' => 'required',
        'image' => 'required|image',
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('reoport', 'public');
    }

    PollutionReport::create([
        'name' => $request->name,
        'location' => $request->location,
        'descriptions' => $request->descriptions,
        'image' => $imagePath,
    ]);

    return back()->with('success', 'স্বাগতম! আপনার রিপোর্ট সফলভাবে জমা হয়েছে');
        
    }

    function pollutionReportList (){
        $pollutionReports = PollutionReport:: all();
        return view('admin.pollution_report', compact('pollutionReports'));
    }
}
