<?php

use App\Http\Controllers\ChildCommunicationController;
use App\Http\Controllers\CommunicationBoardController;
use App\Http\Controllers\VisualIconController;
use App\Http\Middleware\EnsureUserRole;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', EnsureUserRole::class.':parent'])
    ->prefix('communication')
    ->name('communication.')
    ->group(function () {
        Route::get('/', [CommunicationBoardController::class, 'index'])->name('index');
        Route::post('/children/{childId}/board', [CommunicationBoardController::class, 'store'])
            ->whereNumber('childId')->name('boards.store');
        Route::get('/boards/{boardId}', [CommunicationBoardController::class, 'show'])
            ->whereNumber('boardId')->name('boards.show');
        Route::patch('/boards/{boardId}', [CommunicationBoardController::class, 'update'])
            ->whereNumber('boardId')->name('boards.update');
        Route::get('/custom-icons', [CommunicationBoardController::class, 'customIcons'])->name('custom_icons');

        Route::get('/boards/{boardId}/icons/create', [VisualIconController::class, 'create'])
            ->whereNumber('boardId')->name('icons.create');
        Route::post('/boards/{boardId}/icons', [VisualIconController::class, 'store'])
            ->whereNumber('boardId')->name('icons.store');
        Route::get('/icons/{iconId}/edit', [VisualIconController::class, 'edit'])
            ->whereNumber('iconId')->name('icons.edit');
        Route::put('/icons/{iconId}', [VisualIconController::class, 'update'])
            ->whereNumber('iconId')->name('icons.update');
        Route::delete('/icons/{iconId}', [VisualIconController::class, 'destroy'])
            ->whereNumber('iconId')->name('icons.destroy');
        Route::get('/icons/{iconId}/image', [VisualIconController::class, 'image'])
            ->whereNumber('iconId')->name('icons.image');

        Route::get('/child', [ChildCommunicationController::class, 'select'])->name('child');
        Route::get('/child/{childId}', [ChildCommunicationController::class, 'board'])
            ->whereNumber('childId')->name('child.board');
        Route::get('/child/icons/{iconId}/speak', [ChildCommunicationController::class, 'speak'])
            ->whereNumber('iconId')->name('child.speak');
    });
