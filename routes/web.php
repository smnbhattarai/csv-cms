<?php

declare(strict_types=1);

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/companies', [PageController::class, 'company'])->name('company');
Route::get('/import-companies', [PageController::class, 'importCompany'])->name('company.import');
