<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();
        $empleadoRole = Role::where('name', 'empleado')->first();

        // Admin user
        $admin = User::firstOrCreate(
        ['email' => 'admin@pandaclock.com'],
        [
            'name' => 'Administrador',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]
        );
        $admin->roles()->syncWithoutDetaching([$adminRole->id]);

        // Demo employees
        $employees = [
            ['name' => 'María García', 'email' => 'maria@pandaclock.com'],
            ['name' => 'Carlos López', 'email' => 'carlos@pandaclock.com'],
            ['name' => 'Ana Martínez', 'email' => 'ana@pandaclock.com'],
        ];

        foreach ($employees as $employeeData) {
            $employee = User::firstOrCreate(
            ['email' => $employeeData['email']],
            [
                'name' => $employeeData['name'],
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
            );
            $employee->roles()->syncWithoutDetaching([$empleadoRole->id]);
        }
    }
}