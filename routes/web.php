<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth/login');
});

//Call Routes 
require_once base_path('routes/admin.php');
require_once base_path('routes/organizer.php');
require_once base_path('routes/attendee.php');


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
