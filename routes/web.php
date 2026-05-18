<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SleepLogController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Sleep Logs
    Route::get('/sleep-logs', [SleepLogController::class, 'index'])->name('sleep-logs.index');
    Route::post('/sleep-logs', [SleepLogController::class, 'store'])->name('sleep-logs.store');

    // Journal
    Route::get('/journal', [JournalController::class, 'index'])->name('journal.index');
    Route::post('/journal', [JournalController::class, 'store'])->name('journal.store');

    // Wellness Guide (Static for now)
    Route::get('/wellness', function() {
        return view('wellness');
    })->name('wellness');

    // Fitness Refresh
    Route::post('/fitness/refresh', [DashboardController::class, 'refreshFitness'])->name('fitness.refresh');

    // ChatBot
    Route::get('/chatbot', [\App\Http\Controllers\ChatBotController::class, 'index'])->name('chatbot.index');
    Route::post('/chatbot/chat', [\App\Http\Controllers\ChatBotController::class, 'chat'])->name('chatbot.chat');
});

// Google Auth
Route::get('/login/google', [App\Http\Controllers\FitController::class, 'redirect'])->name('login.google');
Route::get('/auth/google/callback', [App\Http\Controllers\FitController::class, 'callback'])->name('google.callback');
Route::get('/fitness-data', [App\Http\Controllers\FitController::class, 'getFitnessData'])->middleware('auth');

// Language Switching
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'hi', 'te'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');



require __DIR__.'/auth.php';

// Advanced Routing: Groups and Prefixing (Unit III)
Route::middleware(['auth'])->prefix('user')->group(function () {
    Route::resource('feedback', \App\Http\Controllers\FeedbackController::class);
});
