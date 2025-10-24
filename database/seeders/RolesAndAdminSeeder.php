<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Crear roles con guard 'web'
        $adminRole     = Role::findOrCreate('admin', 'web');
        $direccionRole = Role::findOrCreate('direccion', 'web');
        $docenteRole   = Role::findOrCreate('docente', 'web');

        // Crear usuario admin si no existe
        $admin = User::firstOrCreate(
            ['email' => 'admin@sigad.test'],
            [
                'name' => 'Administrador SIGAD',
                'password' => Hash::make('12345678'),
            ]
        );

        // Asignar rol admin
        if (!$admin->hasRole('admin')) {
            $admin->assignRole($adminRole);
        }
    }
}
