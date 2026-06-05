<?php

namespace App\Http\Controllers;

use App\Services\Dashboard\DashboardMetricsService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardMetricsService $metrics)
    {
    }

    public function __invoke(Request $request): View
    {
        $payload = $this->metrics->buildFor($request->user());
        $view = $payload['view'];

        unset($payload['view']);

        return view($view, $payload);
    }
}
