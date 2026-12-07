<?php

namespace Database\Seeders;

use App\Models\AiExtraction;
use App\Models\AuditLog;
use App\Models\Comparable;
use App\Models\EvaluationSession;
use App\Models\NegotiationStatus;
use App\Models\Property;
use App\Models\PropertyStatusHistory;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            NegotiationStatusSeeder::class,
        ]);

        $adminRole = Role::where('slug', 'admin')->firstOrFail();
        $analystRole = Role::where('slug', 'analyst')->firstOrFail();

        $admin = User::updateOrCreate(
            ['email' => 'admin@ardilaproperty.test'],
            [
                'role_id' => $adminRole->id,
                'name' => 'Administrador Ardila',
                'password' => Hash::make('Admin2026*'),
                'is_active' => true,
                'locale' => 'es',
                'email_verified_at' => now(),
            ]
        );

        $analyst = User::updateOrCreate(
            ['email' => 'analista@ardilaproperty.test'],
            [
                'role_id' => $analystRole->id,
                'name' => 'Analista Inmobiliario Demo',
                'password' => Hash::make('Analista2026*'),
                'is_active' => true,
                'locale' => 'es',
                'email_verified_at' => now(),
            ]
        );

        if (Property::count() > 0) {
            return;
        }

        $statuses = NegotiationStatus::pluck('id', 'slug');

        $samples = [
            [
                'address' => '2814 Lyndale Ave S',
                'zip_code' => '55408',
                'listing_price' => 289000.00,
                'offer_price' => 248000.00,
                'arv' => 355000.00,
                'annual_taxes' => 4120.50,
                'debt_amount' => 0.00,
                'area_value' => 1680,
                'area_unit' => 'sqft',
                'bedrooms' => 3,
                'bathrooms' => 2.0,
                'garage' => '2-car detached garage',
                'property_condition' => 'Requiere remodelación',
                'status_slug' => 'oferta-realizada',
                'original_description' => 'Classic South Minneapolis 1,680 sq ft craftsman with 3 bedrooms, 2 baths, and a 2-car detached garage. Property needs renovation in kitchen and upstairs bath; sold as-is with strong ARV potential in Uptown corridor.',
                'analyst_notes' => 'Buena ubicación cerca de Uptown. Revisar presupuesto de cocina y baño principal.',
            ],
            [
                'address' => '3422 21st Ave S',
                'zip_code' => '55407',
                'listing_price' => 235000.00,
                'offer_price' => 205000.00,
                'arv' => 310000.00,
                'annual_taxes' => 3290.00,
                'debt_amount' => 14500.00,
                'area_value' => 1340,
                'area_unit' => 'sqft',
                'bedrooms' => 3,
                'bathrooms' => 1.5,
                'garage' => '1-car detached garage',
                'property_condition' => 'Regular',
                'status_slug' => 'en-analisis',
                'original_description' => 'Powderhorn Park bungalow offering 1,340 sq ft, 3 bedrooms, 1.5 bathrooms, and a 1-car detached garage. Fair condition with hardwood floors under carpet and unfinished basement.',
                'analyst_notes' => 'Comparables sólidos en Powderhorn Park en rango $305k-$320k.',
            ],
            [
                'address' => '1908 Polk St NE',
                'zip_code' => '55418',
                'listing_price' => 349900.00,
                'offer_price' => 315000.00,
                'arv' => 415000.00,
                'annual_taxes' => 4850.75,
                'debt_amount' => 0.00,
                'area_value' => 1950,
                'area_unit' => 'sqft',
                'bedrooms' => 4,
                'bathrooms' => 2.5,
                'garage' => '2-car attached garage',
                'property_condition' => 'Buena',
                'status_slug' => 'en-negociacion',
                'original_description' => 'Spacious Northeast Minneapolis home with 1,950 sq ft, 4 bedrooms, 2.5 baths, and a 2-car attached garage. Well-maintained exterior, recently updated furnace and roof.',
                'analyst_notes' => 'Vendedor envió contraoferta de $325,000. Pendiente validación de inspección.',
            ],
            [
                'address' => '4512 42nd Ave S',
                'zip_code' => '55406',
                'listing_price' => 319000.00,
                'offer_price' => null,
                'arv' => 385000.00,
                'annual_taxes' => 4410.00,
                'debt_amount' => 0.00,
                'area_value' => 1520,
                'area_unit' => 'sqft',
                'bedrooms' => 3,
                'bathrooms' => 2.0,
                'garage' => '2-car detached garage',
                'property_condition' => 'Excelente / Lista para habitar',
                'status_slug' => 'en-contacto',
                'original_description' => 'Move-in ready 1,520 sq ft home in Longfellow featuring 3 bedrooms, 2 baths, and a 2-car detached garage. Renovated kitchen with quartz countertops.',
                'analyst_notes' => 'Agente confirmó disponibilidad para visita técnica el jueves.',
            ],
            [
                'address' => '2117 Penn Ave N',
                'zip_code' => '55411',
                'listing_price' => 169500.00,
                'offer_price' => 138000.00,
                'arv' => 240000.00,
                'annual_taxes' => 2350.25,
                'debt_amount' => 22000.00,
                'area_value' => 1410,
                'area_unit' => 'sqft',
                'bedrooms' => 3,
                'bathrooms' => 1.0,
                'garage' => 'Sin garaje',
                'property_condition' => 'Requiere remodelación',
                'status_slug' => 'registrada',
                'original_description' => 'Fixer-upper investor opportunity in North Minneapolis: 1,410 sq ft, 3 bedrooms, 1 bath, no garage. Needs work throughout.',
                'analyst_notes' => 'Verificar gravamen municipal reportado antes de ofertar.',
            ],
            [
                'address' => '5104 Chicago Ave S',
                'zip_code' => '55417',
                'listing_price' => 375000.00,
                'offer_price' => 342000.00,
                'arv' => 440000.00,
                'annual_taxes' => 5290.00,
                'debt_amount' => 0.00,
                'area_value' => 2100,
                'area_unit' => 'sqft',
                'bedrooms' => 4,
                'bathrooms' => 2.5,
                'garage' => '2-car detached garage',
                'property_condition' => 'Buena',
                'status_slug' => 'cerrada',
                'original_description' => 'Nokomis neighborhood two-story with 2,100 sq ft, 4 bedrooms, 2.5 baths, 2-car detached garage. Good condition near Lake Nokomis.',
                'analyst_notes' => 'Cierre completado con margen objetivo de Ardila Property.',
            ],
            [
                'address' => '1526 E 24th St',
                'zip_code' => '55404',
                'listing_price' => 245000.00,
                'offer_price' => 185000.00,
                'arv' => 270000.00,
                'annual_taxes' => 3100.00,
                'debt_amount' => 18000.00,
                'area_value' => 1220,
                'area_unit' => 'sqft',
                'bedrooms' => 2,
                'bathrooms' => 1.0,
                'garage' => '1-car detached garage',
                'property_condition' => 'Mala / Reparaciones mayores',
                'status_slug' => 'descartada',
                'original_description' => '1,220 sq ft 2 bedrooms, 1 bath home with 1-car detached garage. Poor condition requiring major repairs on foundation.',
                'analyst_notes' => 'Descartada por costo de cimentación fuera de rango rentable.',
            ],
        ];

        foreach ($samples as $idx => $item) {
            $statusId = $statuses[$item['status_slug']];
            $property = Property::create([
                'address' => $item['address'],
                'city' => 'Minneapolis',
                'state' => 'MN',
                'zip_code' => $item['zip_code'],
                'listing_price' => $item['listing_price'],
                'offer_price' => $item['offer_price'],
                'arv' => $item['arv'],
                'annual_taxes' => $item['annual_taxes'],
                'debt_amount' => $item['debt_amount'],
                'area_value' => $item['area_value'],
                'area_unit' => $item['area_unit'],
                'area_sqm' => Property::computeAreaSqm($item['area_value'], $item['area_unit']),
                'bedrooms' => $item['bedrooms'],
                'bathrooms' => $item['bathrooms'],
                'garage' => $item['garage'],
                'property_condition' => $item['property_condition'],
                'original_description' => $item['original_description'],
                'listing_url' => 'https://example.test/minneapolis/on-market/'.($idx + 101),
                'negotiation_status_id' => $statusId,
                'analyst_notes' => $item['analyst_notes'],
                'assigned_user_id' => $analyst->id,
                'created_by' => $analyst->id,
                'updated_by' => $analyst->id,
                'version' => 1,
            ]);

            PropertyStatusHistory::create([
                'property_id' => $property->id,
                'previous_status_id' => null,
                'new_status_id' => $statuses['registrada'],
                'changed_by' => $analyst->id,
                'notes' => 'Registro inicial de la propiedad On Market.',
                'changed_at' => now()->subDays(5 - min($idx, 4)),
            ]);

            if ($item['status_slug'] !== 'registrada') {
                PropertyStatusHistory::create([
                    'property_id' => $property->id,
                    'previous_status_id' => $statuses['registrada'],
                    'new_status_id' => $statusId,
                    'changed_by' => $analyst->id,
                    'notes' => 'Actualización tras análisis inicial de comparables.',
                    'changed_at' => now()->subDays(2),
                ]);
            }

            // Seed 2 comparables per property
            for ($c = 1; $c <= 2; $c++) {
                $compArea = $item['area_value'] + ($c === 1 ? -80 : 110);
                $compPrice = round(($item['arv'] ?? $item['listing_price']) * ($c === 1 ? 0.96 : 1.03), 2);

                Comparable::create([
                    'property_id' => $property->id,
                    'address' => (1000 + ($idx * 100) + ($c * 14)).' '.($c === 1 ? 'Bryant Ave S' : '34th St E'),
                    'city' => 'Minneapolis',
                    'state' => 'MN',
                    'zip_code' => $item['zip_code'],
                    'sale_price' => $compPrice,
                    'area_value' => $compArea,
                    'area_unit' => 'sqft',
                    'area_sqm' => Property::computeAreaSqm($compArea, 'sqft'),
                    'bedrooms' => $item['bedrooms'],
                    'bathrooms' => $item['bathrooms'],
                    'garage' => $item['garage'],
                    'property_condition' => 'Buena',
                    'distance_miles' => $c === 1 ? 0.35 : 0.62,
                    'sale_date' => now()->subDays(30 * $c)->format('Y-m-d'),
                    'source_url' => 'https://example.test/minneapolis/comps/'.($idx + 1).'-'.$c,
                    'notes' => 'Comparable cerrado de referencia en el mismo código postal.',
                    'created_by' => $analyst->id,
                    'updated_by' => $analyst->id,
                ]);
            }

            // Seed sample confirmed AI extraction for first 4 properties
            if ($idx < 4) {
                $payload = [
                    'area_value' => (float) $item['area_value'],
                    'area_unit' => $item['area_unit'],
                    'area_sqm' => Property::computeAreaSqm($item['area_value'], $item['area_unit']),
                    'bedrooms' => $item['bedrooms'],
                    'bathrooms' => (float) $item['bathrooms'],
                    'garage' => $item['garage'],
                    'property_condition' => $item['property_condition'],
                    'is_simulated' => true,
                ];

                AiExtraction::create([
                    'property_id' => $property->id,
                    'user_id' => $analyst->id,
                    'provider' => 'simulated',
                    'model' => 'ardila-regex-simulator-v1',
                    'is_simulated' => true,
                    'source_description' => $item['original_description'],
                    'extracted_payload' => $payload,
                    'confirmed_payload' => $payload,
                    'status' => 'confirmed',
                    'latency_ms' => 12 + ($idx * 3),
                    'confirmed_by' => $analyst->id,
                    'confirmed_at' => now()->subDays(3),
                ]);
            }

            AuditLog::create([
                'user_id' => $analyst->id,
                'action' => 'property.created',
                'auditable_type' => 'Property',
                'auditable_id' => $property->id,
                'new_values' => ['address' => $property->address, 'listing_price' => $property->listing_price],
                'ip_address' => '127.0.0.1',
                'user_agent' => 'DatabaseSeeder',
                'created_at' => now()->subDays(5 - min($idx, 4)),
            ]);
        }

        // Create an empty ready-to-use Academic Evaluation Session (no fabricated results!)
        EvaluationSession::create([
            'title' => 'Sesión Piloto de Evaluación Comparativa — Minneapolis 2026',
            'description' => 'Sesión preparada para registrar mediciones reales del método manual frente al método asistido por IA sobre casos de referencia verificados manualmente.',
            'evaluator_id' => $admin->id,
            'status' => 'in_progress',
            'started_at' => now(),
        ]);
    }
}
