<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/projects', [HomeController::class, 'projects'])->name('projects.index');
Route::get('/magazine', [HomeController::class, 'magazine'])->name('magazine.index');
Route::get('/magazine/{article}', [HomeController::class, 'article'])->name('magazine.show');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.attempt');

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{message}', [MessageController::class, 'show'])->name('messages.show');
        Route::post('messages/{message}/toggle', [MessageController::class, 'toggle'])->name('messages.toggle');
        Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('content/{resource}', [ResourceController::class, 'index'])->name('resources.index');
        Route::get('content/{resource}/create', [ResourceController::class, 'create'])->name('resources.create');
        Route::post('content/{resource}', [ResourceController::class, 'store'])->name('resources.store');
        Route::get('content/{resource}/{id}/edit', [ResourceController::class, 'edit'])->name('resources.edit');
        Route::put('content/{resource}/{id}', [ResourceController::class, 'update'])->name('resources.update');
        Route::delete('content/{resource}/{id}', [ResourceController::class, 'destroy'])->name('resources.destroy');
    });
});
