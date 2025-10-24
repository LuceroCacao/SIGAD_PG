<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class InitRolesSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $direccion = Role::firstOrCreate(['name' => 'direccion']);

        $u = User::where('email', 'tu_correo@ejemplo.com')->first();
        if ($u) {
            $u->assignRole($admin);
        }
    }
}
