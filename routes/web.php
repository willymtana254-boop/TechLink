<?php

use App\Http\Controllers\AdminRequestController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RequestController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [RequestController::class, 'home'])->name('home');
Route::post('/requests', [RequestController::class, 'store'])->middleware('throttle:5,1')->name('requests.store');

Route::middleware('guest')->group(function() {
    Route::get('/login',[AuthController::class,'show'])->name('login');
    Route::post('/login',[AuthController::class,'login'])->middleware('throttle:10,1');
});

Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');

Route::middleware([ 'auth',EnsureAdmin::class])->prefix('admin')->group(function () {
    Route::get('/requests',[RequestController::class,'index']);
    Route::get('/requests/{specialistRequest}',[AdminRequestController::class,'show']);
    Route::patch('/requests/{specialistRequest}',[AdminRequestController::class,'update']);
});
