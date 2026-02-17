<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'admin', 'description' => 'Administrador con acceso total al sistema'],
            ['name' => 'empleado', 'description' => 'Empleado con acceso a sus propios fichajes'],
            ['name' => 'manager', 'description' => 'Manager con acceso a reportes de su equipo (futuro)'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role['name']], $role);
        }
    }
}