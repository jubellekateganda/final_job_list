<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;

// PALITAN MO ITO:
// Imbes na view('welcome'), ituro natin sa JobController
Route::get('/', [JobController::class, 'index']);

// Ang ibang routes mo ay tama na:
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');