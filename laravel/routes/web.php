<?php

use App\Http\Controllers\ContractorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HardwareItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

Route::get('/hardware', [HardwareItemController::class, 'index'])->name('hardware.index');
Route::post('/hardware', [HardwareItemController::class, 'store'])->name('hardware.store');
Route::put('/hardware/{hardwareItem}', [HardwareItemController::class, 'update'])->name('hardware.update');
Route::delete('/hardware/{hardwareItem}', [HardwareItemController::class, 'destroy'])->name('hardware.destroy');

Route::get('/contractors', [ContractorController::class, 'index'])->name('contractors.index');
Route::post('/contractors', [ContractorController::class, 'store'])->name('contractors.store');
Route::put('/contractors/{contractor}', [ContractorController::class, 'update'])->name('contractors.update');
Route::delete('/contractors/{contractor}', [ContractorController::class, 'destroy'])->name('contractors.destroy');
