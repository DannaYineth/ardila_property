<?php

namespace App\Services\Property;

use App\Exceptions\ConcurrencyConflictException;
use App\Models\AiExtraction;
use App\Models\Property;
use App\Models\PropertyStatusHistory;
use App\Models\User;
use App\Support\AddressNormalizer;
use App\Services\Audit\AuditLoggerService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PropertyService
{
    public function __construct(
        private readonly AuditLoggerService $auditLogger,
    ) {}

    public function create(array $data, User $user, ?int $aiExtractionId = null): Property
    {
        return DB::transaction(function () use ($data, $user, $aiExtractionId) {
            $extraction = null;
            if ($aiExtractionId !== null) {
                $extraction = AiExtraction::whereKey($aiExtractionId)->lockForUpdate()->first();
                if ($extraction === null || $extraction->user_id !== $user->id || $extraction->status !== 'confirmed' || $extraction->property_id !== null) {
                    throw ValidationException::withMessages(['ai_extraction_id' => __('Selecciona una extracción propia, confirmada y sin vincular.')]);
                }
            }

            $address = AddressNormalizer::clean($data['address']);
            $this->assertAddressIsAvailable(AddressNormalizer::key($address));

            $areaUnit = $data['area_unit'] ?? 'sqft';
            $areaValue = isset($data['area_value']) && $data['area_value'] !== '' ? (float) $data['area_value'] : null;

            $property = Property::create([
                'address' => $address,
                'listing_price' => $data['listing_price'],
                'offer_price' => $data['offer_price'] ?? null,
                'arv' => $data['arv'] ?? null,
                'annual_taxes' => $data['annual_taxes'] ?? null,
                'debt_amount' => $data['debt_amount'] ?? null,
                'area_value' => $areaValue,
                'area_unit' => $areaUnit,
                'area_sqm' => Property::computeAreaSqm($areaValue, $areaUnit),
                'bedrooms' => $data['bedrooms'] ?? null,
                'bathrooms' => $data['bathrooms'] ?? null,
                'garage' => $data['garage'] ?? null,
                'property_condition' => $data['property_condition'] ?? null,
                'original_description' => $data['original_description'] ?? null,
                'listing_url' => $data['listing_url'] ?? null,
                'negotiation_status_id' => $data['negotiation_status_id'],
                'analyst_notes' => $data['analyst_notes'] ?? null,
                'assigned_user_id' => $data['assigned_user_id'] ?? $user->id,
                'created_by' => $user->id,
                'updated_by' => $user->id,
                'version' => 1,
            ]);

            PropertyStatusHistory::create([
                'property_id' => $property->id,
                'previous_status_id' => null,
                'new_status_id' => $property->negotiation_status_id,
                'changed_by' => $user->id,
                'notes' => 'Registro inicial de la propiedad.',
                'changed_at' => now(),
            ]);

            if ($extraction !== null) {
                $extraction->update(['property_id' => $property->id]);
            }

            $this->auditLogger->log(
                action: 'property.created',
                auditableType: Property::class,
                auditableId: $property->id,
                newValues: $property->only([
                    'address', 'listing_price', 'offer_price', 'arv', 'negotiation_status_id',
                    'area_value', 'area_unit', 'area_sqm', 'bedrooms', 'bathrooms', 'garage', 'property_condition',
                ]),
                user: $user,
            );

            return $property;
        });
    }

    public function update(Property $property, array $data, int $expectedVersion, User $user, ?string $statusChangeNote = null): Property
    {
        return DB::transaction(function () use ($property, $data, $expectedVersion, $user, $statusChangeNote) {
            $oldSnapshot = $property->only([
                'address', 'listing_price', 'offer_price', 'arv', 'annual_taxes', 'debt_amount',
                'area_value', 'area_unit', 'area_sqm', 'bedrooms', 'bathrooms', 'garage',
                'property_condition', 'negotiation_status_id', 'assigned_user_id',
            ]);
            $previousStatusId = (int) $property->negotiation_status_id;
            $newStatusId = (int) $data['negotiation_status_id'];

            $address = AddressNormalizer::clean($data['address']);
            $addressKey = AddressNormalizer::key($address);
            $this->assertAddressIsAvailable($addressKey, $property->id);

            $areaUnit = $data['area_unit'] ?? $property->area_unit ?? 'sqft';
            $areaValue = isset($data['area_value']) && $data['area_value'] !== '' ? (float) $data['area_value'] : null;

            $affected = Property::where('id', $property->id)
                ->where('version', $expectedVersion)
                ->update([
                    'address' => $address,
                    'address_key' => $addressKey,
                    'listing_price' => $data['listing_price'],
                    'offer_price' => $data['offer_price'] ?? null,
                    'arv' => $data['arv'] ?? null,
                    'annual_taxes' => $data['annual_taxes'] ?? null,
                    'debt_amount' => $data['debt_amount'] ?? null,
                    'area_value' => $areaValue,
                    'area_unit' => $areaUnit,
                    'area_sqm' => Property::computeAreaSqm($areaValue, $areaUnit),
                    'bedrooms' => $data['bedrooms'] ?? null,
                    'bathrooms' => $data['bathrooms'] ?? null,
                    'garage' => $data['garage'] ?? null,
                    'property_condition' => $data['property_condition'] ?? null,
                    'original_description' => $data['original_description'] ?? null,
                    'listing_url' => $data['listing_url'] ?? null,
                    'negotiation_status_id' => $newStatusId,
                    'analyst_notes' => $data['analyst_notes'] ?? null,
                    'assigned_user_id' => $data['assigned_user_id'] ?? $property->assigned_user_id,
                    'updated_by' => $user->id,
                    'version' => DB::raw('version + 1'),
                    'updated_at' => now(),
                ]);

            if ($affected === 0) {
                $latestVersion = (int) (Property::where('id', $property->id)->value('version') ?? $property->version);
                throw new ConcurrencyConflictException($latestVersion);
            }

            $property->refresh();

            if ($previousStatusId !== $newStatusId) {
                PropertyStatusHistory::create([
                    'property_id' => $property->id,
                    'previous_status_id' => $previousStatusId,
                    'new_status_id' => $newStatusId,
                    'changed_by' => $user->id,
                    'notes' => $statusChangeNote ?: 'Actualización de estado de negociación.',
                    'changed_at' => now(),
                ]);
            }

            $newSnapshot = $property->only(array_keys($oldSnapshot));

            $this->auditLogger->log(
                action: $previousStatusId !== $newStatusId ? 'property.status_changed' : 'property.updated',
                auditableType: Property::class,
                auditableId: $property->id,
                oldValues: $oldSnapshot,
                newValues: $newSnapshot,
                user: $user,
            );

            return $property;
        });
    }

    /**
     * Segunda barrera contra duplicados: se revisa dentro de la transacción y con bloqueo,
     * por si dos analistas registran la misma dirección al mismo tiempo.
     */
    private function assertAddressIsAvailable(string $addressKey, ?int $ignoreId = null): void
    {
        $duplicate = Property::withTrashed()
            ->where('address_key', $addressKey)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->lockForUpdate()
            ->first();

        if ($addressKey === '' || $duplicate !== null) {
            throw ValidationException::withMessages([
                'address' => $addressKey === ''
                    ? __('Escribe una dirección válida.')
                    : __('Esta propiedad ya se encuentra registrada.'),
            ]);
        }
    }

    public function changeStatus(Property $property, int $newStatusId, int $expectedVersion, User $user, ?string $notes = null): Property
    {
        return DB::transaction(function () use ($property, $newStatusId, $expectedVersion, $user, $notes) {
            $previousStatusId = (int) $property->negotiation_status_id;

            if ($previousStatusId === $newStatusId) {
                return $property;
            }

            $affected = Property::where('id', $property->id)
                ->where('version', $expectedVersion)
                ->update([
                    'negotiation_status_id' => $newStatusId,
                    'updated_by' => $user->id,
                    'version' => DB::raw('version + 1'),
                    'updated_at' => now(),
                ]);

            if ($affected === 0) {
                $latestVersion = (int) (Property::where('id', $property->id)->value('version') ?? $property->version);
                throw new ConcurrencyConflictException($latestVersion);
            }

            $property->refresh();

            PropertyStatusHistory::create([
                'property_id' => $property->id,
                'previous_status_id' => $previousStatusId,
                'new_status_id' => $newStatusId,
                'changed_by' => $user->id,
                'notes' => $notes,
                'changed_at' => now(),
            ]);

            $this->auditLogger->log(
                action: 'property.status_changed',
                auditableType: Property::class,
                auditableId: $property->id,
                oldValues: ['negotiation_status_id' => $previousStatusId],
                newValues: ['negotiation_status_id' => $newStatusId, 'notes' => $notes],
                user: $user,
            );

            return $property;
        });
    }

    public function archive(Property $property, User $user): void
    {
        DB::transaction(function () use ($property, $user) {
            $property->update(['updated_by' => $user->id]);
            $property->delete();

            $this->auditLogger->log(
                action: 'property.archived',
                auditableType: Property::class,
                auditableId: $property->id,
                oldValues: ['address' => $property->address],
                newValues: ['deleted_at' => now()->toIso8601String()],
                user: $user,
            );
        });
    }
}
