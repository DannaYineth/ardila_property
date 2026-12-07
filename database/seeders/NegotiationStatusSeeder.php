<?php

namespace Database\Seeders;

use App\Models\NegotiationStatus;
use Illuminate\Database\Seeder;

class NegotiationStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['slug' => 'registrada', 'name' => 'Registrada', 'color' => '#64748B', 'sort_order' => 1, 'is_terminal' => false, 'description' => 'Propiedad recién ingresada, pendiente de revisión inicial.'],
            ['slug' => 'en-analisis', 'name' => 'En análisis', 'color' => '#2563EB', 'sort_order' => 2, 'is_terminal' => false, 'description' => 'Analista revisando comparables, ARV, impuestos y condición.'],
            ['slug' => 'en-contacto', 'name' => 'En contacto', 'color' => '#7C3AED', 'sort_order' => 3, 'is_terminal' => false, 'description' => 'Comunicación activa con el agente o vendedor.'],
            ['slug' => 'oferta-realizada', 'name' => 'Oferta realizada', 'color' => '#D97706', 'sort_order' => 4, 'is_terminal' => false, 'description' => 'Oferta formal presentada, en espera de respuesta.'],
            ['slug' => 'en-negociacion', 'name' => 'En negociación', 'color' => '#EA580C', 'sort_order' => 5, 'is_terminal' => false, 'description' => 'Contraofertas o ajuste de términos de cierre.'],
            ['slug' => 'descartada', 'name' => 'Descartada', 'color' => '#DC2626', 'sort_order' => 6, 'is_terminal' => true, 'description' => 'Oportunidad descartada tras evaluación financiera o física.'],
            ['slug' => 'cerrada', 'name' => 'Cerrada', 'color' => '#16A34A', 'sort_order' => 7, 'is_terminal' => true, 'description' => 'Negociación concluida exitosamente.'],
        ];

        foreach ($statuses as $status) {
            NegotiationStatus::updateOrCreate(['slug' => $status['slug']], $status);
        }
    }
}
