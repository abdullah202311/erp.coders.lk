<?php

use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function (): void {
    Route::get('/clients', [ClientController::class, 'index'])->middleware('permission:clients.view')->name('clients.index');
    Route::get('/clients/create', [ClientController::class, 'create'])->middleware('permission:clients.create')->name('clients.create');
    Route::post('/clients', [ClientController::class, 'store'])->middleware('permission:clients.create')->name('clients.store');
    Route::delete('/clients/bulk-delete', [ClientController::class, 'bulkDestroy'])->middleware('permission:clients.delete')->name('clients.bulk-destroy');
    Route::get('/clients/{client}', [ClientController::class, 'show'])->middleware('permission:clients.view')->name('clients.show');
    Route::get('/clients/{client}/edit', [ClientController::class, 'edit'])->middleware('permission:clients.update')->name('clients.edit');
    Route::put('/clients/{client}', [ClientController::class, 'update'])->middleware('permission:clients.update')->name('clients.update');
    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->middleware('permission:clients.delete')->name('clients.destroy');
});
