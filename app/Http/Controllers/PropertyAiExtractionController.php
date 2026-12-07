<?php

namespace App\Http\Controllers;

use App\Exceptions\AiExtractionException;
use App\Http\Requests\AI\ExtractPropertyDescriptionRequest;
use App\Models\AiExtraction;
use App\Models\Property;
use App\Services\AI\PropertyExtractionOrchestrator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyAiExtractionController extends Controller
{
    public function __construct(
        private readonly PropertyExtractionOrchestrator $orchestrator,
    ) {}

    public function extract(ExtractPropertyDescriptionRequest $request): JsonResponse
    {
        try {
            $extraction = $this->orchestrator->extract(
                description: $request->string('description')->toString(),
                user: $request->user(),
                propertyId: $request->integer('property_id') ?: null,
            );

            return response()->json([
                'extraction_id' => $extraction->id,
                'provider' => $extraction->provider,
                'model' => $extraction->model,
                'is_simulated' => $extraction->is_simulated,
                'latency_ms' => $extraction->latency_ms,
                'extracted' => $extraction->extracted_payload,
            ]);
        } catch (AiExtractionException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'provider' => $e->provider,
                'error_code' => $e->errorCode,
            ], 503);
        }
    }

    public function confirm(Request $request, AiExtraction $extraction): JsonResponse
    {
        abort_unless($request->user()->is_active, 403);
        abort_unless($extraction->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'confirmed_payload' => ['required', 'array:area_value,area_unit,bedrooms,bathrooms,garage,property_condition', 'min:1'],
            'confirmed_payload.area_value' => ['sometimes', 'nullable', 'numeric', 'min:10', 'max:100000'],
            'confirmed_payload.area_unit' => ['sometimes', 'nullable', 'in:sqft,sqm'],
            'confirmed_payload.bedrooms' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:30'],
            'confirmed_payload.bathrooms' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:25'],
            'confirmed_payload.garage' => ['sometimes', 'nullable', 'string', 'max:120'],
            'confirmed_payload.property_condition' => ['sometimes', 'nullable', 'string', 'max:120'],
            'property_id' => ['nullable', 'integer', 'exists:properties,id'],
        ]);

        if ($propertyId = $validated['property_id'] ?? $extraction->property_id) {
            $this->authorize('update', Property::findOrFail($propertyId));
        }

        $updated = $this->orchestrator->confirm(
            extraction: $extraction,
            confirmedPayload: $validated['confirmed_payload'],
            user: $request->user(),
            propertyId: $validated['property_id'] ?? null,
        );

        return response()->json([
            'extraction_id' => $updated->id,
            'status' => $updated->status,
            'confirmed_payload' => $updated->confirmed_payload,
        ]);
    }
}
