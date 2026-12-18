<?php

namespace App\Http\Controllers;

use App\Services\DashboardMetricsService;
use App\Services\RetainerBalances;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardMetricsService $dashboardMetrics, RetainerBalances $retainers): View
    {
        $recentEntries = $dashboardMetrics->getRecentEntries();
        $lastEntry = $recentEntries->first();
        $runningTimer = $dashboardMetrics->getRunningTimer();
        $weeklyMetrics = $dashboardMetrics->getWeeklyMetrics();

        return view('dashboard', [
            'weeklyMetrics' => $weeklyMetrics,
            'recentEntries' => $recentEntries,
            'lastEntry' => $lastEntry,
            'runningTimer' => $runningTimer,
            'retainerBalances' => $retainers->forMonth($request->user()->retainerTimezone())->take(3),
        ]);
    }
}
