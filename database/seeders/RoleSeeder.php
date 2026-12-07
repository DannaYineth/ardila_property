<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'slug' => 'admin',
                'name' => 'Administrador',
                'description' => 'Gestiona usuarios, permisos, auditoría, reportes y supervisión general del sistema (propuesta técnica inicial).',
                'permissions_json' => [
                    'users.manage', 'audit.view', 'properties.manage', 'comparables.manage', 'ai.extract', 'reports.view', 'evaluations.manage',
                ],
            ],
            [
                'slug' => 'analyst',
                'name' => 'Analista Inmobiliario',
                'description' => 'Registra y consulta propiedades On Market, comparables, extracción asistida por IA y seguimiento de negociaciones.',
                'permissions_json' => [
                    'properties.manage', 'comparables.manage', 'ai.extract', 'reports.view', 'evaluations.manage',
                ],
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
