<?php

use App\Http\Controllers\PagesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VoitureController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/contact', [PagesController::class, 'contact']);

    Route::get('/parkings', [PagesController::class, 'parkings']);
    Route::get('/parkings/{id}', [PagesController::class, 'parkingDetail']);

    Route::get('/ajouter', [PagesController::class, 'ajouter']);
    Route::post('/insert', [PagesController::class, 'insert']);

    Route::get('/modifier/{id}', [PagesController::class, 'modifier_parking']);
    Route::post('/enregistrer_parking/{id}', [PagesController::class, 'enregistrer_parking']);

    Route::delete('/supprimer/{id}', [PagesController::class, 'supprimer_parking']);

    Route::get('/vehicules', [VoitureController::class, 'vehicules'])->name('vehicules');

    Route::get('/ajouter_voiture', [VoitureController::class, 'ajouter_voiture']);
    Route::post('/enregistrer_ajout', [VoitureController::class, 'enregistrer_ajout']);

    Route::get('/voitureDetails/{id}', [VoitureController::class, 'voitureDetails']);

    Route::get('/modifier_voiture/{id}', [VoitureController::class, 'modifier_voiture']);
    Route::post('/enregistrer/{id}', [VoitureController::class, 'enregistrer']);

    Route::delete('/supprimer_voiture/{id}', [VoitureController::class, 'supprimer_voiture']);
});

Route::get('/search_parking', [PagesController::class, 'search']);

require __DIR__.'/auth.php';
