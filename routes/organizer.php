<?php
use App\Http\Controllers\Organizer\DashboardController;
use App\Http\Controllers\Organizer\EventController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'organizer'])->group(function () {
    Route::get('organizer/dashboard', [DashboardController::class, 'dashboard']);
    //Events
    Route::get('organizer/event-create', [EventController::class, 'create_event']);
    Route::post('organizer/submit-event', [EventController::class, 'submit_event'])->name('organizer.event.create');
    Route::get('organizer/events', [EventController::class, 'all_events']);
    Route::get('organizer/edit-event/{id}', [EventController::class, 'edit_event']);
    Route::post('organizer/update-event/{id}', [EventController::class, 'update_event'])->name('organizer.event.update');
    Route::get('organizer/delete-event', [EventController::class, 'delete_event']);
});