<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\AssessmentController;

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

