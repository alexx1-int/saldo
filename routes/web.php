<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.form', ['register' => false])->name('login');
    Route::view('/register', 'auth.form', ['register' => true])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('transactions', TransactionController::class)->except('show')
        ->middlewareFor(['edit', 'update', 'destroy'], 'can:manage,transaction');
    Route::resource('categories', CategoryController::class)->except('show')
        ->middlewareFor(['edit', 'update', 'destroy'], 'can:manage,category');
    Route::resource('goals', GoalController::class)->except('show')
        ->middlewareFor(['edit', 'update', 'destroy'], 'can:manage,goal');
});
