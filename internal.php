<?php

use App\Http\Controllers\Internal\EventParticipantController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Internal Routes
|--------------------------------------------------------------------------
|
| Routes for internal/operational modules.
| All routes require authentication.
| No public exposure.
|
*/

Route::middleware(['web', 'auth'])->prefix('internal')->name('internal.')->group(function () {

    // Participants (Event-scoped)
    Route::prefix('events/{event}/participants')->name('participants.')->group(function () {
        Route::get('/', [EventParticipantController::class, 'index'])->name('index');
        Route::post('/', [EventParticipantController::class, 'store'])->name('store');
        Route::get('/{participant}', [EventParticipantController::class, 'show'])->name('show');
        Route::put('/{participant}', [EventParticipantController::class, 'update'])->name('update');
        Route::delete('/{participant}', [EventParticipantController::class, 'destroy'])->name('destroy');
    });

});
