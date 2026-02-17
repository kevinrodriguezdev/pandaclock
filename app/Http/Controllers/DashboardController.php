<?php

namespace App\Http\Controllers;

use App\Services\TimeTrackingService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(
        private TimeTrackingService $timeTracking
        )
    {
    }

    public function index(Request $request): Response
    {
        $user = $request->user();
        $openEntry = $this->timeTracking->getOpenEntry($user);
        $summary = $this->timeTracking->getDailySummary($user);

        return Inertia::render('Home', [
            'isCheckedIn' => $openEntry !== null,
            'openEntry' => $openEntry,
            'todayEntries' => $summary['entries'],
            'totalMinutes' => $summary['total_minutes'],
            'totalHours' => $summary['total_hours'],
            'formattedTime' => $summary['formatted_time'],
            'userName' => $user->name,
        ]);
    }
}