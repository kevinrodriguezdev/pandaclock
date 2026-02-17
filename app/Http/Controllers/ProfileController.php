<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function show(Request $request): Response
    {
        $user = $request->user();
        $user->load('roles');

        $todayMinutes = $user->timeEntries()->today()->get()->sum(function ($entry) {
            return $entry->worked_minutes ?? $entry->calculateWorkedMinutes();
        });

        $totalEntries = $user->timeEntries()->count();

        return Inertia::render('Profile', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->roles->pluck('name'),
                'created_at' => $user->created_at->format('d/m/Y'),
            ],
            'stats' => [
                'todayMinutes' => $todayMinutes,
                'todayFormatted' => sprintf('%dh %02dmin', intdiv($todayMinutes, 60), $todayMinutes % 60),
                'totalEntries' => $totalEntries,
            ],
        ]);
    }
}