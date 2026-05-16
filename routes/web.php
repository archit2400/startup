<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    $route = match ($role) {
        'admin' => route('admin.dashboard', absolute: false),
        'startup' => route('startup.dashboard', absolute: false),
        'corporate' => route('corporate.dashboard', absolute: false),
        default => '/',
    };
    return redirect($route);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () { return view('admin.dashboard'); })->name('dashboard');
});

Route::middleware(['auth', 'role:startup'])->prefix('startup')->name('startup.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Startup\DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:corporate'])->prefix('corporate')->name('corporate.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Corporate\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('opportunities', \App\Http\Controllers\Corporate\OpportunityController::class);
});

require __DIR__.'/auth.php';
