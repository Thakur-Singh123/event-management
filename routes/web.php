<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('auth/login');
});

// Call Routes 
require_once base_path('routes/admin.php');
require_once base_path('routes/attendee.php');
require_once base_path('routes/organizer.php');
require __DIR__.'/auth.php'; 

Route::get('/dashboard', function () {
    $user_detail = Auth::user();
    
    if ($user_detail->user_type == 'Admin') {
        return redirect('admin/dashboard');
    } elseif ($user_detail->user_type == 'Organizer') {
        return redirect('organizer/dashboard');
    } elseif ($user_detail->user_type == 'Attendee') {
        return redirect('attendee/dashboard');
    } else {
        return view('home');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
