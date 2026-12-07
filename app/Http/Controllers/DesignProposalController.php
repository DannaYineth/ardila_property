<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DesignProposalController extends Controller
{
    public function show(string $concept, string $screen): View
    {
        $data = $this->mockDataset();

        return view("design-proposals.{$concept}.{$screen}", $data);
    }

    private function mockDataset(): array
    {
        $properties = [
            [
                'id' => 1,
                'address' => '2814 Lyndale Ave S',
                'neighborhood' => 'Uptown · 55408',
                'listing_price' => 289000,
                'offer_price' => 248000,
                'arv' => 355000,
                'spread' => 107000,
                'spread_pct' => 30.1,
                'taxes' => 4120.50,
                'area_sqft' => 1680,
                'area_sqm' => 156.1,
                'beds' => 3,
                'baths' => '2.0',
                'garage' => '2-car detached',
                'condition' => 'Requiere remodelación',
                'status' => 'Oferta realizada',
                'status_tone' => 'gold',
                'comps' => 3,
                'updated' => 'Hace 18 min',
            ],
            [
                'id' => 2,
                'address' => '1908 Polk St NE',
                'neighborhood' => 'Northeast · 55418',
                'listing_price' => 349900,
                'offer_price' => 315000,
                'arv' => 415000,
                'spread' => 100000,
                'spread_pct' => 24.1,
                'taxes' => 4850.75,
                'area_sqft' => 1950,
                'area_sqm' => 181.2,
                'beds' => 4,
                'baths' => '2.5',
                'garage' => '2-car attached',
                'condition' => 'Buena',
                'status' => 'En negociación',
                'status_tone' => 'amber',
                'comps' => 4,
                'updated' => 'Hace 2 h',
            ],
            [
                'id' => 3,
                'address' => '3422 21st Ave S',
                'neighborhood' => 'Powderhorn · 55407',
                'listing_price' => 235000,
                'offer_price' => 205000,
                'arv' => 310000,
                'spread' => 105000,
                'spread_pct' => 33.9,
                'taxes' => 3290.00,
                'area_sqft' => 1340,
                'area_sqm' => 124.5,
                'beds' => 3,
                'baths' => '1.5',
                'garage' => '1-car detached',
                'condition' => 'Regular',
                'status' => 'En análisis',
                'status_tone' => 'navy',
                'comps' => 2,
                'updated' => 'Hoy, 08:40',
            ],
            [
                'id' => 4,
                'address' => '5104 Chicago Ave S',
                'neighborhood' => 'Nokomis · 55417',
                'listing_price' => 375000,
                'offer_price' => 342000,
                'arv' => 440000,
                'spread' => 98000,
                'spread_pct' => 22.3,
                'taxes' => 5290.00,
                'area_sqft' => 2100,
                'area_sqm' => 195.1,
                'beds' => 4,
                'baths' => '2.5',
                'garage' => '2-car detached',
                'condition' => 'Buena',
                'status' => 'Cerrada',
                'status_tone' => 'emerald',
                'comps' => 3,
                'updated' => 'Ayer',
            ],
            [
                'id' => 5,
                'address' => '4512 42nd Ave S',
                'neighborhood' => 'Longfellow · 55406',
                'listing_price' => 319000,
                'offer_price' => null,
                'arv' => 385000,
                'spread' => 66000,
                'spread_pct' => 17.1,
                'taxes' => 4410.00,
                'area_sqft' => 1520,
                'area_sqm' => 141.2,
                'beds' => 3,
                'baths' => '2.0',
                'garage' => '2-car detached',
                'condition' => 'Lista para habitar',
                'status' => 'En contacto',
                'status_tone' => 'slate',
                'comps' => 2,
                'updated' => 'Hace 2 días',
            ],
            [
                'id' => 6,
                'address' => '2117 Penn Ave N',
                'neighborhood' => 'North Mpls · 55411',
                'listing_price' => 169500,
                'offer_price' => 138000,
                'arv' => 240000,
                'spread' => 102000,
                'spread_pct' => 42.5,
                'taxes' => 2350.25,
                'area_sqft' => 1410,
                'area_sqm' => 131.0,
                'beds' => 3,
                'baths' => '1.0',
                'garage' => 'Sin garaje',
                'condition' => 'Requiere remodelación',
                'status' => 'Registrada',
                'status_tone' => 'slate',
                'comps' => 2,
                'updated' => 'Hace 3 días',
            ],
        ];

        $pipeline = [
            ['name' => 'Registrada', 'count' => 6, 'pct' => 18],
            ['name' => 'En análisis', 'count' => 9, 'pct' => 27],
            ['name' => 'En contacto', 'count' => 5, 'pct' => 15],
            ['name' => 'Oferta realizada', 'count' => 6, 'pct' => 18],
            ['name' => 'En negociación', 'count' => 4, 'pct' => 12],
            ['name' => 'Cerrada', 'count' => 3, 'pct' => 10],
        ];

        $activity = [
            ['actor' => 'Camila Rojas', 'event' => 'Confirmó extracción estructurada en 2814 Lyndale Ave S', 'time' => 'Hace 18 min'],
            ['actor' => 'Mateo Silva', 'event' => 'Actualizó estado a En negociación en 1908 Polk St NE', 'time' => 'Hace 2 h'],
            ['actor' => 'Camila Rojas', 'event' => 'Vinculó 2 comparables cerrados en 3422 21st Ave S', 'time' => 'Hoy, 08:40'],
            ['actor' => 'Laura Méndez', 'event' => 'Registró cierre confirmado en 5104 Chicago Ave S', 'time' => 'Ayer'],
        ];

        $geminiSample = [
            'address' => '2814 Lyndale Ave S, Minneapolis, MN 55408',
            'provider' => 'Google Gemini · gemini-3.5-flash-lite',
            'latency_ms' => 808,
            'description' => 'Classic South Minneapolis 1,680 sq ft craftsman with 3 bedrooms, 2 baths, and a 2-car detached garage. Property needs renovation in kitchen and upstairs bath; solid mechanicals and newer roof. Sold as-is with strong upside in the Uptown corridor.',
            'fields' => [
                ['key' => 'area', 'label' => 'Área habitable', 'extracted' => '1,680 sqft (156.08 m²)', 'current' => null, 'status' => 'extracted', 'selected' => true],
                ['key' => 'bedrooms', 'label' => 'Dormitorios', 'extracted' => '3', 'current' => null, 'status' => 'extracted', 'selected' => true],
                ['key' => 'bathrooms', 'label' => 'Baños', 'extracted' => '2.0', 'current' => '1.5', 'status' => 'conflict', 'selected' => false],
                ['key' => 'garage', 'label' => 'Garaje', 'extracted' => '2-car detached garage', 'current' => null, 'status' => 'extracted', 'selected' => true],
                ['key' => 'condition', 'label' => 'Condición física', 'extracted' => 'Requiere remodelación (as-is)', 'current' => null, 'status' => 'extracted', 'selected' => true],
                ['key' => 'basement', 'label' => 'Sótano / detalle adicional', 'extracted' => null, 'current' => null, 'status' => 'missing', 'selected' => false],
            ],
        ];

        return compact('properties', 'pipeline', 'activity', 'geminiSample');
    }
}
