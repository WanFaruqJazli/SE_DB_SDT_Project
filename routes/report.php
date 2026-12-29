<?php

use App\Http\Controllers\ReferralFollowUpController;
use App\Http\Controllers\ParentReportDownloadController;
use App\Http\Controllers\ReportController;
use App\Http\Middleware\EnsureUserRole;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', EnsureUserRole::class.':ngo_admin'])
    ->prefix('reports')
    ->name('reports.')
    ->group(function () {
        Route::get('/', [ReportController::class, 'dashboard'])->name('dashboard');
        Route::get('/archive', [ReportController::class, 'archive'])->name('archive');
        Route::post('/generated', [ReportController::class, 'generate'])->name('generate');
        Route::get('/generated/{report}/download', [ReportController::class, 'download'])
            ->whereNumber('report')->name('download');

        Route::get('/high-risk', [ReportController::class, 'highRisk'])->name('high_risk');
        Route::get('/high-risk/pdf', [ReportController::class, 'highRiskPdf'])->name('high_risk.pdf');
        Route::post('/high-risk/pdf', [ReportController::class, 'highRiskPdf'])->name('high_risk.export');

        Route::get('/screening-records', [ReportController::class, 'records'])->name('records');
        Route::get('/screening-records/child/{childId}', [ReportController::class, 'childHistory'])
            ->whereNumber('childId')->name('records.child');

        Route::get('/referrals', [ReferralFollowUpController::class, 'index'])->name('referrals.index');
        Route::get('/referrals/{recommendationId}', [ReferralFollowUpController::class, 'show'])
            ->whereNumber('recommendationId')->name('referrals.show');
        Route::patch('/referrals/{recommendationId}/status', [ReferralFollowUpController::class, 'updateStatus'])
            ->whereNumber('recommendationId')->name('referrals.update_status');
    });

Route::middleware(['auth', EnsureUserRole::class.':parent'])
    ->prefix('screening/reports')->name('screening.reports.')
    ->group(function () {
        Route::get('/', [ParentReportDownloadController::class, 'index'])->name('index');
        Route::get('/{reportId}/download', [ParentReportDownloadController::class, 'download'])
            ->whereNumber('reportId')->name('download');
    });
