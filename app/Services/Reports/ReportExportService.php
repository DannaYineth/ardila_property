<?php

namespace App\Services\Reports;

use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportService
{
    public function exportPropertiesCsv(Collection $properties, string $filename = 'ardila-properties.csv'): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () use ($properties) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for clean Excel opening
            fwrite($handle, "\xEF\xBB\xBF");

            $this->writeCsvRow($handle, [
                'ID', 'Dirección', 'Ciudad', 'Estado', 'Código Postal',
                'Precio Publicado (USD)', 'Oferta (USD)', 'ARV (USD)', 'Impuestos (USD)', 'Deuda (USD)',
                'Área Original', 'Unidad', 'Área (m²)', 'Dormitorios', 'Baños',
                'Garaje', 'Condición', 'Estado Negociación', 'Comparables', 'Responsable', 'Fecha Registro',
            ]);

            foreach ($properties as $p) {
                $this->writeCsvRow($handle, [
                    $p->id,
                    $p->address,
                    $p->city,
                    $p->state,
                    $p->zip_code,
                    $p->listing_price,
                    $p->offer_price,
                    $p->arv,
                    $p->annual_taxes,
                    $p->debt_amount,
                    $p->area_value,
                    $p->area_unit,
                    $p->area_sqm,
                    $p->bedrooms,
                    $p->bathrooms,
                    $p->garage,
                    $p->property_condition,
                    $p->negotiationStatus?->name,
                    $p->comparables_count ?? $p->comparables->count(),
                    $p->assignedUser?->name,
                    $p->created_at?->format('Y-m-d H:i'),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    public function exportAiExtractionsCsv(Collection $extractions, string $filename = 'ardila-ai-extractions.csv'): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () use ($extractions) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            $this->writeCsvRow($handle, [
                'ID', 'Propiedad', 'Analista', 'Proveedor', 'Modelo', 'Simulado',
                'Estado', 'Latencia (ms)', 'Datos Extraídos', 'Datos Confirmados', 'Error', 'Fecha',
            ]);

            foreach ($extractions as $e) {
                $this->writeCsvRow($handle, [
                    $e->id,
                    $e->property?->address ?? 'Sin vincular',
                    $e->user?->name,
                    $e->provider,
                    $e->model,
                    $e->is_simulated ? 'Sí' : 'No',
                    $e->status,
                    $e->latency_ms,
                    json_encode($e->extracted_payload, JSON_UNESCAPED_UNICODE),
                    json_encode($e->confirmed_payload, JSON_UNESCAPED_UNICODE),
                    $e->error_message,
                    $e->created_at?->format('Y-m-d H:i'),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * @param  resource  $handle
     * @param  array<int, mixed>  $values
     */
    private function writeCsvRow(mixed $handle, array $values): void
    {
        $safeValues = array_map(function (mixed $value): mixed {
            if (is_string($value) && preg_match('/^(?:[\s\x00-\x20]*[=+\-@]|[\t\r\n])/u', $value) === 1) {
                return "'".$value;
            }

            return $value;
        }, $values);

        fputcsv($handle, $safeValues, ',', '"', '');
    }
}
