<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExpertController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\AtelierController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\InscriptionController;

Route::resource('experts', ExpertController::class);
Route::resource('evenements', EvenementController::class);
Route::get('/evenements/filter', [EvenementController::class, 'filter'])->name('evenements.filter');
Route::resource('ateliers', AtelierController::class);
Route::resource('participants', ParticipantController::class);
Route::resource('inscriptions', InscriptionController::class);
