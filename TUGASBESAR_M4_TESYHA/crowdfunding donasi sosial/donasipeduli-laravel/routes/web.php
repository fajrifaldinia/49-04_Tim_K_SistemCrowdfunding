<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RekeningController;

Route::get('/', [RekeningController::class, 'index'])->name('rekening.index');
Route::post('/rekening', [RekeningController::class, 'store'])->name('rekening.store');
Route::put('/rekening/{rekening}', [RekeningController::class, 'update'])->name('rekening.update');
Route::delete('/rekening/{rekening}', [RekeningController::class, 'destroy'])->name('rekening.destroy');
