<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Usuarios
            ['name' => 'users.view', 'description' => 'Ver usuarios'],
            ['name' => 'users.create', 'description' => 'Registrar usuarios'],
            ['name' => 'users.edit_name', 'description' => 'Modificar nombres de usuarios'],

            // Clientes
            ['name' => 'clients.view', 'description' => 'Ver clientes'],
            ['name' => 'clients.create', 'description' => 'Registrar clientes'],
            ['name' => 'clients.edit', 'description' => 'Editar clientes'],
            ['name' => 'clients.delete', 'description' => 'Eliminar clientes'],

            // Vehículos
            ['name' => 'vehicles.view', 'description' => 'Ver vehículos'],
            ['name' => 'vehicles.create', 'description' => 'Registrar vehículos'],
            ['name' => 'vehicles.edit', 'description' => 'Editar vehículos'],
            ['name' => 'vehicles.delete', 'description' => 'Eliminar vehículos'],

            // Registros de reparación
            ['name' => 'car_records.view', 'description' => 'Ver registros de reparación'],
            ['name' => 'car_records.create', 'description' => 'Registrar reparaciones'],
            ['name' => 'car_records.edit', 'description' => 'Editar reparaciones'],
            ['name' => 'car_records.delete', 'description' => 'Eliminar registros de reparación'],

            // Facturas
            ['name' => 'invoices.view', 'description' => 'Ver facturas'],
            ['name' => 'invoices.create', 'description' => 'Crear facturas'],
            ['name' => 'invoices.send', 'description' => 'Enviar facturas por correo'],

        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission['name']],
                ['description' => $permission['description']]
            );
        }
    }
}