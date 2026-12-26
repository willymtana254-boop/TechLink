<?php

use App\Http\Controllers\AdminRequestController;
use App\Http\Controllers\RequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RequestController::class, 'home'])->name('home');
Route::post('/requests', [RequestController::class, 'store'])->middleware('throttle:5,1')->name('requests.store');

Route::middleware('auth.basic')->prefix('admin/requests')->name('admin.requests.')->group(function () {
    Route::get('/', [RequestController::class, 'index'])->name('index');
    Route::get('/{specialistRequest}', [AdminRequestController::class, 'show'])->name('show');
    Route::patch('/{specialistRequest}', [AdminRequestController::class, 'update'])->name('update');
});
