<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    Route::get('/users', [UserController::class, 'index'])->middleware('permission:employees.view')->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->middleware('permission:employees.create')->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->middleware('permission:employees.create')->name('users.store');
    Route::get('/users/{user}', [UserController::class, 'show'])->middleware('permission:employees.view')->name('users.show');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->middleware('permission:employees.update')->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->middleware('permission:employees.update')->name('users.update');
});
