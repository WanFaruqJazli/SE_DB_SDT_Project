<?php

use App\Http\Controllers\ReferralFollowUpController;
use App\Http\Controllers\ReportController;
use App\Http\Middleware\EnsureUserRole;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', EnsureUserRole::class.':ngo_admin'])
    ->prefix('reports')
    ->name('reports.')
    ->group(function () {
        Route::get('/', [ReportController::class, 'dashboard'])->name('dashboard');

        Route::get('/high-risk', [ReportController::class, 'highRisk'])->name('high_risk');
        Route::get('/high-risk/pdf', [ReportController::class, 'highRiskPdf'])->name('high_risk.pdf');

        Route::get('/screening-records', [ReportController::class, 'records'])->name('records');
        Route::get('/screening-records/child/{childId}', [ReportController::class, 'childHistory'])
            ->whereNumber('childId')->name('records.child');

        Route::get('/referrals', [ReferralFollowUpController::class, 'index'])->name('referrals.index');
        Route::get('/referrals/{recommendationId}', [ReferralFollowUpController::class, 'show'])
            ->whereNumber('recommendationId')->name('referrals.show');
        Route::patch('/referrals/{recommendationId}/status', [ReferralFollowUpController::class, 'updateStatus'])
            ->whereNumber('recommendationId')->name('referrals.update_status');
    });
