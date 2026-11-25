<?php

use App\Http\Controllers\BooksController;
use App\Http\Controllers\ReportsController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::resource('books', BooksController::class);
    Route::get('reports/export/pdf', [ReportsController::class, 'exportPDF'])->name('reports.export.pdf');
    Route::get('reports/export/excel', [ReportsController::class, 'exportExcel'])->name('reports.export.excel');
    Route::get('reports', [ReportsController::class, 'index'])->name('reports.index');
});

require __DIR__.'/settings.php';
