<?php

namespace App\Http\Controllers;

use App\Services\TimeTrackingService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TimeEntryController extends Controller
{
    public function __construct(
        private TimeTrackingService $timeTracking
        )
    {
    }

    public function checkIn(Request $request)
    {
        try {
            $this->timeTracking->checkIn($request->user());

            return redirect()->back()->with('success', '¡Entrada fichada correctamente!');
        }
        catch (\RuntimeException $e) {
            return redirect()->back()->withErrors(['clock' => $e->getMessage()]);
        }
    }

    public function checkOut(Request $request)
    {
        try {
            $this->timeTracking->checkOut($request->user());

            return redirect()->back()->with('success', '¡Salida fichada correctamente!');
        }
        catch (\RuntimeException $e) {
            return redirect()->back()->withErrors(['clock' => $e->getMessage()]);
        }
    }

    public function dailySummary(Request $request): Response
    {
        $date = $request->query('date');
        $summary = $this->timeTracking->getDailySummary($request->user(), $date);

        return Inertia::render('DailySummary', [
            'summary' => $summary,
            'selectedDate' => $date ?? now()->toDateString(),
        ]);
    }
}