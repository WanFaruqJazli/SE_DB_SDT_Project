<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    return redirect()->route('login');
});

// =========================================================================
// MODULE P002: M-CHAT-R SCREENING (WAN FARUQ JAZLI)
// =========================================================================

Route::middleware(['auth'])->prefix('screening')->name('screening.')->group(function () {

    Route::get('/', [AssessmentController::class, 'selectChild'])->name('select');

    Route::get('/child/{child_id}', [AssessmentController::class, 'create'])->name('create');

    Route::post('/child/{child_id}/save-draft', [AssessmentController::class, 'saveDraft'])->name('save_draft');

    Route::post('/child/{child_id}/submit', [AssessmentController::class, 'store'])->name('store');

    Route::get('/result/{assessment_id}', [AssessmentController::class, 'result'])->name('result');

    Route::get('/history', [AssessmentController::class, 'history'])->name('history');

});

// =========================================================================
// MODULE P003: NOTIFICATION MODULE (FARAH ADILAH BINTI AZMAN)
// =========================================================================

Route::middleware(['auth'])->group(function () {

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::get('/notifications/create', [NotificationController::class, 'create'])
        ->name('notifications.create');

    Route::post('/notifications', [NotificationController::class, 'store'])
        ->name('notifications.store');

    Route::get('/notifications/sent', [NotificationController::class, 'sent'])
        ->name('notifications.sent');

    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllRead'])
        ->name('notifications.markAllRead');

    Route::patch('/notifications/preferences', [NotificationController::class, 'preferences'])
        ->name('notifications.preferences');

    Route::get('/notifications/{recipient}', [NotificationController::class, 'show'])
        ->name('notifications.show');

    Route::patch('/notifications/{recipient}', [NotificationController::class, 'update'])
        ->name('notifications.update');

});
