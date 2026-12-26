<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BomController;

Route::get('/bom', [BomController::class, 'index'])->name('bom.index');
Route::post('/bom', [BomController::class, 'store'])->name('bom.store');
Route::delete('/bom/clear', [BomController::class, 'clear'])->name('bom.clear');
