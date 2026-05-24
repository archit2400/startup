<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $opportunities = \App\Models\Opportunity::with('corporateProfile.user')->latest()->take(6)->get();
    $pitches = \App\Models\Pitch::with('startupProfile.user')->latest()->take(6)->get();
    return view('welcome', compact('opportunities', 'pitches'));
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
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:startup'])->prefix('startup')->name('startup.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Startup\DashboardController::class, 'index'])->name('dashboard');
    Route::post('/opportunities/{opportunity}/apply', [\App\Http\Controllers\Startup\ApplicationController::class, 'store'])->name('opportunities.apply');
    
    // Startup Profile edit/update
    Route::get('/profile', [\App\Http\Controllers\Startup\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\Startup\ProfileController::class, 'update'])->name('profile.update');

    // Startup Pitches CRUD
    Route::resource('pitches', \App\Http\Controllers\Startup\PitchController::class);

    // Proposal Accept/Decline
    Route::post('/proposals/{proposal}/accept', [\App\Http\Controllers\ProposalController::class, 'accept'])->name('proposals.accept');
    Route::post('/proposals/{proposal}/decline', [\App\Http\Controllers\ProposalController::class, 'decline'])->name('proposals.decline');
});

Route::middleware(['auth', 'role:corporate'])->prefix('corporate')->name('corporate.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Corporate\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('opportunities', \App\Http\Controllers\Corporate\OpportunityController::class);

    // Corporate Proposal store
    Route::post('/pitches/{pitch}/proposals', [\App\Http\Controllers\ProposalController::class, 'store'])->name('pitches.proposals.store');

    // Corporate Application Shortlist/Reject
    Route::post('/applications/{application}/shortlist', [\App\Http\Controllers\Corporate\ApplicationController::class, 'shortlist'])->name('applications.shortlist');
    Route::post('/applications/{application}/reject', [\App\Http\Controllers\Corporate\ApplicationController::class, 'reject'])->name('applications.reject');
});

require __DIR__.'/auth.php';
