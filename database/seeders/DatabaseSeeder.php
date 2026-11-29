<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminRol = Rol::create([
            'nombre' => 'Administrador',
            'descripcion' => 'Dueño de bodega con control total del sistema',
        ]);

        Rol::create([
            'nombre' => 'Empleado',
            'descripcion' => 'Personal operativo registrado por el dueño',
        ]);

        User::create([
            'name' => 'Dueño Bodega',
            'email' => 'admin@bodega.com',
            'password' => Hash::make('Admin12345'),
            'rol_id' => $adminRol->id,
            'activo' => true,
        ]);
    }
}