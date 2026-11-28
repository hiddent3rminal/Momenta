<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TimelineController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : view('welcome');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/u/{user:username}/{slug}', [TimelineController::class, 'publicTimeline'])->name('timelines.public');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/timeline/create', [TimelineController::class, 'create'])->name('timelines.create');
    Route::post('/timeline', [TimelineController::class, 'store'])->name('timelines.store');
    Route::get('/timeline/{timeline}/edit', [TimelineController::class, 'edit'])->whereNumber('timeline')->name('timelines.edit');
    Route::put('/timeline/{timeline}', [TimelineController::class, 'update'])->whereNumber('timeline')->name('timelines.update');
    Route::delete('/timeline/{timeline}', [TimelineController::class, 'destroy'])->whereNumber('timeline')->name('timelines.destroy');
    Route::get('/timeline/{timeline}', [TimelineController::class, 'show'])->whereNumber('timeline')->name('timelines.show');

    Route::post('/timeline/{timeline}/events', [EventController::class, 'store'])->whereNumber('timeline')->name('events.store');
    Route::put('/timeline/{timeline}/events/{event}', [EventController::class, 'update'])->whereNumber(['timeline', 'event'])->name('events.update');
    Route::delete('/timeline/{timeline}/events/{event}', [EventController::class, 'destroy'])->whereNumber(['timeline', 'event'])->name('events.destroy');
});
