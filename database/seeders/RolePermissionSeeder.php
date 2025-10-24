<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Roles base
        $admin     = Role::firstOrCreate(['name' => 'admin',     'guard_name' => 'web']);
        $direccion = Role::firstOrCreate(['name' => 'direccion', 'guard_name' => 'web']);

        // (Opcional) Permiso genérico para módulos académicos
        $perm = Permission::firstOrCreate(['name' => 'access academic', 'guard_name' => 'web']);

        // Asigna permiso al rol (si luego usas middleware('permission:access academic'))
        $admin->givePermissionTo($perm);
        $direccion->givePermissionTo($perm);

        // Busca usuario destino: por .env ADMIN_EMAIL o el primero
        $email = env('ADMIN_EMAIL');
        $user  = $email ? User::where('email', $email)->first() : User::query()->orderBy('id')->first();

        if ($user) {
            $user->assignRole('admin'); // 👈 ¡listo! ya podrá acceder a /students, etc.
        }
    }
}
