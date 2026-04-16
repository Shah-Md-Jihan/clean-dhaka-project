<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\HeroBannerController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\PollutionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


// category controller routes
Route::get('add/category', [CategoryController::class, 'addCategory']);
Route::post('add/category/post', [CategoryController::class, 'addCategoryPost'])->name('addCategory');


// hero controller routes
Route::get('hero', [HeroBannerController::class, 'HeroBanner']);
Route::get('hero/update/{category_id}', [HeroBannerController::class, 'HeroBannerUpdate']);

// FrontendController routes 
Route::get('about', [FrontendController::class, 'about']);
Route::get('members', [FrontendController::class, 'members']);
Route::get('events', [FrontendController::class, 'events']);
Route::get('contact', [FrontendController::class, 'contact']);


// VolunteerController route 
Route::get('volunteer', [VolunteerController::class, 'index']);
Route::get('volunteer/add', [VolunteerController::class, 'volunteerAdd']);
Route::post('volunteer/post', [VolunteerController::class, 'volunteerPost']);


// PollutionController route 
Route::post('polution/report/post', [PollutionController::class, 'pollutionReportPost']);
Route::get('polution/report/list', [PollutionController::class, 'pollutionReportList']);