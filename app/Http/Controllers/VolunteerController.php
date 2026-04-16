<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Volunteer;

class VolunteerController extends Controller
{
    public function index()
    {
        return view('admin.volunteer');
    }

    public function volunteerAdd()
    {
        return view('join_volunteer');
    }

 public function volunteerPost(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:volunteers,email',
        'phone' => 'required',
        'address' => 'required',
        'image' => 'nullable|image',
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('volunteers', 'public');
    }

    Volunteer::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'address' => $request->address,
        'image' => $imagePath,
    ]);

    echo "done";
}

}
