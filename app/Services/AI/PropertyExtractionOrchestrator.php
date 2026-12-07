<?php

namespace App\Services\AI;

use App\Contracts\AI\PropertyDescriptionExtractorInterface;
use App\Exceptions\AiExtractionException;
use App\Models\AiExtraction;
use App\Models\User;
use App\Services\Audit\AuditLoggerService;
use Illuminate\Validation\ValidationException;

class PropertyExtractionOrchestrator
{
    public function __construct(
        private readonly PropertyDescriptionExtractorInterface $extractor,
        private readonly AuditLoggerService $auditLogger,
    ) {}

    public function extract(string $description, User $user, ?int $propertyId = null): AiExtraction
    {
        $startedAt = microtime(true);

        try {
            $dto = $this->extractor->extract($description);
            $latencyMs = (int) round((microtime(true) - $startedAt) * 1000);

            $extraction = AiExtraction::create([
                'property_id' => $propertyId,
                'user_id' => $user->id,
                'provider' => $this->extractor->providerName(),
                'model' => $this->extractor->modelName(),
                'is_simulated' => $this->extractor->isSimulated(),
                'source_description' => $description,
                'extracted_payload' => $dto->toArray(),
                'status' => 'pending_review',
                'latency_ms' => $latencyMs,
            ]);

            $this->auditLogger->log(
                action: 'ai.extracted',
                auditableType: AiExtraction::class,
                auditableId: $extraction->id,
                newValues: [
                    'provider' => $extraction->provider,
                    'is_simulated' => $extraction->is_simulated,
                    'latency_ms' => $latencyMs,
                ],
                user: $user,
            );

            return $extraction;
        } catch (AiExtractionException $e) {
            $latencyMs = (int) round((microtime(true) - $startedAt) * 1000);

            $failed = AiExtraction::create([
                'property_id' => $propertyId,
                'user_id' => $user->id,
                'provider' => $this->extractor->providerName(),
                'model' => $this->extractor->modelName(),
                'is_simulated' => $this->extractor->isSimulated(),
                'source_description' => $description,
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'latency_ms' => $latencyMs,
            ]);

            $this->auditLogger->log(
                action: 'ai.failed',
                auditableType: AiExtraction::class,
                auditableId: $failed->id,
                newValues: ['provider' => $failed->provider, 'error' => $e->getMessage()],
                user: $user,
            );

            throw $e;
        }
    }

    public function confirm(AiExtraction $extraction, array $confirmedPayload, User $user, ?int $propertyId = null): AiExtraction
    {
        if (! in_array($extraction->status, ['pending_review', 'confirmed'], true)) {
            throw ValidationException::withMessages(['extraction' => __('Solo se pueden confirmar extracciones disponibles para revisión.')]);
        }

        if ($extraction->property_id !== null && $propertyId !== null && $extraction->property_id !== $propertyId) {
            throw ValidationException::withMessages(['property_id' => __('La extracción ya está vinculada a otra propiedad.')]);
        }

        $extraction->update([
            'property_id' => $propertyId ?? $extraction->property_id,
            'confirmed_payload' => $confirmedPayload,
            'status' => 'confirmed',
            'confirmed_by' => $user->id,
            'confirmed_at' => now(),
        ]);

        $this->auditLogger->log(
            action: 'ai.confirmed',
            auditableType: AiExtraction::class,
            auditableId: $extraction->id,
            oldValues: ['extracted_payload' => $extraction->extracted_payload],
            newValues: ['confirmed_payload' => $confirmedPayload],
            user: $user,
        );

        return $extraction->refresh();
    }
}
