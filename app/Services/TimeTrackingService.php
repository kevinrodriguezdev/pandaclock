<?php

namespace App\Services;

use App\Models\TimeEntry;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class TimeTrackingService
{
    /**
     * Check in the user. Creates a new open time entry.
     *
     * @throws \RuntimeException if user already has an open entry
     */
    public function checkIn(User $user): TimeEntry
    {
        if ($user->hasOpenEntry()) {
            throw new \RuntimeException('Ya tienes un fichaje abierto. Debes fichar salida primero.');
        }

        return TimeEntry::create([
            'user_id' => $user->id,
            'check_in' => now(),
        ]);
    }

    /**
     * Check out the user. Closes the open time entry and calculates worked minutes.
     *
     * @throws \RuntimeException if user has no open entry
     */
    public function checkOut(User $user): TimeEntry
    {
        $entry = $user->openEntry();

        if (!$entry) {
            throw new \RuntimeException('No tienes ningún fichaje abierto. Debes fichar entrada primero.');
        }

        $entry->check_out = now();
        $entry->worked_minutes = $entry->calculateWorkedMinutes();
        $entry->save();

        return $entry;
    }

    /**
     * Get the daily summary for a user on a given date.
     */
    public function getDailySummary(User $user, ?string $date = null): array
    {
        $date = $date ?? Carbon::today()->toDateString();

        $entries = TimeEntry::forUser($user->id)
            ->forDate($date)
            ->orderBy('check_in', 'desc')
            ->get();

        $totalMinutes = $entries->sum(function (TimeEntry $entry) {
            return $entry->worked_minutes ?? $entry->calculateWorkedMinutes();
        });

        return [
            'date' => $date,
            'entries' => $entries,
            'total_minutes' => $totalMinutes,
            'total_hours' => round($totalMinutes / 60, 2),
            'formatted_time' => $this->formatMinutes($totalMinutes),
        ];
    }

    /**
     * Check if the user currently has an open entry.
     */
    public function hasOpenEntry(User $user): bool
    {
        return $user->hasOpenEntry();
    }

    /**
     * Get the current open entry for a user, if any.
     */
    public function getOpenEntry(User $user): ?TimeEntry
    {
        return $user->openEntry();
    }

    /**
     * Format minutes into HH:MM string.
     */
    private function formatMinutes(int $minutes): string
    {
        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;

        return sprintf('%dh %02dmin', $hours, $mins);
    }
}