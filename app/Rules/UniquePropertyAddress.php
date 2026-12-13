<?php

namespace App\Rules;

use App\Models\Property;
use App\Support\AddressNormalizer;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Rechaza una dirección que ya pertenece a otra propiedad (activa o archivada),
 * sin importar si cambia el formato: "Street"/"St", "North"/"N", mayúsculas, etc.
 */
class UniquePropertyAddress implements ValidationRule
{
    public function __construct(private readonly ?int $ignoreId = null) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $key = AddressNormalizer::key((string) $value);

        if ($key === '') {
            $fail(__('Escribe una dirección válida.'));

            return;
        }

        $existing = Property::findByAddressKey($key, $this->ignoreId);

        if ($existing !== null) {
            $fail($existing->trashed()
                ? __('Esta propiedad ya se encuentra registrada y está archivada.')
                : __('Esta propiedad ya se encuentra registrada.'));
        }
    }
}
