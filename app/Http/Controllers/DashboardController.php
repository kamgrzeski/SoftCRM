<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService,
    ) {}

    public function index(): View
    {
        return view('crm.dashboard.index', $this->dashboardService->getDashboardData());
    }

    public function processReloadInformation(): RedirectResponse
    {
        $this->dashboardService->refreshCache();

        return redirect()
            ->back()
            ->with('message_success', $this->getMessage('messages.cache_reload'));
    }
}
