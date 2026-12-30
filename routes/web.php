<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Dashboard
use App\Http\Controllers\DashboardController;

// P001 - Registration Module
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ChildProfileController;

// P002 - M-CHAT-R Screening Module
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\QuestionController;

// P003 - Notification Module
use App\Http\Controllers\NotificationController;

// Home Route
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// Dashboard Route
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// =========================================================================
// MODULE P001: REGISTRATION (AIN)
// =========================================================================

// P001: Registration Routes
Route::get('/register/parent', [RegistrationController::class, 'showParentForm'])
    ->name('register.parent');

Route::post('/register/parent', [RegistrationController::class, 'storeParent'])
    ->name('register.parent.store');

Route::get('/register/admin', [RegistrationController::class, 'showAdminForm'])
    ->name('register.admin');

Route::post('/register/admin', [RegistrationController::class, 'storeAdmin'])
    ->name('register.admin.store');

// P001: Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// P001: Password Reset Routes
Route::get('/forgot-password', [PasswordResetController::class, 'showRequestForm'])
    ->name('password.request');

Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
    ->name('password.email');

Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])
    ->name('password.update');

// P001: Manage Child Profile
Route::middleware(['auth'])->prefix('children')->name('children.')->group(function () {
    Route::get('/', [ChildProfileController::class, 'index'])->name('index');
    Route::get('/create', [ChildProfileController::class, 'create'])->name('create');
    Route::post('/', [ChildProfileController::class, 'store'])->name('store');
    Route::get('/{id}', [ChildProfileController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [ChildProfileController::class, 'edit'])->name('edit');
    Route::put('/{id}', [ChildProfileController::class, 'update'])->name('update');
});

// =========================================================================
// MODULE P002: M-CHAT-R SCREENING (WAN FARUQ JAZLI)
// =========================================================================

Route::middleware(['auth'])->prefix('screening')->name('screening.')->group(function () {
    Route::get('/', [AssessmentController::class, 'selectChild'])->name('select');
    Route::get('/child/{child}', [AssessmentController::class, 'create'])->name('create');
    Route::post('/child/{child}/save-draft', [AssessmentController::class, 'saveDraft'])->name('save_draft');
    Route::post('/child/{child}/submit', [AssessmentController::class, 'store'])->name('store');
    Route::get('/result/{assessment}', [AssessmentController::class, 'result'])->name('result');
    Route::get('/history', [AssessmentController::class, 'history'])->name('history');
});

// P002 (Admin): Manage M-CHAT-R Questions
Route::middleware(['auth'])->prefix('admin/questions')->name('questions.')->group(function () {
    Route::get('/', [QuestionController::class, 'index'])->name('index');
    Route::get('/{question}/edit', [QuestionController::class, 'edit'])->name('edit');
    Route::put('/{question}', [QuestionController::class, 'update'])->name('update');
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

    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllRead'])
        ->name('notifications.markAllRead');

    Route::patch('/notifications/{id}/read', [NotificationController::class, 'read'])
        ->name('notifications.read');

    Route::get('/notifications/{id}', [NotificationController::class, 'show'])
        ->name('notifications.show');

    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])
        ->name('notifications.destroy');
});

// =========================================================================
// MODULE P004 & P005: REPORTS & COMMUNICATION
// =========================================================================

require __DIR__.'/report.php';
require __DIR__.'/communication.php';