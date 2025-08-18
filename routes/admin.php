<?php
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('admin/dashboard', [DashboardController::class, 'dashboard']);
    //Events
    Route::get('admin/events', [EventController::class, 'all_events']);
    Route::post('admin/update-status', [EventController::class, 'update_status'])->name('admin.update.status');
});
