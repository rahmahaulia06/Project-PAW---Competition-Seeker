<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\SavedCompetitionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;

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

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/competitions/create', [CompetitionController::class, 'create'])
        ->name('competitions.create');

    Route::post('/competitions', [CompetitionController::class, 'store'])
        ->name('competitions.store');

    Route::get('/competitions/{competition}/edit', [CompetitionController::class, 'edit'])
        ->name('competitions.edit');

    Route::put('/competitions/{competition}', [CompetitionController::class, 'update'])
        ->name('competitions.update');

    Route::delete('/competitions/{competition}', [CompetitionController::class, 'destroy'])
        ->name('competitions.destroy');

    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');

    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('categories.store');

    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])
        ->name('categories.edit');

    Route::put('/categories/{category}', [CategoryController::class, 'update'])
        ->name('categories.update');

    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
        ->name('categories.destroy');


});

require __DIR__.'/auth.php';
