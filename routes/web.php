<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/studio', [HomeController::class, 'studio'])->name('studio');
Route::get('/insight', [HomeController::class, 'insight'])->name('insight');
Route::get('/insight/{slug}', [HomeController::class, 'insightShow'])->name('insight.show');
Route::get('/expertise', [HomeController::class, 'expertise'])->name('expertise');
Route::get('/works', [HomeController::class, 'works'])->name('works');
Route::get('/works/{slug}', [HomeController::class, 'workShow'])->name('works.show');
