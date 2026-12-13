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

// TEMPORARY LOCAL BROWSER TEST ROUTE (Delete before git commit)
Route::get('/dev-login', function () {
    $parent = \Illuminate\Support\Facades\DB::table('parents')->first();
    $user = \App\Models\User::firstOrCreate(
        ['email' => 'dev_parent@aware.test'],
        [
            'name' => $parent->username ?? 'Dev Parent',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]
    );
    // Attach the real parent's username in session/model if needed
    session(['dev_username' => $parent->username ?? null]);
    \Illuminate\Support\Facades\Auth::login($user);

    return redirect()->route('screening.select');
});