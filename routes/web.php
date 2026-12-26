<?php

use App\Http\Controllers\AdminRequestController;
use App\Http\Controllers\RequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RequestController::class, 'home'])->name('home');
Route::post('/requests', [RequestController::class, 'store'])->middleware('throttle:5,1')->name('requests.store');
Route::get('/admin/requests', [RequestController::class, 'index'])->middleware('auth.basic');

Route::middleware('auth.basic')->group(function() {
    Route::get('admin/request/{specialistRequest}',[AdminRequestController::class,'show']);
    Route::patch('/admin/requests/{specialistRequest}',[AdminRequestController::class,'update']);
});
