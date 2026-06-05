<?php

use App\Http\Controllers\Portals\ClientPortalController;
use App\Http\Controllers\Portals\EmployeePortalController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'permission:client_portal.view'])->group(function (): void {
    Route::get('/portal/client', ClientPortalController::class)->name('portals.client');
    Route::get('/portal/client/invoices/{invoice}/download', [ClientPortalController::class, 'downloadInvoice'])->name('portals.client.invoices.download');
    Route::get('/portal/client/quotations/{quotation}/download', [ClientPortalController::class, 'downloadQuotation'])->name('portals.client.quotations.download');
});

Route::middleware(['auth', 'permission:employee_portal.view'])->group(function (): void {
    Route::get('/portal/employee', EmployeePortalController::class)->name('portals.employee');
});
