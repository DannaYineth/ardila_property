<?php

namespace App\Services\AI;

class ListingEvidenceGuard
{
    public function listingText(string $description): string
    {
        return preg_split('/(?:ignore\s+(?:all\s+)?(?:previous|prior|system)|ignora\s+(?:las\s+)?instrucciones|system\s*prompt|\[INST\]|<\|system\|>)/iu', $description, 2)[0];
    }

    public function generalCondition(string $description): ?string
    {
        $patterns = [
            'Excelente / Lista para habitar' => '/\b(move[\s-]in\s+ready|turnkey|fully\s+renovated|excellent\s+condition|excelente\s+estado|reci[eé]n\s+remodelad[ao])\b/iu',
            'Buena' => '/\b(well[\s-]maintained|good\s+condition|buen\s+estado|buena\s+condici[oó]n)\b/iu',
            'Requiere remodelación' => '/\b(tlc|fixer[\s-]upper|needs\s+(?:work|rehab|renovation|updating)|as[\s-]is|requiere\s+remodelaci[oó]n|para\s+remodelar)\b/iu',
            'Regular' => '/\b(fair\s+condition|average\s+condition|estado\s+regular|condici[oó]n\s+regular)\b/iu',
            'Mala / Reparaciones mayores' => '/\b(poor\s+condition|major\s+repairs|mal\s+estado)\b/iu',
        ];
        $conditions = [];
        $sentences = preg_split('/(?<!\d)[.!?;]+|[.!?;]+(?!\d)/u', $this->listingText($description)) ?: [];

        foreach ($sentences as $sentence) {
            foreach ($patterns as $label => $pattern) {
                preg_match_all($pattern, $sentence, $matches, PREG_OFFSET_CAPTURE);
                foreach ($matches[0] as [$phrase, $offset]) {
                    $before = trim(substr($sentence, 0, $offset));
                    $after = trim(substr($sentence, $offset + strlen($phrase)));
                    $dwelling = '(?:home|house|property|dwelling|residence|vivienda|casa|inmueble|propiedad)';

                    $explicitSubject = preg_match('/(?:^|[,;]|\b(?:but|and|pero|y))\s*(?:(?:the|this|entire|whole|la|esta|el|toda)\s+)*'.$dwelling.'(?:\s+(?:is|est[aá]|en|in|overall|general|condition|condici[oó]n|estado)){0,5}$/iu', $before);
                    $dwellingDescriptor = preg_match('/^(?:the|this|a|an|una?|esta|la|el)?$/iu', $before)
                        && preg_match('/^(?:(?:[A-Z][\p{L}-]*|single-family|detached)\s+){0,3}'.$dwelling.'\b/u', $after);
                    $standaloneCondition = preg_match('/^(?:overall|en\s+general)?$/iu', $before) && $after === '';

                    if ($explicitSubject || $dwellingDescriptor || $standaloneCondition) {
                        $conditions[$label] = true;
                    }
                }
            }
        }

        return count($conditions) === 1 ? array_key_first($conditions) : null;
    }

    /** @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function constrain(array $payload, string $description): array
    {
        $text = $this->listingText($description);
        $payload['property_condition'] = isset($payload['property_condition']) ? $this->generalCondition($text) : null;

        preg_match_all('/\b(\d{1,3}(?:,\d{3})+|\d+(?:[.,]\d+)?)\s*(sq\.?\s*ft\.?|sqft|sf|square\s+feet|pies\s+cuadrados|m2|m²|sqm|metros\s+cuadrados)\b/iu', $text, $areaMatches, PREG_SET_ORDER);
        $areas = [];
        foreach ($areaMatches as $match) {
            $value = str_contains($match[1], ',') && preg_match('/,\d{3}\b/', $match[1]) ? str_replace(',', '', $match[1]) : str_replace(',', '.', $match[1]);
            $unit = preg_match('/^(?:m2|m²|sqm|metros)/iu', $match[2]) ? 'sqm' : 'sqft';
            $areas[(string) (float) $value.'|'.$unit] = true;
        }
        $claimedArea = (string) (float) ($payload['area_value'] ?? -1).'|'.($payload['area_unit'] ?? '');
        if (count($areas) !== 1 || ! isset($areas[$claimedArea])) {
            $payload['area_value'] = null;
            $payload['area_unit'] = null;
        }

        foreach (['bedrooms' => '(?:bed(?:room)?s?|br|bd|dormitorios?|habitaciones?)', 'bathrooms' => '(?:bath(?:room)?s?|ba|baños?)'] as $key => $unit) {
            preg_match_all('/\b(\d{1,2}(?:[.,]\d+)?)\s*'.$unit.'\b/iu', $text, $matches);
            $values = array_unique(array_map(fn (string $value): string => (string) (float) str_replace(',', '.', $value), $matches[1]));
            if (count($values) !== 1 || ! in_array((string) (float) ($payload[$key] ?? -1), $values, true)) {
                $payload[$key] = null;
            }
        }

        if (! preg_match('/\b(?:garage|garaje)\b/iu', $text)) {
            $payload['garage'] = null;
        } elseif (preg_match('/\b(?:no\s+garage|sin\s+garaje)\b/iu', $text)) {
            $payload['garage'] = preg_match('/\b\d[\s-]*(?:car|stall)\s*(?:attached|detached)?\s*garage\b/iu', $text) ? null : 'Sin garaje';
        }

        return $payload;
    }
}
