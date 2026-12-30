<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReferralFollowUpController;

Route::middleware(['auth'])->prefix('reports')->name('reports.')->group(function () {
    Route::get('/dashboard', [ReportController::class, 'dashboard'])->name('dashboard');
    Route::get('/records', [ReportController::class, 'records'])->name('records');
    Route::get('/high-risk', [ReportController::class, 'highRisk'])->name('high_risk');
    Route::get('/child/{child}/history', [ReportController::class, 'childHistory'])->name('child.history');

    // Downloadable Reports (CSV & PDF)
    Route::get('/export/csv', [ReportController::class, 'exportCsv'])->name('export.csv');
    Route::get('/high-risk/pdf', [ReportController::class, 'exportHighRiskPdf'])->name('high_risk.pdf');

    // Referral Follow-Up
    Route::prefix('referrals')->name('referrals.')->group(function () {
        Route::get('/', [ReferralFollowUpController::class, 'index'])->name('index');
        Route::get('/{referral}', [ReferralFollowUpController::class, 'show'])->name('show');
        Route::patch('/{referral}', [ReferralFollowUpController::class, 'update'])->name('update');
    });
});