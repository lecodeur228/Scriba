<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PostGeneratorController;

Route::get('/', [PostGeneratorController::class, 'index'])->name('generator.index');
Route::post('/generate', [PostGeneratorController::class, 'generate'])->name('generator.generate');

