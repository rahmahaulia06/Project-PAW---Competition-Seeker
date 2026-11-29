<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\SavedCompetitionController;

Route::get('/', function () {
    return view('home.index');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/competitions', [CompetitionController::class, 'index'])
    ->name('competitions.index');

Route::get('/competitions/{competition}', [CompetitionController::class, 'show'])
    ->name('competitions.show');

Route::middleware('auth')->group(function () {

    Route::get('/saved-competitions', [SavedCompetitionController::class, 'index'])
        ->name('saved.index');

    Route::post('/competitions/{competition}/save', [SavedCompetitionController::class, 'store'])
        ->name('competitions.save');

    Route::delete('/saved-competitions/{savedCompetition}', [SavedCompetitionController::class, 'destroy'])
        ->name('saved.destroy');

});

require __DIR__.'/auth.php';
