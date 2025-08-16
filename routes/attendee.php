<?php
use App\Http\Controllers\Attendee\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'attendee'])->group(function () {
    Route::get('attendee/dashboard', [DashboardController::class, 'dashboard']);
});