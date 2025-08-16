<?php
use App\Http\Controllers\Organizer\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'organizer'])->group(function () {
    Route::get('organizer/dashboard', [DashboardController::class, 'dashboard']);
});