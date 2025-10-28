<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FinancialController;

Route::get('/', [FinancialController::class, 'index'])->name('financials.index');

Route::get('/create', [FinancialController::class, 'create'])->name('financials.create');
Route::post('/store',  [FinancialController::class, 'store'])->name('financials.store');
Route::get('/edit/{financial}',   [FinancialController::class, 'edit'])->name('financials.edit');
Route::put('/update/{financial}', [FinancialController::class, 'update'])->name('financials.update');
Route::delete('/delete/{financial}', [FinancialController::class, 'destroy'])->name('financials.destroy');

Route::get('/visualization', [FinancialController::class, 'chart'])->name('financials.chart');
Route::get('/chart-data',    [FinancialController::class, 'chartData'])->name('financials.chartData');
