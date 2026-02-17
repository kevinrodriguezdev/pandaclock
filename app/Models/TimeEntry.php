<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeEntry extends Model
{
    protected $fillable = [
        'user_id',
        'check_in',
        'check_out',
        'worked_minutes',
        'notes',
    ];

    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
        'worked_minutes' => 'integer',
    ];

    // ── Relationships ──────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ── Scopes ─────────────────────────────────────────

    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('check_in', Carbon::today());
    }

    public function scopeForDate(Builder $query, string $date): Builder
    {
        return $query->whereDate('check_in', $date);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereNull('check_out');
    }

    // ── Helpers ────────────────────────────────────────

    public function isOpen(): bool
    {
        return $this->check_out === null;
    }

    public function calculateWorkedMinutes(): int
    {
        if ($this->check_out === null) {
            return (int)$this->check_in->diffInMinutes(now());
        }

        return (int)$this->check_in->diffInMinutes($this->check_out);
    }
}