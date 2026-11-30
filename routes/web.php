<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AuthenticatedSessionController;
use App\Http\Controllers\Admin\ContentItemController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HomepageSectionController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\HomepageController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomepageController::class)->name('home');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('throttle:5,1')->group(function (): void {
        Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    });

    Route::middleware('auth')->group(function (): void {
        Route::get('/', DashboardController::class)
            ->middleware('role:super_admin,editor,enquiry_manager')
            ->name('dashboard');
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
        Route::middleware('role:super_admin,editor')->group(function (): void {
            Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
            Route::get('/menus/{menu}/edit', [MenuController::class, 'edit'])->name('menus.edit');
            Route::put('/menus/{menu}', [MenuController::class, 'update'])->name('menus.update');
            Route::get('/content-items/{type}', [ContentItemController::class, 'index'])->name('content-items.index');
            Route::get('/content-items/{type}/create', [ContentItemController::class, 'create'])->name('content-items.create');
            Route::post('/content-items/{type}', [ContentItemController::class, 'store'])->name('content-items.store');
            Route::get('/content-items/{type}/{contentItem}/edit', [ContentItemController::class, 'edit'])->name('content-items.edit');
            Route::put('/content-items/{type}/{contentItem}', [ContentItemController::class, 'update'])->name('content-items.update');
            Route::delete('/content-items/{type}/{contentItem}', [ContentItemController::class, 'destroy'])->name('content-items.destroy');
            Route::get('/homepage-sections', [HomepageSectionController::class, 'index'])->name('homepage-sections.index');
            Route::post('/homepage-sections/reorder', [HomepageSectionController::class, 'reorder'])->name('homepage-sections.reorder');
            Route::get('/homepage-sections/{homepageSection}/edit', [HomepageSectionController::class, 'edit'])->name('homepage-sections.edit');
            Route::put('/homepage-sections/{homepageSection}', [HomepageSectionController::class, 'update'])->name('homepage-sections.update');
            Route::get('/homepage-sections/{homepageSection}/preview', [HomepageSectionController::class, 'preview'])->name('homepage-sections.preview');
            Route::post('/homepage-sections/{homepageSection}/preview', [HomepageSectionController::class, 'previewDraft'])->name('homepage-sections.preview-draft');
        });
        Route::get('/activity-logs', ActivityLogController::class)
            ->middleware('role:super_admin')
            ->name('activity-logs.index');
    });
});
