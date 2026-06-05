<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/dashboard.php';
require __DIR__ . '/crm.php';
require __DIR__ . '/trash.php';
require __DIR__ . '/users.php';
require __DIR__ . '/projects.php';
require __DIR__ . '/finance.php';
require __DIR__ . '/portals.php';
