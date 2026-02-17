<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ── Relationships ──────────────────────────────────

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    public function timeEntries(): HasMany
    {
        return $this->hasMany(TimeEntry::class);
    }

    // ── Role Helpers ───────────────────────────────────

    public function hasRole(string $role): bool
    {
        return $this->roles()->where('name', $role)->exists();
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isEmpleado(): bool
    {
        return $this->hasRole('empleado');
    }

    public function isManager(): bool
    {
        return $this->hasRole('manager');
    }

    // ── Time Entry Helpers ─────────────────────────────

    public function todayEntries(): HasMany
    {
        return $this->timeEntries()->today()->orderBy('check_in', 'desc');
    }

    public function hasOpenEntry(): bool
    {
        return $this->timeEntries()->open()->exists();
    }

    public function openEntry(): ?TimeEntry
    {
        return $this->timeEntries()->open()->first();
    }
}