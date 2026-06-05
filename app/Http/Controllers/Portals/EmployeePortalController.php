<?php

namespace App\Http\Controllers\Portals;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class EmployeePortalController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        return redirect()->route('dashboard');
    }
}
