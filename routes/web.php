<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FocusController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. LANDING GATE: When someone first opens the website
Route::get('/', function () {
    if (Auth::check()) {
        // If they are already logged in, skip the login wall and open the timer
        return redirect()->route('focus.timer'); 
    }
    // Otherwise, render your custom FocusFlow login screen right away
    return view('auth.login'); 
});

// 2. SECURE APP WORKSPACE: Wrapped inside 'auth' middleware protection
Route::middleware(['auth'])->group(function () {
    
    // Timer Dashboard Channels
    Route::get('/timer', [FocusController::class, 'timer'])->name('focus.timer');
    Route::post('/log-distraction', [FocusController::class, 'logDistraction'])->name('focus.distraction.log');

    // Tasks Management CRUD Modules
    Route::get('/tasks', [FocusController::class, 'tasks'])->name('focus.tasks');
    Route::post('/tasks', [FocusController::class, 'storeTask'])->name('focus.tasks.store');
    Route::post('/tasks/{id}/toggle', [FocusController::class, 'toggleTask'])->name('focus.tasks.toggle');
    Route::delete('/tasks/{id}', [FocusController::class, 'deleteTask'])->name('focus.tasks.delete');

    // Performance Metrics Calculations Engine
    Route::get('/stats', [FocusController::class, 'stats'])->name('focus.stats');

    // Admin Control Center Routes
    Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/system-update', [AdminController::class, 'updateStatus'])->name('admin.system.update');
    });

    Route::middleware(['auth'])->group(function () {
    // ... your existing routes ...
    Route::post('/timer/log', [FocusController::class, 'storeTimerLog'])->name('timer.log');
});
    
});

// 3. CORE AUTHENTICATION ROUTING: Handles background registration, login post, and session teardowns
Auth::routes();