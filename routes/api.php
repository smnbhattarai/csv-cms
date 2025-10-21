<?php

declare(strict_types=1);

use App\Http\Controllers\Api\CompanyController;
use Illuminate\Support\Facades\Route;

Route::get('/company', [CompanyController::class, 'index'])->name('api.company.index');
Route::post('/company', [CompanyController::class, 'store'])->name('api.company.store');
