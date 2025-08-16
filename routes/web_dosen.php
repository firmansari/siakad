<?php

use App\Http\Controllers\Dosen\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'check.user:teacher'])->group(function() {
    Route::get('/', [DashboardController::class, 'index'])->name('dosen.dashboard');
});
